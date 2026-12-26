<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Routing;

use Nowo\CookieConsentBundle\Controller\CookieConsentPrefixRedirectController;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Loader\Loader;
use Symfony\Component\DependencyInjection\Config\ContainerParametersResource;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;

use function is_string;
use function preg_match;
use function sprintf;
use function str_contains;
use function str_starts_with;
use function strlen;
use function substr;

use const PHP_INT_MIN;

/**
 * Route loader `nowo_cookie_consent` (2.3.0), imported by the bundle's `routing.yaml`. It loads the attribute routes of
 * the bundle controllers and moves the admin pages from {@see self::DEFAULT_PREFIX} to `web_ui.route_prefix`.
 *
 * - With the default prefix the collection is returned exactly as the attribute loader built it (the 2.2.1 routes:
 *   same names, paths, methods and requirements).
 * - With another prefix each admin route keeps its name, methods, requirements, defaults, host, schemes and condition;
 *   only the leading `/cookie-consent-config` of its path changes. Unless `web_ui.route_prefix_redirects: false`, the
 *   old path also gets a redirect route (`nowo_cookie_consent_prefix_redirect.<name>`,
 *   {@see CookieConsentPrefixRedirectController}) with the old route's methods and requirements, added with the lowest
 *   priority so any host route on the same path wins.
 *
 * The prefix is relative to the host import: `prefix: /admin` on the import plus `route_prefix: /cookies` gives
 * `/admin/cookies/...`, and the redirects then answer on `/admin/cookie-consent-config/...`.
 */
final class CookieConsentRouteLoader extends Loader
{
    /** The route loader type of the bundle routing.yaml import. */
    public const TYPE = 'nowo_cookie_consent';

    /** The admin path prefix of 2.2.1 and the default `web_ui.route_prefix`. */
    public const DEFAULT_PREFIX = '/cookie-consent-config';

    /** One or more kebab-case segments, each after a slash; no trailing slash. */
    public const PREFIX_PATTERN = '#^(?:/[a-z0-9]+(?:-[a-z0-9]+)*)+$#D';

    /** Name prefix of the redirect routes (followed by the target route's name). */
    public const REDIRECT_ROUTE_PREFIX = 'nowo_cookie_consent_prefix_redirect.';

    /** Route default of a redirect route: the name of the route it redirects to (without a host `name_prefix`). */
    public const REDIRECT_ATTRIBUTE = '_nowo_cookie_consent_redirect';

    /** Priority of the redirect routes: after every other route of the application. */
    public const REDIRECT_PRIORITY = PHP_INT_MIN;

    /**
     * Receives the configured prefix (validated at container build by {@see self::assertValidPrefix()}) and whether the
     * old paths redirect.
     *
     * @param string $routePrefix `web_ui.route_prefix`
     * @param bool $redirects `web_ui.route_prefix_redirects`
     * @param string|null $controllerDirectory directory of the attribute controllers (tests only)
     */
    public function __construct(
        private readonly string $routePrefix = self::DEFAULT_PREFIX,
        private readonly bool $redirects = true,
        private readonly ?string $controllerDirectory = null,
    ) {
        parent::__construct();
    }

    /**
     * Fails the container build when the prefix is not a literal path of kebab-case segments.
     *
     * @throws InvalidConfigurationException when the value is not a valid prefix (env placeholders included)
     */
    public static function assertValidPrefix(mixed $prefix): string
    {
        if (!is_string($prefix) || str_contains($prefix, '%') || preg_match(self::PREFIX_PATTERN, $prefix) !== 1) {
            throw new InvalidConfigurationException(sprintf('"nowo_cookie_consent.web_ui.route_prefix" must be a literal path such as "/cookie-consent-config" or "/developer/interface/cookies": a leading slash, lowercase kebab-case segments, no trailing slash. It is read at container build, so "%%env()%%" is not supported. Got %s.', is_string($prefix) ? '"' . $prefix . '"' : 'a non-string value'));
        }

        return $prefix;
    }

    /**
     * Loads the controllers' attribute routes, moves them under the configured prefix and adds the redirect routes.
     */
    public function load(mixed $resource, ?string $type = null): RouteCollection
    {
        // A collection of this load only (the imported routes are built fresh for each load: nothing shared is changed).
        $routes   = new RouteCollection();
        $imported = $this->import($this->controllerDirectory ?? __DIR__ . '/../Controller/', 'attribute');
        if ($imported instanceof RouteCollection) {
            $routes->addCollection($imported);
        }
        // A changed prefix (container rebuild) refreshes the dumped routes in debug mode.
        $routes->addResource(new ContainerParametersResource([
            'nowo_cookie_consent.web_ui.route_prefix'           => $this->routePrefix,
            'nowo_cookie_consent.web_ui.route_prefix_redirects' => $this->redirects,
        ]));

        if ($this->routePrefix === self::DEFAULT_PREFIX) {
            return $routes;
        }

        $redirects = [];
        foreach ($routes->all() as $name => $route) {
            $oldPath = $route->getPath();
            if ($oldPath !== self::DEFAULT_PREFIX && !str_starts_with($oldPath, self::DEFAULT_PREFIX . '/')) {
                continue;
            }
            if ($this->redirects) {
                $redirects[self::REDIRECT_ROUTE_PREFIX . $name] = $this->redirectRoute($route, $name);
            }
            $route->setPath($this->routePrefix . substr($oldPath, strlen(self::DEFAULT_PREFIX)));
        }
        foreach ($redirects as $name => $route) {
            $routes->add($name, $route, self::REDIRECT_PRIORITY);
        }

        return $routes;
    }

    /**
     * Whether this loader handles the import (`type: nowo_cookie_consent`).
     */
    public function supports(mixed $resource, ?string $type = null): bool
    {
        return $type === self::TYPE;
    }

    /**
     * The redirect route of an admin route: its old path, methods, requirements, options, host, schemes, condition and
     * defaults, with the redirect controller and the target name.
     */
    private function redirectRoute(Route $route, string $name): Route
    {
        $redirect = clone $route;
        $redirect->addDefaults([
            '_controller'            => CookieConsentPrefixRedirectController::class,
            self::REDIRECT_ATTRIBUTE => $name,
        ]);

        return $redirect;
    }
}
