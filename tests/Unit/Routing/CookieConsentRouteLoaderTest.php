<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Routing;

use Nowo\CookieConsentBundle\Controller\CookieConsentPrefixRedirectController;
use Nowo\CookieConsentBundle\Routing\CookieConsentRouteLoader;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Routing\AttributeRouteControllerLoader;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\Config\Loader\LoaderResolver;
use Symfony\Component\DependencyInjection\Config\ContainerParametersResource;
use Symfony\Component\Routing\Loader\AttributeDirectoryLoader;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;

use function array_keys;

final class CookieConsentRouteLoaderTest extends TestCase
{
    private const FIXTURES = __DIR__ . '/../../Fixtures/RoutePrefix';

    public function testItSupportsOnlyItsOwnType(): void
    {
        $loader = new CookieConsentRouteLoader();

        self::assertTrue($loader->supports('.', 'nowo_cookie_consent'));
        self::assertFalse($loader->supports('.', 'attribute'));
        self::assertFalse($loader->supports('.'));
    }

    public function testTheDefaultPrefixReturnsTheAttributeRoutesUntouched(): void
    {
        $routes = $this->load(new CookieConsentRouteLoader(controllerDirectory: self::FIXTURES));

        self::assertSame(['fixture_root', 'fixture_page', 'fixture_lookalike', 'fixture_elsewhere'], array_keys($routes->all()));
        self::assertSame('/cookie-consent-config', $routes->get('fixture_root')?->getPath());
        self::assertSame('/cookie-consent-config/{id}/page', $routes->get('fixture_page')?->getPath());
        $parameters = null;
        foreach ($routes->getResources() as $resource) {
            if ($resource instanceof ContainerParametersResource) {
                $parameters = $resource->getParameters();
            }
        }
        self::assertSame(['nowo_cookie_consent.web_ui.route_prefix' => '/cookie-consent-config', 'nowo_cookie_consent.web_ui.route_prefix_redirects' => true], $parameters);
    }

    public function testAnotherPrefixMovesOnlyThePrefixedPathsAndAddsLowestPriorityRedirects(): void
    {
        $routes = $this->load(new CookieConsentRouteLoader('/developer/interface/cookies', true, self::FIXTURES));

        self::assertSame([
            'fixture_root',
            'fixture_page',
            'fixture_lookalike',
            'fixture_elsewhere',
            'nowo_cookie_consent_prefix_redirect.fixture_root',
            'nowo_cookie_consent_prefix_redirect.fixture_page',
        ], array_keys($routes->all()));
        self::assertSame('/developer/interface/cookies', $routes->get('fixture_root')?->getPath());
        self::assertSame('/developer/interface/cookies/{id}/page', $routes->get('fixture_page')?->getPath());
        self::assertSame('/cookie-consent-configuration', $routes->get('fixture_lookalike')?->getPath());
        self::assertSame('/elsewhere', $routes->get('fixture_elsewhere')?->getPath());

        $page     = $routes->get('fixture_page');
        $redirect = $routes->get('nowo_cookie_consent_prefix_redirect.fixture_page');
        self::assertInstanceOf(Route::class, $redirect);
        self::assertSame('/cookie-consent-config/{id}/page', $redirect->getPath());
        self::assertSame($page->getMethods(), $redirect->getMethods());
        self::assertSame($page->getRequirements(), $redirect->getRequirements());
        self::assertSame($page->getHost(), $redirect->getHost());
        self::assertSame($page->getSchemes(), $redirect->getSchemes());
        self::assertSame($page->getCondition(), $redirect->getCondition());
        self::assertSame('main', $redirect->getDefault('tab'));
        self::assertSame(CookieConsentPrefixRedirectController::class, $redirect->getDefault('_controller'));
        self::assertSame('fixture_page', $redirect->getDefault(CookieConsentRouteLoader::REDIRECT_ATTRIBUTE));
        // The target keeps its own controller.
        self::assertNotSame(CookieConsentPrefixRedirectController::class, $page->getDefault('_controller'));
    }

    public function testRedirectsOffMovesThePathsOnly(): void
    {
        $routes = $this->load(new CookieConsentRouteLoader('/cookies', false, self::FIXTURES));

        self::assertSame(['fixture_root', 'fixture_page', 'fixture_lookalike', 'fixture_elsewhere'], array_keys($routes->all()));
        self::assertSame('/cookies/{id}/page', $routes->get('fixture_page')?->getPath());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function validPrefixes(): iterable
    {
        foreach (['/cookie-consent-config', '/developer/interface/cookies', '/a', '/admin2/cookies-v2'] as $prefix) {
            yield $prefix => [$prefix];
        }
    }

    #[DataProvider('validPrefixes')]
    public function testValidPrefixes(string $prefix): void
    {
        self::assertSame($prefix, CookieConsentRouteLoader::assertValidPrefix($prefix));
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function invalidPrefixes(): iterable
    {
        yield 'empty' => [''];
        yield 'root' => ['/'];
        yield 'no leading slash' => ['cookies'];
        yield 'trailing slash' => ['/cookies/'];
        yield 'double slash' => ['/developer//cookies'];
        yield 'upper case' => ['/Cookies'];
        yield 'underscore' => ['/cookie_consent'];
        yield 'leading dash' => ['/-cookies'];
        yield 'trailing dash' => ['/cookies-'];
        yield 'double dash' => ['/cookie--consent'];
        yield 'placeholder' => ['/{_locale}/cookies'];
        yield 'env' => ['%env(COOKIE_PREFIX)%'];
        yield 'parameter' => ['/%kernel.environment%'];
        yield 'new line' => ["/cookies\n"];
        yield 'not a string' => [42];
        yield 'null' => [null];
    }

    #[DataProvider('invalidPrefixes')]
    public function testInvalidPrefixesFailTheBuild(mixed $prefix): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('nowo_cookie_consent.web_ui.route_prefix');

        CookieConsentRouteLoader::assertValidPrefix($prefix);
    }

    private function load(CookieConsentRouteLoader $loader): RouteCollection
    {
        $loader->setResolver(new LoaderResolver([new AttributeDirectoryLoader(new FileLocator(), new AttributeRouteControllerLoader()), $loader]));

        return $loader->load('.', CookieConsentRouteLoader::TYPE);
    }
}
