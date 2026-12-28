<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Cache;

use Nowo\CookieConsentBundle\Cache\ProfilesInvalidator;
use Nowo\CookieConsentBundle\EventSubscriber\CookieConsentPrivateManagerBoundarySubscriber;
use Nowo\CookieConsentBundle\Tests\Support\Cache\ProcessCacheDatabase;
use Nowo\CookieConsentBundle\Tests\Support\RecordingLogger;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * 2.4.0: the two DELs — DEL #1 at once, DEL #2 when the runner returns after the outermost commit, else at the end of
 * the writer's unit of work; failures never break a write.
 */
final class ProfilesInvalidatorTest extends TestCase
{
    private ?ProcessCacheDatabase $db = null;

    protected function tearDown(): void
    {
        $this->db?->close();
        $this->db = null;
    }

    public function testInvalidateDeletesNowAndOnceMoreAtTheEndOfTheUnit(): void
    {
        $db = $this->db();
        $db->profile('A', true);
        $kept = $db->processCache->snapshotForUnit($db->entityManager);

        self::assertTrue($db->invalidator->invalidate());
        self::assertSame(1, $db->pool->deletes(), 'DEL #1');
        self::assertTrue($db->invalidator->isPending());
        self::assertNotSame($kept, $db->processCache->snapshotForUnit($db->entityManager), 'the local holder was dropped');

        $db->invalidator->flushPending();
        self::assertSame(2, $db->pool->deletes(), 'DEL #2 at the end of the unit');
        self::assertFalse($db->invalidator->isPending());

        $db->invalidator->flushPending();
        $db->invalidator->reset();
        self::assertSame(2, $db->pool->deletes(), 'nothing owed any more');
    }

    public function testARunnerReturningOutsideATransactionOwesNothingMore(): void
    {
        $db = $this->db();
        $db->invalidator->invalidate();

        $db->invalidator->writeReturned($db->entityManager->getConnection());

        self::assertSame(2, $db->pool->deletes(), 'DEL #1 (listener) + DEL #2 (after the commit)');
        self::assertFalse($db->invalidator->isPending());
    }

    public function testARunnerReturningInsideAHostTransactionOwesDelTwoUntilTheEndOfTheUnit(): void
    {
        $db         = $this->db();
        $connection = $db->entityManager->getConnection();
        $connection->beginTransaction();

        $db->invalidator->writeReturned($connection);
        self::assertSame(1, $db->pool->deletes());
        self::assertTrue($db->invalidator->isPending());

        $connection->commit();
        $db->invalidator->reset();
        self::assertSame(2, $db->pool->deletes(), 'kernel.reset (or the end of the unit) runs DEL #2');
        self::assertFalse($db->invalidator->isPending());
    }

    public function testAPoolFailureIsLoggedAndNeverBreaksTheWrite(): void
    {
        $logger         = new RecordingLogger();
        $db             = $this->db($logger);
        $db->pool->fail = true;

        self::assertFalse($db->invalidator->invalidate(), 'the failure is reported to the caller');
        $db->invalidator->writeReturned($db->entityManager->getConnection());

        self::assertSame(2, $db->pool->deletes());
        self::assertCount(2, $logger->records);
        self::assertStringContainsString('could not be deleted', $logger->records[0]);
    }

    public function testWithoutTheProcessCacheEveryMethodIsANoOp(): void
    {
        $db          = $this->db();
        $invalidator = new ProfilesInvalidator();

        self::assertTrue($invalidator->invalidate());
        $invalidator->writeReturned($db->entityManager->getConnection());
        $invalidator->flushPending();
        $invalidator->reset();

        self::assertFalse($invalidator->isPending());
        self::assertSame(0, $db->pool->deletes());
    }

    public function testItListensToTheEndOfEveryUnitOfWork(): void
    {
        $events = ProfilesInvalidator::getSubscribedEvents();

        foreach ([
            KernelEvents::TERMINATE,
            CookieConsentPrivateManagerBoundarySubscriber::MESSENGER_WORKER_MESSAGE_HANDLED,
            CookieConsentPrivateManagerBoundarySubscriber::MESSENGER_WORKER_MESSAGE_FAILED,
            CookieConsentPrivateManagerBoundarySubscriber::CONSOLE_TERMINATE,
        ] as $event) {
            self::assertSame(['flushPending', -4096], $events[$event] ?? null, $event);
        }
        self::assertCount(4, $events);
    }

    private function db(?RecordingLogger $logger = null): ProcessCacheDatabase
    {
        return $this->db = ProcessCacheDatabase::create(logger: $logger);
    }
}
