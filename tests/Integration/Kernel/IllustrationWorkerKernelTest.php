<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Integration\Kernel;

use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationResolver;
use Nowo\CookieConsentBundle\Tests\Support\Illustration\LocaleIllustrationProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Environment;

use function substr_count;

/**
 * 2.2, FrankenPHP worker mode with the kernel kept alive (no services_resetter): ONE booted kernel renders the bubble
 * for two visitors in turn with a host illustration provider configured by service id. Each request gets its own
 * picture, the provider is asked once per request for the bubble slot, and never for the modal slot (off).
 */
final class IllustrationWorkerKernelTest extends TestCase
{
    private ?CookieConsentTestKernel $kernel = null;

    protected function tearDown(): void
    {
        $this->kernel?->shutdown();
        $this->kernel = null;
    }

    public function testTwoRequestsInOneKernelGetTheirOwnPicture(): void
    {
        $this->kernel = new CookieConsentTestKernel(false, [
            'web_ui'                     => ['enabled' => false],
            'enabled_locales'            => ['en', 'es'],
            'preferences_bubble_enabled' => true,
            'illustration'               => ['provider' => LocaleIllustrationProvider::class, 'motion' => 'subtle'],
        ], hostServiceClasses: [LocaleIllustrationProvider::class => LocaleIllustrationProvider::class]);
        $this->kernel->boot();

        $container = $this->kernel->getContainer()->get('test.service_container');
        self::assertInstanceOf(ContainerInterface::class, $container);
        $stack = $container->get('request_stack');
        self::assertInstanceOf(RequestStack::class, $stack);
        $twig = $container->get('twig');
        self::assertInstanceOf(Environment::class, $twig);
        $provider = $container->get(LocaleIllustrationProvider::class);
        self::assertInstanceOf(LocaleIllustrationProvider::class, $provider);
        $resolver = $container->get(CookieConsentIllustrationResolver::class);
        self::assertInstanceOf(CookieConsentIllustrationResolver::class, $resolver);

        foreach (['es', 'en', 'es', 'en'] as $locale) {
            $stack->push(Request::create('https://example.com/?locale=' . $locale));
            $html = $twig->render('@NowoCookieConsentBundle/cookie_consent_preferences_bubble.html.twig');
            $html .= $twig->render('@NowoCookieConsentBundle/cookie_consent_preferences_bubble.html.twig');
            self::assertNull($resolver->resolve('modal'), 'Modal slot off: never asked');
            $stack->pop();

            self::assertSame(2, substr_count($html, 'src="/images/bubble-' . $locale . '.webp"'), $locale);
            self::assertStringNotContainsString($locale === 'es' ? 'bubble-en' : 'bubble-es', $html, 'No answer leaks from the previous request');
            self::assertStringContainsString('nowo-cookie-consent__illustration-frame--motion-subtle', $html);
            self::assertStringNotContainsString('style=', $html);
        }

        self::assertSame(4, $provider->calls, 'Once per slot per request');
    }
}
