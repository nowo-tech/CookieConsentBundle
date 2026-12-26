<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Integration\Kernel;

use Nowo\CookieConsentBundle\Routing\CookieConsentRouteLoader;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

use function array_filter;
use function array_key_last;
use function array_keys;
use function array_map;
use function str_starts_with;
use function strlen;
use function substr;

use const ARRAY_FILTER_USE_KEY;

/**
 * 2.3.0 `web_ui.route_prefix` / `web_ui.route_prefix_redirects` through the real routing.yaml import of a host kernel.
 */
final class RoutePrefixKernelTest extends TestCase
{
    private const PREFIX = '/developer/interface/cookies';

    private ?CookieConsentTestKernel $kernel = null;

    protected function tearDown(): void
    {
        $this->kernel?->shutdown();
        $this->kernel = null;
    }

    public function testTheDefaultPrefixKeepsThe221RoutesByteForByte(): void
    {
        self::assertSame(require __DIR__ . '/../../Fixtures/routes-2.2.1.php', $this->bundleRoutes($this->boot([])));
    }

    public function testTheDefaultPrefixWrittenOutKeepsThe221Routes(): void
    {
        $routes = $this->bundleRoutes($this->boot(['web_ui' => ['route_prefix' => '/cookie-consent-config', 'route_prefix_redirects' => true]]));

        self::assertSame(require __DIR__ . '/../../Fixtures/routes-2.2.1.php', $routes);
    }

    public function testAnotherPrefixMovesTheSixAdminRoutesAndKeepsTheirNames(): void
    {
        $routes   = $this->bundleRoutes($this->boot(['web_ui' => ['route_prefix' => self::PREFIX]]));
        $snapshot = require __DIR__ . '/../../Fixtures/routes-2.2.1.php';

        $moved = 0;
        foreach ($snapshot as $name => $route) {
            self::assertArrayHasKey($name, $routes);
            self::assertSame($route['methods'], $routes[$name]['methods']);
            self::assertSame($route['requirements'], $routes[$name]['requirements']);
            if (str_starts_with($route['path'], '/cookie-consent-config/')) {
                self::assertSame(self::PREFIX . substr($route['path'], strlen('/cookie-consent-config')), $routes[$name]['path']);
                ++$moved;

                // The old path redirects, with the old route's methods and requirements.
                $redirect = $routes[CookieConsentRouteLoader::REDIRECT_ROUTE_PREFIX . $name];
                self::assertSame($route, $redirect);
            } else {
                self::assertSame($route['path'], $routes[$name]['path']);
            }
        }
        self::assertSame(6, $moved);
        self::assertCount(16, $routes);
    }

    public function testTheRedirectRoutesComeAfterEveryOtherRoute(): void
    {
        $router = $this->boot(['web_ui' => ['route_prefix' => self::PREFIX]]);
        $names  = array_keys($router->getRouteCollection()->all());
        $first  = null;
        foreach ($names as $index => $name) {
            if (str_starts_with($name, CookieConsentRouteLoader::REDIRECT_ROUTE_PREFIX)) {
                $first ??= $index;
            } else {
                self::assertNull($first, 'A host or bundle route comes after a redirect route: ' . $name);
            }
        }
        self::assertNotNull($first);
        self::assertStringStartsWith(CookieConsentRouteLoader::REDIRECT_ROUTE_PREFIX, (string) $names[array_key_last($names)]);
    }

    public function testRedirectsCanBeTurnedOff(): void
    {
        $routes = $this->bundleRoutes($this->boot(['web_ui' => ['route_prefix' => self::PREFIX, 'route_prefix_redirects' => false]]));

        self::assertCount(10, $routes);
        self::assertSame(self::PREFIX . '/{configId}/cookies', $routes['nowo_cookie_consent_cookie_definitions_index']['path']);

        $this->expectException(NotFoundHttpException::class);
        $this->handle(Request::create('/cookie-consent-config/1/cookies'));
    }

