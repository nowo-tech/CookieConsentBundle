<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Template;

use Nowo\CookieConsentBundle\Config\PreferencesBubbleIconSanitizer;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustration;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

use function dirname;
use function file_get_contents;
use function preg_match;
use function preg_match_all;
use function strlen;
use function substr_count;
use function trim;

/**
 * 2.2: markup of the bubble and modal illustrations (contract §5, Revision 1): stable hooks, sizes that reserve the
 * aspect ratio, the decorative bubble picture, the lazy dark variant and ornament, motion class, no inline style; and
 * the redrawn default bubble icon.
 */
final class IllustrationTemplateTest extends TestCase
{
    private const VIEWS = __DIR__ . '/../../../src/Resources/views';

    public function testBubblePictureWithDarkVariantAndOrnament(): void
    {
        $html = $this->renderBubble(new CookieConsentIllustration('/img/b.webp', '/img/b-dark.webp', 'ignored for the bubble', 192, 192, '/img/snow.svg'));

        self::assertStringContainsString('data-nowo-cc-illustration="bubble"', $html);
        self::assertStringContainsString('nowo-cookie-consent__illustration-frame--has-dark', $html);
        self::assertMatchesRegularExpression('~<img class="nowo-cookie-consent__preferences-bubble-img" data-nowo-cc-illustration-part="image" src="/img/b.webp" width="192" height="192" alt="" loading="lazy" decoding="async" fetchpriority="low">~', $html);
        self::assertMatchesRegularExpression('~<img class="nowo-cookie-consent__preferences-bubble-img nowo-cookie-consent__preferences-bubble-img--dark" data-nowo-cc-illustration-part="image-dark" src="/img/b-dark.webp" width="192" height="192" alt="" loading="lazy"~', $html);
        self::assertMatchesRegularExpression('~<img class="nowo-cookie-consent__illustration-ornament" data-nowo-cc-illustration-part="ornament" src="/img/snow.svg" width="192" height="192" alt="" aria-hidden="true" loading="lazy" decoding="async">~', $html);
        self::assertStringNotContainsString('ignored for the bubble', $html, 'The bubble picture is decorative: the button carries the label');
        self::assertStringNotContainsString('<svg', $html);
        self::assertStringNotContainsString('style=', $html);
        // The bubble stays a clear, labelled button: withdrawing consent is as easy as giving it.
        self::assertMatchesRegularExpression('~<button type="button"\s+class="nowo-cookie-consent__preferences-bubble[^"]*"\s+data-nowo-open-consent\s+aria-label="nowo_cookie_consent.preferences_bubble.label"~', $html);
        self::assertStringContainsString('<span class="nowo-cookie-consent__preferences-bubble-icon">', $html, 'The picture sits inside the accent ring');
    }

    public function testBubblePictureWithoutDarkVariantLoadsEagerlyAtLowPriority(): void
    {
        $html = $this->renderBubble(new CookieConsentIllustration('/img/b.webp', null, '', 192, 192));

        self::assertSame(1, substr_count($html, '<img '));
        self::assertStringNotContainsString('loading=', $html);
        self::assertStringContainsString('fetchpriority="low"', $html);
        self::assertStringNotContainsString('--has-dark', $html);
        self::assertStringNotContainsString('data-nowo-cc-illustration-part="ornament"', $html);
    }

    public function testPrecedencePictureThenCustomIconThenDefault(): void
    {
        $picture = new CookieConsentIllustration('/img/b.webp', null, '', 192, 192);
        $icon    = '<span class="nowo-cookie-consent__preferences-bubble-emoji" aria-hidden="true">X</span>';

        $withBoth = $this->renderBubble($picture, $icon);
        self::assertStringContainsString('data-nowo-cc-illustration="bubble"', $withBoth);
        self::assertStringNotContainsString('preferences-bubble-emoji', $withBoth);

        $iconOnly = $this->renderBubble(null, $icon);
        self::assertStringContainsString('preferences-bubble-emoji', $iconOnly);
        self::assertStringNotContainsString('data-nowo-cc-illustration', $iconOnly);

        $default = $this->renderBubble(null, null);
        self::assertStringContainsString('<svg class="nowo-cookie-consent__preferences-bubble-svg"', $default);
        self::assertStringNotContainsString('data-nowo-cc-illustration', $default);
    }

    public function testMotionSubtleMarksOnlyTheBubbleFrameAndNeverRevealsOnLoad(): void
    {
        $picture = new CookieConsentIllustration('/img/b.webp', null, '', 192, 192);

        self::assertStringContainsString('nowo-cookie-consent__illustration-frame--motion-subtle', $this->renderBubble($picture, null, 'subtle'));
        self::assertStringNotContainsString('--motion-subtle', $this->renderBubble($picture, null, 'none'));
        self::assertStringNotContainsString('is-revealed', $this->renderBubble($picture, null, 'subtle'), 'The script adds is-revealed after the choice');

        $modal = $this->twig()->render('_illustration.html.twig', ['illustration' => $picture, 'slot' => 'modal', 'motion' => 'subtle']);
        self::assertStringNotContainsString('--motion-subtle', $modal);
    }

