<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Fixtures\RoutePrefix;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Attribute routes for CookieConsentRouteLoaderTest: the bare prefix, a page under it, a look-alike path and another one.
 */
final class PrefixFixtureController
{
    #[Route('/cookie-consent-config', name: 'fixture_root', methods: ['GET'])]
    public function root(): Response
    {
        return new Response();
    }

    #[Route('/cookie-consent-config/{id}/page', name: 'fixture_page', requirements: ['id' => '\d+'], defaults: ['tab' => 'main'], host: 'admin.example.com', methods: ['GET', 'POST'], schemes: ['https'], condition: 'true')]
    public function page(): Response
    {
        return new Response();
    }

    #[Route('/cookie-consent-configuration', name: 'fixture_lookalike')]
    public function lookalike(): Response
    {
        return new Response();
    }

    #[Route('/elsewhere', name: 'fixture_elsewhere')]
    public function elsewhere(): Response
    {
        return new Response();
    }
}
