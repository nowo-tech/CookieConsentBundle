<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\EventListener;

use Nowo\CookieConsentBundle\Cache\CookieConsentCacheInvalidatorInterface;
use Nowo\SiteBackupBundle\Event\RestoreCompletedEvent;
use Nowo\SiteBackupBundle\Event\RestoreFailedEvent;

/**
 * 2.4.0: invalidates the profiles' process cache when nowo-tech/site-backup-bundle finishes a restore
 * (`Nowo\SiteBackupBundle\Event\RestoreCompletedEvent`, dispatched by `SiteBackupManager::restore()`: the panel's restore
 * and `nowo:site-backup:restore`) and when one fails (`RestoreFailedEvent`: a failed restore may have written part of the
 * database). Registered by the extension only when `process_cache.enabled` is true, one listener per event class that
 * exists; the events are subscribed by class name, so SiteBackupBundle stays optional.
 *
 * Not covered (no SiteBackup event): chain restores (`restoreChain()`), `nowo:site-backup:db-import` and the setup
 * wizard's SQL steps. Run `nowo:cookie-consent:cache:invalidate` after them (or rely on `process_cache.max_age`).
 */
final class SiteBackupRestoreCacheListener
{
    /** SiteBackupBundle's event (class name only: `::class` never loads the class). */
    public const RESTORE_COMPLETED_EVENT = RestoreCompletedEvent::class;

    /** SiteBackupBundle's failure event (class name only). */
    public const RESTORE_FAILED_EVENT = RestoreFailedEvent::class;

    /** Listener method per SiteBackup event. */
    public const EVENTS = [
        self::RESTORE_COMPLETED_EVENT => 'onRestoreCompleted',
        self::RESTORE_FAILED_EVENT    => 'onRestoreFailed',
    ];

    /**
     * @param CookieConsentCacheInvalidatorInterface $invalidator deletes the shared generation token
     */
    public function __construct(
        private readonly CookieConsentCacheInvalidatorInterface $invalidator,
    ) {
    }

    /**
     * The restored database may hold other profiles: every process reloads them on its next unit of work.
     */
    public function onRestoreCompleted(): void
    {
        $this->invalidator->invalidate();
    }

    /**
     * A failed restore may have written part of the database: every process reloads the profiles on its next unit.
     */
    public function onRestoreFailed(): void
    {
        $this->invalidator->invalidate();
    }
}
