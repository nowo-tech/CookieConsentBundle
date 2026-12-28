<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\EventListener;

use Nowo\CookieConsentBundle\Cache\CookieConsentCacheInvalidatorInterface;
use Nowo\CookieConsentBundle\EventListener\SiteBackupRestoreCacheListener;
use PHPUnit\Framework\TestCase;

final class SiteBackupRestoreCacheListenerTest extends TestCase
{
    public function testACompletedRestoreInvalidatesTheProcessCache(): void
    {
        $invalidator = $this->createMock(CookieConsentCacheInvalidatorInterface::class);
        $invalidator->expects(self::once())->method('invalidate');

        (new SiteBackupRestoreCacheListener($invalidator))->onRestoreCompleted();
    }

    public function testAFailedRestoreInvalidatesTheProcessCache(): void
    {
        $invalidator = $this->createMock(CookieConsentCacheInvalidatorInterface::class);
        $invalidator->expects(self::once())->method('invalidate');

        (new SiteBackupRestoreCacheListener($invalidator))->onRestoreFailed();
    }
}
