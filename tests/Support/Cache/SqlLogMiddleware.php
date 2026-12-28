<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Support\Cache;

use Doctrine\DBAL\Driver;
use Doctrine\DBAL\Driver\Connection;
use Doctrine\DBAL\Driver\Middleware;
use Doctrine\DBAL\Driver\Middleware\AbstractConnectionMiddleware;
use Doctrine\DBAL\Driver\Middleware\AbstractDriverMiddleware;
use Doctrine\DBAL\Driver\Result;
use Doctrine\DBAL\Driver\Statement;
use SensitiveParameter;

use function array_filter;
use function array_values;
use function count;
use function str_contains;

/**
 * DBAL middleware recording every SQL statement sent (tests only): counts the queries on the consent profile tables.
 * Registered as a service, DoctrineBundle tags it `doctrine.middleware` (autoconfiguration). The log is static: the
 * tests reset it before the requests they measure.
 */
final class SqlLogMiddleware implements Middleware
{
    /** @var list<string> */
    // @phpstan-ignore frankenphp.worker.noMutableStaticProperty (test-only SQL log, cleared by every test)
    public static array $statements = [];

    public static function clear(): void
    {
        // @phpstan-ignore frankenphp.worker.noMutableStaticProperty (test-only SQL log, cleared by every test)
        self::$statements = [];
    }

    /**
     * Statements whose SQL contains `$needle` (e.g. "dashboard_cookie_config").
     */
    public static function count(string $needle): int
    {
        return count(self::matching($needle));
    }

    /**
     * @return list<string>
     */
    public static function matching(string $needle): array
    {
        return array_values(array_filter(self::$statements, static fn (string $sql): bool => str_contains($sql, $needle)));
    }

    public function wrap(Driver $driver): Driver
    {
        return new class($driver) extends AbstractDriverMiddleware {
            public function connect(#[SensitiveParameter] array $params): Connection
            {
                return new class(parent::connect($params)) extends AbstractConnectionMiddleware {
                    public function prepare(string $sql): Statement
                    {
                        // @phpstan-ignore frankenphp.worker.noMutableStaticProperty (test-only SQL log, cleared by every test)
                        SqlLogMiddleware::$statements[] = $sql;

                        return parent::prepare($sql);
                    }

                    public function query(string $sql): Result
                    {
                        // @phpstan-ignore frankenphp.worker.noMutableStaticProperty (test-only SQL log, cleared by every test)
                        SqlLogMiddleware::$statements[] = $sql;

                        return parent::query($sql);
                    }
                };
            }
        };
    }
}
