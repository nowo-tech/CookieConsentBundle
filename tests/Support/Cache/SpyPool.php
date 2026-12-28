<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Support\Cache;

use Closure;
use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;
use RuntimeException;
use Symfony\Component\Cache\Adapter\ArrayAdapter;

/**
 * PSR-6 pool spy over an {@see ArrayAdapter} (tests only): records every call in order, can fail on demand, and can run
 * a hook when an item is saved (order checks: the token is saved before any row is loaded).
 */
final class SpyPool implements CacheItemPoolInterface
{
    /** @var list<string> "get:<key>", "save:<key>", "delete:<key>" */
    public array $calls = [];

    public bool $fail = false;

    /** @var (Closure(CacheItemInterface): void)|null */
    public ?Closure $onSave = null;

    private readonly CacheItemPoolInterface $inner;

    public function __construct(?ArrayAdapter $inner = null)
    {
        $this->inner = $inner ?? new ArrayAdapter(storeSerialized: false);
    }

    public function deletes(): int
    {
        return $this->count('delete:');
    }

    public function saves(): int
    {
        return $this->count('save:');
    }

    public function gets(): int
    {
        return $this->count('get:');
    }

    public function getItem(string $key): CacheItemInterface
    {
        $this->calls[] = 'get:' . $key;
        $this->guard();

        return $this->inner->getItem($key);
    }

    /**
     * @param array<string> $keys
     *
     * @return iterable<string, CacheItemInterface>
     */
    public function getItems(array $keys = []): iterable
    {
        $this->guard();

        return $this->inner->getItems($keys);
    }

    public function hasItem(string $key): bool
    {
        $this->guard();

        return $this->inner->hasItem($key);
    }

    public function clear(): bool
    {
        return $this->inner->clear();
    }

    public function deleteItem(string $key): bool
    {
        $this->calls[] = 'delete:' . $key;
        $this->guard();

        return $this->inner->deleteItem($key);
    }

    public function deleteItems(array $keys): bool
    {
        $this->guard();

        return $this->inner->deleteItems($keys);
    }

    public function save(CacheItemInterface $item): bool
    {
        $this->calls[] = 'save:' . $item->getKey();
        $this->guard();
        if ($this->onSave instanceof Closure) {
            ($this->onSave)($item);
        }

        return $this->inner->save($item);
    }

    public function saveDeferred(CacheItemInterface $item): bool
    {
        return $this->inner->saveDeferred($item);
    }

    public function commit(): bool
    {
        return $this->inner->commit();
    }

    private function count(string $prefix): int
    {
        $count = 0;
        foreach ($this->calls as $call) {
            if (str_starts_with($call, $prefix)) {
                ++$count;
            }
        }

        return $count;
    }

    private function guard(): void
    {
        if ($this->fail) {
            throw new RuntimeException('The pool is down.');
        }
    }
}
