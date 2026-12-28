<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Support\Cache;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Nowo\CookieConsentBundle\Cache\ProfileHydrator;
use Nowo\CookieConsentBundle\Cache\ProfilesGeneration;
use Nowo\CookieConsentBundle\Cache\ProfilesInvalidator;
use Nowo\CookieConsentBundle\Cache\ProfilesProcessCache;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfigTranslation;
use Nowo\CookieConsentBundle\Repository\CookieConsentConfigRepository;
use Nowo\CookieConsentBundle\Repository\CookieConsentConfigTranslationRepository;
use Nowo\CookieConsentBundle\Tests\Support\PersonalData\ConsentLogDatabase;
use Psr\Clock\ClockInterface;
use Psr\Log\LoggerInterface;

/**
 * The bundle schema on in-memory SQLite (or `COOKIE_CONSENT_TEST_DATABASE_URL`), with every SQL statement recorded
 * ({@see SqlLogMiddleware}), plus the process-cache services wired on it (tests only).
 */
final class ProcessCacheDatabase
{
    public readonly EntityManagerInterface $entityManager;

    public readonly SpyPool $pool;

    public readonly ProfilesGeneration $generation;

    public readonly ProfilesProcessCache $processCache;

    public readonly ProfilesInvalidator $invalidator;

    private function __construct(
        public readonly ConsentLogDatabase $registry,
        int $maxAge,
        int $maxBytes,
        ?ClockInterface $clock,
        ?LoggerInterface $logger,
    ) {
        $this->entityManager = $registry->entityManager;
        $this->pool          = new SpyPool();
        $this->generation    = new ProfilesGeneration($this->pool, $registry);
        $this->processCache  = new ProfilesProcessCache($this->generation, $maxAge, $maxBytes, $clock, $logger);
        $this->invalidator   = new ProfilesInvalidator($this->generation, $this->processCache, $logger);
    }

    public static function create(int $maxAge = 300, int $maxBytes = 524288, ?ClockInterface $clock = null, ?LoggerInterface $logger = null): self
    {
        $registry = ConsentLogDatabase::connect([new SqlLogMiddleware()]);
        $em       = $registry->entityManager;
        $tool     = new SchemaTool($em);
        $all      = $em->getMetadataFactory()->getAllMetadata();
        if (ConsentLogDatabase::url() !== null) {
            $tool->dropSchema($all);
        }
        $tool->createSchema($all);
        SqlLogMiddleware::clear();

        return new self($registry, $maxAge, $maxBytes, $clock, $logger);
    }

    /**
     * The repository serving the process snapshot (null cache: the 2.3 ORM path).
     */
    public function configRepository(bool $processCache = true): CookieConsentConfigRepository
    {
        return $processCache
            ? new CookieConsentConfigRepository($this->registry, null, $this->processCache, new ProfileHydrator(), $this->invalidator)
            : new CookieConsentConfigRepository($this->registry);
    }

    public function translationRepository(bool $processCache = true): CookieConsentConfigTranslationRepository
    {
        return new CookieConsentConfigTranslationRepository($this->registry, $processCache ? $this->processCache : null);
    }

    /**
     * Persists an enabled profile with one translation per locale (title "<name> <locale>").
     *
     * @param list<string> $routePatterns
     * @param list<string> $locales
     */
    public function profile(string $name, bool $default = false, int $priority = 0, array $routePatterns = [], array $locales = ['en'], bool $enabled = true): CookieConsentConfig
    {
        $config = (new CookieConsentConfig())
            ->setName($name)
            ->setEnabled($enabled)
            ->setDefault($default)
            ->setPriority($priority)
            ->setRoutePatterns($routePatterns);
        foreach ($locales as $locale) {
            $config->addTranslation((new CookieConsentConfigTranslation())->setLocale($locale)->setConsentModalTitle($name . ' ' . $locale));
        }
        $this->entityManager->persist($config);
        $this->entityManager->flush();

        return $config;
    }

    public function close(): void
    {
        $this->entityManager->getConnection()->close();
    }
}
