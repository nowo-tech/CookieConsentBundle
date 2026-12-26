<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Controller;

use Nowo\CookieConsentBundle\Controller\CookieConsentPrefixRedirectController;
use Nowo\CookieConsentBundle\Routing\CookieConsentRouteLoader;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Generator\UrlGenerator;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\RouterInterface;

final class CookieConsentPrefixRedirectControllerTest extends TestCase
{
    public function testWithoutTargetItAnswers404(): void
    {
        $this->expectException(NotFoundHttpException::class);

        (new CookieConsentPrefixRedirectController($this->router(new RouteCollection())))(Request::create('/old'));
    }

    public function testAnUnknownTargetAnswers404(): void
    {
        $request = Request::create('/old');
        $request->attributes->set(CookieConsentRouteLoader::REDIRECT_ATTRIBUTE, 'missing');

        $this->expectException(NotFoundHttpException::class);

        (new CookieConsentPrefixRedirectController($this->router(new RouteCollection())))($request);
    }

    public function testOnlyTheTargetVariablesAreUsedAndTheQueryIsAppendedAfterAGeneratedQuery(): void
    {
        $routes = new RouteCollection();
        // A target whose path carries a query of its own (a host decorator could add one): the old query follows with "&".
        $routes->add('target', new Route('/{_area}/new/{configId}', [], ['configId' => '\d+']));
        $request = Request::create('/old?page=2');
        $request->attributes->set('_route', 'target-without-redirect-name');
        $request->attributes->set(CookieConsentRouteLoader::REDIRECT_ATTRIBUTE, 'target');
        $request->attributes->set('_route_params', ['_area' => 'office', 'configId' => 3, CookieConsentRouteLoader::REDIRECT_ATTRIBUTE => 'target', 'array' => ['x'], 'tab' => 'main']);

        $router   = $this->router($routes, '?x=1');
        $response = (new CookieConsentPrefixRedirectController($router))($request);

        self::assertSame('/office/new/3?x=1&page=2', $response->headers->get('Location'));
        self::assertSame(301, $response->getStatusCode());
    }

    public function testANonScalarVariableIsLeftToTheGenerator(): void
    {
        $routes = new RouteCollection();
        $routes->add('target', new Route('/new/{configId}', ['configId' => '1']));
        $request = Request::create('/old', 'PATCH');
        $request->attributes->set(CookieConsentRouteLoader::REDIRECT_ATTRIBUTE, 'target');
        $request->attributes->set('_route_params', ['configId' => ['not', 'scalar']]);

        $response = (new CookieConsentPrefixRedirectController($this->router($routes)))($request);

        self::assertSame('/new', $response->headers->get('Location'));
        self::assertSame(308, $response->getStatusCode());
    }

    private function router(RouteCollection $routes, string $suffix = ''): RouterInterface
    {
        return new class($routes, $suffix) implements RouterInterface {
            private RequestContext $context;

            public function __construct(private readonly RouteCollection $routes, private readonly string $suffix)
            {
                $this->context = new RequestContext();
            }

            public function getRouteCollection(): RouteCollection
            {
                return $this->routes;
            }

            /**
             * @param array<string, mixed> $parameters
             */
            public function generate(string $name, array $parameters = [], int $referenceType = self::ABSOLUTE_PATH): string
            {
                return (new UrlGenerator($this->routes, $this->context))->generate($name, $parameters, $referenceType) . $this->suffix;
            }

            /**
             * @return array<string, mixed>
             */
            public function match(string $pathinfo): array
            {
                return (new UrlMatcher($this->routes, $this->context))->match($pathinfo);
            }

            public function setContext(RequestContext $context): void
            {
                $this->context = $context;
            }

            public function getContext(): RequestContext
            {
                return $this->context;
            }
        };
    }
}
