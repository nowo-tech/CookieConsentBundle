<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\DependencyInjection;

use Doctrine\Bundle\DoctrineBundle\DoctrineBundle;
use Nowo\CookieConsentBundle\Cache\CookieConsentCacheInvalidatorInterface;
use Nowo\CookieConsentBundle\Cache\ProfileHydrator;
use Nowo\CookieConsentBundle\Cache\ProfilesGeneration;
use Nowo\CookieConsentBundle\Cache\ProfilesInvalidator;
use Nowo\CookieConsentBundle\Cache\ProfilesProcessCache;
use Nowo\CookieConsentBundle\Command\CookieConsentCacheInvalidateCommand;
use Nowo\CookieConsentBundle\DependencyInjection\Compiler\CookieConsentProcessCachePass;
use Nowo\CookieConsentBundle\DependencyInjection\Configuration;
use Nowo\CookieConsentBundle\DependencyInjection\NowoCookieConsentExtension;
use Nowo\CookieConsentBundle\EventListener\SiteBackupRestoreCacheListener;
use Nowo\CookieConsentBundle\EventSubscriber\CookieConsentSchemaReadySubscriber;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\ApcuAdapter;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Exception\InvalidArgumentException;

use function class_exists;
use function dirname;
use function implode;

/**
 * 2.4.0: `process_cache` (opt-in) and `schema_ready_cache_ttl: -1` — defaults, wiring and build-time checks.
 */
final class ProcessCacheConfigTest extends TestCase
{
    public function testDefaultsAreOff(): void
    {
        $config = (new Processor())->processConfiguration(new Configuration(), [[]]);

        self::assertSame(['enabled' => false, 'pool' => 'cache.app', 'token_ttl' => 86400, 'max_age' => 300, 'max_bytes' => 524288], $config['process_cache']);
        self::assertSame(60, $config['schema_ready_cache_ttl']);
    }

    public function testSchemaReadyCacheTtlAcceptsMinusOneOnly(): void
    {
        $config = (new Processor())->processConfiguration(new Configuration(), [['schema_ready_cache_ttl' => -1]]);
        self::assertSame(CookieConsentSchemaReadySubscriber::PROCESS_LIFETIME, $config['schema_ready_cache_ttl']);

        $this->expectException(InvalidConfigurationException::class);
        (new Processor())->processConfiguration(new Configuration(), [['schema_ready_cache_ttl' => -2]]);
    }

    public function testDisabledRegistersOnlyANoOpInvalidatorAndTheCommand(): void
    {
        $container = $this->load([]);

        self::assertFalse($container->getParameter('nowo_cookie_consent.process_cache.enabled'));
        self::assertFalse($container->hasParameter(NowoCookieConsentExtension::PROCESS_CACHE_POOL_PARAMETER));
        foreach ([ProfilesGeneration::class, ProfilesProcessCache::class, ProfileHydrator::class, SiteBackupRestoreCacheListener::class] as $id) {
            self::assertFalse(self::registered($container, $id), $id);
        }
        $invalidator = $container->getDefinition(ProfilesInvalidator::class);
        self::assertSame([], $invalidator->getArguments());
        self::assertFalse($invalidator->hasTag('kernel.event_subscriber'));
        self::assertSame(ProfilesInvalidator::class, (string) $container->getAlias(CookieConsentCacheInvalidatorInterface::class));
        self::assertTrue($container->getAlias(CookieConsentCacheInvalidatorInterface::class)->isPublic());
        self::assertFalse($container->getDefinition(CookieConsentCacheInvalidateCommand::class)->getArgument(1));
    }

    public function testEnabledWiresTheHolderTheGenerationAndTheInvalidator(): void
    {
        $container = $this->load(['enabled' => true, 'pool' => 'cache.cookie_consent', 'token_ttl' => 60, 'max_age' => 900, 'max_bytes' => 1024]);

        self::assertSame('cache.cookie_consent', $container->getParameter(NowoCookieConsentExtension::PROCESS_CACHE_POOL_PARAMETER));
        self::assertSame('cache.cookie_consent', (string) $container->getAlias(NowoCookieConsentExtension::PROCESS_CACHE_POOL_SERVICE));
        $generation = $container->getDefinition(ProfilesGeneration::class);
        self::assertSame(NowoCookieConsentExtension::PROCESS_CACHE_POOL_SERVICE, (string) $generation->getArgument('$pool'));
        self::assertSame(NowoCookieConsentExtension::PRIVATE_REGISTRY_SERVICE, (string) $generation->getArgument('$registry'), 'the private manager\'s registry');
        self::assertSame(60, $generation->getArgument('$tokenTtl'));
        $holder = $container->getDefinition(ProfilesProcessCache::class);
        self::assertSame([900, 1024], [$holder->getArgument(1), $holder->getArgument(2)]);
        self::assertFalse($holder->hasTag('kernel.reset'), 'REQ-RUNTIME-002 exception: the holder survives kernel.reset');
        $invalidator = $container->getDefinition(ProfilesInvalidator::class);
        self::assertTrue($invalidator->hasTag('kernel.event_subscriber'));
        self::assertTrue($invalidator->hasTag('kernel.reset'));
        self::assertTrue($container->getDefinition(CookieConsentCacheInvalidateCommand::class)->getArgument(1));
        self::assertTrue($container->hasDefinition(ProfileHydrator::class));
    }

