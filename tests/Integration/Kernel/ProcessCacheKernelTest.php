<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Integration\Kernel;

use Nowo\CookieConsentBundle\Cache\ProfilesInvalidator;
use Nowo\CookieConsentBundle\Command\CookieConsentCacheInvalidateCommand;
use Nowo\CookieConsentBundle\DependencyInjection\NowoCookieConsentExtension;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Provisioning\CookieConsentProvisionerInterface;
use Nowo\CookieConsentBundle\Provisioning\DefaultProfileSpec;
use Nowo\CookieConsentBundle\Repository\CookieConsentConfigRepository;
use Nowo\CookieConsentBundle\Tests\Support\Cache\ShiftableClock;
use Nowo\CookieConsentBundle\Tests\Support\Cache\SpyPool;
use Nowo\CookieConsentBundle\Tests\Support\Cache\SqlLogMiddleware;
use Nowo\TransactionDoctrine\PrivateManager\PrivateEntityManager;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Kernel;

use function getmypid;
use function sprintf;
use function sys_get_temp_dir;

/**
 * 2.4.0 (`process_cache.enabled`, `schema_ready_cache_ttl: -1`) in a real kernel (the worker loop is in
 * {@see WorkerKeptAliveDoctrineKernelTest}):
 * - every write path ends with DEL #1 and DEL #2 of the generation token (admin definition new / edit / delete, profile
 *   settings save with "only one default", provisioner), and nothing stays owed after the request;
 * - two kernels ("processes") sharing a file SQLite database and a filesystem pool: a save in A is read by B's next
 *   request; a raw SQL write is not seen by B until `max_age` or `nowo:cookie-consent:cache:invalidate`.
 */
final class ProcessCacheKernelTest extends TestCase
{
    use ProcessCacheKernelTrait;

    private const CONFIG_TABLES = 'dashboard_cookie_config';

    private ?string $databaseFile = null;

    protected function tearDown(): void
    {
        $this->shutdownProcessCacheKernels();
        if ($this->databaseFile !== null) {
            (new Filesystem())->remove($this->databaseFile);
            $this->databaseFile = null;
        }
    }

    public function testEveryWritePathDeletesTheTokenTwice(): void
    {
        $kernel     = $this->processCacheKernel(['pool' => SpyPool::class], ['web_ui' => ['enabled' => true], 'security' => ['allow_unauthenticated' => true]]);
        [$configId] = $this->seed($kernel);
        $pool       = $this->service($kernel, SpyPool::class);
        self::assertInstanceOf(SpyPool::class, $pool);
        $invalidator = $this->service($kernel, ProfilesInvalidator::class);
        self::assertInstanceOf(ProfilesInvalidator::class, $invalidator);
        $browser = new KernelBrowser($kernel);
        $browser->disableReboot();

        // A new cookie definition: persist + flush in the controller (DEL #1 by the listener, DEL #2 at kernel.terminate).
        $crawler = $browser->request('GET', sprintf('/cookie-consent-config/%d/cookies/new', $configId));
        $this->keepAlive($kernel);
        $deletes = $pool->deletes();
        $browser->submit($crawler->filter('form[name="cookie_definition"]')->form(), ['cookie_definition[name]' => '_gid']);
        self::assertSame(Response::HTTP_FOUND, $browser->getResponse()->getStatusCode(), (string) $browser->getResponse()->getContent());
        self::assertGreaterThanOrEqual(2, $pool->deletes() - $deletes, 'new definition: DEL #1 + DEL #2');
        self::assertFalse($invalidator->isPending());

        // Its edit: saveEdit() (DEL #1 by the listener, DEL #2 when the runner returns).
        $definitionId = (int) $this->hostManager($kernel)->getConnection()->fetchOne("SELECT id FROM dashboard_cookie_definition WHERE name = '_gid'");
        $this->keepAlive($kernel);
        $crawler = $browser->request('GET', sprintf('/cookie-consent-config/%d/cookies/%d/edit', $configId, $definitionId));
        $this->keepAlive($kernel);
        $deletes = $pool->deletes();
        $browser->submit($crawler->filter('form[name="cookie_definition"]')->form(), ['cookie_definition[name]' => '_gid2']);
        self::assertSame(Response::HTTP_FOUND, $browser->getResponse()->getStatusCode(), (string) $browser->getResponse()->getContent());
        self::assertGreaterThanOrEqual(2, $pool->deletes() - $deletes, 'definition edit: DEL #1 + DEL #2');
        self::assertFalse($invalidator->isPending());

        // Its delete: remove + flush in the controller.
        $this->keepAlive($kernel);
        $crawler = $browser->request('GET', sprintf('/cookie-consent-config/%d/cookies', $configId));
        $this->keepAlive($kernel);
        $deletes = $pool->deletes();
        $browser->submit($crawler->filter('dialog form')->first()->form());
        self::assertSame(Response::HTTP_FOUND, $browser->getResponse()->getStatusCode(), (string) $browser->getResponse()->getContent());
        self::assertGreaterThanOrEqual(2, $pool->deletes() - $deletes, 'definition delete: DEL #1 + DEL #2');
        self::assertSame(1, (int) $this->hostManager($kernel)->getConnection()->fetchOne('SELECT COUNT(*) FROM dashboard_cookie_definition'), 'one of the two definitions was deleted');

        // The profile settings (the default profile: saveSettings() runs the "only one default" DQL UPDATE).
        $this->keepAlive($kernel);
        $crawler = $browser->request('GET', sprintf('/cookie-consent-config/%d/settings/profile', $configId));
        $this->keepAlive($kernel);
        $nameField = (string) $crawler->filter('input[name$="[name]"]')->attr('name');
        $form      = $crawler->filter('input[name$="[name]"]')->closest('form')?->form();
        self::assertNotNull($form);
        $deletes = $pool->deletes();
        $browser->submit($form, [$nameField => 'Saved']);
        self::assertSame(Response::HTTP_FOUND, $browser->getResponse()->getStatusCode(), (string) $browser->getResponse()->getContent());
        self::assertGreaterThanOrEqual(2, $pool->deletes() - $deletes, 'settings save: DEL #1 + DEL #2');
        self::assertFalse($invalidator->isPending());

        // The provisioner (its own private manager; its DQL UPDATE bypasses the listeners).
        $provisioner = $this->service($kernel, CookieConsentProvisionerInterface::class);
        self::assertInstanceOf(CookieConsentProvisionerInterface::class, $provisioner);
        $deletes = $pool->deletes();
        $provisioner->ensureDefaultProfile(DefaultProfileSpec::create()->withName('Provisioned'));
        self::assertGreaterThanOrEqual(2, $pool->deletes() - $deletes, 'provisioner: DEL #1 + DEL #2');
        self::assertFalse($invalidator->isPending());
    }

