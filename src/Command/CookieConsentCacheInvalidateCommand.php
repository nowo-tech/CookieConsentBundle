<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Command;

use Nowo\CookieConsentBundle\Cache\CookieConsentCacheInvalidatorInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * 2.4.0: `nowo:cookie-consent:cache:invalidate` deletes the shared generation token of the consent profiles, so every
 * process and server reloads them on its next unit of work. Run it after a write the bundle does not see: raw SQL,
 * `doctrine:migrations:migrate`, a database restore. Always registered (with symfony/console); a no-op when
 * `process_cache.enabled` is false. Exits 1 when the shared pool failed to delete the token.
 */
#[AsCommand(name: self::NAME, description: 'Invalidates the process cache of the cookie consent profiles in every process')]
final class CookieConsentCacheInvalidateCommand extends Command
{
    public const NAME = 'nowo:cookie-consent:cache:invalidate';

    /**
     * @param CookieConsentCacheInvalidatorInterface $invalidator deletes the shared generation token
     * @param bool $enabled `process_cache.enabled` (false: the command does nothing)
     */
    public function __construct(
        private readonly CookieConsentCacheInvalidatorInterface $invalidator,
        private readonly bool $enabled = false,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        if (!$this->enabled) {
            $output->writeln('The cookie consent process cache is disabled (nowo_cookie_consent.process_cache.enabled: false): nothing to invalidate.');

            return Command::SUCCESS;
        }

        if (!$this->invalidator->invalidate()) {
            $output->writeln('<error>The cookie consent process cache could not be invalidated: the shared cache pool failed to delete the generation token (see the logs). Other processes may serve the previous profiles until process_cache.max_age.</error>');

            return Command::FAILURE;
        }

        $output->writeln('The cookie consent process cache was invalidated: every process reloads the profiles on its next request.');

        return Command::SUCCESS;
    }
}
