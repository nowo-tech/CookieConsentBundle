<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Cache;

use Doctrine\ORM\EntityManagerInterface;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfigTranslation;
use Psr\Clock\ClockInterface;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Service\ResetInterface;
use Throwable;

use function microtime;

/**
 * 2.4.0 (opt-in, `process_cache.enabled`): the single process holder `{token, snapshot}` of the enabled consent profiles.
 *
 * Read, once per unit of work (the repository memoizes the hydrated result for the unit):
 * 1. a transaction is open on the bundle's connection (the unit may have written rows not committed yet, and rows read
 *    in a REPEATABLE READ transaction can be older than the token) → load through DBAL for this unit only, never kept;
 * 2. read the shared token ({@see ProfilesGeneration::current()}; a miss creates and saves a new token BEFORE any row is
 *    loaded); the pool throws → load for this unit only (the 2.3 cost, fail-safe; warning);
 * 3. the holder has a snapshot of that token, younger than `max_age` (0 = no age bound) → serve it: one cache GET, 0 SQL;
 * 4. otherwise load the snapshot (2 DBAL queries) and keep it, unless it is larger than `max_bytes` (warning).
 *
 * Invariant: the snapshot kept under token T was loaded after T was seen in the pool; a write deletes T after its commit
 * ({@see ProfilesInvalidator}), so other processes reload on their next unit.
 *
 * REQ-RUNTIME-002 exception (owner OK 2026-12-28): this holder deliberately survives unit-of-work boundaries and
 * `kernel.reset` (it is NOT tagged `kernel.reset` and NOT in the boundary subscriber's resettables). It holds plain
 * column arrays only (no entity), one generation per process (replaced, never accumulated), bounded by `max_bytes` and
 * `max_age`. {@see self::reset()} exists for tests and the explicit API.
 */
final class ProfilesProcessCache implements ResetInterface
{
    /** The token the kept snapshot was loaded under; null = nothing kept. */
    private ?string $token = null;

    private ?ProfilesSnapshot $snapshot = null;

    /**
     * @param int $maxAge seconds a kept snapshot is served (raw writes, lost invalidation); 0 = no age bound
     * @param int $maxBytes a snapshot larger than this is not kept across units (warning)
     */
    public function __construct(
        private readonly ProfilesGeneration $generation,
        private readonly int $maxAge = 300,
        private readonly int $maxBytes = 524288,
        private readonly ?ClockInterface $clock = null,
        private readonly ?LoggerInterface $logger = null,
    ) {
    }

    /**
     * The snapshot this unit of work reads (see the class description for the algorithm).
     */
    public function snapshotForUnit(EntityManagerInterface $entityManager): ProfilesSnapshot
    {
        if ($entityManager->getConnection()->isTransactionActive()) {
            return $this->load($entityManager, '');
        }

        try {
            $token = $this->generation->current();
        } catch (Throwable $failure) {
            $this->logger?->warning('Cookie consent process cache: the pool failed, the profiles are loaded for this unit only.', ['exception' => $failure]);

            return $this->load($entityManager, '');
        }

        $now = $this->now();
        if ($this->snapshot instanceof ProfilesSnapshot && $this->token === $token
            && ($this->maxAge === 0 || $now - $this->snapshot->loadedAt < $this->maxAge)) {
            return $this->snapshot;
        }

        $snapshot = $this->load($entityManager, $token);
        if ($snapshot->bytes > $this->maxBytes) {
            $this->logger?->warning('Cookie consent process cache: the profiles snapshot is larger than process_cache.max_bytes and is not kept across units.', [
                'bytes'     => $snapshot->bytes,
                'max_bytes' => $this->maxBytes,
            ]);
            $this->drop();

            return $snapshot;
        }

        // @igor-ignore - Versioned process cache of committed consent-profile rows (plain column arrays, no entity), re-validated against the shared generation token at the start of every unit; bounded by max_bytes / max_age (REQ-RUNTIME-002 exception, owner OK 2026-12-28).
        $this->token = $token;
        // @igor-ignore - Versioned process cache of committed consent-profile rows (plain column arrays, no entity), re-validated against the shared generation token at the start of every unit; bounded by max_bytes / max_age (REQ-RUNTIME-002 exception, owner OK 2026-12-28).
        $this->snapshot = $snapshot;

        return $snapshot;
    }

    /**
     * Forgets the kept snapshot (this process reloads on its next unit). Called on every local write.
     */
    public function drop(): void
    {
        // @igor-ignore - Versioned process cache of committed consent-profile rows (plain column arrays, no entity), re-validated against the shared generation token at the start of every unit; bounded by max_bytes / max_age (REQ-RUNTIME-002 exception, owner OK 2026-12-28).
        $this->token = null;
        // @igor-ignore - Versioned process cache of committed consent-profile rows (plain column arrays, no entity), re-validated against the shared generation token at the start of every unit; bounded by max_bytes / max_age (REQ-RUNTIME-002 exception, owner OK 2026-12-28).
        $this->snapshot = null;
    }

    /**
     * Same as {@see self::drop()} (tests and the explicit API; deliberately not tagged `kernel.reset`).
     */
    public function reset(): void
    {
        $this->drop();
    }

    private function load(EntityManagerInterface $entityManager, string $token): ProfilesSnapshot
    {
        return ProfilesSnapshot::load(
            $entityManager->getConnection(),
            $entityManager->getClassMetadata(CookieConsentConfig::class),
            $entityManager->getClassMetadata(CookieConsentConfigTranslation::class),
            $token,
            $this->now(),
        );
    }

    private function now(): float
    {
        return $this->clock instanceof ClockInterface ? (float) $this->clock->now()->format('U.u') : microtime(true);
    }
}
