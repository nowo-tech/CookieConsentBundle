<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Illustration;

use InvalidArgumentException;
use Nowo\CookieConsentBundle\Config\ResolvedCookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustration;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationContext;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationResolver;
use Nowo\CookieConsentBundle\Illustration\CrossOriginIllustrationException;
use Nowo\CookieConsentBundle\Locale\LocaleResolver;
use Nowo\CookieConsentBundle\Tests\Support\ContextRecordingLogger;
use Nowo\CookieConsentBundle\Tests\Support\Illustration\SpyIllustrationProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\LogLevel;
use ReflectionClass;
use RuntimeException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

use function array_replace_recursive;
use function json_encode;

/**
 * 2.2: precedence, fallback with one warning, the call rule and the per-request memo (contract §4, Revision 1).
 */
final class CookieConsentIllustrationResolverTest extends TestCase
{
    /** @var array{motion: string, bubble: array<string, mixed>, modal: array<string, mixed>} */
    private const CONFIG = [
        'motion' => 'none',
        'bubble' => ['src' => null, 'src_dark' => null, 'ornament' => null, 'width' => 192, 'height' => 192],
        'modal'  => ['enabled' => false, 'src' => null, 'src_dark' => null, 'ornament' => null, 'alt' => '', 'width' => 336, 'height' => 336],
    ];

    private RequestStack $stack;

    private ContextRecordingLogger $logger;

    protected function setUp(): void
    {
        $this->stack  = new RequestStack();
        $this->logger = new ContextRecordingLogger();
        $this->stack->push(Request::create('https://example.com/'));
    }

    public function testNoProviderAndNoConfigGivesNoPicture(): void
    {
        $resolver = $this->resolver([]);

        self::assertNull($resolver->resolve('bubble'));
        self::assertNull($resolver->resolve('modal'));
        self::assertSame([], $this->logger->records);
    }

    public function testConfigPictureForBothSlotsTheBubbleAltIsAlwaysEmpty(): void
    {
        $resolver = $this->resolver([
            'bubble' => ['src' => '/img/b.webp', 'src_dark' => '/img/b-dark.webp', 'ornament' => '/img/snow.svg'],
            'modal'  => ['enabled' => true, 'src' => '/img/m.webp', 'alt' => 'A cookie jar'],
        ]);

        $bubble = $resolver->resolve('bubble');
        self::assertInstanceOf(CookieConsentIllustration::class, $bubble);
        self::assertSame(['/img/b.webp', '/img/b-dark.webp', '', 192, '/img/snow.svg'], [$bubble->src, $bubble->srcDark, $bubble->alt, $bubble->width, $bubble->ornament]);

        $modal = $resolver->resolve('modal');
        self::assertInstanceOf(CookieConsentIllustration::class, $modal);
        self::assertSame(['/img/m.webp', null, 'A cookie jar', 336], [$modal->src, $modal->srcDark, $modal->alt, $modal->width]);
    }

    public function testTheProviderComesBeforeTheConfigWithItsOwnOrnamentOnly(): void
    {
        $provider = new SpyIllustrationProvider(static fn (): CookieConsentIllustration => new CookieConsentIllustration('/host/b.webp', null, '', 192, 192));
        $resolver = $this->resolver(['bubble' => ['src' => '/img/b.webp', 'ornament' => '/img/snow.svg']], $provider);

        $bubble = $resolver->resolve('bubble');

        self::assertSame('/host/b.webp', $bubble?->src);
        self::assertNull($bubble->ornament, 'Never mixed with the config ornament');
    }

    public function testAProviderWithNoOpinionFallsBackToTheConfigWithoutWarning(): void
    {
        $provider = new SpyIllustrationProvider(static fn (): ?CookieConsentIllustration => null);
        $resolver = $this->resolver(['bubble' => ['src' => '/img/b.webp']], $provider);

        self::assertSame('/img/b.webp', $resolver->resolve('bubble')?->src);
        self::assertSame([], $this->logger->records);
    }

    public function testAThrowingProviderFallsBackAndLogsOneWarningWithClassAndSlotOnly(): void
    {
        $provider = new SpyIllustrationProvider(static function (): never {
            throw new RuntimeException('secret https://evil.example/leak.webp');
        });
        $resolver = $this->resolver(['bubble' => ['src' => '/img/b.webp']], $provider);

        self::assertSame('/img/b.webp', $resolver->resolve('bubble')?->src);

        self::assertCount(1, $this->logger->records);
        $record = $this->logger->records[0];
        self::assertSame(LogLevel::WARNING, $record['level']);
        self::assertSame(['slot' => 'bubble', 'part' => 'image', 'exception' => RuntimeException::class], $record['context']);
        $logged = $record['message'] . json_encode($record['context']);
        self::assertStringNotContainsString('secret', $logged);
        self::assertStringNotContainsString('evil.example', $logged);
        self::assertStringNotContainsString('/img/b.webp', $logged);
    }

