<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Illustration;

use InvalidArgumentException;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationContext;
use PHPUnit\Framework\TestCase;

final class CookieConsentIllustrationContextTest extends TestCase
{
    public function testCarriesSlotLocaleAndProfile(): void
    {
        $context = new CookieConsentIllustrationContext('modal', 'es', 'default');

        self::assertSame(['modal', 'es', 'default'], [$context->slot, $context->locale, $context->profile]);
        self::assertNull((new CookieConsentIllustrationContext('bubble', 'en', null))->profile);
    }

    public function testRefusesAnUnknownSlot(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new CookieConsentIllustrationContext('footer', 'en', null);
    }
}
