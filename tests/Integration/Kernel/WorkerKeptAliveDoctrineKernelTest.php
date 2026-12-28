<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Integration\Kernel;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Nowo\CookieConsentBundle\Config\ResolvedCookieConsentConfig;
use Nowo\CookieConsentBundle\DependencyInjection\NowoCookieConsentExtension;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentLog;
use Nowo\CookieConsentBundle\Repository\CookieConsentConfigRepository;
use Nowo\CookieConsentBundle\Tests\Support\Cache\SqlLogMiddleware;
use Nowo\TransactionDoctrine\PrivateManager\PrivateEntityManager;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\HttpKernel;

use function gc_collect_cycles;
use function implode;
use function md5;
use function memory_get_usage;

/**
 * FrankenPHP worker mode with the kernel kept alive (FRANKENPHP_RESET_KERNEL=false) on a Doctrine host (DoctrineBundle,
 * SQLite, the bundle's own `CookieLogger`): ONE booted kernel serves 1,200 consent submissions through `http_kernel`
 * (handle + terminate), alternating two visitors with different choices and IPs, and `services_resetter` is never
 * called (`Kernel::handle()` would run it). Every logged row carries its own visitor's key, choice and anonymised IP,
 * the shared EntityManager never holds a log row, and memory growth after warm-up stays under 4 MiB.
 *
 * 2.4.0: the same loop with the profiles' process cache on (2,000 requests, two locales, two routes): one load, then no
 * SQL on the config tables.
 */
final class WorkerKeptAliveDoctrineKernelTest extends TestCase
{
    use ProcessCacheKernelTrait;

    private const REQUESTS = 1200;

    private const PROCESS_CACHE_REQUESTS = 2000;

    private const CONFIG_TABLES = 'dashboard_cookie_config';

    private const WARMUP = 200;

    private ?CookieConsentTestKernel $kernel = null;

    protected function tearDown(): void
    {
        $this->kernel?->shutdown();
        $this->kernel = null;
        $this->shutdownProcessCacheKernels();
    }

    public function testAKeptAliveDoctrineKernelKeepsTwoVisitorsApartWithFlatMemory(): void
    {
        $this->kernel = new CookieConsentTestKernel(false, [
            'use_logger'      => true,
            'csrf_protection' => false,
            'categories'      => ['analytics', 'marketing'],
            'web_ui'          => ['enabled' => false],
        ]);
        $this->kernel->boot();

        $container = $this->kernel->getContainer()->get('test.service_container');
        self::assertInstanceOf(ContainerInterface::class, $container);
        $em = $container->get('doctrine.orm.entity_manager');
        self::assertInstanceOf(EntityManagerInterface::class, $em);
        (new SchemaTool($em))->createSchema($em->getMetadataFactory()->getAllMetadata());

        $baseline = 0;
        for ($i = 0; $i < self::REQUESTS; ++$i) {
            $alice   = $i % 2 === 0;
            $request = Request::create(
                '/cookie_consent',
                'POST',
                ['cookie_consent' => [$alice ? 'use_all_cookies' : 'use_only_functional_cookies' => '']],
                ['Cookie_Consent_Key' => $alice ? md5('key-alice') : md5('key-bob')],
                [],
                ['REMOTE_ADDR' => $alice ? '198.51.100.10' : '203.0.113.20'],
            );
            $response = $this->handleRequest($request);
            self::assertLessThan(Response::HTTP_INTERNAL_SERVER_ERROR, $response->getStatusCode(), 'request #' . $i);
            self::assertSame(0, $em->getUnitOfWork()->size(), 'the shared EntityManager never holds a consent log row');

            if ($i === self::WARMUP) {
                gc_collect_cycles();
                $baseline = memory_get_usage();
            }
        }

        gc_collect_cycles();
        self::assertLessThan(4 * 1024 * 1024, memory_get_usage() - $baseline, 'Memory must stay flat after warm-up.');

        $connection = $em->getConnection();
        $table      = $em->getClassMetadata(CookieConsentLog::class)->getTableName();
        $rows       = $connection->fetchAllAssociative('SELECT cookie_consent_key, ip_address, cookie_name, cookie_value FROM ' . $table);
        self::assertCount(self::REQUESTS * 2, $rows, 'every submission logged its two categories');
        foreach ($rows as $row) {
            if ($row['cookie_consent_key'] === md5('key-alice')) {
                self::assertSame(1, (int) $row['cookie_value'], 'alice accepted everything');
                self::assertStringStartsWith('198.51.100.', (string) $row['ip_address']);
            } else {
                self::assertSame(md5('key-bob'), $row['cookie_consent_key']);
                self::assertSame(0, (int) $row['cookie_value'], 'bob accepted functional cookies only');
                self::assertStringStartsWith('203.0.113.', (string) $row['ip_address']);
            }
        }
    }

