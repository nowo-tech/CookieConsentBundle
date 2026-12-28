<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Cache;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfigTranslation;

/**
 * 2.4.0: builds, for one unit of work, FRESH and UNMANAGED {@see CookieConsentConfig} / {@see CookieConsentConfigTranslation}
 * instances from a {@see ProfilesSnapshot}: `ClassMetadata::newInstance()`, then `setFieldValue()` of every mapped field
 * (`fieldMappings`) with its DBAL type conversion. `translations` becomes an {@see ArrayCollection} with the
 * back-reference set; every other to-many association (`cookieDefinitions`) an empty {@see ArrayCollection}.
 *
 * The bundle's consumers keep receiving entities, but nothing is managed: a mutation never reaches the database or
 * another unit, and no detached lazy collection is ever touched. Edit paths load managed entities with `find($id)`.
 *
 * Stateless (every call builds new objects).
 */
final class ProfileHydrator
{
    /**
     * The enabled profiles of `$snapshot`, in snapshot order (priority DESC, then id ASC), each with its translations.
     *
     * @return list<CookieConsentConfig>
     */
    public function hydrate(ProfilesSnapshot $snapshot, EntityManagerInterface $entityManager): array
    {
        $configMetadata      = $entityManager->getClassMetadata(CookieConsentConfig::class);
        $translationMetadata = $entityManager->getClassMetadata(CookieConsentConfigTranslation::class);
        $platform            = $entityManager->getConnection()->getDatabasePlatform();
        $idColumn            = $configMetadata->getColumnName('id');

        $profiles = [];
        foreach ($snapshot->profiles as $row) {
            $config = $this->entity($configMetadata, $row, $platform);
            $this->emptyCollections($configMetadata, $config);

            $translations = new ArrayCollection();
            foreach ($snapshot->translations[(int) $row[$idColumn]] ?? [] as $translationRow) {
                $translation = $this->entity($translationMetadata, $translationRow, $platform);
                $translationMetadata->setFieldValue($translation, 'config', $config);
                $translations->add($translation);
            }
            $configMetadata->setFieldValue($config, 'translations', $translations);

            $profiles[] = $config;
        }

        return $profiles;
    }

    /**
     * A new instance (no constructor) with every mapped field converted from its raw column value.
     *
     * @template T of object
     *
     * @param ClassMetadata<T> $metadata
     * @param array<string, mixed> $row
     *
     * @return T
     */
    private function entity(ClassMetadata $metadata, array $row, AbstractPlatform $platform): object
    {
        /** @var T $entity */
        $entity = $metadata->newInstance();
        foreach ($metadata->fieldMappings as $field => $mapping) {
            $metadata->setFieldValue($entity, $field, Type::getType($mapping->type)->convertToPHPValue($row[$mapping->columnName] ?? null, $platform));
        }

        return $entity;
    }

    /**
     * Every to-many association starts as an empty in-memory collection (never a lazy, detached one).
     *
     * @param ClassMetadata<CookieConsentConfig> $metadata
     */
    private function emptyCollections(ClassMetadata $metadata, CookieConsentConfig $config): void
    {
        foreach ($metadata->getAssociationNames() as $association) {
            if ($metadata->isCollectionValuedAssociation($association)) {
                $metadata->setFieldValue($config, $association, new ArrayCollection());
            }
        }
    }
}