    public function testAThrowingProviderWithoutConfigGivesNoPictureAndNeverBreaks(): void
    {
        $provider = new SpyIllustrationProvider(static function (): never {
            throw new RuntimeException('boom');
        });

        self::assertNull($this->resolver([], $provider)->resolve('bubble'));
        self::assertCount(1, $this->logger->records);
    }

    public function testAnInvalidIllustrationBuiltByTheProviderFallsBack(): void
    {
        $provider = new SpyIllustrationProvider(static fn (): CookieConsentIllustration => new CookieConsentIllustration('//evil.example/x.webp', null, '', 192, 192));
        $resolver = $this->resolver(['bubble' => ['src' => '/img/b.webp']], $provider);

        self::assertSame('/img/b.webp', $resolver->resolve('bubble')?->src);
        self::assertSame(InvalidArgumentException::class, $this->logger->records[0]['context']['exception']);
    }

    public function testACrossOriginProviderPictureFallsBackWithoutLoggingTheUrl(): void
    {
        $provider = new SpyIllustrationProvider(static fn (): CookieConsentIllustration => new CookieConsentIllustration('https://cdn.example.net/b.webp', null, '', 192, 192));
        $resolver = $this->resolver(['bubble' => ['src' => '/img/b.webp']], $provider);

        self::assertSame('/img/b.webp', $resolver->resolve('bubble')?->src);
        self::assertCount(1, $this->logger->records);
        self::assertSame(CrossOriginIllustrationException::class, $this->logger->records[0]['context']['exception']);
        self::assertStringNotContainsString('cdn.example.net', (string) json_encode($this->logger->records));
    }

    public function testACrossOriginDarkVariantFallsBackToo(): void
    {
        $provider = new SpyIllustrationProvider(static fn (): CookieConsentIllustration => new CookieConsentIllustration('/host/b.webp', 'https://cdn.example.net/d.webp', '', 192, 192));

        self::assertNull($this->resolver([], $provider)->resolve('bubble'));
        self::assertSame(CrossOriginIllustrationException::class, $this->logger->records[0]['context']['exception']);
    }

    public function testASameOriginHttpsPictureIsKept(): void
    {
        $provider = new SpyIllustrationProvider(static fn (): CookieConsentIllustration => new CookieConsentIllustration('https://example.com/b.webp', null, '', 192, 192));

        self::assertSame('https://example.com/b.webp', $this->resolver([], $provider)->resolve('bubble')?->src);
        self::assertSame([], $this->logger->records);
    }

    public function testACrossOriginConfigPictureGivesNoPicture(): void
    {
        $resolver = $this->resolver(['bubble' => ['src' => 'https://cdn.example.net/b.webp']]);

        self::assertNull($resolver->resolve('bubble'));
        self::assertSame(CrossOriginIllustrationException::class, $this->logger->records[0]['context']['exception']);
    }

    public function testACrossOriginOrnamentIsDroppedAndThePictureKept(): void
    {
        $provider = new SpyIllustrationProvider(static fn (): CookieConsentIllustration => new CookieConsentIllustration('/host/b.webp', null, '', 192, 192, 'https://cdn.example.net/snow.svg'));

        $bubble = $this->resolver([], $provider)->resolve('bubble');

        self::assertSame('/host/b.webp', $bubble?->src);
        self::assertNull($bubble->ornament);
        self::assertSame(['slot' => 'bubble', 'part' => 'ornament', 'exception' => CrossOriginIllustrationException::class], $this->logger->records[0]['context']);
    }

    public function testANonSvgOrnamentIsDroppedAndThePictureKept(): void
    {
        $provider = new SpyIllustrationProvider(static fn (): CookieConsentIllustration => new CookieConsentIllustration('/host/m.webp', null, 'Alt', 336, 336, '/host/snow.webp'));

        $modal = $this->resolver(['modal' => ['enabled' => true]], $provider)->resolve('modal');

        self::assertSame('/host/m.webp', $modal?->src);
        self::assertNull($modal->ornament);
        self::assertCount(1, $this->logger->records);
        self::assertSame(['slot' => 'modal', 'part' => 'ornament', 'exception' => InvalidArgumentException::class], $this->logger->records[0]['context']);
    }

    public function testTheProviderIsCalledAtMostOncePerSlotPerRequest(): void
    {
        $provider = new SpyIllustrationProvider(static fn (CookieConsentIllustrationContext $context): CookieConsentIllustration => new CookieConsentIllustration('/host/' . $context->slot . '.webp', null, '', 192, 192));
        $resolver = $this->resolver(['modal' => ['enabled' => true]], $provider);

        $first = $resolver->resolve('bubble');
        self::assertSame($first, $resolver->resolve('bubble'));
        $resolver->resolve('modal');
        $resolver->resolve('modal');

        self::assertSame(['bubble', 'modal'], [$provider->contexts[0]->slot, $provider->contexts[1]->slot]);
        self::assertCount(2, $provider->contexts);
        $request = $this->stack->getMainRequest();
        self::assertSame($first, $request?->attributes->get(CookieConsentIllustrationResolver::MEMO_ATTRIBUTE . 'bubble'));
    }