    /**
     * @return iterable<string, array{string, string, string, int}>
     */
    public static function redirects(): iterable
    {
        yield 'GET list, query kept' => ['GET', '/cookie-consent-config/7/cookies?page=2&sort=name', self::PREFIX . '/7/cookies?page=2&sort=name', Response::HTTP_MOVED_PERMANENTLY];
        yield 'HEAD list' => ['HEAD', '/cookie-consent-config/7/cookies', self::PREFIX . '/7/cookies', Response::HTTP_MOVED_PERMANENTLY];
        yield 'GET settings BC entry' => ['GET', '/cookie-consent-config/7/settings', self::PREFIX . '/7/settings', Response::HTTP_MOVED_PERMANENTLY];
        yield 'GET settings section' => ['GET', '/cookie-consent-config/7/settings/consent-modal', self::PREFIX . '/7/settings/consent-modal', Response::HTTP_MOVED_PERMANENTLY];
        yield 'POST settings section' => ['POST', '/cookie-consent-config/7/settings/appearance', self::PREFIX . '/7/settings/appearance', Response::HTTP_PERMANENTLY_REDIRECT];
        yield 'GET new' => ['GET', '/cookie-consent-config/7/cookies/new', self::PREFIX . '/7/cookies/new', Response::HTTP_MOVED_PERMANENTLY];
        yield 'POST edit' => ['POST', '/cookie-consent-config/7/cookies/3/edit?x=1', self::PREFIX . '/7/cookies/3/edit?x=1', Response::HTTP_PERMANENTLY_REDIRECT];
        yield 'POST delete' => ['POST', '/cookie-consent-config/7/cookies/3/delete', self::PREFIX . '/7/cookies/3/delete', Response::HTTP_PERMANENTLY_REDIRECT];
    }

    #[DataProvider('redirects')]
    public function testTheOldPathsRedirectToTheSamePage(string $method, string $uri, string $location, int $status): void
    {
        $this->boot(['web_ui' => ['route_prefix' => self::PREFIX], 'security' => ['allow_unauthenticated' => true]], false);

        $response = $this->handle(Request::create($uri, $method));

        self::assertSame($status, $response->getStatusCode());
        self::assertSame($location, $response->headers->get('Location'));
    }

    public function testTheOldPathsKeepTheirMethods(): void
    {
        $this->boot(['web_ui' => ['route_prefix' => self::PREFIX], 'security' => ['allow_unauthenticated' => true]], false);

        $this->expectException(MethodNotAllowedHttpException::class);
        // delete only takes POST, like the 2.2.1 page.
        $this->handle(Request::create('/cookie-consent-config/7/cookies/3/delete', 'PUT'));
    }

    public function testAnUnderscoreHostImportVariableAndANamePrefixCarryOver(): void
    {
        $this->kernel = new CookieConsentTestKernel(false, ['web_ui' => ['route_prefix' => self::PREFIX], 'security' => ['allow_unauthenticated' => true]], routeNamePrefix: 'admin_', routeImportPrefix: '/{_area}');
        $this->kernel->boot();

        $response = $this->handle(Request::create('/backoffice/cookie-consent-config/7/settings/behavior?tab=1'));

        self::assertSame(Response::HTTP_MOVED_PERMANENTLY, $response->getStatusCode());
        self::assertSame('/backoffice' . self::PREFIX . '/7/settings/behavior?tab=1', $response->headers->get('Location'));
    }

