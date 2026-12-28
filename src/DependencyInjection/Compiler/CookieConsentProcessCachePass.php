<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\DependencyInjection\Compiler;

use Nowo\CookieConsentBundle\DependencyInjection\NowoCookieConsentExtension;
use Symfony\Component\Cache\Adapter\ApcuAdapter;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Exception\InvalidArgumentException;

use function in_array;
use function is_string;
use function sprintf;

/**
 * 2.4.0: build-time checks of `process_cache` (only when enabled):
 * - `process_cache.pool` must be a service (else the build fails);
 * - a pool built only on `cache.adapter.apcu` or `cache.adapter.array` is not shared across processes or servers, so
 *   other processes would see a write only after `max_age`: a warning in the container build log.
 */
final class CookieConsentProcessCachePass implements CompilerPassInterface
{
    /** Adapters whose items are local to one process (or one server). */
    public const LOCAL_ADAPTERS = ['cache.adapter.apcu', 'cache.adapter.array'];

    /** Adapter classes whose items are local to one process (or one server). */
    public const LOCAL_ADAPTER_CLASSES = [ApcuAdapter::class, ArrayAdapter::class];

    /**
     * Checks the configured pool (a service, a string id) and warns when it is local to one process or server.
     *
     * @param ContainerBuilder $container the container being compiled
     *
     * @throws InvalidArgumentException when `process_cache.pool` is not a string or names no service
     */
    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasParameter(NowoCookieConsentExtension::PROCESS_CACHE_POOL_PARAMETER)) {
            return;
        }

        $pool = $container->getParameter(NowoCookieConsentExtension::PROCESS_CACHE_POOL_PARAMETER);
        if (!is_string($pool) || !$container->has($pool)) {
            throw new InvalidArgumentException(sprintf('The "nowo_cookie_consent.process_cache.pool" option names "%s", which is not a service. Configure a PSR-6 pool shared by every process and server (e.g. framework.cache.pools.cache.cookie_consent: {adapter: cache.app}).', is_string($pool) ? $pool : get_debug_type($pool)));
        }

        if ($this->isLocal($container, $pool)) {
            $container->log($this, sprintf('The "nowo_cookie_consent.process_cache.pool" pool "%s" is built on an APCu or array adapter: it is not shared across servers (or processes), so a profile change made elsewhere is seen only after process_cache.max_age.', $pool));
        }
    }

    private function isLocal(ContainerBuilder $container, string $id): bool
    {
        $definition = $container->findDefinition($id);
        for ($depth = 0; $depth < 16; ++$depth) {
            if (in_array($definition->getClass(), self::LOCAL_ADAPTER_CLASSES, true)) {
                return true;
            }
            if (!$definition instanceof ChildDefinition) {
                return false;
            }
            $parent = $definition->getParent();
            if (in_array($parent, self::LOCAL_ADAPTERS, true)) {
                return true;
            }
            if (!$container->has($parent)) {
                return false;
            }
            $definition = $container->findDefinition($parent);
        }

        return false;
    }
}
