<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Integration\ProcessCache;

use Nowo\CookieConsentBundle\Config\CookieConsentConfigResolver;
use Nowo\CookieConsentBundle\Config\CookieConsentConfigSelector;
use Nowo\CookieConsentBundle\Config\CookieConsentRoutePatternMatcher;
use Nowo\CookieConsentBundle\Config\ResolvedCookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfigTranslation;
use Nowo\CookieConsentBundle\Entity\CookieDefinition;
use Nowo\CookieConsentBundle\Repository\CookieDefinitionRepository;
use Nowo\CookieConsentBundle\Tests\Support\Cache\ProcessCacheDatabase;
use Nowo\CookieConsentBundle\Tests\Support\Cache\SqlLogMiddleware;
use PHPUnit\Framework\TestCase;

use function array_map;

/**
 * 2.4.0: the repositories with the process cache — the snapshot path chooses exactly what the ORM path chooses (route,
 * priority, default, several defaults), serves unmanaged copies once per unit with no SQL, answers the locale copy from
 * memory, and the cookie definitions of a copy are queried by its id.
 */
final class ProfilesRepositoryProcessCacheTest extends TestCase
{
    private const TABLE = 'dashboard_cookie_config';

    private ProcessCacheDatabase $db;

    protected function setUp(): void
    {
        $this->db = ProcessCacheDatabase::create();
    }

    protected function tearDown(): void
    {
        $this->db->close();
    }

    public function testTheSnapshotPathChoosesWhatTheOrmPathChooses(): void
    {
        $db = $this->db;
        $db->profile('Default 1', true, 5);
        $db->profile('Default 2 (several defaults: the lowest id wins)', true, 50);
        $db->profile('Shop', false, 10, ['shop_*']);
        $db->profile('Cart', false, 20, ['shop_cart']);
        $db->profile('Cart tie (same priority, later id)', false, 20, ['shop_*']);
        $db->profile('Disabled', false, 99, ['shop_cart'], enabled: false);
        $db->profile('Low', false, -5, ['home']);
        $db->entityManager->clear();

        $orm      = $db->configRepository(false);
        $snapshot = $db->configRepository();
        self::assertTrue($snapshot->servesProcessSnapshot());
        self::assertFalse($orm->servesProcessSnapshot());

        $ids = static fn (array $configs): array => array_map(static fn (CookieConsentConfig $c): ?int => $c->getId(), $configs);
        self::assertSame($ids($orm->findAllEnabled()), $ids($snapshot->findAllEnabled()));
        self::assertSame($ids($orm->findAllEnabledNonDefault()), $ids($snapshot->findAllEnabledNonDefault()));
        self::assertSame($orm->findDefaultEnabled()?->getId(), $snapshot->findDefaultEnabled()?->getId());
        self::assertSame('Default 1', $snapshot->findDefaultEnabled()?->getName());

        $matcher = new CookieConsentRoutePatternMatcher();
        foreach ([null, '', 'shop_cart', 'shop_list', 'home', 'unknown'] as $route) {
            self::assertSame(
                (new CookieConsentConfigSelector($orm, $matcher))->select($route)?->getId(),
                (new CookieConsentConfigSelector($snapshot, $matcher))->select($route)?->getId(),
                'route ' . var_export($route, true),
            );
        }
    }

    public function testNoDefaultProfileAnswersNullOnBothPaths(): void
    {
        $this->db->profile('Only routed', false, 1, ['x']);

        self::assertNull($this->db->configRepository(false)->findDefaultEnabled());
        self::assertNull($this->db->configRepository()->findDefaultEnabled());
    }

    public function testOneUnitHydratesOnceWithNoSqlAndTheNextUnitGetsNewCopies(): void
    {
        $db = $this->db;
        $db->profile('Public', true, 0, [], ['en', 'es']);
        $repository = $db->configRepository();
        $resolver   = new CookieConsentConfigResolver(new CookieConsentConfigSelector($repository, new CookieConsentRoutePatternMatcher()), $db->translationRepository(), true);

        SqlLogMiddleware::clear();
        $en = $resolver->resolve('en', 'home');
        $es = $resolver->resolve('es', 'other');
        self::assertInstanceOf(ResolvedCookieConsentConfig::class, $en);
        self::assertInstanceOf(ResolvedCookieConsentConfig::class, $es);
        self::assertSame($en->getConfig(), $es->getConfig(), 'one hydration per unit');
        self::assertSame('Public en', $en->getTranslation()?->getConsentModalTitle());
        self::assertSame('Public es', $es->getTranslation()?->getConsentModalTitle());
        self::assertNull($resolver->resolve('fr')?->getTranslation(), 'a missing locale copy');
        self::assertSame(2, SqlLogMiddleware::count(self::TABLE), 'the first load only: 2 DBAL queries, no translation query');
        self::assertFalse($db->entityManager->contains($en->getConfig()));

        // Unit 2 (the boundary resets the per-unit memos): new copies, a mutation of unit 1 is invisible, no SQL.
        $en->getConfig()->setName('Mutated');
        $repository->reset();
        $resolver->reset();
        SqlLogMiddleware::clear();
        $next = $resolver->resolve('en', 'home');
        self::assertNotSame($en->getConfig(), $next?->getConfig());
        self::assertSame('Public', $next?->getConfig()->getName());
        self::assertSame(0, SqlLogMiddleware::count(self::TABLE), '0 SQL on the config tables');
    }