    public function testTwoProcessesShareTheTokenAndRawWritesAreBoundedByMaxAgeOrTheCommand(): void
    {
        $this->databaseFile = sys_get_temp_dir() . '/nowo_cc_process_cache_' . getmypid() . '.sqlite';
        (new Filesystem())->remove($this->databaseFile);
        $doctrine = ['dbal' => ['url' => 'sqlite:///' . $this->databaseFile], 'orm' => []];

        $a           = $this->processCacheKernel([], [], $doctrine);
        [$defaultId] = $this->seed($a);
        $b           = $this->processCacheKernel([], [], $doctrine);
        $this->pool($a)->clear();

        self::assertSame('Default en', $this->title($b), 'B loads');
        SqlLogMiddleware::clear();
        self::assertSame('Default en', $this->title($b));
        self::assertSame(0, SqlLogMiddleware::count(self::CONFIG_TABLES), 'B serves its snapshot');

        // A save in A: B's next request reloads and sees it.
        $repository = $this->service($a, CookieConsentConfigRepository::class);
        self::assertInstanceOf(CookieConsentConfigRepository::class, $repository);
        $private = $this->service($a, NowoCookieConsentExtension::PRIVATE_ENTITY_MANAGER_SERVICE);
        self::assertInstanceOf(PrivateEntityManager::class, $private);
        $managed = $repository->find($defaultId);
        self::assertInstanceOf(CookieConsentConfig::class, $managed);
        $managed->findTranslation('en')?->setConsentModalTitle('Saved in A');
        $repository->saveSettings($managed, $private);
        self::assertSame('Saved in A', $this->title($b));

        // Raw SQL in A: B keeps its snapshot until max_age ...
        $this->hostManager($a)->getConnection()->executeStatement("UPDATE dashboard_cookie_config_translation SET consent_modal_title = 'Raw 1' WHERE locale = 'en'");
        self::assertSame('Saved in A', $this->title($b), 'a raw write is not seen while the token lives');
        // @phpstan-ignore frankenphp.worker.noMutableStaticProperty (test-only clock offset, reset in tearDown)
        ShiftableClock::$offset = 301;
        self::assertSame('Raw 1', $this->title($b), 'seen after max_age (300 s)');

        // ... or until the command runs (in any process).
        $this->hostManager($a)->getConnection()->executeStatement("UPDATE dashboard_cookie_config_translation SET consent_modal_title = 'Raw 2' WHERE locale = 'en'");
        self::assertSame('Raw 1', $this->title($b));
        $tester = new CommandTester((new Application($a))->find(CookieConsentCacheInvalidateCommand::NAME));
        self::assertSame(0, $tester->execute([]));
        self::assertStringContainsString('was invalidated', $tester->getDisplay());
        self::assertSame('Raw 2', $this->title($b), 'fresh on the next request after the command');
    }
}