    public function testADedicatedEntityManagerKeysTheTokenOnThatManager(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.bundles', ['DoctrineBundle' => DoctrineBundle::class]);
        (new NowoCookieConsentExtension())->load([['process_cache' => ['enabled' => true], 'doctrine' => ['entity_manager' => 'cookie_consent']]], $container);
        NowoCookieConsentExtension::useDedicatedEntityManager($container, 'cookie_consent');

        self::assertSame(NowoCookieConsentExtension::MANAGER_REGISTRY_SERVICE, (string) $container->getDefinition(ProfilesGeneration::class)->getArgument('$registry'));
    }

    public function testWithoutDoctrineNothingIsRegistered(): void
    {
        $container = new ContainerBuilder();
        (new NowoCookieConsentExtension())->load([['process_cache' => ['enabled' => true]]], $container);

        self::assertFalse(self::registered($container, ProfilesInvalidator::class));
        self::assertFalse(self::registered($container, CookieConsentCacheInvalidateCommand::class));
    }

    public function testTheSiteBackupListenerIsRegisteredWhenSiteBackupIsInstalled(): void
    {
        if (!class_exists(SiteBackupRestoreCacheListener::RESTORE_COMPLETED_EVENT)) {
            require_once dirname(__DIR__, 2) . '/Fixtures/SiteBackup/RestoreCompletedEvent.php';
        }
        $onlyCompleted = $this->load(['enabled' => true])->getDefinition(SiteBackupRestoreCacheListener::class);
        if (!class_exists(SiteBackupRestoreCacheListener::RESTORE_FAILED_EVENT)) {
            self::assertSame([['event' => SiteBackupRestoreCacheListener::RESTORE_COMPLETED_EVENT, 'method' => 'onRestoreCompleted']], $onlyCompleted->getTag('kernel.event_listener'), 'one listener per existing event class');
            require_once dirname(__DIR__, 2) . '/Fixtures/SiteBackup/RestoreFailedEvent.php';
        }

        $listener = $this->load(['enabled' => true])->getDefinition(SiteBackupRestoreCacheListener::class);

        self::assertSame([
            ['event' => SiteBackupRestoreCacheListener::RESTORE_COMPLETED_EVENT, 'method' => 'onRestoreCompleted'],
            ['event' => SiteBackupRestoreCacheListener::RESTORE_FAILED_EVENT, 'method' => 'onRestoreFailed'],
        ], $listener->getTag('kernel.event_listener'));
        self::assertSame(ProfilesInvalidator::class, (string) $listener->getArgument(0));
        self::assertFalse(self::registered($this->load([]), SiteBackupRestoreCacheListener::class), 'never without the process cache');
    }

    public function testThePassIgnoresADisabledProcessCache(): void
    {
        $container = new ContainerBuilder();
        (new CookieConsentProcessCachePass())->process($container);

        self::assertSame([], $container->getCompiler()->getLog());
    }

    public function testThePassRefusesAMissingPool(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter(NowoCookieConsentExtension::PROCESS_CACHE_POOL_PARAMETER, 'cache.missing');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('"cache.missing", which is not a service');

        (new CookieConsentProcessCachePass())->process($container);
    }

    public function testThePassRefusesANonStringPool(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter(NowoCookieConsentExtension::PROCESS_CACHE_POOL_PARAMETER, 42);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('"int", which is not a service');

        (new CookieConsentProcessCachePass())->process($container);
    }

    public function testThePassWarnsAboutAPoolThatIsNotShared(): void
    {
        foreach ([
            'APCu pool'            => [new ChildDefinition('cache.adapter.apcu'), true],
            'array pool'           => [new ChildDefinition('cache.adapter.array'), true],
            'pool of an APCu pool' => [new ChildDefinition('app.apcu_pool'), true],
            'ApcuAdapter class'    => [new Definition(ApcuAdapter::class), true],
            'ArrayAdapter class'   => [new Definition(ArrayAdapter::class), true],
            'filesystem pool'      => [new ChildDefinition('cache.adapter.filesystem'), false],
            'unknown parent'       => [new ChildDefinition('cache.adapter.unknown'), false],
            'filesystem class'     => [new Definition(FilesystemAdapter::class), false],
        ] as $case => [$definition, $warns]) {
            $container = new ContainerBuilder();
            $container->register('cache.adapter.filesystem', FilesystemAdapter::class)->setAbstract(true);
            $container->setDefinition('app.apcu_pool', new ChildDefinition('cache.adapter.apcu'));
            $container->setDefinition('cache.cookie_consent', $definition);
            $container->setParameter(NowoCookieConsentExtension::PROCESS_CACHE_POOL_PARAMETER, 'cache.cookie_consent');

            (new CookieConsentProcessCachePass())->process($container);

            self::assertSame($warns, str_contains(implode("\n", $container->getCompiler()->getLog()), 'not shared across servers'), $case);
        }
    }

    public function testThePassStopsOnACycleOfParents(): void
    {
        $container = new ContainerBuilder();
        $container->setDefinition('pool.a', new ChildDefinition('pool.b'));
        $container->setDefinition('pool.b', new ChildDefinition('pool.a'));
        $container->setParameter(NowoCookieConsentExtension::PROCESS_CACHE_POOL_PARAMETER, 'pool.a');

        (new CookieConsentProcessCachePass())->process($container);

        self::assertSame([], $container->getCompiler()->getLog());
    }

    /**
     * A definition that is not one of services.yaml's excluded placeholders.
     */
    private static function registered(ContainerBuilder $container, string $id): bool
    {
        return $container->hasDefinition($id) && !$container->getDefinition($id)->hasTag('container.excluded');
    }

    /**
     * @param array<string, mixed> $processCache
     */
    private function load(array $processCache): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.bundles', ['DoctrineBundle' => DoctrineBundle::class]);
        (new NowoCookieConsentExtension())->load([['process_cache' => $processCache]], $container);

        return $container;
    }
}