    public function testAManagedProfileStillUsesTheOrmForItsLocaleCopy(): void
    {
        $config = $this->db->profile('Managed', true, 0, [], ['en']);
        $this->db->entityManager->clear();
        $managed = $this->db->entityManager->find(CookieConsentConfig::class, $config->getId());
        self::assertInstanceOf(CookieConsentConfig::class, $managed);

        SqlLogMiddleware::clear();
        $translation = $this->db->translationRepository()->findOneForConfigAndLocale($managed, 'en');

        self::assertInstanceOf(CookieConsentConfigTranslation::class, $translation);
        self::assertTrue($this->db->entityManager->contains($translation));
        self::assertSame(1, SqlLogMiddleware::count('dashboard_cookie_config_translation'));
    }

    public function testSaveSettingsDeletesTheTokenAfterTheRunnerAndTheNextUnitReloads(): void
    {
        $db     = $this->db;
        $config = $db->profile('Before', true);
        $db->profile('Other default', true);
        $repository = $db->configRepository();
        self::assertSame('Before', $repository->findDefaultEnabled()?->getName());

        $managed = $repository->find($config->getId());
        self::assertInstanceOf(CookieConsentConfig::class, $managed);
        $managed->setName('After');
        $deletes = $db->pool->deletes();
        $repository->saveSettings($managed, $db->entityManager);

        self::assertSame($deletes + 1, $db->pool->deletes(), 'DEL after the outermost commit (covers clearOtherDefaults)');
        self::assertFalse($db->invalidator->isPending());
        self::assertSame(1, (int) $db->entityManager->getConnection()->fetchOne('SELECT COUNT(*) FROM dashboard_cookie_config WHERE is_default = ?', [true], ['boolean']));
        self::assertSame('After', $repository->findDefaultEnabled()?->getName());
        self::assertSame(['Other default'], array_map(static fn (CookieConsentConfig $c): ?string => $c->getName(), $repository->findAllEnabledNonDefault()), 'the other default was cleared (the DQL UPDATE)');
    }

    public function testCookieDefinitionsOfAnUnmanagedCopyAreQueriedByItsId(): void
    {
        $db     = $this->db;
        $config = $db->profile('Public', true);
        $db->entityManager->persist((new CookieDefinition())->setName('_gb')->setCategory('analytics')->setSortOrder(2)->setConfig($config));
        $db->entityManager->persist((new CookieDefinition())->setName('_ga')->setCategory('analytics')->setSortOrder(1)->setConfig($config));
        $db->entityManager->flush();
        $db->entityManager->clear();

        $copy = $db->configRepository()->findDefaultEnabled();
        self::assertInstanceOf(CookieConsentConfig::class, $copy);
        $definitions = new CookieDefinitionRepository($db->registry);

        self::assertSame(['_ga', '_gb'], array_map(static fn (CookieDefinition $d): string => $d->getName(), $definitions->findByConfigIdOrdered((int) $copy->getId())));
        self::assertTrue($definitions->existsByConfigId((int) $copy->getId()));
        self::assertFalse($definitions->existsByConfigId(999));
        self::assertSame([], $definitions->findByConfigIdOrdered(999));
    }

    public function testWithoutTheProcessCacheTheRepositoryKeepsTheOrmPath(): void
    {
        $this->db->profile('Public', true);
        $this->db->entityManager->clear();

        $config = $this->db->configRepository(false)->findDefaultEnabled();

        self::assertInstanceOf(CookieConsentConfig::class, $config);
        self::assertTrue($this->db->entityManager->contains($config));
        self::assertSame(0, $this->db->pool->gets());
        self::assertFalse($this->db->configRepository(false)->servesProcessSnapshot());
    }
}
