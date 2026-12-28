<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\PersistentCollection;
use Doctrine\Persistence\ManagerRegistry;
use Nowo\CookieConsentBundle\Cache\ProfileHydrator;
use Nowo\CookieConsentBundle\Cache\ProfilesProcessCache;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfigTranslation;

/**
 * Doctrine repository for {@see CookieConsentConfigTranslation} entities.
 *
 * @extends ServiceEntityRepository<CookieConsentConfigTranslation>
 */
class CookieConsentConfigTranslationRepository extends ServiceEntityRepository
{
    /**
     * Creates a new consent configuration translation repository.
     *
     * @param ManagerRegistry $registry The Doctrine manager registry
     * @param ProfilesProcessCache|null $processCache 2.4.0: with the process cache, a profile hydrated from the snapshot is answered from its own copies
     */
    public function __construct(ManagerRegistry $registry, private readonly ?ProfilesProcessCache $processCache = null)
    {
        parent::__construct($registry, CookieConsentConfigTranslation::class);
    }

    /**
     * Finds the translation for a configuration and locale pair.
     *
     * 2.4.0: a profile that came from the process snapshot ({@see ProfileHydrator}: its translations are an in-memory
     * collection, not a Doctrine one) is answered from those copies, with no query.
     *
     * @param CookieConsentConfig $config The parent configuration
     * @param string $locale The locale code
     *
     * @return CookieConsentConfigTranslation|null The matching translation or null
     */
    public function findOneForConfigAndLocale(CookieConsentConfig $config, string $locale): ?CookieConsentConfigTranslation
    {
        if ($this->processCache instanceof ProfilesProcessCache && $config->getId() !== null && !$config->getTranslations() instanceof PersistentCollection) {
            foreach ($config->getTranslations() as $translation) {
                if ($translation->getLocale() === $locale) {
                    return $translation;
                }
            }

            return null;
        }

        return $this->findOneBy([
            'config' => $config,
            'locale' => $locale,
        ]);
    }
}
