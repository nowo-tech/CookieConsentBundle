<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Cache;

use Nowo\CookieConsentBundle\Cache\ProfilesProcessCache;
use Nowo\CookieConsentBundle\Tests\Support\Cache\ProcessCacheDatabase;
use Nowo\CookieConsentBundle\Tests\Support\Cache\SqlLogMiddleware;
use Nowo\CookieConsentBundle\Tests\Support\RecordingLogger;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemInterface;
use Symfony\Component\Clock\MockClock;

use function array_keys;
use function serialize;
use function str_contains;
use function strlen;

/**
 * 2.4.0: the process holder — hit, miss (token saved before any row is loaded), mismatch, max_age, oversize, pool
 * failure, in-transaction loads never kept, rollback, reset.
 */
final class ProfilesProcessCacheTest extends TestCase
{
    private const TABLE = 'dashboard_cookie_config';

    private ?ProcessCacheDatabase $db = null;

    protected function tearDown(): void
    {
        $this->db?->close();
        $this->db = null;
    }

    public function testAHitServesTheKeptSnapshotWithOneCacheGetAndNoSql(): void
    {
        $db = $this->db();
        $db->profile('A', true, 0, [], ['en', 'es']);
        SqlLogMiddleware::clear();

        $first = $db->processCache->snapshotForUnit($db->entityManager);
        self::assertSame(2, SqlLogMiddleware::count(self::TABLE), 'profiles + translations');
        $gets = $db->pool->gets();

        $second = $db->processCache->snapshotForUnit($db->entityManager);
        self::assertSame($first, $second);
        self::assertSame(2, SqlLogMiddleware::count(self::TABLE), 'no SQL on a hit');
        self::assertSame($gets + 1, $db->pool->gets(), 'one cache GET');
        self::assertNotSame('', $first->token);
        self::assertCount(1, $first->profiles);
        self::assertSame(['en', 'es'], array_keys($first->translations[(int) $first->profiles[0]['id']]));
        self::assertSame(strlen(serialize([$first->profiles, $first->translations])), $first->bytes);
        self::assertStringNotContainsString('O:', serialize([$first->profiles, $first->translations]), 'plain data only, no object');
    }

    public function testOnAMissTheTokenIsSavedBeforeAnyRowIsLoaded(): void
    {
        $db = $this->db();
        $db->profile('A', true);
        SqlLogMiddleware::clear();
        $queriesAtSave    = null;
        $db->pool->onSave = static function (CacheItemInterface $item) use (&$queriesAtSave): void {
            $queriesAtSave = SqlLogMiddleware::count(self::TABLE);
        };

        $snapshot = $db->processCache->snapshotForUnit($db->entityManager);

        self::assertSame(0, $queriesAtSave, 'the token is saved before the rows are loaded');
        self::assertSame(1, $db->pool->saves());
        self::assertSame($db->generation->current(), $snapshot->token);
    }

    public function testADeletedTokenMakesTheNextUnitReload(): void
    {
        $db = $this->db();
        $db->profile('A', true);
        $first = $db->processCache->snapshotForUnit($db->entityManager);
        $db->entityManager->getConnection()->executeStatement("UPDATE dashboard_cookie_config SET name = 'B'");
        self::assertSame($first, $db->processCache->snapshotForUnit($db->entityManager), 'a raw write is not seen while the token lives');

        $db->generation->bump();
        SqlLogMiddleware::clear();
        $second = $db->processCache->snapshotForUnit($db->entityManager);

        self::assertNotSame($first, $second);
        self::assertNotSame($first->token, $second->token, 'a new random token, never a counter');
        self::assertSame('B', $second->profiles[0]['name']);
        self::assertSame(2, SqlLogMiddleware::count(self::TABLE));
    }

    public function testMaxAgeBoundsAKeptSnapshot(): void
    {
        $clock = new MockClock('2026-12-28 10:00:00');
        $db    = $this->db(maxAge: 300, clock: $clock);
        $db->profile('A', true);
        $first = $db->processCache->snapshotForUnit($db->entityManager);

        $clock->sleep(299);
        self::assertSame($first, $db->processCache->snapshotForUnit($db->entityManager));

        $clock->sleep(1);
        $second = $db->processCache->snapshotForUnit($db->entityManager);
        self::assertNotSame($first, $second, 'reloaded at max_age');
        self::assertSame($first->token, $second->token, 'under the same token');
    }

