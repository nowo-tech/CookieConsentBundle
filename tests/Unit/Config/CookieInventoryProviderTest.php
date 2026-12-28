<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Config;

use Nowo\CookieConsentBundle\Config\CookieInventoryNormalizer;
use Nowo\CookieConsentBundle\Config\CookieInventoryProvider;
use Nowo\CookieConsentBundle\Config\ResolvedCookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieDefinition;
use Nowo\CookieConsentBundle\Entity\CookieDefinitionTranslation;
use Nowo\CookieConsentBundle\Repository\CookieDefinitionRepository;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

final class CookieInventoryProviderTest extends TestCase
{
    public function testNormalizerSortsAndMapsLegacyProviderFields(): void
    {
        $entries = CookieInventoryNormalizer::normalize([
            [
                'name'         => '_ga',
                'duration'     => '2 years',
                'category'     => 'analytics',
                'sortOrder'    => 20,
                'translations' => [
                    'en' => ['provider' => 'Google', 'purpose' => 'Analytics'],
                ],
            ],
            [
                'name'     => 'PHPSESSID',
                'duration' => 'Session',
                'provider' => 'This site',
                'purpose'  => 'Session id',
            ],
        ]);

        self::assertSame('PHPSESSID', $entries[0]['name']);
        self::assertSame('_ga', $entries[1]['name']);
        self::assertTrue($entries[0]['allowed_by_default']);
    }

    public function testNormalizerMapsAllowedByDefaultFromYaml(): void
    {
        $entries = CookieInventoryNormalizer::normalize([
            [
                'name'               => '_ga',
                'category'           => 'analytics',
                'allowed_by_default' => false,
            ],
        ]);

        self::assertFalse($entries[0]['allowed_by_default']);
    }

    public function testNormalizerDefaultsOptionalCookiesToNotAllowed(): void
    {
        // Owner decision JD-L6: an entry without the key is opt-in; required cookies stay allowed.
        $entries = CookieInventoryNormalizer::normalize([
            ['name' => '_ga', 'category' => 'analytics'],
            ['name' => '_fbp', 'category' => 'marketing', 'allowed_by_default' => 'maybe'],
            ['name' => 'PHPSESSID', 'category' => 'required'],
            ['name' => 'lang', 'category' => 'functionality', 'allowed_by_default' => true],
            ['name' => '_pref', 'category' => 'preferences', 'allowedByDefault' => '1'],
        ]);

        $allowed = array_column($entries, 'allowed_by_default', 'name');

        self::assertFalse($allowed['_ga']);
        self::assertFalse($allowed['_fbp']);
        self::assertTrue($allowed['PHPSESSID']);
        self::assertTrue($allowed['lang']);
        self::assertTrue($allowed['_pref']);
    }

    public function testNormalizerSkipsInvalidEntries(): void
    {
        $entries = CookieInventoryNormalizer::normalize([
            'invalid',
            ['name' => ''],
            [
                'name'             => '_bad',
                'type'             => 'unknown',
                'sortOrder'        => 'x',
                'translations'     => [123 => ['provider' => 'x']],
                'allowedByDefault' => 'false',
            ],
        ]);

        self::assertCount(1, $entries);
        self::assertSame('_bad', $entries[0]['name']);
        self::assertSame(CookieDefinition::TYPE_FIRST_PARTY, $entries[0]['type']);
        self::assertFalse($entries[0]['allowed_by_default']);
    }

    public function testReturnsEmptyWhenDisabled(): void
    {
        $provider = new CookieInventoryProvider(
            $this->createMock(CookieDefinitionRepository::class),
            false,
            [['name' => '_ga', 'duration' => '', 'category' => 'analytics', 'type' => 'first_party', 'sort_order' => 0, 'translations' => []]],
        );

        self::assertSame([], $provider->listForLocale(null, 'en'));
        self::assertFalse($provider->hasDefinitions());
    }

    public function testLoadsFromYamlWhenNoDatabaseDefinitions(): void
    {
        $repository = $this->createMock(CookieDefinitionRepository::class);
        $repository->method('findByConfigOrdered')->willReturn([]);

        $provider = new CookieInventoryProvider($repository, true, [
            [
                'name'         => '_ga',
                'duration'     => '2 years',
                'category'     => 'analytics',
                'type'         => CookieDefinition::TYPE_THIRD_PARTY,
                'sort_order'   => 0,
                'translations' => [
                    'en' => ['provider' => 'Google', 'purpose' => 'Analytics'],
                ],
            ],
        ]);

        $inventory = $provider->listForLocale(null, 'en');

        self::assertNotEmpty($inventory);
        self::assertSame('_ga', $inventory[0]['name']);
        self::assertSame('Google', $inventory[0]['provider']);
        self::assertSame('analytics', $inventory[0]['category']);
    }

