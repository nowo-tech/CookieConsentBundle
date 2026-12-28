<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Cache;

use Doctrine\DBAL\Connection;
use Nowo\CookieConsentBundle\EventSubscriber\CookieConsentPrivateManagerBoundarySubscriber;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Contracts\Service\ResetInterface;
use Throwable;

/**
 * 2.4.0: invalidates the profiles' process cache with two DELs of the shared generation token, because the bundle has
 * no reliable commit hook yet:
 * - DEL #1 runs at once, inside the writer's transaction when there is one ({@see self::invalidate()}: the Doctrine
 *   listener during the flush, the explicit API, the command);
 * - DEL #2 runs after the outermost commit: when the write's runner returns outside any transaction
 *   ({@see self::writeReturned()}: `saveSettings()`, the definition save, the provisioner), else at the end of the
 *   writer's unit of work (`kernel.terminate`, Messenger handled / failed, `console.terminate`, `kernel.reset`).
 *
 * A reader that recreated the token between DEL #1 and the commit (and loaded the old rows) is killed by DEL #2, so the
 * stale window for other processes is at most the writer's own unit. The local holder is dropped at once. A pool
 * failure is logged as critical and never fails the write (bounded by `max_age`).
 *
 * The pending flag is unit state: cleared at the end of every unit. Without `process_cache.enabled` (no generation)
 * every method is a no-op.
 */
final class ProfilesInvalidator implements CookieConsentCacheInvalidatorInterface, EventSubscriberInterface, ResetInterface
{
    /** DEL #2 is owed at the end of the current unit of work. */
    private bool $pending = false;

    /**
     * @param ProfilesGeneration|null $generation the shared generation token (null: process cache disabled, no-op)
     * @param ProfilesProcessCache|null $processCache this process's holder, dropped at once on a write
     * @param LoggerInterface|null $logger receives a critical record when the pool fails to delete the token
     */
    public function __construct(
        private readonly ?ProfilesGeneration $generation = null,
        private readonly ?ProfilesProcessCache $processCache = null,
        private readonly ?LoggerInterface $logger = null,
    ) {
    }

    /**
     * End-of-unit events (the boundaries of {@see CookieConsentPrivateManagerBoundarySubscriber}), subscribed by name.
     *
     * @return array<string, array{0: string, 1: int}>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::TERMINATE                                                         => ['flushPending', -4096],
            CookieConsentPrivateManagerBoundarySubscriber::MESSENGER_WORKER_MESSAGE_HANDLED => ['flushPending', -4096],
            CookieConsentPrivateManagerBoundarySubscriber::MESSENGER_WORKER_MESSAGE_FAILED  => ['flushPending', -4096],
            CookieConsentPrivateManagerBoundarySubscriber::CONSOLE_TERMINATE                => ['flushPending', -4096],
        ];
    }

    /**
     * DEL #1 now; DEL #2 at the end of the current unit of work.
     */
    public function invalidate(): bool
    {
        if (!$this->generation instanceof ProfilesGeneration) {
            return true;
        }

        $deleted = $this->delete();
        // @igor-ignore - Unit state (DEL #2 owed by this unit), cleared at the end of every unit of work and at kernel.reset.
        $this->pending = true;

        return $deleted;
    }

    /**
     * A write's runner returned: DEL now; when the connection is still in a (host) transaction, DEL #2 stays owed until
     * the end of the unit, else nothing more is owed.
     */
    public function writeReturned(Connection $connection): void
    {
        if (!$this->generation instanceof ProfilesGeneration) {
            return;
        }

        $this->delete();
        // @igor-ignore - Unit state (DEL #2 owed by this unit), cleared at the end of every unit of work and at kernel.reset.
        $this->pending = $connection->isTransactionActive();
    }

    /**
     * End of a unit of work: the owed DEL #2, if any.
     */
    public function flushPending(): void
    {
        if (!$this->pending) {
            return;
        }

        // @igor-ignore - Unit state (DEL #2 owed by this unit), cleared at the end of every unit of work and at kernel.reset.
        $this->pending = false;
        $this->delete();
    }

    /**
     * Whether DEL #2 is still owed by the current unit (tests and diagnostics).
     */
    public function isPending(): bool
    {
        return $this->pending;
    }

    /**
     * `kernel.reset`: the owed DEL #2, if any.
     */
    public function reset(): void
    {
        $this->flushPending();
    }

    /**
     * @return bool false when the pool failed (logged, never thrown)
     */
    private function delete(): bool
    {
        $this->processCache?->drop();

        try {
            $this->generation?->bump();
        } catch (Throwable $failure) {
            $this->logger?->critical('Cookie consent process cache: the generation token could not be deleted; other processes may serve the previous profiles until process_cache.max_age.', ['exception' => $failure]);

            return false;
        }

        return true;
    }
}
