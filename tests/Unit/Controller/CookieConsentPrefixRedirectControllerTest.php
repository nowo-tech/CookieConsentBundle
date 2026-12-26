<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Controller;

use Nowo\CookieConsentBundle\Controller\CookieConsentPrefixRedirectController;
use Nowo\CookieConsentBundle\Routing\CookieConsentRouteLoader;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Generator\UrlGenerator;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;

final class CookieConsentPrefixRedirectControllerTest extends TestCase
{
    public function testWithoutTargetItAnswers404(): void
    {
        $this->expectException(NotFoundHttpException::class);

        (new CookieConsentPrefixRedirectController($this->generator(new RouteCollection())))(Request::create('/old'));
    }

    public function testAnUnknownTargetAnswers404(): void
    {
        $request = Request::create('/old');
        $request->attributes->set(CookieConsentRouteLoader::REDIRECT_ATTRIBUTE, 'missing');

        $this->expectException(NotFoundHttpException::class);

        (new CookieConsentPrefixRedirectController($this->generator(new RouteCollection())))($request);
    }

    public function testThePathVariablesAreUsedAndNoDefaultOrMarkerLeaksIntoTheQuery(): void
    {
        $routes = new RouteCollection();
        // `_locale` and `tab` are defaults the target shares with its redirect route (import / route defaults).
        $routes->add('target', new Route('/{_area}/new/{configId}', ['_locale' => 'en', 'tab' => 'main', '_controller' => 'App\\Target'], ['configId' => '\d+']));
        $request = Request::create('/old?page=2');
        $request->attributes->set('_route', 'not-a-redirect-name');
        $request->attributes->set(CookieConsentRouteLoader::REDIRECT_ATTRIBUTE, 'target');
        $request->attributes->set('_route_params', [
            '_area'                                      => 'office',
            'configId'                                   => 3,
            '_locale'                                    => 'en',
            'tab'                                        => 'main',
            '_controller'                                => CookieConsentPrefixRedirectController::class,
            CookieConsentRouteLoader::REDIRECT_ATTRIBUTE => 'target',
            'array'                                      => ['x'],
        ]);

        $response = (new CookieConsentPrefixRedirectController($this->generator($routes)))($request);

        self::assertSame('/office/new/3?page=2', $response->headers->get('Location'));
        self::assertSame(301, $response->getStatusCode());
    }

    public function testTheQueryFollowsAGeneratedQueryWithAnAmpersand(): void
    {
        $routes = new RouteCollection();
        $routes->add('target', new Route('/new/{configId}'));
        $request = Request::create('/old?page=2', 'POST');
        $request->attributes->set(CookieConsentRouteLoader::REDIRECT_ATTRIBUTE, 'target');
        // A value the target does not know as a path variable or default lands in the generated query.
        $request->attributes->set('_route_params', ['configId' => '4', 'extra' => 'x']);

        $response = (new CookieConsentPrefixRedirectController($this->generator($routes)))($request);

        self::assertSame('/new/4?extra=x&page=2', $response->headers->get('Location'));
        self::assertSame(308, $response->getStatusCode());
    }

    public function testAHostNamePrefixIsKeptForTheTarget(): void
    {
        $routes = new RouteCollection();
        $routes->add('admin_target', new Route('/new'));
        $request = Request::create('/old', 'HEAD');
        $request->attributes->set('_route', 'admin_' . CookieConsentRouteLoader::REDIRECT_ROUTE_PREFIX . 'target');
        $request->attributes->set(CookieConsentRouteLoader::REDIRECT_ATTRIBUTE, 'target');

        $response = (new CookieConsentPrefixRedirectController($this->generator($routes)))($request);

        self::assertSame('/new', $response->headers->get('Location'));
        self::assertSame(301, $response->getStatusCode());
    }

    private function generator(RouteCollection $routes): UrlGeneratorInterface
    {
        return new UrlGenerator($routes, new RequestContext());
    }
}
