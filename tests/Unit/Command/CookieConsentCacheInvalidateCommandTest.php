<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Unit\Command;

use Nowo\CookieConsentBundle\Cache\CookieConsentCacheInvalidatorInterface;
use Nowo\CookieConsentBundle\Command\CookieConsentCacheInvalidateCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class CookieConsentCacheInvalidateCommandTest extends TestCase
{
    public function testItInvalidatesWhenTheProcessCacheIsOn(): void
    {
        $invalidator = $this->createMock(CookieConsentCacheInvalidatorInterface::class);
        $invalidator->expects(self::once())->method('invalidate')->willReturn(true);
        $tester = new CommandTester(new CookieConsentCacheInvalidateCommand($invalidator, true));

        self::assertSame(Command::SUCCESS, $tester->execute([]));
        self::assertStringContainsString('was invalidated', $tester->getDisplay());
        self::assertSame(CookieConsentCacheInvalidateCommand::NAME, (new CookieConsentCacheInvalidateCommand($invalidator))->getName());
    }

    public function testItExitsOneWhenThePoolFailedToDeleteTheToken(): void
    {
        $invalidator = $this->createMock(CookieConsentCacheInvalidatorInterface::class);
        $invalidator->expects(self::once())->method('invalidate')->willReturn(false);
        $tester = new CommandTester(new CookieConsentCacheInvalidateCommand($invalidator, true));

        self::assertSame(Command::FAILURE, $tester->execute([]));
        self::assertStringContainsString('could not be invalidated', $tester->getDisplay());
    }

    public function testItIsANoOpWhenTheProcessCacheIsOff(): void
    {
        $invalidator = $this->createMock(CookieConsentCacheInvalidatorInterface::class);
        $invalidator->expects(self::never())->method('invalidate');
        $tester = new CommandTester(new CookieConsentCacheInvalidateCommand($invalidator));

        self::assertSame(Command::SUCCESS, $tester->execute([]));
        self::assertStringContainsString('disabled', $tester->getDisplay());
    }
}
