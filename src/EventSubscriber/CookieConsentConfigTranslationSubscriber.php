<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\EventSubscriber;

use Doctrine\DBAL\Exception as DBALException;
use Doctrine\DBAL\Exception\TableNotFoundException;
use Doctrine\ORM\Exception\ORMException;
use Nowo\CookieConsentBundle\Config\CookieConsentConfigResolver;
use Nowo\CookieConsentBundle\Config\ResolvedCookieConsentConfig;
use Nowo\CookieConsentBundle\Http\ColdStartRequestAttributes;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

use function is_string;

/**
 * Resolves the database-backed consent profile (and its locale copy) early in the request lifecycle.
 *
 * The result is stored on the main request ({@code nowo_cookie_consent_config}); templates read the
 * texts through {@code nowo_cookie_consent_trans()} so the shared translator is never mutated.
 */
final class CookieConsentConfigTranslationSubscriber implements EventSubscriberInterface
{
    /** kernel.request priority: after LocaleListener (16). */
    public const PRIORITY = 15;

    /**
     * Creates a new config translation subscriber.
     *
     * @param CookieConsentConfigResolver $configResolver Resolves database-backed config
     * @param CookieConsentSchemaReadySubscriber|null $schemaReady 2.4.0: its memo is forgotten when a table is missing
     */
    public function __construct(
        private readonly CookieConsentConfigResolver $configResolver,
        private readonly ?LoggerInterface $logger = null,
        private readonly ?CookieConsentSchemaReadySubscriber $schemaReady = null,
    ) {
    }

    /**
     * Returns the kernel events handled by this subscriber.
     *
     * @return array<string, array<int, mixed>> The subscribed event map
     */
    public static function getSubscribedEvents(): array
    {
        // 15: after Symfony's LocaleListener (16), so `/{_locale}/…` resolves the profile copy of that locale, not
        // the default locale (mixed languages in the modal otherwise); still before the firewall (8).
        return [
            KernelEvents::REQUEST => ['onKernelRequest', self::PRIORITY],
        ];
    }

    /**
     * Resolves the consent configuration for the current request and stores it on the request.
     *
     * @param RequestEvent $event The kernel request event
     */
    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();

        if (ColdStartRequestAttributes::shouldSkipDatabaseAccess($request)) {
            return;
        }

        try {
            $route    = $request->attributes->get('_route');
            $resolved = $this->configResolver->resolve(
                $request->getLocale(),
                is_string($route) && $route !== '' ? $route : null,
            );

            if (!$resolved instanceof ResolvedCookieConsentConfig) {
                return;
            }

            $request->attributes->set('nowo_cookie_consent_config', $resolved);
        } catch (DBALException|ORMException $exception) {
            if ($exception instanceof TableNotFoundException) {
                // 2.4.0: a dropped or restored schema is probed again on the next request (schema_ready_cache_ttl: -1).
                $this->schemaReady?->clearSchemaReadyMemo();
            }
            $this->logger?->debug(
                'Skipping cookie consent config resolution during cold start.',
                ['exception' => $exception],
            );
        }
    }
}