    public function testViewsAndAHostWithoutDoctrine(): void
    {
        $yaml = [[
            'name'         => '_ga',
            'duration'     => '2 years',
            'category'     => 'analytics',
            'type'         => CookieDefinition::TYPE_THIRD_PARTY,
            'sort_order'   => 0,
            'translations' => ['en' => ['provider' => 'Google', 'purpose' => 'Analytics']],
        ]];
        // 1.28: no repository (host without Doctrine); a profile entity still falls back to YAML.
        $provider = new CookieInventoryProvider(null, true, $yaml);

        $views = $provider->viewsForLocale(new ResolvedCookieConsentConfig(new CookieConsentConfig(), null), 'en');

        self::assertCount(1, $views);
        self::assertSame(['_ga', 'Google', 'Analytics', '2 years', 'analytics'], [$views[0]->name, $views[0]->provider, $views[0]->purpose, $views[0]->duration, $views[0]->category]);
        self::assertSame(CookieDefinition::TYPE_THIRD_PARTY, $views[0]->type);
        self::assertFalse($views[0]->allowedByDefault);
        self::assertSame('_ga', $provider->viewsForLocale(null, 'en')[0]->name);
        self::assertTrue($provider->hasDefinitions(new CookieConsentConfig()), 'no database rows: the YAML inventory');
    }

    public function testPrefersDatabaseDefinitionsOverYaml(): void
    {
        $config     = new CookieConsentConfig();
        $definition = (new CookieDefinition())
            ->setName('_pk_id')
            ->setDuration('13 months')
            ->setCategory('analytics')
            ->setType(CookieDefinition::TYPE_FIRST_PARTY)
            ->addTranslation(
                (new CookieDefinitionTranslation())
                    ->setLocale('en')
                    ->setProvider('Matomo')
                    ->setPurpose('Visitor id'),
            );

        $repository = $this->createMock(CookieDefinitionRepository::class);
        $repository->method('findByConfigOrdered')->willReturn([$definition]);

        $provider = new CookieInventoryProvider($repository, true, [
            [
                'name'         => '_ga',
                'duration'     => '2 years',
                'category'     => 'analytics',
                'type'         => CookieDefinition::TYPE_THIRD_PARTY,
                'sort_order'   => 0,
                'translations' => [
                    'en' => ['provider' => 'Google', 'purpose' => 'Analytics'],
                ],
            ],
        ]);

        $inventory = $provider->listForLocale($config, 'en');

        self::assertCount(1, $inventory);
        self::assertSame('_pk_id', $inventory[0]['name']);
        self::assertSame('Matomo', $inventory[0]['provider']);
    }

    public function testBuildCookieTableBodyFiltersByCategory(): void
    {
        $repository = $this->createMock(CookieDefinitionRepository::class);
        $repository->method('findByConfigOrdered')->willReturn([]);

        $provider = new CookieInventoryProvider($repository, true, [
            [
                'name'         => '_ga',
                'duration'     => '2 years',
                'category'     => 'analytics',
                'type'         => CookieDefinition::TYPE_THIRD_PARTY,
                'sort_order'   => 0,
                'translations' => ['en' => ['provider' => 'Google', 'purpose' => 'Analytics']],
            ],
            [
                'name'         => '_fbp',
                'duration'     => '3 months',
                'category'     => 'marketing',
                'type'         => CookieDefinition::TYPE_THIRD_PARTY,
                'sort_order'   => 1,
                'translations' => ['en' => ['provider' => 'Meta', 'purpose' => 'Ads']],
            ],
        ]);

        $rows = $provider->buildCookieTableBody(null, 'en', 'analytics');

        self::assertCount(1, $rows);
        self::assertSame('_ga', $rows[0]['name']);
    }

    public function testFallsBackToEnglishTranslation(): void
    {
        $config     = new CookieConsentConfig();
        $definition = (new CookieDefinition())
            ->setName('_pk_id')
            ->setDuration('13 months')
            ->setCategory('analytics')
            ->setType(CookieDefinition::TYPE_FIRST_PARTY)
            ->addTranslation(
                (new CookieDefinitionTranslation())
                    ->setLocale('en')
                    ->setProvider('Matomo')
                    ->setPurpose('Visitor id'),
            );

        $repository = $this->createMock(CookieDefinitionRepository::class);
        $repository->method('findByConfigOrdered')->willReturn([$definition]);

        $provider  = new CookieInventoryProvider($repository, true, []);
        $inventory = $provider->listForLocale($config, 'fr');

        self::assertSame('Matomo', $inventory[0]['provider']);
    }

    public function testHasDefinitionsTrueWhenDatabaseHasRows(): void
    {
        $config = new CookieConsentConfig();

        $repository = $this->createMock(CookieDefinitionRepository::class);
        $repository->expects(self::once())->method('existsByConfig')->with($config)->willReturn(true);
        $repository->expects(self::never())->method('findByConfigOrdered');

        $provider = new CookieInventoryProvider($repository, true, []);

        self::assertTrue($provider->hasDefinitions($config));
        // Second call must hit the hasDatabaseDefinitionsCache return path.
        self::assertTrue($provider->hasDefinitions($config));
    }

