<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Cache;

/**
 * 2.4.0: invalidates the process cache of the consent profiles (`process_cache`) in every process and server.
 *
 * Call it after a write the bundle does not see: raw SQL, a migration, a database restore. It deletes the shared
 * generation token now and once more at the end of the current unit of work, so every process reloads the profiles on
 * its next unit. A no-op when `process_cache.enabled` is false. The `nowo:cookie-consent:cache:invalidate` command calls it.
 */
interface CookieConsentCacheInvalidatorInterface
{
    /**
     * Deletes the generation token (now, and again at the end of the current unit of work).
     *
     * @return bool false when the shared pool failed to delete the token now (logged; other processes may serve the
     *              previous profiles until `process_cache.max_age`); true otherwise, a disabled process cache included
     */
    public function invalidate(): bool;
}