    public function testAnonymousVisitorsGetTheAccessDenialNotARedirect(): void
    {
        $this->boot(['web_ui' => ['route_prefix' => self::PREFIX], 'security' => ['access_roles' => ['ROLE_ADMIN']]]);

        $this->expectException(AccessDeniedException::class);
        $this->handle(Request::create('/cookie-consent-config/7/cookies'));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function deniedRedirects(): iterable
    {
        yield 'GET (301 path)' => ['GET', '/cookie-consent-config/7/cookies?page=2'];
        yield 'POST (308 path)' => ['POST', '/cookie-consent-config/7/cookies/3/delete'];
        yield 'POST settings (308 path)' => ['POST', '/cookie-consent-config/7/settings/appearance'];
    }

    /**
     * ZQM-L2: with a host `name_prefix` the redirect route is still an admin route (decided by its controller class):
     * an anonymous visitor gets the denial, never the redirect, for GET and for POST alike.
     */
    #[DataProvider('deniedRedirects')]
    public function testAnonymousVisitorsAreDeniedWithAHostNamePrefix(string $method, string $uri): void
    {
        $this->kernel = new CookieConsentTestKernel(true, ['web_ui' => ['route_prefix' => self::PREFIX], 'security' => ['access_roles' => ['ROLE_ADMIN']]], routeNamePrefix: 'admin_');
        $this->kernel->boot();

        $this->expectException(AccessDeniedException::class);
        $this->handle(Request::create($uri, $method));
    }

    #[DataProvider('deniedRedirects')]
    public function testAnonymousVisitorsAreDeniedWithoutANamePrefix(string $method, string $uri): void
    {
        $this->boot(['web_ui' => ['route_prefix' => self::PREFIX], 'security' => ['access_roles' => ['ROLE_ADMIN']]]);

        $this->expectException(AccessDeniedException::class);
        $this->handle(Request::create($uri, $method));
    }

    public function testTheRedirectsAnswer404WhenTheWebUiIsDisabledWithAHostNamePrefix(): void
    {
        $this->kernel = new CookieConsentTestKernel(true, ['web_ui' => ['route_prefix' => self::PREFIX, 'enabled' => false]], routeNamePrefix: 'admin_');
        $this->kernel->boot();

        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('Cookie consent admin UI is disabled.');
        $this->handle(Request::create('/cookie-consent-config/7/cookies'));
    }

    /**
     * ZQM-N1: a host that imports the controller directory with `type: attribute` itself (instead of routing.yaml)
     * keeps the 2.2.1 routes and gets no redirect route, whatever `web_ui.route_prefix` says (documented).
     *
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function attributeImports(): iterable
    {
        yield 'default prefix' => [[]];
        yield 'other prefix' => [['web_ui' => ['route_prefix' => self::PREFIX]]];
    }

    /**
     * @param array<string, mixed> $config
     */
    #[DataProvider('attributeImports')]
    public function testAHostImportingTheControllersAsAttributesKeepsThe221Routes(array $config): void
    {
        $this->kernel = new CookieConsentTestKernel(true, $config, importBundleRoutes: false, importControllersAsAttribute: true);
        $this->kernel->boot();
        $router = $this->kernel->getContainer()->get('router');
        self::assertInstanceOf(RouterInterface::class, $router);

        self::assertSame(require __DIR__ . '/../../Fixtures/routes-2.2.1.php', $this->bundleRoutes($router));
    }

    public function testTheRedirectsAnswer404WhenTheWebUiIsDisabled(): void
    {
        $this->boot(['web_ui' => ['route_prefix' => self::PREFIX, 'enabled' => false]]);

        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('Cookie consent admin UI is disabled.');
        $this->handle(Request::create('/cookie-consent-config/7/cookies'));
    }

    public function testAnEnvPlaceholderPrefixFailsTheBuild(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('%env()%');
        $this->boot(['web_ui' => ['route_prefix' => '%env(COOKIE_CONSENT_PREFIX)%']]);
    }

    public function testAnInvalidPrefixFailsTheBuild(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('"/developer/"');
        $this->boot(['web_ui' => ['route_prefix' => '/developer/']]);
    }

    /**
     * @param array<string, mixed> $config
     */
    private function boot(array $config, bool $withSecurity = true): RouterInterface
    {
        $this->kernel = new CookieConsentTestKernel($withSecurity, $config);
        $this->kernel->boot();
        $router = $this->kernel->getContainer()->get('router');
        self::assertInstanceOf(RouterInterface::class, $router);

        return $router;
    }

    private function handle(Request $request): Response
    {
        self::assertNotNull($this->kernel);

        return $this->kernel->handle($request, HttpKernelInterface::MAIN_REQUEST, false);
    }

    /**
     * @return array<string, array{path: string, methods: array<string>, requirements: array<string, string>}>
     */
    private function bundleRoutes(RouterInterface $router): array
    {
        $routes = array_filter($router->getRouteCollection()->all(), static fn (string $name): bool => str_starts_with($name, 'nowo_cookie_consent'), ARRAY_FILTER_USE_KEY);

        return array_map(static fn (Route $route): array => [
            'path'         => $route->getPath(),
            'methods'      => $route->getMethods(),
            'requirements' => $route->getRequirements(),
        ], $routes);
    }
}
