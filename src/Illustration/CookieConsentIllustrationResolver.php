<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Illustration;

use InvalidArgumentException;
use Nowo\CookieConsentBundle\Config\ResolvedCookieConsentConfig;
use Nowo\CookieConsentBundle\Locale\LocaleResolver;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Throwable;

use function is_string;

/**
 * Resolves the picture of the preferences bubble and of the consent modal header (2.2).
 *
 * Order: the {@see CookieConsentIllustrationProviderInterface} (when one is configured), then the
 * `illustration.<slot>` configuration. Null means "no picture": the bubble then shows the `preferences_bubble_icon`, then
 * the default SVG (decided by the template), and the modal shows none.
 *
 * Stateless (FrankenPHP worker mode, kernel reset false): the answer of a slot is memoised for one request in the
 * request attribute `_nowo_cc_illustration.<slot>` of the main request, never in a property, so the provider is called
 * at most once per slot per request and nothing leaks into the next request.
 *
 * A provider that throws, returns an invalid illustration or a cross-origin URL never breaks the page: the next step
 * is used and one warning is logged per failed fallback step, with the exception class and the slot only (no URL, no
 * message text).
 */
final readonly class CookieConsentIllustrationResolver
{
    /** Request attribute prefix of the per-request memo. */
    public const MEMO_ATTRIBUTE = '_nowo_cc_illustration.';

    public const MOTION_NONE   = 'none';
    public const MOTION_SUBTLE = 'subtle';

    /** @var list<string> */
    public const MOTIONS = [self::MOTION_NONE, self::MOTION_SUBTLE];

    /** Memo value of a slot resolved to "no picture". */
    private const MEMO_NONE = false;

    /**
     * @param RequestStack $requestStack the HTTP request stack
     * @param LocaleResolver $localeResolver resolves the locale given to the provider
     * @param array{motion?: string, bubble?: array<string, mixed>, modal?: array<string, mixed>} $config the normalised `illustration` configuration
     * @param CookieConsentIllustrationProviderInterface|null $provider the host provider, if any
     * @param LoggerInterface|null $logger receives the fallback warnings
     */
    public function __construct(
        private RequestStack $requestStack,
        private LocaleResolver $localeResolver,
        private array $config = [],
        private ?CookieConsentIllustrationProviderInterface $provider = null,
        private ?LoggerInterface $logger = null,
    ) {
    }

    /**
     * Returns the `illustration.motion` option.
     *
     * @return string 'none' or 'subtle'
     */
    public function motion(): string
    {
        $motion = $this->config['motion'] ?? self::MOTION_NONE;

        return $motion === self::MOTION_SUBTLE ? self::MOTION_SUBTLE : self::MOTION_NONE;
    }

    /**
     * Whether the modal slot is on (`illustration.modal.enabled`).
     *
     * @return bool True when the modal header may show a picture
     */
    public function isModalEnabled(): bool
    {
        return (bool) ($this->config['modal']['enabled'] ?? false);
    }

    /**
     * Returns the picture of a slot for the current request, or null for none.
     *
     * Call it only when the slot renders: the bubble template calls it for the bubble; the modal slot is resolved only
     * with `illustration.modal.enabled` (otherwise null, and the provider is not called).
     *
     * @param string $slot 'bubble' or 'modal'
     *
     * @return CookieConsentIllustration|null The picture, or null
     */
    public function resolve(string $slot): ?CookieConsentIllustration
    {
        if ($slot !== CookieConsentIllustrationContext::SLOT_BUBBLE && $slot !== CookieConsentIllustrationContext::SLOT_MODAL) {
            return null;
        }

        if ($slot === CookieConsentIllustrationContext::SLOT_MODAL && !$this->isModalEnabled()) {
            return null;
        }

        $request = $this->requestStack->getMainRequest() ?? $this->requestStack->getCurrentRequest();
        $key     = self::MEMO_ATTRIBUTE . $slot;

        if ($request instanceof Request && $request->attributes->has($key)) {
            $memo = $request->attributes->get($key);

            return $memo instanceof CookieConsentIllustration ? $memo : null;
        }

        $illustration = $this->compute($slot, $request);

        $request?->attributes->set($key, $illustration ?? self::MEMO_NONE);

        return $illustration;
    }

    private function compute(string $slot, ?Request $request): ?CookieConsentIllustration
    {
        $origin = $request?->getSchemeAndHttpHost();

        if ($this->provider instanceof CookieConsentIllustrationProviderInterface) {
            try {
                $illustration = $this->provider->illustrationFor(new CookieConsentIllustrationContext(
                    $slot,
                    $this->locale($request),
                    $this->profile(),
                ));

                if ($illustration instanceof CookieConsentIllustration) {
                    return $this->checked($slot, $illustration, $origin);
                }
            } catch (Throwable $exception) {
                $this->warn($slot, $exception::class);
            }
        }

        try {
            $illustration = $this->fromConfig($slot);

            return $illustration instanceof CookieConsentIllustration ? $this->checked($slot, $illustration, $origin) : null;
        } catch (InvalidArgumentException $exception) {
            $this->warn($slot, $exception::class);

            return null;
        }
    }

    /**
     * Same-origin check of the picture (throws) and of the ornament (dropped alone, with one warning).
     *
     * @throws CrossOriginIllustrationException When the picture or its dark variant is on another origin
     */
    private function checked(string $slot, CookieConsentIllustration $illustration, ?string $origin): CookieConsentIllustration
    {
        foreach ($illustration->imageUrls() as $url) {
            if (!CookieConsentIllustration::isSameOrigin($url, $origin)) {
                throw new CrossOriginIllustrationException('Illustration URL is not on the current origin.');
            }
        }

        if ($illustration->ornamentRejected) {
            $this->warn($slot, InvalidArgumentException::class, 'ornament');
        } elseif ($illustration->ornament !== null && !CookieConsentIllustration::isSameOrigin($illustration->ornament, $origin)) {
            $this->warn($slot, CrossOriginIllustrationException::class, 'ornament');

            return $illustration->withoutOrnament();
        }

        return $illustration;
    }

    private function fromConfig(string $slot): ?CookieConsentIllustration
    {
        $slotConfig = $this->config[$slot] ?? [];
        $src        = $slotConfig['src'] ?? null;

        if (!is_string($src) || $src === '') {
            return null;
        }

        $srcDark  = $slotConfig['src_dark'] ?? null;
        $ornament = $slotConfig['ornament'] ?? null;
        $alt      = $slot === CookieConsentIllustrationContext::SLOT_MODAL ? (string) ($slotConfig['alt'] ?? '') : '';

        return new CookieConsentIllustration(
            $src,
            is_string($srcDark) && $srcDark !== '' ? $srcDark : null,
            $alt,
            (int) ($slotConfig['width'] ?? 0),
            (int) ($slotConfig['height'] ?? 0),
            is_string($ornament) && $ornament !== '' ? $ornament : null,
        );
    }

    private function locale(?Request $request): string
    {
        return $request instanceof Request ? $this->localeResolver->resolve($request) : $this->localeResolver->getDefaultLocale();
    }

    private function profile(): ?string
    {
        foreach ([$this->requestStack->getCurrentRequest(), $this->requestStack->getMainRequest()] as $request) {
            $resolved = $request?->attributes->get('nowo_cookie_consent_config');

            if ($resolved instanceof ResolvedCookieConsentConfig) {
                $name = $resolved->getConfig()->getName();

                return is_string($name) && $name !== '' ? $name : null;
            }
        }

        return null;
    }

    /**
     * One warning with the exception class and the slot only: never the URL or the message text.
     */
    private function warn(string $slot, string $exceptionClass, string $part = 'image'): void
    {
        $this->logger?->warning('Cookie consent illustration fell back for slot "{slot}" ({part}): {exception}.', [
            'slot'      => $slot,
            'part'      => $part,
            'exception' => $exceptionClass,
        ]);
    }
}