    public function testHasDefinitionsUsesLoadedDefinitionsCacheWithoutExistsQuery(): void
    {
        $config     = new CookieConsentConfig();
        $definition = (new CookieDefinition())
            ->setName('_pk_id')
            ->setDuration('13 months')
            ->setCategory('analytics')
            ->setType(CookieDefinition::TYPE_FIRST_PARTY);

        $repository = $this->createMock(CookieDefinitionRepository::class);
        $repository->expects(self::once())->method('findByConfigOrdered')->willReturn([$definition]);
        $repository->expects(self::never())->method('existsByConfig');

        $provider = new CookieInventoryProvider($repository, true, []);

        // Warm definitionsByConfigKey via listForLocale, then exercise hasDatabaseDefinitions
        // when only that cache is consulted on a subsequent hasDefinitions call.
        self::assertNotEmpty($provider->listForLocale($config, 'en'));
        self::assertTrue($provider->hasDefinitions($config));
    }

    public function testListForLocaleCachesDatabaseDefinitions(): void
    {
        $config     = new CookieConsentConfig();
        $definition = (new CookieDefinition())
            ->setName('_pk_id')
            ->setDuration('13 months')
            ->setCategory('analytics')
            ->setType(CookieDefinition::TYPE_FIRST_PARTY)
            ->addTranslation(
                (new CookieDefinitionTranslation())
                    ->setLocale('en')
                    ->setProvider('Matomo')
                    ->setPurpose('Visitor id'),
            );

        $repository = $this->createMock(CookieDefinitionRepository::class);
        $repository->expects(self::once())->method('findByConfigOrdered')->willReturn([$definition]);

        $provider = new CookieInventoryProvider($repository, true, []);

        self::assertSame('_pk_id', $provider->listForLocale($config, 'en')[0]['name']);
        self::assertSame('_pk_id', $provider->listForLocale($config, 'en')[0]['name']);
        self::assertSame('Matomo', $provider->buildCookieTableBody($config, 'en', 'analytics')[0]['domain']);
    }

    public function testHasDefinitionsTrueWhenYamlInventoryPresent(): void
    {
        $provider = new CookieInventoryProvider(
            $this->createMock(CookieDefinitionRepository::class),
            true,
            [[
                'name'         => '_ga',
                'duration'     => '2 years',
                'category'     => 'analytics',
                'type'         => CookieDefinition::TYPE_THIRD_PARTY,
                'sort_order'   => 0,
                'translations' => [],
            ]],
        );

        self::assertTrue($provider->hasDefinitions());
    }

    public function testYamlFallsBackToEmptyProviderPurposeWhenNoTranslations(): void
    {
        $provider = new CookieInventoryProvider(
            $this->createMock(CookieDefinitionRepository::class),
            true,
            [[
                'name'         => '_ga',
                'duration'     => '2 years',
                'category'     => 'analytics',
                'type'         => CookieDefinition::TYPE_THIRD_PARTY,
                'sort_order'   => 0,
                'translations' => [],
            ]],
        );

        $inventory = $provider->listForLocale(null, 'fr');

        self::assertSame('', $inventory[0]['provider']);
        self::assertSame('', $inventory[0]['purpose']);
    }

    public function testClearRuntimeCacheAndReset(): void
    {
        $config = (new CookieConsentConfig())->setEnabled(true)->setDefault(true);

        $definition = (new CookieDefinition())
            ->setName('_pk_id')
            ->setDuration('1 year')
            ->setCategory('analytics')
            ->setType(CookieDefinition::TYPE_THIRD_PARTY)
            ->setSortOrder(0)
            ->setConfig($config);

        $repository = $this->createMock(CookieDefinitionRepository::class);
        $repository->expects(self::exactly(3))->method('findByConfigOrdered')->willReturn([$definition]);

        $provider = new CookieInventoryProvider($repository, true, []);

        self::assertSame('_pk_id', $provider->listForLocale($config, 'en')[0]['name']);

        $provider->clearRuntimeCache();
        self::assertSame('_pk_id', $provider->listForLocale($config, 'en')[0]['name']);

        $provider->reset();
        self::assertSame('_pk_id', $provider->listForLocale($config, 'en')[0]['name']);
    }

    /**
     * 2.4.0: a profile with an id (an unmanaged copy of the process cache included) has its definitions queried by id.
     */
    public function testAProfileWithAnIdIsQueriedById(): void
    {
        $config = new CookieConsentConfig();
        (new ReflectionProperty(CookieConsentConfig::class, 'id'))->setValue($config, 7);
        $definition = (new CookieDefinition())->setName('_ga')->setCategory('analytics');

        $repository = $this->createMock(CookieDefinitionRepository::class);
        $repository->expects(self::once())->method('existsByConfigId')->with(7)->willReturn(true);
        $repository->expects(self::once())->method('findByConfigIdOrdered')->with(7)->willReturn([$definition]);
        $repository->expects(self::never())->method('findByConfigOrdered');
        $repository->expects(self::never())->method('existsByConfig');

        $provider = new CookieInventoryProvider($repository, true, []);
        self::assertTrue($provider->hasDefinitions($config));
        self::assertSame('_ga', $provider->listForLocale($config, 'en')[0]['name']);
    }
}
