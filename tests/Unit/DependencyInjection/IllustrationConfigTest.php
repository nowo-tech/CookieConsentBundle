<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\DependencyInjection;

use Nowo\CookieConsentBundle\DependencyInjection\Configuration;
use Nowo\CookieConsentBundle\DependencyInjection\NowoCookieConsentExtension;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustration;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationContext;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationProviderInterface;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationResolver;
use Nowo\CookieConsentBundle\Illustration\CrossOriginIllustrationException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

use function str_repeat;

/**
 * 2.2: the `illustration` configuration node and its wiring (contract §3, Revision 1).
 */
final class IllustrationConfigTest extends TestCase
{
    public function testDefaultsAreOffAndSizesAre3x(): void
    {
        $config = $this->process([]);

        self::assertSame([
            'provider' => null,
            'motion'   => 'none',
            'bubble'   => ['src' => null, 'src_dark' => null, 'ornament' => null, 'width' => 192, 'height' => 192],
            'modal'    => ['enabled' => false, 'src' => null, 'src_dark' => null, 'ornament' => null, 'alt' => '', 'width' => 336, 'height' => 336],
        ], $config['illustration']);
    }

    public function testAcceptsAFullConfiguration(): void
    {
        $config = $this->process([
            'provider' => 'app.season_illustrations',
            'motion'   => 'subtle',
            'bubble'   => ['src' => '/images/cookie-bubble.webp', 'src_dark' => '/images/cookie-bubble-dark.webp', 'ornament' => '/images/snow.svg'],
            'modal'    => ['enabled' => true, 'src' => 'https://example.com/images/jar.avif', 'alt' => 'A cookie jar', 'width' => 512, 'height' => 512],
        ]);

        self::assertSame('subtle', $config['illustration']['motion']);
        self::assertSame('/images/snow.svg', $config['illustration']['bubble']['ornament']);
        self::assertSame(512, $config['illustration']['modal']['width']);
    }

    public function testEmptyStringsMeanNoPictureAndSizesAloneAreAccepted(): void
    {
        $config = $this->process([
            'bubble' => ['src' => '', 'src_dark' => '', 'ornament' => '', 'width' => 256, 'height' => 256],
        ]);

        self::assertSame('', $config['illustration']['bubble']['src']);
        self::assertSame(256, $config['illustration']['bubble']['width']);
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function invalidConfigurations(): iterable
    {
        yield 'protocol-relative src' => [['bubble' => ['src' => '//evil.example/b.webp']]];
        yield 'backslash src' => [['bubble' => ['src' => '/\\evil.example/b.webp']]];
        yield 'http src' => [['modal' => ['src' => 'http://example.com/m.webp']]];
        yield 'gif src' => [['bubble' => ['src' => '/b.gif']]];
        yield 'bad dark variant' => [['bubble' => ['src' => '/b.webp', 'src_dark' => '/b-dark.jpg']]];
        yield 'png ornament' => [['bubble' => ['src' => '/b.webp', 'ornament' => '/snow.png']]];
        yield 'not square' => [['modal' => ['src' => '/m.webp', 'width' => 336, 'height' => 300]]];
        yield 'too small' => [['bubble' => ['width' => 8, 'height' => 8]]];
        yield 'too large' => [['modal' => ['width' => 2048, 'height' => 2048]]];
        yield 'alt too long' => [['modal' => ['enabled' => true, 'src' => '/m.webp', 'alt' => str_repeat('a', 161)]]];
        yield 'alt markup' => [['modal' => ['enabled' => true, 'src' => '/m.webp', 'alt' => '<b>x</b>']]];
        yield 'unknown motion' => [['motion' => 'bouncy']];
        yield 'numeric src' => [['bubble' => ['src' => 123]]];
        yield 'bubble has no alt' => [['bubble' => ['alt' => 'x']]];
    }

    /**
     * @param array<string, mixed> $illustration
     */
    #[DataProvider('invalidConfigurations')]
    public function testRefusesInvalidValuesAtBuildTime(array $illustration): void
    {
        $this->expectException(InvalidConfigurationException::class);

        $this->process($illustration);
    }

    public function testTheExtensionPassesTheConfigToTheResolverAndAliasesTheProvider(): void
    {
        $container = new ContainerBuilder();
        (new NowoCookieConsentExtension())->load([[
            'illustration' => ['provider' => ' app.season_illustrations ', 'motion' => 'subtle', 'bubble' => ['src' => '/b.webp']],
        ]], $container);

        $parameter = $container->getParameter('nowo_cookie_consent.illustration');
        self::assertIsArray($parameter);
        self::assertSame('subtle', $parameter['motion']);
        self::assertSame('/b.webp', $parameter['bubble']['src']);
        self::assertArrayNotHasKey('provider', $parameter);

        self::assertTrue($container->hasAlias(CookieConsentIllustrationProviderInterface::class));
        self::assertSame('app.season_illustrations', (string) $container->getAlias(CookieConsentIllustrationProviderInterface::class));

        $resolver = $container->getDefinition(CookieConsentIllustrationResolver::class);
        self::assertSame('%nowo_cookie_consent.illustration%', $resolver->getArgument('$config'));
        $provider = $resolver->getArgument('$provider');
        self::assertInstanceOf(Reference::class, $provider);
        self::assertSame(CookieConsentIllustrationProviderInterface::class, (string) $provider);
    }

    public function testNoProviderMeansNoAlias(): void
    {
        $container = new ContainerBuilder();
        (new NowoCookieConsentExtension())->load([[]], $container);

        self::assertFalse($container->hasAlias(CookieConsentIllustrationProviderInterface::class));
        // Value objects are not services: excluded from the resource scan (Symfony keeps a `container.excluded` marker).
        foreach ([CookieConsentIllustration::class, CookieConsentIllustrationContext::class, CrossOriginIllustrationException::class] as $class) {
            self::assertTrue(!$container->hasDefinition($class) || $container->getDefinition($class)->hasTag('container.excluded'), $class);
        }
    }

    /**
     * @param array<string, mixed> $illustration
     *
     * @return array<string, mixed>
     */
    private function process(array $illustration): array
    {
        return (new Processor())->processConfiguration(new Configuration(), [$illustration === [] ? [] : ['illustration' => $illustration]]);
    }
}
