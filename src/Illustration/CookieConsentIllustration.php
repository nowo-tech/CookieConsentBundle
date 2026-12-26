<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Illustration;

use InvalidArgumentException;

use function implode;
use function in_array;
use function mb_strlen;
use function parse_url;
use function preg_match;
use function rawurldecode;
use function sprintf;
use function strip_tags;
use function strlen;
use function strpos;
use function strrpos;
use function strtolower;
use function substr;

/**
 * One picture for the preferences bubble or the consent modal header (2.2), validated on construction.
 *
 * - `src` and `srcDark` are same-origin relative paths (`/images/cookie.webp`, never `//host` or `/\host`) or
 *   `https://` URLs, at most 2048 characters; their extension (query string and fragment ignored, percent-decoded,
 *   case-insensitive) is `.webp`, `.avif`, `.png` or `.svg`. That an https URL is on the current request origin is
 *   checked when the bundle renders it (the value object does not know the request).
 * - `width` and `height` are equal (square only), between 16 and 1024: they reserve the aspect ratio (no layout
 *   shift); the displayed size comes from the bundle CSS.
 * - `alt` is plain text of at most 160 characters; it is ignored for the bubble (the button already has its label).
 * - `ornament` is an optional decorative SVG stacked over the picture: same URL rules, `.svg` only. An invalid ornament
 *   never fails the picture: it is dropped ({@see self::$ornament} is null and {@see self::$ornamentRejected} true),
 *   and the bundle logs one warning for it.
 */
