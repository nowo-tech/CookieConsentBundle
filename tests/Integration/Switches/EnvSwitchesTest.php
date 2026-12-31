<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Integration\Switches;

use Nowo\CookieConsentBundle\EventSubscriber\CookieConsentAdminAccessSubscriber;
use Nowo\CookieConsentBundle\Security\AllowAllCookieConsentAccessChecker;
use Nowo\CookieConsentBundle\Security\ConfigurableCookieConsentAccessChecker;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Filesystem\Filesystem;

use function assert;

/**
 * Options written as `%env(...)%` on a real kernel (compiled and dumped, debug off): the value counts at run time, or the
 * build says that the option takes a literal.
 */
final class EnvSwitchesTest extends TestCase
{
    private const SWITCH = '%env(bool:NOWO_TEST_SWITCH)%';

    protected function setUp(): void
    {
        (new Filesystem())->remove(SwitchesKernel::root());
    }

    protected function tearDown(): void
    {
        self::setVariable(null);
        (new Filesystem())->remove(SwitchesKernel::root());
    }

    /**
     * @return iterable<string, array{array<string, mixed>, string|null, string}>
     */
    public static function refusals(): iterable
    {
        yield 'variable' => [['security' => ['allow_unauthenticated' => self::SWITCH]], null, 'test'];
        yield 'variable and access_checker' => [['security' => ['allow_unauthenticated' => self::SWITCH, 'access_checker' => 'app.checker']], null, 'test'];
        yield 'variable left by when@<env>' => [[], 'literal_overrides_variable', 'other'];
        yield 'variable set by when@<env>' => [[], 'variable_overrides_literal', 'variable'];
        yield 'parameter that holds a variable' => [[], 'parameter_variable', 'test'];
    }

    /**
     * @param array<string, mixed> $config
     */
    #[DataProvider('refusals')]
    public function testAllowUnauthenticatedRefusesAVariable(array $config, ?string $file, string $environment): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('"nowo_cookie_consent.security.allow_unauthenticated" must be a literal true or false');
        $this->container($config, $file, $environment);
    }

    /**
     * @return iterable<string, array{array<string, mixed>, string}>
     */
    public static function pages(): iterable
    {
        yield 'web_ui.enabled' => [['web_ui' => ['enabled' => self::SWITCH]], 'web_ui.enabled'];
    }

    /**
     * @param array<string, mixed> $config
     */
    #[DataProvider('pages')]
    public function testASwitchOfThePagesRefusesAVariable(array $config, string $key): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('"nowo_cookie_consent.' . $key . '" must be a literal true or false');
        $this->container($config, uiKit: false);
    }

    /**
     * @param array<string, mixed> $config
     */
    #[DataProvider('pages')]
    public function testASwitchOfThePagesRefusesAVariableWithUiKit(array $config): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->container($config);
    }

    #[TestWith([true])]
    #[TestWith([false])]
    public function testALiteralFalseTurnsThePagesOff(bool $uiKit): void
    {
        $container = $this->container(['web_ui' => ['enabled' => false]], uiKit: $uiKit);

        self::assertFalse($container->getParameter('nowo_cookie_consent.web_ui.enabled'));
    }

    /**
     * @return iterable<string, array{string, string, class-string}>
     */
    public static function literals(): iterable
    {
        yield 'true replaces the variable' => ['literal_overrides_variable', 'on', AllowAllCookieConsentAccessChecker::class];
        yield 'false replaces the variable' => ['literal_overrides_variable', 'off', ConfigurableCookieConsentAccessChecker::class];
        yield 'other environment' => ['variable_overrides_literal', 'other', ConfigurableCookieConsentAccessChecker::class];
        yield 'parameter that holds false' => ['parameter_literal', 'test', ConfigurableCookieConsentAccessChecker::class];
        yield 'parameter that holds true' => ['parameter_literal', 'on', AllowAllCookieConsentAccessChecker::class];
    }

    /**
     * @param class-string $checker
     */
    #[DataProvider('literals')]
    public function testALiteralChoosesTheAccessChecker(string $file, string $environment, string $checker): void
    {
        $container = $this->container([], $file, $environment);

        self::assertInstanceOf($checker, (new ReflectionProperty(CookieConsentAdminAccessSubscriber::class, 'accessChecker'))->getValue($container->get(CookieConsentAdminAccessSubscriber::class)));
    }

    /**
     * Services of a fresh kernel. The container is built once per test, then read from its dump.
     *
     * @param array<string, mixed> $config
     */
    private function container(array $config, ?string $file = null, string $environment = 'test', bool $uiKit = true): ContainerInterface
    {
        $kernel = new SwitchesKernel($config, $file, $environment, $uiKit);
        $kernel->boot();
        $container = $kernel->getContainer()->get('test.service_container');
        assert($container instanceof ContainerInterface);

        return $container;
    }

    private static function setVariable(?string $value): void
    {
        $_ENV['NOWO_TEST_SWITCH'] = $value; // @phpstan-ignore frankenphp.worker.noEnvMutation
    }
}