    public function testModalPictureUsesItsAltAndLoadsLazily(): void
    {
        $html = $this->twig()->render('_illustration.html.twig', [
            'illustration' => new CookieConsentIllustration('/img/m.webp', '/img/m-dark.webp', 'A "cookie" jar & co', 336, 336),
            'slot'         => 'modal',
            'motion'       => 'none',
        ]);

        self::assertStringContainsString('data-nowo-cc-illustration="modal"', $html);
        self::assertStringContainsString('<img class="nowo-cookie-consent__illustration" data-nowo-cc-illustration-part="image" src="/img/m.webp" width="336" height="336" alt="A &quot;cookie&quot; jar &amp; co" loading="lazy" decoding="async">', $html);
        self::assertStringContainsString('data-nowo-cc-illustration-part="image-dark" src="/img/m-dark.webp" width="336" height="336" alt="A &quot;cookie&quot; jar &amp; co" loading="lazy"', $html);
        self::assertStringNotContainsString('fetchpriority', $html);
        self::assertStringNotContainsString('style=', $html);
    }

    public function testBothModalTemplatesPlaceThePictureBeforeTheTitleInStep(): void
    {
        foreach (['cookie_consent.html.twig', 'cookie_consent.tailwind.html.twig'] as $template) {
            $source = (string) file_get_contents(self::VIEWS . '/' . $template);

            self::assertStringContainsString("{% set modal_illustration = nowo_cookie_consent_illustration_modal_enabled() ? nowo_cookie_consent_illustration('modal') : null %}", $source, $template);
            // Banner step (two-step) and one-step first layer: the picture right before the title.
            self::assertSame(2, preg_match_all("~\\{\\{ include\\('@NowoCookieConsentBundle/_illustration\\.html\\.twig', \\{illustration: modal_illustration, slot: 'modal', motion: 'none'\\}, with_context: false\\) \\}\\}\\{% endif %\\}\\n\\s+<h[25] id=\"nowoCookieConsentTitle\"~", $source), $template);
            self::assertSame(2, substr_count($source, 'nowo-cookie-consent__header--illustrated'), $template);
            // Theme classes rendered by the server too, so the dark switch is right before the script runs.
            self::assertStringContainsString('nowo-cookie-consent--theme-{{ nowo_cookie_consent_color_theme() }}{% if nowo_cookie_consent_dark_mode() %} nowo-cookie-consent--dark-mode{% endif %}', $source, $template);
            self::assertStringNotContainsString('style=', $source, $template);
        }
    }

    public function testTheDefaultIconIsAHandDrawnCookieTheSanitizerKeepsAsIs(): void
    {
        $svg = trim((string) file_get_contents(self::VIEWS . '/_preferences_bubble_icon_default.html.twig'));

        self::assertLessThan(1024, strlen($svg));
        self::assertSame($svg, PreferencesBubbleIconSanitizer::sanitize($svg), 'Every element and attribute is on the allow-list');
        self::assertStringContainsString('viewBox="0 0 24 24"', $svg);
        self::assertStringContainsString('aria-hidden="true" focusable="false"', $svg);
        self::assertStringContainsString('fill="currentColor" fill-rule="evenodd"', $svg);
        self::assertSame(1, preg_match('~ d="([^"]+)"~', $svg, $match));
        // One rim (with the bite) and five chips cut out.
        self::assertSame(6, substr_count($match[1], 'Z'));
        self::assertSame(3, substr_count($match[1], ' 0 0 0 '), 'Three concave scallops: the bite');
        // Snapshot of the drawing: a change of the shipped icon is deliberate.
        self::assertSame((string) file_get_contents(dirname(__DIR__, 2) . '/Fixtures/bubble_icon/default.svg'), $svg . "\n");
    }

    private function renderBubble(?CookieConsentIllustration $illustration, ?string $icon = null, string $motion = 'none'): string
    {
        return $this->twig($illustration, $icon, $motion)->render('cookie_consent_preferences_bubble.html.twig');
    }

    private function twig(?CookieConsentIllustration $illustration = null, ?string $icon = null, string $motion = 'none'): Environment
    {
        $loader = new FilesystemLoader(self::VIEWS);
        $loader->addPath(self::VIEWS, 'NowoCookieConsentBundle');
        $twig = new Environment($loader, ['strict_variables' => true]);

        $twig->addFunction(new TwigFunction('nowo_cookie_consent_preferences_bubble_position', static fn (): string => 'bottom-right'));
        $twig->addFunction(new TwigFunction('nowo_cookie_consent_preferences_bubble_border_color', static fn (): ?string => null));
        $twig->addFunction(new TwigFunction('nowo_cookie_consent_preferences_bubble_icon', static fn (): ?string => $icon));
        $twig->addFunction(new TwigFunction('nowo_cookie_consent_illustration', static fn (string $slot): ?CookieConsentIllustration => $slot === 'bubble' ? $illustration : null));
        $twig->addFunction(new TwigFunction('nowo_cookie_consent_illustration_motion', static fn (): string => $motion));
        $twig->addFilter(new TwigFilter('trans', static fn (string $id): string => $id));

        return $twig;
    }
}
