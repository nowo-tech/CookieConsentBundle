<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Illustration;

use InvalidArgumentException;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustration;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function str_repeat;
use function strlen;

/**
 * 2.2: the illustration value object validates every field on construction (contract §4, §7, Revision 1).
 */
final class CookieConsentIllustrationTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function acceptedUrls(): iterable
    {
        yield 'relative webp' => ['/images/cookie-bubble.webp'];
        yield 'relative avif' => ['/images/cookie.avif'];
        yield 'relative png' => ['/images/cookie.png'];
        yield 'relative svg' => ['/images/cookie.svg'];
        yield 'uppercase extension' => ['/images/COOKIE.WEBP'];
        yield 'query string ignored' => ['/images/cookie.webp?v=3'];
        yield 'fragment ignored' => ['/images/cookie.webp#x'];
        yield 'percent-encoded name' => ['/images/cookie%20bubble.webp'];
        yield 'https absolute' => ['https://example.com/images/cookie.webp'];
        yield 'https with port and query' => ['https://example.com:8443/images/cookie.png?v=1'];
    }

    #[DataProvider('acceptedUrls')]
    public function testAcceptsSameOriginPathsAndHttpsUrls(string $url): void
    {
        $illustration = new CookieConsentIllustration($url, null, '', 192, 192);

        self::assertSame($url, $illustration->src);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refusedUrls(): iterable
    {
        yield 'protocol-relative' => ['//evil.example/cookie.webp'];
        yield 'slash backslash' => ['/\\evil.example/cookie.webp'];
        yield 'backslash inside' => ['/images\\cookie.webp'];
        yield 'http scheme' => ['http://example.com/cookie.webp'];
        yield 'javascript scheme' => ['javascript:alert(1)//.svg'];
        yield 'data uri' => ['data:image/svg+xml,<svg/>.svg'];
        yield 'no leading slash' => ['images/cookie.webp'];
        yield 'empty' => [''];
        yield 'space' => ['/images/cookie bubble.webp'];
        yield 'non ascii' => ['/images/galleta-ñ.webp'];
        yield 'wrong extension' => ['/images/cookie.gif'];
        yield 'jpeg' => ['/images/cookie.jpg'];
        yield 'no extension' => ['/images/cookie'];
        yield 'extension only in query' => ['/images/cookie.php?x=.webp'];
        yield 'encoded NUL' => ['/images/cookie.php%00.webp'];
        yield 'encoded backslash' => ['/images/cookie%5c.webp'];
        yield 'dotfile' => ['/images/.webp'];
        yield 'double quote (relative)' => ['/images/a"onerror=x.webp'];
        yield 'single quote (relative)' => ["/images/a'b.webp"];
        yield 'less-than (relative)' => ['/images/<svg>.webp'];
        yield 'greater-than (relative)' => ['/images/a>b.webp'];
        yield 'backtick (relative)' => ['/images/a`b.webp'];
        yield 'double quote (https)' => ['https://example.com/a"b.webp'];
        yield 'single quote (https)' => ["https://example.com/a'b.webp"];
        yield 'less-than (https)' => ['https://example.com/<a.webp'];
        yield 'greater-than (https)' => ['https://example.com/a>.webp'];
        yield 'backtick (https)' => ['https://example.com/a`b.webp'];
        yield 'https userinfo' => ['https://user:pass@example.com/cookie.webp'];
        yield 'https no host' => ['https:///cookie.webp'];
        yield 'too long' => ['/' . str_repeat('a', 2044) . '.png'];
    }

    #[DataProvider('refusedUrls')]
    public function testRefusesUnsafeOrWrongUrls(string $url): void
    {
        $this->expectException(InvalidArgumentException::class);

        new CookieConsentIllustration($url, null, '', 192, 192);
    }

    #[DataProvider('refusedUrls')]
    public function testRefusesTheSameUrlsAsDarkVariant(string $url): void
    {
        $this->expectException(InvalidArgumentException::class);

        new CookieConsentIllustration('/images/cookie.webp', $url, '', 192, 192);
    }

    public function testAcceptsTheMaximumLength(): void
    {
        $url = '/' . str_repeat('a', 2043) . '.png';
        self::assertSame(2048, strlen($url));

        self::assertSame($url, (new CookieConsentIllustration($url, null, '', 192, 192))->src);
    }

    /**
     * @return iterable<string, array{int, int}>
     */
    public static function refusedSizes(): iterable
    {
        yield 'not square' => [192, 191];
        yield 'too small' => [15, 15];
        yield 'too large' => [1025, 1025];
        yield 'zero' => [0, 0];
        yield 'negative' => [-192, -192];
    }

    #[DataProvider('refusedSizes')]
    public function testRefusesNonSquareOrOutOfRangeSizes(int $width, int $height): void
    {
        $this->expectException(InvalidArgumentException::class);

        new CookieConsentIllustration('/images/cookie.webp', null, '', $width, $height);
    }

    public function testAcceptsTheSizeBounds(): void
    {
        self::assertSame(16, (new CookieConsentIllustration('/a.webp', null, '', 16, 16))->width);
        self::assertSame(1024, (new CookieConsentIllustration('/a.webp', null, '', 1024, 1024))->height);
    }

    public function testAcceptsA160CharacterAltAndRefuses161(): void
    {
        $alt = str_repeat('é', 160);
        self::assertSame($alt, (new CookieConsentIllustration('/a.webp', null, $alt, 336, 336))->alt);

        $this->expectException(InvalidArgumentException::class);
        new CookieConsentIllustration('/a.webp', null, str_repeat('a', 161), 336, 336);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refusedAlts(): iterable
    {
        yield 'markup' => ['<b>Cookie</b>'];
        yield 'script' => ['<script>alert(1)</script>'];
        yield 'newline' => ["A\ncookie"];
        yield 'invalid utf-8' => ["\xC3\x28"];
    }

    #[DataProvider('refusedAlts')]
    public function testRefusesAltThatIsNotPlainText(string $alt): void
    {
        $this->expectException(InvalidArgumentException::class);

        new CookieConsentIllustration('/a.webp', null, $alt, 336, 336);
    }

    public function testKeepsAValidSvgOrnament(): void
    {
        $illustration = new CookieConsentIllustration('/a.webp', '/a-dark.webp', 'A cookie', 336, 336, '/snow.svg');

        self::assertSame('/snow.svg', $illustration->ornament);
        self::assertFalse($illustration->ornamentRejected);
        self::assertSame(['/a.webp', '/a-dark.webp'], $illustration->imageUrls());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refusedOrnaments(): iterable
    {
        yield 'webp ornament' => ['/snow.webp'];
        yield 'png ornament' => ['/snow.png'];
        yield 'protocol-relative' => ['//evil.example/snow.svg'];
        yield 'http' => ['http://example.com/snow.svg'];
    }

    #[DataProvider('refusedOrnaments')]
    public function testDropsAnInvalidOrnamentButKeepsThePicture(string $ornament): void
    {
        $illustration = new CookieConsentIllustration('/a.webp', null, '', 192, 192, $ornament);

        self::assertSame('/a.webp', $illustration->src);
        self::assertNull($illustration->ornament);
        self::assertTrue($illustration->ornamentRejected);
    }

    public function testWithoutOrnamentKeepsEverythingElse(): void
    {
        $copy = (new CookieConsentIllustration('/a.webp', '/b.webp', 'Alt', 336, 336, '/snow.svg'))->withoutOrnament();

        self::assertSame(['/a.webp', '/b.webp', 'Alt', 336, 336, null, false], [$copy->src, $copy->srcDark, $copy->alt, $copy->width, $copy->height, $copy->ornament, $copy->ornamentRejected]);
    }

    /**
     * @return iterable<string, array{string, string|null, bool}>
     */
    public static function origins(): iterable
    {
        yield 'relative path' => ['/a.webp', 'https://example.com', true];
        yield 'relative path without request' => ['/a.webp', null, true];
        yield 'same origin' => ['https://example.com/a.webp', 'https://example.com', true];
        yield 'same origin, host case' => ['https://EXAMPLE.com/a.webp', 'https://example.com', true];
        yield 'explicit default port' => ['https://example.com:443/a.webp', 'https://example.com', true];
        yield 'other host' => ['https://cdn.example.com/a.webp', 'https://example.com', false];
        yield 'other port' => ['https://example.com:8443/a.webp', 'https://example.com', false];
        yield 'request over http' => ['https://example.com/a.webp', 'http://example.com', false];
        yield 'unknown origin' => ['https://example.com/a.webp', null, false];
        yield 'unparsable origin' => ['https://example.com/a.webp', 'https://', false];
    }

    #[DataProvider('origins')]
    public function testSameOriginCheck(string $url, ?string $origin, bool $expected): void
    {
        self::assertSame($expected, CookieConsentIllustration::isSameOrigin($url, $origin));
    }
}
