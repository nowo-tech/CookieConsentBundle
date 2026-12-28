<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Support\Cache;

use DateTimeImmutable;
use Psr\Clock\ClockInterface;

use function sprintf;

/**
 * The system clock plus a static offset (tests only): a kernel test registers it in place of the bundle's SystemClock to
 * move past `process_cache.max_age` without sleeping.
 */
final class ShiftableClock implements ClockInterface
{
    // @phpstan-ignore frankenphp.worker.noMutableStaticProperty (test-only clock offset, reset in tearDown)
    public static int $offset = 0;

    public function now(): DateTimeImmutable
    {
        return (new DateTimeImmutable())->modify(sprintf('%+d seconds', self::$offset));
    }
}
