<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Twig;

use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationResolver;
use Nowo\CookieConsentBundle\Locale\LocaleResolver;
use Nowo\CookieConsentBundle\Twig\CookieConsentIllustrationTwigExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\TwigFunction;

use function array_map;

final class CookieConsentIllustrationTwigExtensionTest extends TestCase
{
    public function testExposesTheResolver(): void
    {
        $stack = new RequestStack();
        $stack->push(Request::create('https://example.com/'));
        $extension = new CookieConsentIllustrationTwigExtension(new CookieConsentIllustrationResolver(
            $stack,
            new LocaleResolver(['en'], 'en', false, $stack),
            [
                'motion' => 'subtle',
                'bubble' => ['src' => '/b.webp', 'src_dark' => null, 'ornament' => null, 'width' => 192, 'height' => 192],
                'modal'  => ['enabled' => true, 'src' => null, 'src_dark' => null, 'ornament' => null, 'alt' => '', 'width' => 336, 'height' => 336],
            ],
        ));

        self::assertSame(
            ['nowo_cookie_consent_illustration', 'nowo_cookie_consent_illustration_modal_enabled', 'nowo_cookie_consent_illustration_motion'],
            array_map(static fn (TwigFunction $function): string => $function->getName(), $extension->getFunctions()),
        );
        self::assertSame('/b.webp', $extension->getIllustration('bubble')?->src);
        self::assertNull($extension->getIllustration('modal'));
        self::assertTrue($extension->isModalEnabled());
        self::assertSame('subtle', $extension->getMotion());
    }
}