    /**
     * 2.4.0 (`process_cache.enabled`, `schema_ready_cache_ttl: -1`): ONE kept-alive kernel, no services resetter, 2,000
     * main requests alternating two locales and two routes. The profiles are loaded ONCE (2 DBAL queries), then 0 SQL on
     * the config tables; each request gets the right profile and locale copy; the schema is probed once; memory stays
     * flat. A save in the same kernel costs exactly one reload.
     */
    public function testAKeptAliveKernelLoadsTheProfilesOnceThenRunsNoSqlWithFlatMemory(): void
    {
        $kernel               = $this->processCacheKernel();
        [$defaultId, $showId] = $this->seed($kernel);

        SqlLogMiddleware::clear();
        $probes   = null;
        $baseline = 0;
        for ($i = 0; $i < self::PROCESS_CACHE_REQUESTS; ++$i) {
            $locale  = $i % 2 === 0 ? 'en' : 'es';
            $show    = $i % 4 >= 2;
            $request = Request::create($show ? '/cookie_consent' : '/cookie-consent/config');
            $request->attributes->set('_locale', $locale);

            $response = $this->handle($kernel, $request);
            self::assertLessThan(Response::HTTP_INTERNAL_SERVER_ERROR, $response->getStatusCode(), 'request #' . $i);
            $resolved = $request->attributes->get('nowo_cookie_consent_config');
            self::assertInstanceOf(ResolvedCookieConsentConfig::class, $resolved, 'request #' . $i);
            self::assertSame($show ? $showId : $defaultId, $resolved->getConfig()->getId(), 'request #' . $i);
            self::assertSame(($show ? 'Show ' : 'Default ') . $locale, $resolved->getTranslation()?->getConsentModalTitle(), 'request #' . $i);

            if ($i === 0) {
                self::assertSame(2, SqlLogMiddleware::count(self::CONFIG_TABLES), 'the first request loads the snapshot: 2 DBAL queries');
                $probes = SqlLogMiddleware::count('sqlite_master');
            }
            if ($i === self::WARMUP) {
                gc_collect_cycles();
                $baseline = memory_get_usage();
            }
        }

        gc_collect_cycles();
        self::assertSame(2, SqlLogMiddleware::count(self::CONFIG_TABLES), 'then 0 SQL on the config tables: ' . implode(' | ', SqlLogMiddleware::matching(self::CONFIG_TABLES)));
        self::assertSame($probes, SqlLogMiddleware::count('sqlite_master'), 'schema_ready_cache_ttl: -1 probes once per process');
        self::assertLessThan(4 * 1024 * 1024, memory_get_usage() - $baseline, 'Memory must stay flat after warm-up.');

        // A save in the same kernel: exactly one reload, and the next request sees it.
        $repository = $this->service($kernel, CookieConsentConfigRepository::class);
        self::assertInstanceOf(CookieConsentConfigRepository::class, $repository);
        $private = $this->service($kernel, NowoCookieConsentExtension::PRIVATE_ENTITY_MANAGER_SERVICE);
        self::assertInstanceOf(PrivateEntityManager::class, $private);
        $managed = $repository->find($defaultId);
        self::assertInstanceOf(CookieConsentConfig::class, $managed);
        $managed->findTranslation('en')?->setConsentModalTitle('Default en, saved');
        $repository->saveSettings($managed, $private);

        SqlLogMiddleware::clear();
        for ($i = 0; $i < 10; ++$i) {
            $request = Request::create('/cookie-consent/config');
            $request->attributes->set('_locale', 'en');
            $this->handle($kernel, $request);
            $resolved = $request->attributes->get('nowo_cookie_consent_config');
            self::assertInstanceOf(ResolvedCookieConsentConfig::class, $resolved);
            self::assertSame('Default en, saved', $resolved->getTranslation()?->getConsentModalTitle());
        }
        self::assertSame(2, SqlLogMiddleware::count(self::CONFIG_TABLES), 'exactly one reload after the save');
    }

    /**
     * One request through `http_kernel` (no services resetter in between).
     */
    private function handleRequest(Request $request): Response
    {
        self::assertNotNull($this->kernel);
        $http = $this->kernel->getContainer()->get('http_kernel');
        self::assertInstanceOf(HttpKernel::class, $http);
        $response = $http->handle($request);
        $http->terminate($request, $response);

        return $response;
    }
}
