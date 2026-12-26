<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Illustration;

use InvalidArgumentException;

use function in_array;
use function sprintf;

/**
 * What the illustration provider is asked about (2.2): the slot, the resolved locale and the CookieConsent profile.
 */
final readonly class CookieConsentIllustrationContext
{
    /** The preferences bubble (the picture replaces the icon inside the accent ring). */
    public const SLOT_BUBBLE = 'bubble';

    /** The consent modal header (before the title). */
    public const SLOT_MODAL = 'modal';

    /** @var list<string> */
    public const SLOTS = [self::SLOT_BUBBLE, self::SLOT_MODAL];

    /**
     * @param string $slot 'bubble' or 'modal'
     * @param string $locale the locale the consent UI is rendered in
     * @param string|null $profile the CookieConsent profile name, if any
     *
     * @throws InvalidArgumentException When the slot is unknown
     */
    public function __construct(
        public string $slot,
        public string $locale,
        public ?string $profile,
    ) {
        if (!in_array($slot, self::SLOTS, true)) {
            throw new InvalidArgumentException(sprintf('Unknown illustration slot "%s": use "bubble" or "modal".', $slot));
        }
    }
}
