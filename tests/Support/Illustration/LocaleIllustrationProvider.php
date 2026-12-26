<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Support\Illustration;

use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustration;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationContext;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationProviderInterface;

/**
 * Host provider of the worker kernel test: a stateless service whose answer depends only on the context (one picture
 * per locale). The call counter is test bookkeeping only (the bundle never relies on provider state).
 */
final class LocaleIllustrationProvider implements CookieConsentIllustrationProviderInterface
{
    public int $calls = 0;

    public function illustrationFor(CookieConsentIllustrationContext $context): CookieConsentIllustration
    {
        ++$this->calls;

        return new CookieConsentIllustration('/images/' . $context->slot . '-' . $context->locale . '.webp', null, '', 192, 192);
    }
}
