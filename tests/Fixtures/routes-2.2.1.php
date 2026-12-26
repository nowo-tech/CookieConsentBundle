<?php

declare(strict_types=1);

/*
 * The bundle routes of 2.2.1 (routing.yaml with `type: attribute`), in collection order: name => path, methods and
 * requirements. 2.3.0 with the default `web_ui.route_prefix` must produce exactly this.
 */
return [
    'nowo_cookie_consent.config' => [
        'path'         => '/cookie-consent/config',
        'methods'      => ['GET'],
        'requirements' => [],
    ],
    'nowo_cookie_consent.config_localized' => [
        'path'         => '/{_locale}/cookie-consent/config',
        'methods'      => ['GET'],
        'requirements' => ['_locale' => '[a-z]{2}(-[A-Z]{2})?'],
    ],
    'nowo_cookie_consent_config_settings_edit' => [
        'path'         => '/cookie-consent-config/{configId}/settings',
        'methods'      => ['GET'],
        'requirements' => ['configId' => '\d+'],
    ],
    'nowo_cookie_consent_config_settings_section' => [
        'path'         => '/cookie-consent-config/{configId}/settings/{section}',
        'methods'      => ['GET', 'POST'],
        'requirements' => ['configId' => '\d+', 'section' => 'profile|behavior|appearance|consent-modal|preferences-modal|route-targeting'],
    ],
    'nowo_cookie_consent.show' => [
        'path'         => '/cookie_consent',
        'methods'      => [],
        'requirements' => [],
    ],
    'nowo_cookie_consent.show_if_not_set' => [
        'path'         => '/cookie_consent_alt',
        'methods'      => [],
        'requirements' => [],
    ],
    'nowo_cookie_consent_cookie_definitions_index' => [
        'path'         => '/cookie-consent-config/{configId}/cookies',
        'methods'      => ['GET'],
        'requirements' => ['configId' => '\d+'],
    ],
    'nowo_cookie_consent_cookie_definitions_new' => [
        'path'         => '/cookie-consent-config/{configId}/cookies/new',
        'methods'      => ['GET', 'POST'],
        'requirements' => ['configId' => '\d+'],
    ],
    'nowo_cookie_consent_cookie_definitions_edit' => [
        'path'         => '/cookie-consent-config/{configId}/cookies/{id}/edit',
        'methods'      => ['GET', 'POST'],
        'requirements' => ['configId' => '\d+', 'id' => '\d+'],
    ],
    'nowo_cookie_consent_cookie_definitions_delete' => [
        'path'         => '/cookie-consent-config/{configId}/cookies/{id}/delete',
        'methods'      => ['POST'],
        'requirements' => ['configId' => '\d+', 'id' => '\d+'],
    ],
];
