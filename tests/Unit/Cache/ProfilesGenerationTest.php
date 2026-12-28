<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Cache;

use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use LogicException;
use Nowo\CookieConsentBundle\Cache\ProfilesGeneration;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Tests\Support\Cache\SpyPool;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;

use function preg_match;

/**
 * 2.4.0: the generation token — random hex, created and saved on a miss, deleted on a write; the key depends on the
 * database and the table prefix.
 */
final class ProfilesGenerationTest extends TestCase
{
    public function testAMissCreatesAndSavesARandomTokenThatLaterReadsReturn(): void
    {
        $pool       = new SpyPool();
        $generation = new ProfilesGeneration($pool, $this->registry(['dbname' => 'app']));

        $token = $generation->current();

        self::assertSame(1, preg_match('/^[0-9a-f]{32}$/', $token), '128-bit hex');
        self::assertSame(1, $pool->saves());
        self::assertSame($token, $generation->current(), 'a hit');
        self::assertSame(1, $pool->saves());

        $generation->bump();
        self::assertSame(1, $pool->deletes());
        self::assertNotSame($token, $generation->current(), 'never a counter');
    }

    public function testTheTokenItemGetsTheTtl(): void
    {
        $item = $this->createMock(CacheItemInterface::class);
        $item->method('isHit')->willReturn(false);
        $item->expects(self::once())->method('expiresAfter')->with(120);
        $pool = $this->createStub(CacheItemPoolInterface::class);
        $pool->method('getItem')->willReturn($item);

        (new ProfilesGeneration($pool, $this->registry([]), 120))->current();
    }

    public function testATtlOfZeroNeverExpiresAndANonStringValueIsAMiss(): void
    {
        $item = $this->createMock(CacheItemInterface::class);
        $item->method('isHit')->willReturn(true);
        $item->method('get')->willReturn(42);
        $item->expects(self::never())->method('expiresAfter');
        $item->expects(self::once())->method('set');
        $pool = $this->createMock(CacheItemPoolInterface::class);
        $pool->method('getItem')->willReturn($item);
        $pool->expects(self::once())->method('save');

        (new ProfilesGeneration($pool, $this->registry([]), 0))->current();
    }

    public function testTheKeyDependsOnTheDatabaseAndTheTablePrefix(): void
    {
        $pool = new SpyPool();
        $a    = (new ProfilesGeneration($pool, $this->registry(['dbname' => 'app', 'host' => 'db', 'port' => 3306])))->key();

        self::assertStringStartsWith(ProfilesGeneration::KEY_PREFIX, $a);
        self::assertSame($a, (new ProfilesGeneration($pool, $this->registry(['dbname' => 'app', 'host' => 'db', 'port' => 3306])))->key());
        self::assertNotSame($a, (new ProfilesGeneration($pool, $this->registry(['dbname' => 'other', 'host' => 'db', 'port' => 3306])))->key());
        self::assertNotSame($a, (new ProfilesGeneration($pool, $this->registry(['dbname' => 'app', 'host' => 'db2', 'port' => 3306])))->key());
        self::assertNotSame($a, (new ProfilesGeneration($pool, $this->registry(['dbname' => 'app', 'host' => 'db', 'port' => 3307])))->key());
        self::assertNotSame($a, (new ProfilesGeneration($pool, $this->registry(['dbname' => 'app', 'host' => 'db', 'port' => 3306], 'demo_dashboard_cookie_config')))->key());
        self::assertNotSame($a, (new ProfilesGeneration($pool, $this->registry(['path' => '/var/a.sqlite', 'host' => 'db', 'port' => 3306])))->key());
        self::assertSame(
            (new ProfilesGeneration($pool, $this->registry(['dbname' => ['not', 'scalar']])))->key(),
            (new ProfilesGeneration($pool, $this->registry([])))->key(),
            'a non-scalar parameter counts as empty',
        );
    }

    public function testAMissingManagerFails(): void
    {
        $registry = $this->createStub(ManagerRegistry::class);
        $registry->method('getManagerForClass')->willReturn($this->createStub(ObjectManager::class));

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('No Doctrine entity manager handles');

        (new ProfilesGeneration(new SpyPool(), $registry))->key();
    }

    /**
     * @param array<string, mixed> $params
     */
    private function registry(array $params, string $table = 'dashboard_cookie_config'): ManagerRegistry
    {
        $connection = $this->createStub(Connection::class);
        $connection->method('getParams')->willReturn($params);
        $metadata = new ClassMetadata(CookieConsentConfig::class);
        $metadata->setPrimaryTable(['name' => $table]);
        $em = $this->createStub(EntityManagerInterface::class);
        $em->method('getConnection')->willReturn($connection);
        $em->method('getClassMetadata')->willReturn($metadata);
        $registry = $this->createStub(ManagerRegistry::class);
        $registry->method('getManagerForClass')->willReturn($em);

        return $registry;
    }
}
