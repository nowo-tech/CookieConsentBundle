<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Support\Illustration;

use Closure;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustration;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationContext;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationProviderInterface;

/**
 * Test double: answers through a closure and records every context it was asked about.
 */
final class SpyIllustrationProvider implements CookieConsentIllustrationProviderInterface
{
    /** @var list<CookieConsentIllustrationContext> */
    public array $contexts = [];

    /**
     * @param Closure(CookieConsentIllustrationContext): ?CookieConsentIllustration $answer
     */
    public function __construct(private readonly Closure $answer)
    {
    }

    public function illustrationFor(CookieConsentIllustrationContext $context): ?CookieConsentIllustration
    {
        $this->contexts[] = $context;

        return ($this->answer)($context);
    }
}