final readonly class CookieConsentIllustration
{
    public const MAX_URL_LENGTH = 2048;
    public const MIN_SIZE       = 16;
    public const MAX_SIZE       = 1024;
    public const MAX_ALT_LENGTH = 160;

    /** @var list<string> */
    public const IMAGE_EXTENSIONS = ['webp', 'avif', 'png', 'svg'];

    /** @var list<string> */
    public const ORNAMENT_EXTENSIONS = ['svg'];

    /**
     * Same-origin relative path: one leading slash, not followed by another slash or a backslash; printable ASCII
     * without backslash and without the markup characters " ' < > ` (defence in depth: Twig escapes the attribute too).
     */
    private const RELATIVE_PATH = '~\A/(?![/\\\\])[\x21\x23-\x26\x28-\x3B\x3D\x3F-\x5B\x5D-\x5F\x61-\x7E]*\z~';

    /** Absolute https URL: printable ASCII without backslash and without " ' < > ` (as RELATIVE_PATH). */
    private const HTTPS_URL = '~\Ahttps://[\x21\x23-\x26\x28-\x3B\x3D\x3F-\x5B\x5D-\x5F\x61-\x7E]+\z~i';

    /** The decorative SVG layer, or null (none given, or dropped because invalid). */
    public ?string $ornament;

    /** Whether an ornament was given and dropped because it broke the URL rules. */
    public bool $ornamentRejected;

    /**
     * @param string $src the picture URL
     * @param string|null $srcDark optional dark-theme variant
     * @param string $alt alternative text ('' = decorative); ignored for the bubble
     * @param int $width intrinsic width (equal to the height)
     * @param int $height intrinsic height (equal to the width)
     * @param string|null $ornament optional decorative SVG layer stacked over the picture
     *
     * @throws InvalidArgumentException When src, srcDark, alt or the size break the rules above
     */
    public function __construct(
        public string $src,
        public ?string $srcDark,
        public string $alt,
        public int $width,
        public int $height,
        ?string $ornament = null,
    ) {
        self::assertUrl($src, self::IMAGE_EXTENSIONS, 'src');
        if ($srcDark !== null) {
            self::assertUrl($srcDark, self::IMAGE_EXTENSIONS, 'srcDark');
        }
        self::assertSize($width, $height);
        self::assertAlt($alt);

        $rejected = false;
        if ($ornament !== null) {
            try {
                self::assertUrl($ornament, self::ORNAMENT_EXTENSIONS, 'ornament');
            } catch (InvalidArgumentException) {
                $ornament = null;
                $rejected = true;
            }
        }
        $this->ornament         = $ornament;
        $this->ornamentRejected = $rejected;
    }

    /**
     * The same picture without its ornament (used when the ornament is on another origin).
     *
     * @return self A copy whose ornament is null
     */
    public function withoutOrnament(): self
    {
        return new self($this->src, $this->srcDark, $this->alt, $this->width, $this->height);
    }

    /**
     * The picture URLs: the picture and, when given, its dark variant (not the ornament).
     *
     * @return list<string>
     */
    public function imageUrls(): array
    {
        return $this->srcDark !== null ? [$this->src, $this->srcDark] : [$this->src];
    }

    /**
     * Validates one illustration URL.
     *
     * @param string $url the URL to check
     * @param list<string> $extensions allowed lowercase extensions
     * @param string $field field name for the message (never the value: it may be logged)
     *
     * @throws InvalidArgumentException When the URL breaks the rules
     */
    public static function assertUrl(string $url, array $extensions, string $field): void
    {
        if ($url === '' || strlen($url) > self::MAX_URL_LENGTH) {
            throw new InvalidArgumentException(sprintf('Illustration %s must be 1 to %d characters long.', $field, self::MAX_URL_LENGTH));
        }

        if (preg_match(self::RELATIVE_PATH, $url) === 1) {
            $path = $url;
        } elseif (preg_match(self::HTTPS_URL, $url) === 1) {
            $parts = parse_url($url);
            if (
                $parts === false
                || strtolower($parts['scheme'] ?? '') !== 'https'
                || ($parts['host'] ?? '') === ''
                || isset($parts['user'])
                || isset($parts['pass'])
            ) {
                throw new InvalidArgumentException(sprintf('Illustration %s must be a same-origin path or an https URL.', $field));
            }
            $path = $parts['path'] ?? '';
        } else {
            throw new InvalidArgumentException(sprintf('Illustration %s must be a same-origin path or an https URL.', $field));
        }

        if (!in_array(self::extensionOf($path), $extensions, true)) {
            throw new InvalidArgumentException(sprintf('Illustration %s must end in .%s.', $field, implode(', .', $extensions)));
        }
    }

    /**
     * Whether a validated URL is on the given origin: a relative path always is; an https URL must have the same
     * scheme, host and port as the origin.
     *
     * @param string $url a URL that passed {@see self::assertUrl()}
     * @param string|null $origin the current request origin (`https://example.com[:port]`), null when unknown
     *
     * @return bool True when same-origin
     */
    public static function isSameOrigin(string $url, ?string $origin): bool
    {
        if (preg_match(self::RELATIVE_PATH, $url) === 1) {
            return true;
        }

        if ($origin === null || $origin === '') {
            return false;
        }

        $target  = parse_url($url);
        $current = parse_url($origin);
        if ($target === false || $current === false) {
            return false;
        }

        $scheme = strtolower($current['scheme'] ?? '');

        return strtolower($target['scheme'] ?? '') === $scheme
            && strtolower($target['host'] ?? '') === strtolower($current['host'] ?? '')
            && ($target['port'] ?? self::defaultPort($scheme)) === ($current['port'] ?? self::defaultPort($scheme));
    }

    private static function defaultPort(string $scheme): int
    {
        return $scheme === 'https' ? 443 : 80;
    }

    /**
     * Lowercase extension of the path after dropping the query string and the fragment and percent-decoding it once.
     * Control characters, NUL and backslashes after decoding give no extension (refused).
     */
    private static function extensionOf(string $path): string
    {
        foreach (['?', '#'] as $cut) {
            $position = strpos($path, $cut);
            if ($position !== false) {
                $path = substr($path, 0, $position);
            }
        }

        $decoded = rawurldecode($path);
        if (preg_match('~[\x00-\x1F\x7F\\\\]~', $decoded) === 1) {
            return '';
        }

        $slash = strrpos($decoded, '/');
        $name  = $slash === false ? $decoded : substr($decoded, $slash + 1);
        $dot   = strrpos($name, '.');

        return $dot === false || $dot === 0 ? '' : strtolower(substr($name, $dot + 1));
    }

    private static function assertSize(int $width, int $height): void
    {
        if ($width < self::MIN_SIZE || $width > self::MAX_SIZE || $height < self::MIN_SIZE || $height > self::MAX_SIZE) {
            throw new InvalidArgumentException(sprintf('Illustration width and height must be between %d and %d.', self::MIN_SIZE, self::MAX_SIZE));
        }

        if ($width !== $height) {
            throw new InvalidArgumentException('Illustration width and height must be equal (square only).');
        }
    }

    private static function assertAlt(string $alt): void
    {
        if (mb_strlen($alt, 'UTF-8') > self::MAX_ALT_LENGTH) {
            throw new InvalidArgumentException(sprintf('Illustration alt must be at most %d characters.', self::MAX_ALT_LENGTH));
        }

        if (preg_match('//u', $alt) !== 1 || preg_match('~[\x00-\x1F\x7F]~', $alt) === 1 || strip_tags($alt) !== $alt) {
            throw new InvalidArgumentException('Illustration alt must be plain text.');
        }
    }
}
