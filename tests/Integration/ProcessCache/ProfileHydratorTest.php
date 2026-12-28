<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Integration\ProcessCache;

use DateTimeImmutable;
use DateTimeZone;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Mapping\FieldMapping;
use Nowo\CookieConsentBundle\Cache\ProfileHydrator;
use Nowo\CookieConsentBundle\Cache\ProfilesSnapshot;
use Nowo\CookieConsentBundle\Doctrine\UtcDateTimeImmutableType;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfigTranslation;
use Nowo\CookieConsentBundle\Tests\Support\Cache\ProcessCacheDatabase;
use PHPUnit\Framework\TestCase;

use function count;
use function is_bool;
use function is_int;
use function min;
use function sprintf;
use function str_repeat;
use function substr;

/**
 * 2.4.0: the hydrator gives fresh, unmanaged copies, and EVERY mapped column survives the snapshot round trip. The test
 * iterates `ClassMetadata::fieldMappings` and writes a non-default value into each field, so a column added later to
 * either entity cannot be silently left out of the snapshot or the hydration (an unknown column type fails the test).
 */
final class ProfileHydratorTest extends TestCase
{
    private ProcessCacheDatabase $db;

    protected function setUp(): void
    {
        $this->db = ProcessCacheDatabase::create();
    }

    protected function tearDown(): void
    {
        $this->db->close();
    }

    public function testEveryMappedColumnOfTheProfileAndItsTranslationsRoundTrips(): void
    {
        $em              = $this->db->entityManager;
        $configMeta      = $em->getClassMetadata(CookieConsentConfig::class);
        $translationMeta = $em->getClassMetadata(CookieConsentConfigTranslation::class);

        $config = new CookieConsentConfig();
        $this->fillEveryField($configMeta, $config, 1);
        $configMeta->setFieldValue($config, 'enabled', true);
        $em->persist($config);
        foreach (['en', 'es'] as $n => $locale) {
            $translation = new CookieConsentConfigTranslation();
            $this->fillEveryField($translationMeta, $translation, 100 + $n);
            $translation->setLocale($locale);
            $config->addTranslation($translation);
            $em->persist($translation);
        }
        $em->flush();
        $em->clear();

        $managed = $em->find(CookieConsentConfig::class, $config->getId());
        self::assertInstanceOf(CookieConsentConfig::class, $managed);

        $snapshot = $this->db->processCache->snapshotForUnit($em);
        $copies   = (new ProfileHydrator())->hydrate($snapshot, $em);
        self::assertCount(1, $copies);
        $copy = $copies[0];

        self::assertNotSame($managed, $copy);
        self::assertFalse($em->contains($copy), 'a copy is never managed');
        self::assertGreaterThan(30, count($configMeta->fieldMappings));
        foreach ($configMeta->fieldMappings as $field => $mapping) {
            self::assertEquals($configMeta->getFieldValue($managed, $field), $configMeta->getFieldValue($copy, $field), sprintf('profile column "%s" (%s)', $mapping->columnName, $field));
        }

        self::assertInstanceOf(ArrayCollection::class, $copy->getTranslations());
        self::assertInstanceOf(ArrayCollection::class, $copy->getCookieDefinitions());
        self::assertCount(0, $copy->getCookieDefinitions(), 'cookie definitions are never in the snapshot');
        self::assertCount(2, $copy->getTranslations());
        foreach ($copy->getTranslations() as $translationCopy) {
            self::assertSame($copy, $translationCopy->getConfig(), 'the back-reference is the copy');
            self::assertFalse($em->contains($translationCopy));
            $original = $managed->findTranslation($translationCopy->getLocale());
            self::assertInstanceOf(CookieConsentConfigTranslation::class, $original);
            foreach ($translationMeta->fieldMappings as $field => $mapping) {
                self::assertEquals($translationMeta->getFieldValue($original, $field), $translationMeta->getFieldValue($translationCopy, $field), sprintf('translation column "%s" (%s)', $mapping->columnName, $field));
            }
        }
    }

    public function testEveryUnitGetsItsOwnCopiesAndAMutationNeverLeaks(): void
    {
        $this->db->profile('Public', true, 0, [], ['en']);
        $em       = $this->db->entityManager;
        $snapshot = $this->db->processCache->snapshotForUnit($em);
        $hydrator = new ProfileHydrator();

        $first = $hydrator->hydrate($snapshot, $em)[0];
        $first->setName('Mutated in unit 1')->setRoutePatterns(['changed']);
        $firstCopy = $first->getTranslations()->first();
        self::assertInstanceOf(CookieConsentConfigTranslation::class, $firstCopy);
        $firstCopy->setConsentModalTitle('Mutated title');
        $em->flush();

        $second = $hydrator->hydrate($this->db->processCache->snapshotForUnit($em), $em)[0];
        self::assertNotSame($first, $second);
        self::assertSame('Public', $second->getName());
        self::assertSame([], $second->getRoutePatterns());
        $secondCopy = $second->getTranslations()->first();
        self::assertInstanceOf(CookieConsentConfigTranslation::class, $secondCopy);
        self::assertSame('Public en', $secondCopy->getConsentModalTitle());
        self::assertSame('Public', $em->getConnection()->fetchOne('SELECT name FROM dashboard_cookie_config'), 'nothing was written');
    }

    public function testAnEmptySnapshotHydratesNothing(): void
    {
        self::assertSame([], (new ProfileHydrator())->hydrate(new ProfilesSnapshot([], [], 't', 0.0, 0), $this->db->entityManager));
    }

    /**
     * A non-default value for every mapped field (by DBAL type); an unknown type fails: add a sample for it.
     *
     * @param ClassMetadata<object> $metadata
     */
    private function fillEveryField(ClassMetadata $metadata, object $entity, int $seed): void
    {
        foreach ($metadata->fieldMappings as $field => $mapping) {
            if ($metadata->isIdentifier($field)) {
                continue;
            }
            $metadata->setFieldValue($entity, $field, $this->sample($mapping, $metadata->getFieldValue($entity, $field), $seed));
            ++$seed;
        }
    }

    private function sample(FieldMapping $mapping, mixed $current, int $seed): mixed
    {
        $length = min($mapping->length ?? 30, 30);

        return match ($mapping->type) {
            Types::INTEGER                 => is_int($current) ? $current + $seed : $seed,
            Types::BOOLEAN                 => is_bool($current) ? !$current : true,
            Types::STRING                  => substr(sprintf('s%d-%s', $seed, str_repeat('x', 30)), 0, $length),
            Types::TEXT                    => sprintf('text %d', $seed),
            Types::JSON                    => ['k' . $seed => ['nested' => $seed]],
            UtcDateTimeImmutableType::NAME => new DateTimeImmutable(sprintf('2026-0%d-02 03:04:05', 1 + $seed % 9), new DateTimeZone('UTC')),
            default                        => self::fail(sprintf('Column "%s" has type "%s": add a sample value to this test.', $mapping->columnName, $mapping->type)),
        };
    }
}
