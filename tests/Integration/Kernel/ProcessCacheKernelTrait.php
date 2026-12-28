<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Integration\Kernel;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Nowo\CookieConsentBundle\Cache\ProfilesInvalidator;
use Nowo\CookieConsentBundle\Clock\SystemClock;
use Nowo\CookieConsentBundle\Config\ResolvedCookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfigTranslation;
use Nowo\CookieConsentBundle\Entity\CookieDefinition;
use Nowo\CookieConsentBundle\Provisioning\CookieConsentProvisionerInterface;
use Nowo\CookieConsentBundle\Tests\Support\Cache\ShiftableClock;
use Nowo\CookieConsentBundle\Tests\Support\Cache\SpyPool;
use Nowo\CookieConsentBundle\Tests\Support\Cache\SqlLogMiddleware;
use Psr\Cache\CacheItemPoolInterface;
use ReflectionProperty;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\HttpKernel;
use Symfony\Component\HttpKernel\Kernel;

/**
 * 2.4.0: kernels with `process_cache.enabled` (filesystem pool `cache.cookie_consent`, `schema_ready_cache_ttl: -1`, the
 * SQL log middleware, a spy pool and a shiftable clock registered), seeded with a default profile and a profile for the
 * "show" route in English and Spanish (tests only).
 */
trait ProcessCacheKernelTrait
{
    /** @var list<CookieConsentTestKernel> */
    private array $processCacheKernels = [];

    private function shutdownProcessCacheKernels(): void
    {
        foreach ($this->processCacheKernels as $kernel) {
            $kernel->shutdown();
        }
        $this->processCacheKernels = [];
        // @phpstan-ignore frankenphp.worker.noMutableStaticProperty (test-only clock offset, reset in tearDown)
        ShiftableClock::$offset = 0;
    }

    /**
     * @param array<string, mixed> $processCache
     * @param array<string, mixed> $bundleConfig
     * @param array<string, mixed>|null $doctrine
     */
    private function processCacheKernel(array $processCache = [], array $bundleConfig = [], ?array $doctrine = null): CookieConsentTestKernel
    {
        $kernel = new CookieConsentTestKernel(false, $bundleConfig + [
            'use_database_config'    => true,
            'schema_ready_cache_ttl' => -1,
            'process_cache'          => $processCache + ['enabled' => true, 'pool' => 'cache.cookie_consent', 'max_age' => 300],
            'web_ui'                 => ['enabled' => false],
        ], frameworkConfig: [
            'cache' => ['pools' => ['cache.cookie_consent' => ['adapter' => 'cache.adapter.filesystem', 'default_lifetime' => 86400]]],
        ], doctrineConfig: $doctrine, publicIds: [ProfilesInvalidator::class, CookieConsentProvisionerInterface::class, 'cache.cookie_consent'], hostServiceClasses: [
            SqlLogMiddleware::class => SqlLogMiddleware::class,
            SpyPool::class          => SpyPool::class,
            SystemClock::class      => ShiftableClock::class,
        ]);
        $kernel->boot();
        $this->processCacheKernels[] = $kernel;

        return $kernel;
    }

    /**
     * The schema, a default profile and a profile for the "show" route, both in English and Spanish.
     *
     * @return array{0: int, 1: int}
     */
    private function seed(CookieConsentTestKernel $kernel): array
    {
        $em = $this->hostManager($kernel);
        (new SchemaTool($em))->createSchema($em->getMetadataFactory()->getAllMetadata());

        $ids = [];
        foreach ([['Default', true, 0, []], ['Show', false, 10, ['nowo_cookie_consent.show']]] as [$name, $default, $priority, $patterns]) {
            $config = (new CookieConsentConfig())->setName($name)->setEnabled(true)->setDefault($default)->setPriority($priority)->setRoutePatterns($patterns);
            foreach (['en', 'es'] as $locale) {
                $config->addTranslation((new CookieConsentConfigTranslation())->setLocale($locale)->setConsentModalTitle($name . ' ' . $locale));
            }
            $em->persist($config);
            $ids[] = $config;
        }
        $em->persist((new CookieDefinition())->setName('_ga')->setCategory('analytics')->setConfig($ids[0]));
        $em->flush();
        $em->clear();
        // The end of the seeding unit of work: the DEL #2 owed by its flush (a console command would run it at
        // console.terminate).
        $invalidator = $this->service($kernel, ProfilesInvalidator::class);
        self::assertInstanceOf(ProfilesInvalidator::class, $invalidator);
        $invalidator->flushPending();

        return [(int) $ids[0]->getId(), (int) $ids[1]->getId()];
    }

    /**
     * The English modal title the kernel resolves for one main request.
     */
    private function title(CookieConsentTestKernel $kernel): ?string
    {
        $request = Request::create('/cookie-consent/config');
        $request->attributes->set('_locale', 'en');
        $this->handle($kernel, $request);
        $resolved = $request->attributes->get('nowo_cookie_consent_config');
        self::assertInstanceOf(ResolvedCookieConsentConfig::class, $resolved);

        return $resolved->getTranslation()?->getConsentModalTitle();
    }

    /**
     * One request through `http_kernel` (no services resetter in between).
     */
    private function handle(CookieConsentTestKernel $kernel, Request $request): Response
    {
        $http = $kernel->getContainer()->get('http_kernel');
        self::assertInstanceOf(HttpKernel::class, $http);
        $response = $http->handle($request);
        $http->terminate($request, $response);

        return $response;
    }

    /**
     * FrankenPHP worker mode with the kernel reset off: KernelBrowser's next request does not run `services_resetter`.
     */
    private function keepAlive(CookieConsentTestKernel $kernel): void
    {
        (new ReflectionProperty(Kernel::class, 'resetServices'))->setValue($kernel, false);
    }

    private function pool(CookieConsentTestKernel $kernel): CacheItemPoolInterface
    {
        $pool = $this->service($kernel, 'cache.cookie_consent');
        self::assertInstanceOf(CacheItemPoolInterface::class, $pool);

        return $pool;
    }

    private function service(CookieConsentTestKernel $kernel, string $id): object
    {
        $container = $kernel->getContainer()->get('test.service_container');
        self::assertInstanceOf(ContainerInterface::class, $container);

        return $container->get($id);
    }

    private function hostManager(CookieConsentTestKernel $kernel): EntityManagerInterface
    {
        $em = $this->service($kernel, 'doctrine.orm.entity_manager');
        self::assertInstanceOf(EntityManagerInterface::class, $em);

        return $em;
    }
}
