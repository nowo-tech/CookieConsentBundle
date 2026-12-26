<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Illustration;

/**
 * Port (2.2): lets the host pick the picture of the preferences bubble or of the consent modal header, for example a
 * seasonal illustration behind its own switches. Set `illustration.provider` to the service id of an implementation
 * (or alias this interface to it).
 *
 * The port receives no Request and no user: a host that wants per-person switches reads its own security context.
 * Keep no state (FrankenPHP worker mode with kernel reset false): the bundle memoises the answer for one request in a
 * request attribute, and calls the provider at most once per slot per request, only when that slot renders.
 *
 * Precedence: this provider, then the `illustration.<slot>` configuration; for the bubble only, then the
 * `preferences_bubble_icon`, then the default SVG. When the provider throws, returns an invalid illustration or a
 * cross-origin URL, the bundle falls back to the next step and logs one warning per failed fallback step (exception
 * class and slot only).
 */
interface CookieConsentIllustrationProviderInterface
{
    /**
     * Returns the illustration of a slot.
     *
     * @param CookieConsentIllustrationContext $context slot, locale and profile of the rendering
     *
     * @return CookieConsentIllustration|null null means "no opinion": the bundle uses the config image, then the default
     */
    public function illustrationFor(CookieConsentIllustrationContext $context): ?CookieConsentIllustration;
}
