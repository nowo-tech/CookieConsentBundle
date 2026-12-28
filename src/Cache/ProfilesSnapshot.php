<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Cache;

use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping\ClassMetadata;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfigTranslation;

use function array_keys;
use function array_map;
use function explode;
use function implode;
use function serialize;
use function sprintf;
use function strlen;

/**
 * 2.4.0: the committed rows of the enabled consent profiles and their translations, as plain column arrays (raw database
 * values keyed by column name; no entity, no object). One instance is kept per process by {@see ProfilesProcessCache}
 * behind the shared generation token; every unit of work hydrates its own unmanaged entities from it
 * ({@see ProfileHydrator}).
 *
 * Loaded with 2 DBAL queries: the enabled profiles (`WHERE enabled = true ORDER BY priority DESC, id ASC`, the order of
 * the repository's ORM queries), then their translations (`WHERE config_id IN (...)`).
 */
final readonly class ProfilesSnapshot
{
    /**
     * @param list<array<string, mixed>> $profiles the enabled profiles' rows, priority DESC then id ASC (`row_version` included)
     * @param array<int, array<string, array<string, mixed>>> $translations translation rows by profile id, then locale
     * @param string $token the generation token the rows were loaded under ('' when loaded for one unit only)
     * @param float $loadedAt Unix time (with microseconds) of the load
     * @param int $bytes size of the serialized rows (bounded by `process_cache.max_bytes`)
     */
    public function __construct(
        public array $profiles,
        public array $translations,
        public string $token,
        public float $loadedAt,
        public int $bytes,
    ) {
    }

    /**
     * Loads the enabled profiles and their translations with 2 DBAL queries (1 when no profile is enabled).
     *
     * @param ClassMetadata<CookieConsentConfig> $configMetadata
     * @param ClassMetadata<CookieConsentConfigTranslation> $translationMetadata
     */
    public static function load(Connection $connection, ClassMetadata $configMetadata, ClassMetadata $translationMetadata, string $token, float $loadedAt): self
    {
        $platform = $connection->getDatabasePlatform();

        $profiles = $connection->fetchAllAssociative(
            sprintf(
                'SELECT %s FROM %s WHERE %s = ? ORDER BY %s DESC, %s ASC',
                self::columnList($platform, $configMetadata, []),
                self::table($platform, $configMetadata),
                $platform->quoteSingleIdentifier($configMetadata->getColumnName('enabled')),
                $platform->quoteSingleIdentifier($configMetadata->getColumnName('priority')),
                $platform->quoteSingleIdentifier($configMetadata->getColumnName('id')),
            ),
            [true],
            [Types::BOOLEAN],
        );

        $idColumn     = $configMetadata->getColumnName('id');
        $joinColumn   = $translationMetadata->getSingleAssociationJoinColumnName('config');
        $localeColumn = $translationMetadata->getColumnName('locale');
        $translations = [];
        if ($profiles !== []) {
            $rows = $connection->fetchAllAssociative(
                sprintf(
                    'SELECT %s FROM %s WHERE %s IN (?)',
                    self::columnList($platform, $translationMetadata, [$joinColumn]),
                    self::table($platform, $translationMetadata),
                    $platform->quoteSingleIdentifier($joinColumn),
                ),
                [array_map(static fn (array $row): int => (int) $row[$idColumn], $profiles)],
                [ArrayParameterType::INTEGER],
            );
            foreach ($rows as $row) {
                $translations[(int) $row[$joinColumn]][(string) $row[$localeColumn]] = $row;
            }
        }

        return new self($profiles, $translations, $token, $loadedAt, strlen(serialize([$profiles, $translations])));
    }

    /**
     * The quoted column of every mapped field (`fieldMappings`), plus `$extra` columns (the translation's join column).
     *
     * @param ClassMetadata<object> $metadata
     * @param list<string> $extra
     */
    private static function columnList(AbstractPlatform $platform, ClassMetadata $metadata, array $extra): string
    {
        $columns = [];
        foreach ($metadata->fieldMappings as $mapping) {
            $columns[$mapping->columnName] = true;
        }
        foreach ($extra as $column) {
            $columns[$column] = true;
        }

        return implode(', ', array_map($platform->quoteSingleIdentifier(...), array_keys($columns)));
    }

    /**
     * @param ClassMetadata<object> $metadata
     */
    private static function table(AbstractPlatform $platform, ClassMetadata $metadata): string
    {
        return implode('.', array_map($platform->quoteSingleIdentifier(...), explode('.', $metadata->getTableName())));
    }
}