    public function testANoPictureAnswerIsMemoisedToo(): void
    {
        $provider = new SpyIllustrationProvider(static fn (): ?CookieConsentIllustration => null);
        $resolver = $this->resolver([], $provider);

        self::assertNull($resolver->resolve('bubble'));
        self::assertNull($resolver->resolve('bubble'));
        self::assertCount(1, $provider->contexts);
    }

    public function testTheProviderIsNeverAskedForTheModalWhenTheSlotIsOff(): void
    {
        $provider = new SpyIllustrationProvider(static fn (): CookieConsentIllustration => new CookieConsentIllustration('/host/m.webp', null, '', 336, 336));
        $resolver = $this->resolver(['modal' => ['enabled' => false, 'src' => '/img/m.webp']], $provider);

        self::assertNull($resolver->resolve('modal'));
        self::assertSame([], $provider->contexts);
        self::assertFalse($resolver->isModalEnabled());
    }

    public function testAnUnknownSlotGivesNothingAndAsksNobody(): void
    {
        $provider = new SpyIllustrationProvider(static fn (): ?CookieConsentIllustration => null);

        self::assertNull($this->resolver([], $provider)->resolve('footer'));
        self::assertSame([], $provider->contexts);
    }

    public function testTheContextCarriesTheResolvedLocaleAndProfile(): void
    {
        $request = Request::create('https://example.com/?locale=es');
        $config  = new CookieConsentConfig();
        $config->setName('shop');
        $request->attributes->set('nowo_cookie_consent_config', new ResolvedCookieConsentConfig($config, null));
        $this->stack->pop();
        $this->stack->push($request);
        $provider = new SpyIllustrationProvider(static fn (): ?CookieConsentIllustration => null);

        $this->resolver([], $provider)->resolve('bubble');

        self::assertSame(['bubble', 'es', 'shop'], [$provider->contexts[0]->slot, $provider->contexts[0]->locale, $provider->contexts[0]->profile]);
    }

    public function testWithoutARequestItResolvesWithTheDefaultLocaleAndNoMemo(): void
    {
        $this->stack->pop();
        $provider = new SpyIllustrationProvider(static fn (): CookieConsentIllustration => new CookieConsentIllustration('/host/b.webp', null, '', 192, 192));
        $resolver = $this->resolver([], $provider);

        self::assertSame('/host/b.webp', $resolver->resolve('bubble')?->src);
        self::assertSame('en', $provider->contexts[0]->locale);
        self::assertNull($provider->contexts[0]->profile);
    }

    public function testWorkerModeTwoRequestsOnOneResolverNeverShareAnAnswer(): void
    {
        $provider = new SpyIllustrationProvider(static fn (CookieConsentIllustrationContext $context): CookieConsentIllustration => new CookieConsentIllustration('/host/' . $context->locale . '.webp', null, '', 192, 192));
        $resolver = $this->resolver([], $provider);
        $this->stack->pop();

        $alice = Request::create('https://example.com/?locale=es');
        $this->stack->push($alice);
        self::assertSame('/host/es.webp', $resolver->resolve('bubble')?->src);
        $this->stack->pop();

        $bob = Request::create('https://example.com/?locale=en');
        $this->stack->push($bob);
        self::assertSame('/host/en.webp', $resolver->resolve('bubble')->src);
        $this->stack->pop();

        $this->stack->push(Request::create('https://example.com/?locale=es'));
        self::assertSame('/host/es.webp', $resolver->resolve('bubble')->src);

        self::assertCount(3, $provider->contexts, 'One call per request: nothing kept between requests');
        $memo = CookieConsentIllustrationResolver::MEMO_ATTRIBUTE . 'bubble';
        self::assertSame('/host/es.webp', $alice->attributes->get($memo)?->src);
        self::assertSame('/host/en.webp', $bob->attributes->get($memo)?->src);
    }

    public function testTheResolverHoldsNoMutableState(): void
    {
        $class = new ReflectionClass(CookieConsentIllustrationResolver::class);

        self::assertTrue($class->isReadOnly());
        foreach ($class->getProperties() as $property) {
            self::assertTrue($property->isReadOnly(), $property->getName());
        }
    }

    public function testMotionOption(): void
    {
        self::assertSame('none', $this->resolver([])->motion());
        self::assertSame('subtle', $this->resolver(['motion' => 'subtle'])->motion());
        self::assertSame('none', (new CookieConsentIllustrationResolver($this->stack, $this->locales()))->motion());
    }

    /**
     * @param array<string, mixed> $override
     */
    private function resolver(array $override, ?SpyIllustrationProvider $provider = null): CookieConsentIllustrationResolver
    {
        /** @var array{motion: string, bubble: array<string, mixed>, modal: array<string, mixed>} $config */
        $config = array_replace_recursive(self::CONFIG, $override);

        return new CookieConsentIllustrationResolver($this->stack, $this->locales(), $config, $provider, $this->logger);
    }

    private function locales(): LocaleResolver
    {
        return new LocaleResolver(['en', 'es'], 'en', false, $this->stack);
    }
}