    public function testMaxAgeZeroNeverExpires(): void
    {
        $clock = new MockClock('2026-12-28 10:00:00');
        $db    = $this->db(maxAge: 0, clock: $clock);
        $db->profile('A', true);
        $first = $db->processCache->snapshotForUnit($db->entityManager);

        $clock->sleep(86400 * 30);
        self::assertSame($first, $db->processCache->snapshotForUnit($db->entityManager));
    }

    public function testAnOversizedSnapshotIsNotKept(): void
    {
        $logger = new RecordingLogger();
        $db     = $this->db(maxBytes: 10, logger: $logger);
        $db->profile('A', true);
        SqlLogMiddleware::clear();

        $first  = $db->processCache->snapshotForUnit($db->entityManager);
        $second = $db->processCache->snapshotForUnit($db->entityManager);

        self::assertNotSame($first, $second);
        self::assertSame(4, SqlLogMiddleware::count(self::TABLE), 'loaded on every unit (the 2.3 cost)');
        self::assertTrue($this->logged($logger, 'larger than process_cache.max_bytes'));
    }

    public function testAPoolFailureLoadsForTheUnitOnlyAndKeepsNothing(): void
    {
        $logger = new RecordingLogger();
        $db     = $this->db(logger: $logger);
        $db->profile('A', true);
        $db->pool->fail = true;

        $first  = $db->processCache->snapshotForUnit($db->entityManager);
        $second = $db->processCache->snapshotForUnit($db->entityManager);

        self::assertSame('', $first->token);
        self::assertNotSame($first, $second, 'nothing kept');
        self::assertSame('A', $first->profiles[0]['name']);
        self::assertTrue($this->logged($logger, 'the pool failed'));

        $db->pool->fail = false;
        $kept           = $db->processCache->snapshotForUnit($db->entityManager);
        self::assertSame($kept, $db->processCache->snapshotForUnit($db->entityManager), 'kept again once the pool is back');
    }

    public function testALoadInsideATransactionIsNeverKeptAndARollbackPublishesNothing(): void
    {
        $db = $this->db();
        $db->profile('Committed', true);
        $connection = $db->entityManager->getConnection();

        $connection->beginTransaction();
        $connection->executeStatement("UPDATE dashboard_cookie_config SET name = 'Uncommitted'");
        $gets   = $db->pool->gets();
        $inside = $db->processCache->snapshotForUnit($db->entityManager);
        self::assertSame('Uncommitted', $inside->profiles[0]['name'], 'the unit sees its own writes');
        self::assertSame('', $inside->token);
        self::assertSame($gets, $db->pool->gets(), 'the token is not even read inside a transaction');
        $connection->rollBack();

        $after = $db->processCache->snapshotForUnit($db->entityManager);
        self::assertNotSame($inside, $after);
        self::assertSame('Committed', $after->profiles[0]['name'], 'no stale publish after the rollback');
    }

    public function testResetAndDropForgetTheKeptSnapshot(): void
    {
        $db = $this->db();
        $db->profile('A', true);
        $first = $db->processCache->snapshotForUnit($db->entityManager);

        $db->processCache->reset();
        $second = $db->processCache->snapshotForUnit($db->entityManager);
        self::assertNotSame($first, $second);

        $db->processCache->drop();
        self::assertNotSame($second, $db->processCache->snapshotForUnit($db->entityManager));
    }

    public function testTheSystemClockIsUsedWithoutAClock(): void
    {
        $db       = $this->db();
        $snapshot = (new ProfilesProcessCache($db->generation))->snapshotForUnit($db->entityManager);

        self::assertSame([], $snapshot->profiles);
        self::assertSame([], $snapshot->translations, 'no translation query without a profile');
        self::assertGreaterThan(1_700_000_000.0, $snapshot->loadedAt);
    }

    private function db(int $maxAge = 300, int $maxBytes = 524288, ?MockClock $clock = null, ?RecordingLogger $logger = null): ProcessCacheDatabase
    {
        return $this->db = ProcessCacheDatabase::create($maxAge, $maxBytes, $clock, $logger);
    }

    private function logged(RecordingLogger $logger, string $needle): bool
    {
        foreach ($logger->records as $record) {
            if (str_contains($record, $needle)) {
                return true;
            }
        }

        return false;
    }
}
