<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Twig;

use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustration;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationResolver;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Twig access to the bubble and modal illustrations (2.2).
 */
final class CookieConsentIllustrationTwigExtension extends AbstractExtension
{
    /**
     * @param CookieConsentIllustrationResolver $resolver resolves the picture of each slot
     */
    public function __construct(
        private readonly CookieConsentIllustrationResolver $resolver,
    ) {
    }

    /**
     * Registers Twig functions provided by this extension.
     *
     * @return array<int, TwigFunction> The registered Twig functions
     */
    public function getFunctions(): array
    {
        return [
            new TwigFunction('nowo_cookie_consent_illustration', $this->getIllustration(...)),
            new TwigFunction('nowo_cookie_consent_illustration_modal_enabled', $this->isModalEnabled(...)),
            new TwigFunction('nowo_cookie_consent_illustration_motion', $this->getMotion(...)),
        ];
    }

    /**
     * Returns the picture of a slot for the current request, or null (bubble: icon, then default SVG; modal: none).
     *
     * @param string $slot 'bubble' or 'modal'
     *
     * @return CookieConsentIllustration|null The picture, or null
     */
    public function getIllustration(string $slot): ?CookieConsentIllustration
    {
        return $this->resolver->resolve($slot);
    }

    /**
     * Returns whether the modal header slot is on.
     *
     * @return bool True with `illustration.modal.enabled`
     */
    public function isModalEnabled(): bool
    {
        return $this->resolver->isModalEnabled();
    }

    /**
     * Returns the `illustration.motion` option.
     *
     * @return string 'none' or 'subtle'
     */
    public function getMotion(): string
    {
        return $this->resolver->motion();
    }
}
