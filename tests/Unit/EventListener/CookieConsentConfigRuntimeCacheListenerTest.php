<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\EventListener;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\PostPersistEventArgs;
use Doctrine\ORM\Event\PostRemoveEventArgs;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Nowo\CookieConsentBundle\Cache\ProfilesGeneration;
use Nowo\CookieConsentBundle\Cache\ProfilesInvalidator;
use Nowo\CookieConsentBundle\Cache\ProfilesProcessCache;
use Nowo\CookieConsentBundle\Config\CookieConsentConfigResolver;
use Nowo\CookieConsentBundle\Config\CookieConsentConfigSelector;
use Nowo\CookieConsentBundle\Config\CookieConsentRoutePatternMatcher;
use Nowo\CookieConsentBundle\Config\CookieInventoryProvider;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfigTranslation;
use Nowo\CookieConsentBundle\Entity\CookieDefinition;
use Nowo\CookieConsentBundle\Entity\CookieDefinitionTranslation;
use Nowo\CookieConsentBundle\EventListener\CookieConsentConfigRuntimeCacheListener;
use Nowo\CookieConsentBundle\Repository\CookieConsentConfigRepository;
use Nowo\CookieConsentBundle\Repository\CookieConsentConfigTranslationRepository;
use Nowo\CookieConsentBundle\Repository\CookieDefinitionRepository;
use Nowo\CookieConsentBundle\Tests\Support\Cache\SpyPool;
use Nowo\CookieConsentBundle\Tests\Support\PersonalData\ConsentLogDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;

final class CookieConsentConfigRuntimeCacheListenerTest extends TestCase
{
    public function testInvalidateWhenConfigChangedClearsRuntimeCaches(): void
    {
        $config = (new CookieConsentConfig())->setEnabled(true)->setDefault(true);

        $configRepository = $this->createMock(CookieConsentConfigRepository::class);
        $configRepository->expects(self::once())->method('clearRuntimeCache');
        $configRepository->expects(self::exactly(2))->method('findDefaultEnabled')->willReturn($config);
        $configRepository->method('findAllEnabledNonDefault')->willReturn([]);

        $translationRepository = $this->createMock(CookieConsentConfigTranslationRepository::class);
        $translationRepository->method('findOneForConfigAndLocale')->willReturn(null);

        $resolver = new CookieConsentConfigResolver(
            new CookieConsentConfigSelector($configRepository, new CookieConsentRoutePatternMatcher()),
            $translationRepository,
            true,
        );

        $listener = new CookieConsentConfigRuntimeCacheListener($configRepository, $resolver);

        $resolver->resolve('en', 'home');
        $listener->invalidateWhenConfigChanged($config);
        $resolver->resolve('en', 'home');
    }

    /**
     * 2.4.0: a consent entity change is DEL #1 of the profiles' process cache (DEL #2 is owed to the end of the unit).
     */
    public function testAConsentEntityChangeInvalidatesTheProcessCache(): void
    {
        $pool        = new SpyPool();
        $registry    = ConsentLogDatabase::create();
        $generation  = new ProfilesGeneration($pool, $registry);
        $invalidator = new ProfilesInvalidator($generation, new ProfilesProcessCache($generation));
        $resolver    = new CookieConsentConfigResolver(null, null, true);
        $listener    = new CookieConsentConfigRuntimeCacheListener($this->createStub(CookieConsentConfigRepository::class), $resolver, null, $invalidator);

        $listener->invalidateWhenConfigChanged(new stdClass());
        self::assertSame(0, $pool->deletes());

        $listener->invalidateWhenConfigChanged(new CookieConsentConfig());
        self::assertSame(1, $pool->deletes());
        self::assertTrue($invalidator->isPending());
        $registry->close();
    }

    public function testInvalidateWhenConfigChangedIgnoresOtherEntities(): void
    {
        $config = (new CookieConsentConfig())->setEnabled(true)->setDefault(true);

        $configRepository = $this->createMock(CookieConsentConfigRepository::class);
        $configRepository->expects(self::never())->method('clearRuntimeCache');
        $configRepository->expects(self::once())->method('findDefaultEnabled')->willReturn($config);
        $configRepository->method('findAllEnabledNonDefault')->willReturn([]);

        $translationRepository = $this->createMock(CookieConsentConfigTranslationRepository::class);
        $translationRepository->method('findOneForConfigAndLocale')->willReturn(null);

        $resolver = new CookieConsentConfigResolver(
            new CookieConsentConfigSelector($configRepository, new CookieConsentRoutePatternMatcher()),
            $translationRepository,
            true,
        );

        $listener = new CookieConsentConfigRuntimeCacheListener($configRepository, $resolver);

        $resolver->resolve('en', 'home');
        $listener->invalidateWhenConfigChanged(new stdClass());
        $resolver->resolve('en', 'home');
    }

    public function testDoctrineLifecycleCallbacksDelegateToInvalidation(): void
    {
        $configRepository = $this->createMock(CookieConsentConfigRepository::class);
        $configRepository->expects(self::exactly(3))->method('clearRuntimeCache');

        $resolver = new CookieConsentConfigResolver(
            new CookieConsentConfigSelector(
                $this->createMock(CookieConsentConfigRepository::class),
                new CookieConsentRoutePatternMatcher(),
            ),
            $this->createMock(CookieConsentConfigTranslationRepository::class),
            true,
        );

        $listener      = new CookieConsentConfigRuntimeCacheListener($configRepository, $resolver);
        $config        = new CookieConsentConfig();
        $objectManager = $this->createMock(EntityManagerInterface::class);

        $listener->postPersist(new PostPersistEventArgs($config, $objectManager));
        $listener->postUpdate(new PostUpdateEventArgs($config, $objectManager));
        $listener->postRemove(new PostRemoveEventArgs($config, $objectManager));
    }

    /**
     * @return iterable<string, array{object}>
     */
    public static function provideInventoryAndCopyEntities(): iterable
    {
        yield 'config translation' => [new CookieConsentConfigTranslation()];
        yield 'cookie definition' => [new CookieDefinition()];
        yield 'cookie definition translation' => [new CookieDefinitionTranslation()];
    }

    #[DataProvider('provideInventoryAndCopyEntities')]
    public function testInvalidatesAllRuntimeCachesWhenCopyOrInventoryChanges(object $entity): void
    {
        $configRepository = $this->createMock(CookieConsentConfigRepository::class);
        $configRepository->expects(self::once())->method('clearRuntimeCache');

        $definitionRepository = $this->createMock(CookieDefinitionRepository::class);
        $definitionRepository->expects(self::exactly(2))->method('findByConfigOrdered')->willReturn([]);

        $inventoryProvider = new CookieInventoryProvider($definitionRepository, true, []);
        $config            = new CookieConsentConfig();

        $resolver = new CookieConsentConfigResolver(
            new CookieConsentConfigSelector(
                $this->createMock(CookieConsentConfigRepository::class),
                new CookieConsentRoutePatternMatcher(),
            ),
            $this->createMock(CookieConsentConfigTranslationRepository::class),
            true,
        );

        $listener = new CookieConsentConfigRuntimeCacheListener($configRepository, $resolver, $inventoryProvider);

        $inventoryProvider->listForLocale($config, 'en');
        $listener->invalidateWhenConfigChanged($entity);
        $inventoryProvider->listForLocale($config, 'en');
    }
}
