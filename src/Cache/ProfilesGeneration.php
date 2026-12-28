<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Cache;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use LogicException;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Psr\Cache\CacheItemPoolInterface;
use Throwable;

use function bin2hex;
use function hash;
use function implode;
use function is_scalar;
use function is_string;
use function random_bytes;
use function sprintf;

/**
 * 2.4.0: the generation token of the consent profiles in a PSR-6 pool SHARED by every process and server
 * (`process_cache.pool`). The token is a random 128-bit hex string, never a counter: a write deletes it (one DEL, no
 * read-modify-write, so no update is lost) and the next reader creates a new one BEFORE loading any row.
 *
 * Key: `nowo_cookie_consent.profiles.gen.v1.<xxh128(dbname|host|port + table)>`, where the table is the profile table with
 * `doctrine.table_prefix`: two applications or databases sharing one Redis never share a token.
 *
 * Stateless: the key is derived per call from the connection of the bundle's manager.
 */
final class ProfilesGeneration
{
    public const KEY_PREFIX = 'nowo_cookie_consent.profiles.gen.v1.';

    /**
     * @param CacheItemPoolInterface $pool the shared pool (`process_cache.pool`)
     * @param ManagerRegistry $registry resolves the bundle's manager (the private one, or `doctrine.entity_manager`)
     * @param int $tokenTtl seconds on the token item (Redis volatile-lru needs a TTL; 0 = no expiry). Expiry = one reload per process
     */
    public function __construct(
        private readonly CacheItemPoolInterface $pool,
        private readonly ManagerRegistry $registry,
        private readonly int $tokenTtl = 86400,
    ) {
    }

    /**
     * The pool key of this connection and table prefix.
     */
    public function key(): string
    {
        $entityManager = $this->entityManager();
        $params        = $entityManager->getConnection()->getParams();
        $parts         = [];
        foreach (['dbname', 'path', 'host', 'port'] as $param) {
            /** @var mixed $value a host may pass a non-scalar connection parameter */
            $value   = $params[$param] ?? '';
            $parts[] = is_scalar($value) ? (string) $value : '';
        }
        $parts[] = $entityManager->getClassMetadata(CookieConsentConfig::class)->getTableName();

        return self::KEY_PREFIX . hash('xxh128', implode('|', $parts));
    }

    /**
     * The current token; on a miss a new one is created and saved first (before the caller loads any row).
     *
     * @throws Throwable when the pool fails (the caller loads for its unit only)
     */
    public function current(): string
    {
        $item  = $this->pool->getItem($this->key());
        $token = $item->isHit() ? $item->get() : null;
        if (is_string($token) && $token !== '') {
            return $token;
        }

        $token = bin2hex(random_bytes(16));
        $item->set($token);
        if ($this->tokenTtl > 0) {
            $item->expiresAfter($this->tokenTtl);
        }
        $this->pool->save($item);

        return $token;
    }

    /**
     * Deletes the token (every process reloads on its next unit of work).
     *
     * @throws Throwable when the pool fails
     */
    public function bump(): void
    {
        $this->pool->deleteItem($this->key());
    }

    private function entityManager(): EntityManagerInterface
    {
        $manager = $this->registry->getManagerForClass(CookieConsentConfig::class);
        if (!$manager instanceof EntityManagerInterface) {
            throw new LogicException(sprintf('No Doctrine entity manager handles %s.', CookieConsentConfig::class));
        }

        return $manager;
    }
}
