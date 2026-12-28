<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\EventListener;

use Nowo\CookieConsentBundle\Cache\CookieConsentCacheInvalidatorInterface;
use Nowo\SiteBackupBundle\Event\RestoreCompletedEvent;

/**
 * 2.4.0: invalidates the profiles' process cache when nowo-tech/site-backup-bundle finishes a restore
 * (`Nowo\SiteBackupBundle\Event\RestoreCompletedEvent`, dispatched by `SiteBackupManager::restore()`: the panel's restore
 * and `nowo:site-backup:restore`). Registered by the extension only when that event class exists and
 * `process_cache.enabled` is true; the event is subscribed by class name, so SiteBackupBundle stays optional.
 *
 * Not covered (no SiteBackup event): chain restores (`restoreChain()`), `nowo:site-backup:db-import` and the setup
 * wizard's SQL steps. Run `nowo:cookie-consent:cache:invalidate` after them (or rely on `process_cache.max_age`).
 */
final class SiteBackupRestoreCacheListener
{
    /** SiteBackupBundle's event (class name only: `::class` never loads the class). */
    public const RESTORE_COMPLETED_EVENT = RestoreCompletedEvent::class;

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
}
