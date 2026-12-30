# Configuration

## Table of contents

- [Configuration reference](#configuration-reference)
  - [Storage and Doctrine](#storage-and-doctrine)
  - [Consent form and requests](#consent-form-and-requests)
  - [Where the modal renders and opens](#where-the-modal-renders-and-opens)
  - [Locale](#locale)
  - [Appearance and behaviour of the modal](#appearance-and-behaviour-of-the-modal)
  - [Admin Web UI and security](#admin-web-ui-and-security)
  - [GDPR personal data (`personal_data`)](#gdpr-personal-data-personal_data)
  - [Conflict answers (`conflict_response`)](#conflict-answers-conflict_response)
- [Dedicated entity manager](#dedicated-entity-manager)
- [Private entity manager](#private-entity-manager)
- [Table prefix](#table-prefix)
- [Locale detection](#locale-detection)
  - [UI theme](#ui-theme)
  - [Modal CSS and CSP (style-src nonces)](#modal-css-and-csp-style-src-nonces)
  - [Modal and bubble tokens](#modal-and-bubble-tokens)
  - [CSP nonce convention (`csp_nonce` request attribute)](#csp-nonce-convention-csp_nonce-request-attribute)
  - [Schema-ready probe (worker mode)](#schema-ready-probe-worker-mode)
  - [Process cache of the profiles](#process-cache-of-the-profiles)
  - [Recommended DB profile layout](#recommended-db-profile-layout)
- [Translations](#translations)
  - [How to override (application)](#how-to-override-application)
- [Database configuration](#database-configuration)
  - [Page overlay (per profile)](#page-overlay-per-profile)
- [Cookie inventory](#cookie-inventory)
  - [Database entities (recommended for admin CRUD)](#database-entities-recommended-for-admin-crud)
  - [Static YAML inventory](#static-yaml-inventory)
  - [Admin CRUD (bundle)](#admin-crud-bundle)
- [Granular cookie selection](#granular-cookie-selection)
- [Page interaction overlay](#page-interaction-overlay)
- [Preferences bubble](#preferences-bubble)
  - [Keeping the bubble clear of page content](#keeping-the-bubble-clear-of-page-content)
  - [Bubble icon allow-list](#bubble-icon-allow-list)
  - [Two-step modal](#two-step-modal)
- [Illustrations](#illustrations)
  - [Slots and assets](#slots-and-assets)
  - [Illustration provider (port)](#illustration-provider-port)
  - [Markup hooks](#markup-hooks)
  - [Motion and ornaments](#motion-and-ornaments)
  - [Runtime motion off](#runtime-motion-off)
- [Config API (GET)](#config-api-get)
- [Admin Web UI](#admin-web-ui)
  - [Admin route prefix](#admin-route-prefix)
- [Admin security](#admin-security)
- [FormKit profile (REQ-TWIG-005)](#formkit-profile-req-twig-005)
- [Twig overrides](#twig-overrides)
- [Twig helpers](#twig-helpers)
- [Cold start / Site Backup](#cold-start--site-backup)
- [Runtime settings (REQ-RUNTIME-004)](#runtime-settings-req-runtime-004)

Extension alias: `nowo_cookie_consent`

```yaml
# config/packages/nowo_cookie_consent.yaml
nowo_cookie_consent:
    doctrine:
        table_prefix: ''
        # entity_manager: cookie_consent   # optional dedicated entity manager (default: the default one)
        # Since 2.0 the bundle always writes through a private entity manager on your default manager (never flushes
        # yours); private_entity_manager is no longer needed (true: deprecated no-op; false: build error).

    # Categories shown in the modal (required is always shown)
    categories:
        - analytics
        - marketing
        - preferences

    # Persist user choices to CookieConsentLog entity
    use_logger: true

    # Load modal texts and display settings from Doctrine entities
    use_database_config: false

    # Show cookie definitions (name, category, duration, provider, purpose) in modal and legal pages
    use_cookie_inventory: false

    # Seconds a positive "config table exists" probe is memoized per worker (FrankenPHP/RoadRunner).
    # 0 = probe information_schema on every main request (pre-1.12 behaviour); -1 (2.4.0) = once per process.
    schema_ready_cache_ttl: 60

    # 2.4.0 (opt-in): one snapshot of the enabled profiles per process behind a token in a SHARED pool (see Process cache)
    # process_cache:
    #     enabled: false
    #     pool: cache.app          # a PSR-6 pool shared by every process and server
    #     token_ttl: 86400
    #     max_age: 300
    #     max_bytes: 524288

    # Floating cookie icon button to reopen preferences (any corner)
    preferences_bubble_enabled: false
    preferences_bubble_position: bottom-right   # bottom-left | top-right | top-left
    # preferences_bubble_border_color: null     # hex, e.g. #30363c — bubble outline and SVG icon color
    # preferences_bubble_icon: null             # custom HTML/SVG; empty = default cookie SVG

    # 2.2: host pictures for the bubble and the modal header (same-origin; see Illustrations)
    # illustration:
    #     provider: null                         # service id of a CookieConsentIllustrationProviderInterface
    #     motion: none                           # none | subtle
    #     bubble: { src: null, src_dark: null, ornament: null, width: 192, height: 192 }
    #     modal: { enabled: false, src: null, src_dark: null, ornament: null, alt: '', width: 336, height: 336 }

    # Fetch modal settings from GET /cookie-consent/config in the browser
    fetch_config_via_api: false

    # HttpOnly flag on consent cookies
    http_only: true

    # Optional route name used as form action
    form_action: null

    # Keep enabled. Modal JS double-submits SameOrigin CSRF for XHR (no native submit).
    csrf_protection: true

    # Routes where the modal must not auto-open
    disabled_routes:
        - privacy
        - imprint

    # Privacy link of the modal when the profile translation nowo_cookie_consent.privacy_route is empty (1.17)
    privacy_route: null

    # Route name patterns where the consent fragment is not rendered at all
    # (empty response; no Doctrine inventory/config work). Wildcards via fnmatch.
    # skip_render_routes:
    #     - staff_*
    #     - admin_*

    # When non-empty: render ONLY on these public route patterns (whitelist)
    # render_routes:
    #     - home
    #     - home_locale
    #     - guest_*
    #     - legal_*
    #     - nowo_auth_kit_*
    #     - health_*
    #     - nowo_pwa_*

    # Locale detection for the consent modal
    default_locale: en
    enabled_locales:
        - en
        - es
        - it
        - fr
        - de
        - pt
        - nl
        - pl
        - ca
    ui_theme: bootstrap   # bootstrap (default) or tailwind
    detect_locale_from_accept_language: true

    # Full-page overlay and scroll lock until the user chooses an option
    disable_page_interaction: false
```

## Configuration reference

Every key accepted under `nowo_cookie_consent` (run `php bin/console config:dump-reference nowo_cookie_consent` for the live tree). When `use_database_config: true`, the per-profile `CookieConsentConfig` values (admin settings) override the YAML defaults marked *(DB override)*.

### Storage and Doctrine

| Key | Default | Description |
|-----|---------|-------------|
| `doctrine.table_prefix` | `''` | Prefix for every bundle table (see [Table prefix](#table-prefix)) |
| `doctrine.entity_manager` | `null` | Since 1.27. Name of the entity manager the bundle entities are mapped on; null = the default one. The mapping is registered on that manager **only** (removed from the others, even a default manager with `auto_mapping: true` or a default metadata driver such as DoctrineBundle 3.4 `auto_discover_entities`; fixed in 1.30.1); the logger, repositories, schema probe and admin controllers all use it. The build fails if the manager does not exist. Consents are written with DBAL inserts (no flush of any entity manager) |
| `doctrine.private_entity_manager` | `null` | Since 2.0 the private entity manager is the only mode on your default manager (REQ-ARCH-001 rule 6): unset, the repositories, the admin controllers and the conflict listener use the bundle's private manager (transaction-doctrine's `PrivateEntityManager`) on your default manager's connection, mapping and event manager. `true`: no effect there (deprecated, removed in 3.0); with a dedicated `doctrine.entity_manager` it creates the private manager on that manager (1.34). `false`: build error (removed in 2.0). Ignored without DoctrineBundle. See [Private entity manager](#private-entity-manager) |
| `use_logger` | `true` | Persist consent choices to `CookieConsentLog` |
| `use_database_config` | `false` | Load modal copy and display settings from `CookieConsentConfig` profiles (see [Database configuration](#database-configuration)) |
| `schema_ready_cache_ttl` | `60` | Seconds a positive "config table exists" probe is memoized per worker; `0` probes every main request; `-1` (2.4.0) memoizes it for the life of the process (see [Schema-ready probe](#schema-ready-probe-worker-mode)) |
| `process_cache.enabled` | `false` | 2.4.0, opt-in. Serve the enabled profiles from one snapshot per process behind a generation token in a shared pool: 0 SQL per request (see [Process cache of the profiles](#process-cache-of-the-profiles)) |
| `process_cache.pool` | `cache.app` | Service id of a PSR-6 pool **shared by every process and server** (Redis, Memcached, a database pool). The build fails if it is not a service; a pool on `cache.adapter.apcu` / `cache.adapter.array` gets a "not shared" warning in the container build log |
| `process_cache.token_ttl` | `86400` | Seconds on the token item (Redis `volatile-lru` needs a TTL; `0` = no expiry). An expired token costs one reload per process |
| `process_cache.max_age` | `300` | Hard bound, in seconds, on a process snapshot: raw SQL, a migration, a restore or a lost invalidation are seen after it; `0` = no age bound |
| `process_cache.max_bytes` | `524288` | A snapshot larger than this (serialized bytes) is not kept across requests (warning log): the 2.3 cost |
| `use_cookie_inventory` | `false` | Expose cookie definitions in the preferences modal and legal pages |
| `cookie_inventory` | `[]` | Static cookie definitions used when the active profile has no `CookieDefinition` rows (see [Cookie inventory](#cookie-inventory)) |

### Consent form and requests

| Key | Default | Description |
|-----|---------|-------------|
| `categories` | `[analytics, marketing, preferences]` | Optional categories shown in the modal (`required` is always shown) |
| `http_only` | `true` | HttpOnly flag on consent cookies |
| `form_action` | `null` | Optional route name used as the consent form action |
| `csrf_protection` | `true` | CSRF protection on the consent form (keep enabled) |
| `fetch_config_via_api` | `false` | Expose `GET /cookie-consent/config` and let the front-end load settings via `fetch()` (see [Config API](#config-api-get)) |

### Where the modal renders and opens

| Key | Default | Description |
|-----|---------|-------------|
| `disabled_routes` | `[privacy, imprint]` | Route names where the modal never auto-opens (always wins over targeting) |
| `privacy_route` | `null` | *(1.17)* Route name of the privacy link when the profile translation `nowo_cookie_consent.privacy_route` is empty |
| `skip_render_routes` | `[]` | Route patterns (fnmatch) where the consent fragment is not rendered at all (empty response, no inventory/config queries) |
| `render_routes` | `[]` | When non-empty, the fragment renders **only** on these route patterns; `skip_render_routes` still wins |
| `route_targeting_mode` | `all` | *(DB override)* Where the modal opens automatically: `all` (every route except `disabled_routes`), `only` (only routes matching `target_routes`), `except` (every route except those matching `target_routes`) |
| `target_routes` | `[]` | *(DB override)* Route names or fnmatch patterns (`admin_*`) used by `route_targeting_mode: only` / `except`; ignored with `all` |

```yaml
nowo_cookie_consent:
    route_targeting_mode: except
    target_routes:
        - admin_*
        - staff_dashboard
```

### Locale

| Key | Default | Description |
|-----|---------|-------------|
| `default_locale` | `en` | Fallback locale (see [Locale detection](#locale-detection)) |
| `enabled_locales` | `[en, es, it, fr, de, pt, nl, pl, ca]` | Locales supported by the modal. A list, or a parameter / env var holding one (`'%kernel.enabled_locales%'`, `'%app.locales%'`, `'%env(json:APP_LOCALES)%'`) — see [Locale detection](#locale-detection) |
| `detect_locale_from_accept_language` | `true` | Use `Accept-Language` when no explicit locale is available |

### Appearance and behaviour of the modal

| Key | Default | Description |
|-----|---------|-------------|
| `ui_theme` | `bootstrap` | Markup framework of the public modal: `bootstrap` or `tailwind` (see [UI theme](#ui-theme)) |
| `color_theme` | `light` | *(DB override)* Colour preset: `light`, `dark`, `dark-turquoise`, `light-funky`, `elegant-black` |
| `dark_mode_enabled` | `false` | *(DB override)* Force the dark palette (adds the dark-mode classes even with a light `color_theme`) |
| `disable_transitions` | `false` | *(DB override)* Disable CSS transitions and animations inside the modal (`data-nowo-disable-transitions`) |
| `disable_page_interaction` | `false` | *(DB override)* Full-page overlay and scroll lock until the visitor chooses (see [Page interaction overlay](#page-interaction-overlay)) |
| `two_step_modal` | `false` | *(DB override)* Show a compact banner first, then the detailed preferences step |
| `open_preferences_modal` | `false` | *(DB override)* Skip the banner and open the preferences step directly when the modal appears (`data-nowo-open-preferences`) |
| `manage_iframe_placeholders` | `false` | *(DB override)* Replace embedded iframes with placeholders until their category is allowed (`data-nowo-manage-iframe-placeholders`) |
| `granular_cookie_selection` | `false` | *(DB override)* Per-cookie toggles inside optional categories (see [Granular cookie selection](#granular-cookie-selection)) |
| `preferences_bubble_enabled` | `false` | *(DB override)* Floating button to reopen preferences (see [Preferences bubble](#preferences-bubble)) |
| `preferences_bubble_position` | `bottom-right` | `bottom-right`, `bottom-left`, `top-right`, `top-left` |
| `preferences_bubble_border_color` | `null` | Hex colour of the bubble outline and icon |
| `preferences_bubble_icon` | `null` | Custom inline SVG / simple HTML, allowlist-sanitized |
| `preference_sections` | `[]` | Optional grouping of the preferences step (see below) |
| `illustration.provider` | `null` | 2.2: service id of a `CookieConsentIllustrationProviderInterface` (see [Illustrations](#illustrations)) |
| `illustration.motion` | `none` | 2.2: `subtle` = one pop of the bubble picture after the consent choice and a 2px hover/focus lift; nothing under reduced motion. 2.3: turn it off at runtime with `html[data-nowo-cc-motion="none"]` (see [Runtime motion off](#runtime-motion-off)) |
| `illustration.bubble.*` | `src`/`src_dark`/`ornament` `null`, `width`/`height` `192` | 2.2: picture inside the bubble ring (replaces the icon; always decorative) |
| `illustration.modal.*` | `enabled: false`, `src`/`src_dark`/`ornament` `null`, `alt: ''`, `width`/`height` `336` | 2.2: picture in the consent modal header, before the title |

`preference_sections` is a list of `{title, description, categories}` entries. Sections **without** `categories` replace the default "Cookie usage" intro (title + description shown above the toggles); sections **with** `categories` set the order in which the category toggles are rendered (categories not listed in any section are not shown). Titles and descriptions are rendered as-is, so pass already-translated text or translation keys you resolve in an override template.

```yaml
nowo_cookie_consent:
    preference_sections:
        - title: 'How we use cookies'
          description: 'Strictly necessary cookies are always on. Everything else is optional.'
        - categories: [required, preferences]
        - categories: [analytics, marketing]
```

### Admin Web UI and security

| Key | Default | Description |
|-----|---------|-------------|
| `web_ui.enabled` | `true` | Admin UI on/off (admin routes answer 404 when `false`). Literal value only: `%env(...)%` is refused |
| `web_ui.layout_template` | `null` | Per-bundle layout override; `null` = UiKit `nowo_ui_kit.layouts.admin` (REQ-UI-003) |
| `web_ui.templates.<page>` | `{}` | Per-page template override: `cookie_definition_index`, `cookie_definition_form`, `settings` |
| `web_ui.list_page_size` | `20` | Page size of admin lists |
| `web_ui.route_prefix` | `/cookie-consent-config` | 2.3: path prefix of the admin pages (see [Admin route prefix](#admin-route-prefix)); build-time, no `%env()%` |
| `web_ui.route_prefix_redirects` | `true` | 2.3: with another prefix, the old paths redirect (301 / 308) after the same access check |
| `security.access_checker` | `null` | Service id implementing `CookieConsentAccessCheckerInterface` |
| `security.access_roles` | `[ROLE_ADMIN]` | Roles allowed in the admin (empty = deny) |
| `security.allow_unauthenticated` | `false` | Demo/dev only. Literal `true` or `false`, or a `%parameter%` that holds one: it is read while the container is built, so `%env(bool:NAME)%` is refused. Use `when@dev` or `config/packages/dev/` to set it per environment. |

### GDPR personal data (`personal_data`)

| Key | Default | Description |
|-----|---------|-------------|
| `personal_data.enabled` | `true` | Register the UserKit eraser `cookie_consent_logs` and export section `cookie_consents` when UserKit is installed and the bundle entities are mapped. The ports themselves always exist. Set `false` when your app already erases the consent log |
| `personal_data.ip_windows` | `off` | `off`: erase by consent key only (IP windows in a subject are ignored). `erase`: also delete the rows of the subject's IP windows (an anonymised IP matches every visitor of the same /24 or /48 in the window). IP windows are never exported |
| `personal_data.ip_window_margin` | `PT0S` | ISO 8601 duration added before and after every window an IP window provider returns (only with `ip_windows: erase`) |
| `personal_data.subject_resolver` | `null` | Service id implementing `CookieConsentPersonalDataSubjectResolverInterface`; default: the windows of the tagged `CookieConsentIpWindowProviderInterface` services (only with `ip_windows: erase`, else no subject). See [USAGE](USAGE.md#gdpr-erasure-and-export) |

### Conflict answers (`conflict_response`)

Since 1.31 (REQ-RUNTIME-003). A lock conflict of the consent POST or of a bundle route answers 409 with
`X-Conflict-Code: CONFLICT_001` (+ `Retry-After`) or `CONFLICT_002`. See [CONCURRENCY](CONCURRENCY.md).

| Key | Default | Description |
|-----|---------|-------------|
| `conflict_response.status` | `null` | `409` or `503`. Null: nowo-tech/transaction-doctrine's `conflict_response` when its bundle is registered, else 409 |
| `conflict_response.retry_after` | `null` | `Retry-After` seconds of a `CONFLICT_001` answer. Null: transaction-doctrine's, else 1 |
| `conflict_response.commit_tracking` | `bundle` | Commits counted for `CONFLICT_002` without transaction-doctrine's `commit_detection`: `bundle` (the connection of the bundle's entity manager only), `all` (every connection) or `off` |

## Dedicated entity manager

```yaml
doctrine:
    dbal:
        connections:
            default: { url: '%env(resolve:DATABASE_URL)%' }
            consent: { url: '%env(resolve:CONSENT_DATABASE_URL)%' }
    orm:
        default_entity_manager: default
        entity_managers:
            default:
                connection: default
                auto_mapping: true      # fine: the bundle entities are removed from this manager
            cookie_consent:
                connection: consent

nowo_cookie_consent:
    doctrine:
        entity_manager: cookie_consent
```

The bundle tables then exist only on `cookie_consent` (run its schema tool or migrations with `--em=cookie_consent`).

## Private entity manager

Since 2.0 the only mode on your default entity manager (REQ-ARCH-001 rule 6; opt-in since 1.34, see
[UPGRADING "Private manager only"](UPGRADING.md#private-manager-only)). Nothing to configure: the bundle keeps its
writes out of your unit of work without a second connection or database.

- The private manager is created on your default manager's connection, mapping and event manager (or on
  `doctrine.entity_manager`'s when it names your default manager): the tables, migrations and connection stay the same.
- Admin saves (profile settings, cookie definitions) flush only the private manager, inside the bundle's own
  transaction; your pending changes are never written by them. A transaction you opened around a bundle call still
  includes the bundle's rows (same connection, savepoints).
- A failed save closes only the private manager; the next use creates a fresh one. It is also dropped at the start and
  end of every main request, Messenger message and outermost console command (FrankenPHP worker mode with the kernel
  reset off included) and at `kernel.reset`, so no entity loaded by the bundle survives a unit of work.
- Entities you get from the bundle's repositories (also through your manager's `getRepository()`) belong to the private
  manager: read them through `CookieConsentConfigReaderInterface` (view objects) or reference them by id; never
  persist or flush them with your own manager. `CookieConsentConfigRepository::saveSettings()` and
  `CookieDefinitionRepository::saveEdit()` refuse another manager, or an entity the bundle's manager does not hold,
  before writing anything.
- Seeding and provisioning: `CookieConsentProvisionerInterface` writes the default profile and its cookies through a
  private manager of its own, never through yours. See [USAGE.md "Seeding and provisioning (1.36)"](USAGE.md#seeding-and-provisioning-136).
- `doctrine.private_entity_manager: true` has no effect (deprecated, removed in 3.0) and `false` fails the build. A
  dedicated `doctrine.entity_manager` (previous section) keeps that manager as is; with `private_entity_manager: true`
  it gets the private manager on top of it (1.34 behaviour): with a dedicated manager the key keeps that meaning in 2.x
  and triggers no deprecation.

## Table prefix

When `doctrine.table_prefix` is set to e.g. `app_`, the log table becomes `app_dashboard_cookie_log`. Useful when multiple apps share a database or when your project uses a global table prefix convention (same pattern as [DashboardMenuBundle](https://github.com/nowo-tech/DashboardMenuBundle)).

The root `table_prefix` (deprecated since 1.3) was removed in 2.0: use `doctrine.table_prefix`.

## Locale detection

The bundle resolves the modal locale automatically in this order:

1. `locale` query parameter
2. `_locale` or `locale` request attribute
3. Main request locale (for ESI/sub-requests)
4. Current request locale
5. `Accept-Language` header (when `detect_locale_from_accept_language` is true)
6. `default_locale`

Configure supported languages with `enabled_locales`. Bundle translations ship for `en`, `es`, `it`, `fr`, `de`, `pt`, `nl`, `pl`, and `ca`.

`enabled_locales` can reuse the host's locale list instead of repeating it:

```yaml
nowo_cookie_consent:
    enabled_locales: '%kernel.enabled_locales%'   # framework.enabled_locales, or '%app.locales%'
    # enabled_locales: '%env(json:APP_LOCALES)%'  # APP_LOCALES='["en","es"]' (or '%env(csv:APP_LOCALES)%' with APP_LOCALES=en,es)
```

Parameters are resolved when the container is built (`nowo_cookie_consent.enabled_locales` holds the resolved list).
An env var is read at runtime by the locale resolver (and `nowo_cookie_consent_enabled_locales()`). Values are trimmed
and de-duplicated. Any other list option (`target_routes`, `disabled_routes`, …) can also be a
build-time parameter: `prepend()` no longer processes the whole raw configuration.

### UI theme

Choose the markup framework for the bundled consent modal:

```yaml
nowo_cookie_consent:
    ui_theme: bootstrap   # default
    # ui_theme: tailwind
```

- `bootstrap` — Bootstrap 5 modal markup (load Bootstrap CSS/JS in your layout, or rely on the CSS fallback in `nowo-consent-modal.js`).
- `tailwind` — Tailwind utility classes; load Tailwind in your layout (CDN or build). No Bootstrap required.

### Modal CSS and CSP (style-src nonces)

By default `nowo-consent-modal.js` injects `cookie-consent.css` as a `<style>` tag. Hosts with CSP **style nonces** should link the standalone file instead so styles are not dropped:

```twig
<link rel="stylesheet"
      href="{{ asset('nowo-cookie-consent.css', 'nowo_cookie_consent') }}"
      data-nowo-cookie-consent-css>
```

Markers that skip injection: `link[data-nowo-cookie-consent-css]`, `html[data-nowo-cookie-consent-external-css="true"]`, or `#cookieconsent[data-nowo-external-css="true"]`.

### Modal and bubble tokens

1.22. Geometry tokens a host sets (on `:root` or on `.nowo-cookie-consent`) instead of overriding rules. The kit never
declares them: each is read with today's value as the fallback, so leaving them unset changes nothing.

| Token | Fallback | Use |
| --- | --- | --- |
| `--nowo-cc-z-index` | `60` | Stacking of the modal overlay |
| `--nowo-cc-viewport-padding-top` | `1rem` | Space above the panel |
| `--nowo-cc-viewport-padding-bottom` | `1rem` | Space below the panel (for example a fixed footer height + gap) |
| `--nowo-cc-panel-max-height` | `100dvh` minus both paddings | Cap of the dialog and panel: header and buttons stay in view, the middle scrolls |
| `--nowo-cc-box-max-width` | `min(32rem, calc(100vw - 2rem))` | Width of the `box` layout |
| `--nowo-cc-bubble-z-index` | `1040` | Stacking of the preferences bubble |
| `--nowo-cc-illustration-size` | `112px` | 2.2: size of the modal header picture at 480px and wider |
| `--nowo-cc-illustration-size-compact` | `72px` | 2.2: size of the modal header picture below 480px (it is hidden when the header is narrower than 320px or the viewport at most 30rem high) |
| `--nowo-cc-bubble-offset-top` / `-bottom` | `1.25rem` (`0.75rem` below 480px) | Distance of the bubble from the top / bottom edge. 2.1: never less than the safe area + `0.75rem` (`0.5rem` below 480px) |
| `--nowo-cc-bubble-offset-inline` | `1.25rem` (`0.75rem` below 480px) | Distance of the bubble from the left / right edge. 2.1: never less than the safe area + `0.75rem` (`0.5rem` below 480px) |
| `--nowo-cc-bubble-size` | `4.25rem` | 2.1: width and height of the bubble at 480px and wider. Keep it at 44px or more (WCAG 2.5.5 touch target; WCAG 2.5.8 AA asks at least 24px) |
| `--nowo-cc-bubble-size-compact` | `max(3rem, 44px)` (48px) | 2.1: bubble size below 480px. The fallback never goes below 44px, even with a small root font size (for example `html { font-size: 62.5% }`). Keep a value you set at 44px or more (WCAG 2.5.5; 2.5.8 AA asks at least 24px); `4.25rem` keeps the full size on phones |
| `--nowo-cc-bubble-clearance` | `0px` | 2.1: extra lift of a **bottom** bubble, for example the height of a fixed bottom bar |
| `--nowo-cc-bubble-clear-base-padding` | `0px` | 2.1: bottom padding of your own that a `data-nowo-cookie-consent-bubble="clear"` element keeps, added to the bubble footprint |
| `--nowo-cc-bubble-shadow` | `0 4px 16px rgba(0, 0, 0, 0.12)` | Bubble shadow |
| `--nowo-cc-bubble-icon-filter` | `none` | Filter on the bubble SVG (the icon sanitizer drops SVG `<filter>`, so a drop shadow goes here) |
| `--nowo-cc-bubble-display-while-open` | `inline-flex` (visible) | `none` hides the bubble while the modal is open |
| `--nowo-cc-font-family` | `var(--nowo-ui-font-family, inherit)` | 1.23: font of the modal (the page font by default) |
| `--nowo-cc-intro-lines-phone` | `3` | 1.23: lines of the first-layer intro shown on phones (below 640px) before "Show more" |

**Brand primary (1.23, MUX-151).** In the default themes (`light`, `dark`, dark mode, host `data-theme`) the primary
button tokens read UiKit's: `--nowo-cc-btn-primary-bg: var(--nowo-ui-primary, #30363c)`,
`--nowo-cc-btn-primary-color: var(--nowo-ui-primary-contrast, #ffffff)`, `--nowo-cc-btn-primary-hover-bg:
var(--nowo-ui-primary-hover, color-mix(in srgb, var(--nowo-ui-primary, #30363c) 80%, #000000))` (dark: `#c2d0e0` /
`#161a1c` fallbacks). UiKit's appearance emitter maps the brand primary to `--nowo-ui-primary`, so the button follows
the brand. Set the `--nowo-cc-btn-primary-*` tokens on `.nowo-cookie-consent` to pin other colours. The named themes
keep their own palette.

**Compact first layer on phones (1.23).** Below 640px the header, body and footer insets shrink, the intro is clamped
with a "Show more" toggle (only when the text is cut; only in templates that include `_intro_more.html.twig`), and
with equal-weight buttons reject and accept share one row at the same size (one-step modal and the Tailwind template;
the Bootstrap two-step banner stacks the buttons full width, still the same size). The body scrolls; header and actions stay
in view. Accept and reject keep the same size, order and weight as on wider screens.

The open state is class-driven (no inline `display`): `.show` on `#cookieconsent` and `nowo-cookie-consent-open` on
`<html>` while the modal is shown (CSS fallback and Bootstrap modal alike). The kit stylesheet (injected or linked)
must be on the page; it already was for the layout.

With UiKit, map the tokens to its scale (dark mode follows UiKit's own tokens):

```css
:root {
  --nowo-cc-z-index: 60;
  --nowo-cc-viewport-padding-bottom: calc(var(--site-footer-height, 0px) + 0.75rem);
  --nowo-cc-bubble-offset-bottom: calc(var(--site-footer-height, 0px) + 1.25rem);
  --nowo-cc-bubble-shadow: var(--nowo-ui-shadow-popover, 0 4px 16px rgba(0, 0, 0, 0.12));
  --nowo-cc-overlay: var(--nowo-ui-overlay, rgba(0, 0, 0, 0.65));
  --nowo-cc-bubble-display-while-open: none;
}
```

### CSP nonce convention (`csp_nonce` request attribute)

Shared by all nowo-tech kits: when the host stores the per-request nonce in the request attribute `csp_nonce` (e.g. from a CSP subscriber), every `<script>` the bundle renders carries it:

```twig
{% set _csp_nonce = app is defined and app.request ? app.request.attributes.get('csp_nonce')|default('') : '' %}
<script src="…"{% if _csp_nonce %} nonce="{{ _csp_nonce }}"{% endif %} defer></script>
```

Covered: modal loader (Bootstrap + Tailwind), `_diagnostics_script.html.twig`, admin layout (Bootstrap bundle) and admin `nowo-ui-confirm.js`. Templates contain no inline event handlers and no inline `style` attributes (the preferences bubble accent uses `data-nowo-bubble-accent`, applied via CSSOM; 2.2 illustrations are sized, switched and animated by the stylesheet only).

When JS injects the modal `<style>` it sets `nonce` from, in order: the loader script (`document.currentScript.nonce`), `<meta name="csp-nonce" content="…">`, the first `<script nonce>` on the page. So `style-src-elem 'nonce-…'` works without linking the standalone CSS; linking it (above) remains the zero-JS option.

### Schema-ready probe (worker mode)

`CookieConsentSchemaReadySubscriber` (`kernel.request`, priority 33) checks that the consent config table exists so cold-start requests skip database work. A positive result is memoized in the service for `schema_ready_cache_ttl` seconds and deliberately **not** reset between requests, so in FrankenPHP worker mode only the first request per worker per TTL window probes the schema. A missing table is never memoized (probing continues until migrations run). Set `schema_ready_cache_ttl: 0` to probe on every request.

2.4.0: `schema_ready_cache_ttl: -1` (`CookieConsentSchemaReadySubscriber::PROCESS_LIFETIME`) memoizes a positive probe
for the life of the process: one probe per worker. A missing table is still never memoized. When resolving the profile
hits a missing table (`TableNotFoundException`, e.g. a schema dropped or restored at runtime), the memo is forgotten and
the next request probes again. The probe cannot run at cache warm-up instead: the warm-up may run without a database
(image build) and the compiled container is shared, so the first request of each process is the earliest correct point.

### Process cache of the profiles

2.4.0, **opt-in** (`process_cache.enabled: false` by default, identical to 2.3). With `use_database_config: true`, every
main request resolves the active profile: 2.3 runs 2 queries on `dashboard_cookie_config` and 1 on its translation table
per request. With the process cache:

- a generation token (a random 128-bit hex string) lives in `process_cache.pool`, under
  `nowo_cookie_consent.profiles.gen.v1.<xxh128(database, host, port, profile table)>`; the token lives **only** in the pool;
- each process keeps ONE snapshot of the enabled profiles and their translations (plain column arrays, no entity) loaded
  under that token with 2 DBAL queries;
- each request reads the token (one cache GET) and, when it matches and the snapshot is younger than `max_age`, hydrates
  fresh, **unmanaged** copies from the snapshot: 0 SQL on the profile tables;
- a write deletes the token (DEL #1 at once, inside the transaction when there is one; DEL #2 after the outermost commit,
  when the write's runner returns, else at the end of the writer's request, Messenger message or console command): every
  process reloads on its next request. Covered: the admin profile and cookie definition pages, `saveSettings()`
  (its "only one default" UPDATE included), the provisioning port, any flush of a profile, profile copy, cookie definition
  or definition copy through Doctrine, and SiteBackupBundle's restore (`RestoreCompletedEvent` and `RestoreFailedEvent`,
  when that bundle is installed);
- a read inside an open transaction, a pool failure or a snapshot larger than `max_bytes` loads for that request only
  and keeps nothing.

**Not seen until `max_age` (or the command):** raw SQL, migrations, SiteBackup chain restores, `nowo:site-backup:db-import`
and the setup wizard's SQL steps. Run `bin/console nowo:cookie-consent:cache:invalidate` (exit code 1 when the pool
failed to delete the token) after them (deploy:
after `doctrine:migrations:migrate`). Host code can call `CookieConsentCacheInvalidatorInterface::invalidate()`.

**The pool must be shared.** APCu, `array`, or a local filesystem pool across several servers keeps one token per server,
so other servers see a change only after `max_age`. A pool built on `cache.adapter.apcu` / `cache.adapter.array` gets a
warning in the container build log.

```yaml
framework:
    cache:
        pools:
            cache.cookie_consent: { adapter: cache.app, default_lifetime: 86400 }   # cache.app on Redis in production

nowo_cookie_consent:
    use_database_config: true
    schema_ready_cache_ttl: -1
    process_cache: { enabled: true, pool: cache.cookie_consent, max_age: 300 }
```

**Unmanaged copies.** With the process cache on, `findDefaultEnabled()`, `findAllEnabled()` and
`findAllEnabledNonDefault()` of `CookieConsentConfigRepository` (and the profile on the request attribute
`nowo_cookie_consent_config`) are copies no entity manager holds: never `persist()` / `flush()` them, and their
`getCookieDefinitions()` is empty. Load the managed entity with `find($id)` to edit it (see UPGRADING). The cookie
inventory queries the definitions by the profile id.

Memory: one generation per process (a few profiles × locales, a few KB), replaced on a new token, never accumulated,
capped by `max_bytes`. FrankenPHP worker mode: the holder deliberately survives requests and `kernel.reset`
(REQ-RUNTIME-002 exception, owner OK 2026-12-28; see `FRANKENPHP-WORKER-AUDIT.md`).

### Recommended DB profile layout

When `use_database_config: true`, modal **layout / position / equal-weight buttons** live on `CookieConsentConfig` (admin Profile settings), not YAML. Recommended defaults (new entity rows from 1.9.0):

| Option | Recommended |
|--------|-------------|
| Consent modal | `box` + `wide` + **bottom** + **left** + equal-weight buttons |
| Preferences modal | same corner + equal-weight buttons |

Override `--nowo-cc-*` tokens in host CSS to match brand colors.

Override templates per theme:

| Theme | Modal | Form theme |
|-------|-------|------------|
| bootstrap | `templates/bundles/NowoCookieConsentBundle/cookie_consent.html.twig` | `form/cookie_consent_theme.html.twig` |
| tailwind | `templates/bundles/NowoCookieConsentBundle/cookie_consent.tailwind.html.twig` | `form/cookie_consent_theme.tailwind.html.twig` |

Twig helpers:

- `nowo_cookie_consent_enabled_locales()`
- `nowo_cookie_consent_locale()`

## Translations

Translation domain: **`NowoCookieConsentBundle`** (CamelCase, matching the bundle name).

The bundle ships YAML files for `en`, `es`, `it`, `fr`, `de`, `pt`, `nl`, `pl`, and `ca` under `src/Resources/translations/`. Symfony loads the app translations first; missing keys fall back to the bundle.

### How to override (application)

1. Use the same domain: `NowoCookieConsentBundle`.
2. Create a file in your application:
   - `translations/NowoCookieConsentBundle.<locale>.yaml` (or `.xlf` if your project uses XLF).
3. Override only the keys you need. Keys not defined in the app file use the bundle default.

Example — override for the Spanish locale file (English sample values; replace with your locale copy):

```yaml
# translations/NowoCookieConsentBundle.es.yaml
nowo_cookie_consent:
    consent_modal:
        title: 'Cookie settings'
        description: 'We use cookies to improve your experience.'
    category:
        analytics: 'Analytics'
```

4. Clear the Symfony cache in dev if translations do not appear: `php bin/console cache:clear`.

Set the translation `nowo_cookie_consent.privacy_route` to a Symfony route name to link the privacy policy from the modal.
When it is empty, the config key `privacy_route` (1.17, default `null`) is used instead — one line for every locale and
profile, e.g. `privacy_route: legal_privacy` (LegalKitBundle prepends exactly that unless you set it).

When `use_database_config: true`, per-locale copy can also be stored in `CookieConsentConfigTranslation` entities (admin CRUD); YAML overrides still apply to keys not overridden in the database layer.

## Database configuration

When `use_database_config` is `true`, the bundle loads copy and display settings from Doctrine entities:

- `CookieConsentConfig` — behavior and modal layout (one default enabled record is typical)
- `CookieConsentConfigTranslation` — per-locale texts mapped to bundle translation keys

Tables: `dashboard_cookie_config` and `dashboard_cookie_config_translation` (with optional `doctrine.table_prefix`).

The Symfony 8 demo enables this option and provides an admin CRUD at `/demo/admin/cookie-consent-config`.

### Page overlay (per profile)

Enable the full-page overlay and scroll lock per consent profile:

1. Set `use_database_config: true` in `config/packages/nowo_cookie_consent.yaml`.
2. Open profile settings in the admin UI:
   - **Bundle admin** (import bundle routes): `/cookie-consent-config/{id}/settings` redirects to `/settings/profile` — routes `nowo_cookie_consent_config_settings_edit` (redirect) and `nowo_cookie_consent_config_settings_section` (section form)
   - Section slugs: `profile`, `behavior`, `appearance`, `consent-modal`, `preferences-modal`, `route-targeting`
   - **Symfony 8 demo**: **Admin → Cookie consent config → profile → Settings**
3. Open the **Appearance** tab, enable **Disable page interaction** (`disablePageInteraction`).
4. Adjust overlay intensity with **Color theme** on the same screen (`--nowo-cc-overlay` in CSS).

The bundle ships one FormType per settings tab under `Nowo\CookieConsentBundle\Form\Settings\` (resolved via `CookieConsentConfigSettingsSection::formType()`), `CookieConsentConfigSettingsAdminController`, area/section tab partials, and Bootstrap templates under `@NowoCookieConsentBundle/admin/config/`. Wire routes via `@NowoCookieConsentBundle/Resources/config/routing.yaml` (same as cookie inventory admin).

The database value overrides the global YAML default when both are set. Twig helper: `nowo_cookie_consent_disable_page_interaction()`.

## Cookie inventory

When `use_cookie_inventory` is `true`, the bundle exposes structured cookie definitions in the preferences modal (per category) and via `nowo_cookie_consent_cookie_inventory()`.

Each entry includes:

| Field | Description |
| --- | --- |
| `name` | Cookie name (e.g. `_ga`, `PHPSESSID`) |
| `category` | Consent block / category (`required`, `analytics`, `marketing`, …) |
| `duration` | Retention period (free text, e.g. `Session`, `2 years`) |
| `type` | `first_party` or `third_party` |
| `provider` | Vendor or domain (translatable) |
| `purpose` | GDPR purpose text (translatable) |
| `allowed_by_default` | Pre-check in granular mode before consent is saved (YAML: `allowed_by_default`; DB column). Default `false` (since 1.24, JD-L6); `required` cookies are always on |

### Database entities (recommended for admin CRUD)

When `use_database_config` is enabled, store definitions as Doctrine entities linked to each profile:

- `CookieDefinition` — `name`, `duration`, `category`, `type`, `sort_order`, `allowed_by_default`
- `CookieDefinitionTranslation` — per-locale `provider` and `purpose`

Tables (with optional prefix):

- `{prefix}dashboard_cookie_definition`
- `{prefix}dashboard_cookie_definition_translation`

Run `doctrine:schema:update` or add a migration after enabling the bundle entities. The demo seeds sample rows with `app:seed-cookie-definitions`.

### Static YAML inventory

When the active profile has no database rows, you can declare cookies in configuration:

```yaml
nowo_cookie_consent:
    use_cookie_inventory: true
    cookie_inventory:
        - name: PHPSESSID
          duration: Session
          category: required
          type: first_party
          sort_order: 0
          translations:
              en:
                  provider: This website
                  purpose: Keeps your session active.
              es:
                  provider: Este sitio
                  purpose: Keeps your session active.
        - name: _ga
          duration: 2 years
          category: analytics
          type: third_party
          sort_order: 10
          allowed_by_default: false
          translations:
              en:
                  provider: Google Analytics
                  purpose: Distinguishes users for statistics.
```

`allowed_by_default` (alias `allowedByDefault`) is optional. Without it an entry is not pre-ticked, unless its category
is `required` (since 1.24). It must be a boolean (`true`/`false`, `yes`/`no`, `on`/`off`, `1`/`0`): any other value
fails the container build.

Database definitions take precedence over YAML when both exist for the active profile.

Twig helper: `nowo_cookie_consent_cookie_inventory()`.

### Admin CRUD (bundle)

The bundle ships `CookieDefinitionAdminController` and Bootstrap admin templates under `@NowoCookieConsentBundle/admin/cookie_definition/`. Import the controller route in your app (same pattern as your config admin). Forms use `CookieDefinitionType` with embedded translations.

Route name prefix: `nowo_cookie_consent_cookie_definitions_*`.

## Granular cookie selection

When enabled, optional categories show a cookie inventory table with an **Allow** column. Visitors can toggle individual cookies; category switches sync with per-cookie choices.

Enable globally (YAML default) or per profile when `use_database_config: true`:

```yaml
nowo_cookie_consent:
    use_cookie_inventory: true
    granular_cookie_selection: true   # bundle default; overridden by CookieConsentConfig when DB config is active
```

Required cookies are always on and never appear in the granular toggle list.

Twig helper: `nowo_cookie_consent_granular_cookie_selection()`.

Per-cookie consent is stored in the consent cookie JSON map. Check programmatically:

```php
$cookieChecker->isCookieAllowedByUser('_ga', 'analytics');
```

## Page interaction overlay

When `disable_page_interaction` is `true`, the modal adds a full-page overlay and blocks scrolling until the visitor accepts, rejects, or saves preferences.

Enable globally in YAML (works without Doctrine):

```yaml
nowo_cookie_consent:
    disable_page_interaction: true
```

With `use_database_config: true`, the active `CookieConsentConfig` profile overrides the YAML default via `disablePageInteraction`.

Overlay opacity follows the active `color_theme` (`--nowo-cc-overlay` CSS variable). Twig helper: `nowo_cookie_consent_disable_page_interaction()`.

## Preferences bubble

When `preferences_bubble_enabled` is `true`, the bundle renders a fixed circular button with a cookie icon. It uses the same `data-nowo-open-consent` handler as manual “Cookie settings” links and opens the preferences step of the modal.

Keep the modal in the DOM after consent is saved:

```twig
{% if nowo_cookie_consent_should_embed_modal() %}
    {{ render(path('nowo_cookie_consent.show_if_not_set')) }}
{% endif %}
```

Position with `preferences_bubble_position`: `bottom-right` (default), `bottom-left`, `top-right`, or `top-left`.
The names are physical: `bottom-right` stays on the right in right-to-left pages.
Offsets, size, stacking, shadow, and hiding the bubble while the modal is open: [Modal and bubble tokens](#modal-and-bubble-tokens).

### Keeping the bubble clear of page content

2.1. The bubble is a fixed button, so it floats over whatever is under it. Three layers keep it out of the way, none
of which hides it (withdrawing consent stays as easy to reach as giving it):

1. **Safe area.** Every position keeps at least `0.75rem` from the notch, rounded corners and home indicator
   (`env(safe-area-inset-*)`, on pages with `viewport-fit=cover`). The offset tokens still apply; the larger of the two
   wins, so an offset that already adds the safe area is not counted twice, and an offset below `0.75rem` (including
   `0`) is floored at the safe area + `0.75rem` (`0.5rem` below 480px).
2. **Narrow viewports.** Below 480px the bubble is `max(3rem, 44px)` (48px; never under the 44px touch target of WCAG
   2.5.5, which also clears the 24px minimum of WCAG 2.5.8 AA) and sits `0.75rem` from the edges. Tune with
   `--nowo-cc-bubble-size-compact` and the offset tokens.
3. **Page opt-in: `data-nowo-cookie-consent-bubble="clear"`.** Put it on `<html>` of pages whose last control sits at
   the bottom of the page (login, sign-up, checkout). The kit sets `padding-block-end` to the bubble footprint (size +
   bottom offset + clearance + `0.5rem`), so the page can scroll its last button above the bubble, and
   `scroll-padding-block-end` to the same footprint, so the browser scrolls a focused field or button clear of the
   bubble (WCAG 2.4.11). On another element (`<body>`, `<main>`, a scrolling form panel) the attribute does the same on
   that element, so an element that is its own scroll container keeps the focus clearance too.
   - `padding-block-end` **replaces the element's own bottom padding**. To keep yours, set
     `--nowo-cc-bubble-clear-base-padding` on the element: the kit adds it through `calc()`.
   - **Bottom positions only** (`bottom-right`, `bottom-left`). A `top-*` bubble is not covered: the attribute does not
     know the position and reserves space at the bottom. For a top bubble over a header, use `--nowo-cc-bubble-offset-top`.

Use `--nowo-cc-bubble-clearance` when something fixed sits at the bottom (a cookie-free bottom bar, a sticky footer):
it lifts a bottom bubble above it, and the `clear` reserve grows with it.

Example for auth pages (Twig layout of the login and sign-up pages):

```twig
{# templates/security/_layout.html.twig #}
<!DOCTYPE html>
<html lang="{{ app.request.locale }}" data-nowo-cookie-consent-bubble="clear">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    …
```

```css
/* Optional: a fixed bottom bar of 3.5rem on the same pages. */
:root {
  --nowo-cc-bubble-clearance: 3.5rem;
}
```

Set `preferences_bubble_border_color` (hex, e.g. `#60fed2`) for the transparent bubble outline and cookie icon. With `use_database_config: true`, configure per profile via `CookieConsentConfig::preferencesBubbleBorderColor` in the admin settings form.

Set `preferences_bubble_icon` to custom inline SVG or simple inline HTML (e.g. an emoji wrapped in a `<span>`). The markup must be well-formed XML and is allowlist-sanitized (SVG shapes/gradients and `span`/`i`/`b`/`strong`/`em`/`small`; no scripts, event handlers, `style`, external `href`/`url()`); invalid YAML values fail container compilation, invalid admin input is rejected and unsafe stored values fall back to the default icon. With `use_database_config: true`, configure per profile via `CookieConsentConfig::preferencesBubbleIcon` in the admin settings form. Leave empty to use the default cookie SVG.

### Bubble icon allow-list

`PreferencesBubbleIconSanitizer` parses the icon as XML (wrapped in a root element, so several top-level nodes are
fine), re-serializes it from the DOM and keeps only what is listed here:

| Kind | Allowed |
| --- | --- |
| SVG elements (SVG namespace or none) | `svg`, `g`, `path`, `circle`, `ellipse`, `rect`, `line`, `polyline`, `polygon`, `title`, `desc`, `defs`, `symbol`, `use`, `linearGradient`, `radialGradient`, `stop`, `clipPath`, `mask`, `text`, `tspan` |
| HTML elements (XHTML namespace or none) | `span`, `i`, `b`, `strong`, `em`, `small` |
| Attributes | `class`, `id`, `role`, `aria-hidden`, `aria-label`, `focusable`, `viewBox`, `width`, `height`, `version`, `preserveAspectRatio`, `fill`, `fill-rule`, `fill-opacity`, `stroke`, `stroke-width`, `stroke-linecap`, `stroke-linejoin`, `stroke-miterlimit`, `stroke-dasharray`, `stroke-dashoffset`, `stroke-opacity`, `clip-rule`, `clip-path`, `mask`, `d`, `cx`, `cy`, `r`, `rx`, `ry`, `fx`, `fy`, `x`, `y`, `x1`, `y1`, `x2`, `y2`, `dx`, `dy`, `points`, `transform`, `opacity`, `offset`, `stop-color`, `stop-opacity`, `gradientUnits`, `gradientTransform`, `spreadMethod`, `maskUnits`, `clipPathUnits`, `vector-effect`, `shape-rendering`, `text-anchor`, `font-size`, `font-family`, `font-weight`, `color`, `href` / `xlink:href` |

- **Rejected** (the whole icon fails: container compilation for YAML, a form error in the admin, the default icon for a
  stored value): any other element — notably `img`, `image`, `script`, `style`, `foreignObject`, `a`, `iframe` and the
  SVG filter primitives (`filter`, `feDropShadow`, `feGaussianBlur`, `feOffset`, …) and `animate*` / `set`; `on*`
  attributes; `href` other than a local fragment (`#id`); `url(…)` other than `url(#id)`; `javascript:`, `vbscript:`,
  `data:` and `expression(` anywhere in a value; malformed XML (unclosed tags, HTML-only syntax such as `<br>`).
- **Dropped silently**: attributes not listed (including `style` and `filter`) and attributes in other namespaces;
  comments and processing instructions. Text is kept (escaped).
- Element names keep their case (`linearGradient`); the allow-list check is case-insensitive.

Effects that need a filter (drop shadows, blur) belong in CSS on the bubble button
(`.nowo-cookie-consent__preferences-bubble`), not in the icon. To use an image file, inline its SVG source instead of
an `<img>`:

```yaml
nowo_cookie_consent:
    # Before (rejected: img)
    # preferences_bubble_icon: '<img src="/images/cookie.svg" alt="">'
    # After: the <svg> of /images/cookie.svg, without filters or style attributes
    preferences_bubble_icon: >-
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">
        <circle cx="12" cy="12" r="10" fill="currentColor"/>
        <circle cx="9" cy="9" r="1.5" fill="#fff"/><circle cx="15" cy="13" r="1.5" fill="#fff"/>
        </svg>
```

Twig helpers:

- `nowo_cookie_consent_preferences_bubble_enabled()`
- `nowo_cookie_consent_preferences_bubble_position()`
- `nowo_cookie_consent_should_embed_modal()`

Override markup: `templates/bundles/NowoCookieConsentBundle/cookie_consent_preferences_bubble.html.twig`.

### Two-step modal

When `two_step_modal` is enabled on the profile, the preferences step includes a close control (`data-nowo-hide-preferences`) that returns to the compact consent banner without closing the modal.

## Illustrations

2.2. A host picture in the preferences bubble (inside the accent ring, replacing the icon) and, optionally, in the
consent modal header (before the title). The bundle ships no host artwork: you give the pictures by configuration or
through a port. Configuration only: there is no database or admin field for them.

```yaml
nowo_cookie_consent:
    illustration:
        motion: subtle                                   # none (default) | subtle
        bubble:
            src: /images/cookie-bubble.webp
            src_dark: /images/cookie-bubble-dark.webp    # optional
            ornament: /images/snow.svg                   # optional, .svg only
        modal:
            enabled: true                                # default false
            src: /images/cookie-jar.webp
            src_dark: /images/cookie-jar-dark.webp
            alt: ''                                      # '' = decorative (default)
```

**Precedence.** The provider (when `illustration.provider` is set), then `illustration.<slot>`; for the bubble only,
then `preferences_bubble_icon`, then the default cookie SVG. The bubble stays the same labelled `<button>` whatever it
shows: withdrawing consent stays as easy as giving it.

**URL rules** (checked when the container is built for configuration, and on construction for provider results):

- a relative path starting with one `/` (never `//host` or `/\host`), printable ASCII without backslash or `` " ' < > ` ``, at most 2048
  characters, or an `https://` URL (same characters) **on the current request origin** (scheme, host and port; checked when rendering);
- the extension, ignoring the query string and fragment, is `.webp`, `.avif`, `.png` or `.svg` (`.svg` only for the
  ornament). SVG is always rendered through `<img>`, never inline;
- `width` and `height` equal (square only), 16 to 1024: they reserve the aspect ratio; the shown size comes from CSS;
- `alt` (modal only) plain text of at most 160 characters. The bubble picture is always decorative (`alt=""`): the
  button already carries its label.

### Slots and assets

| Slot | Where | Shown at (CSS px) | Deliver | Shape |
| --- | --- | --- | --- | --- |
| `bubble` | inside the bubble ring | about 63px at 480px and wider, about 43px below | 192x192 | square, clipped to a circle: keep the subject in the centred circle with a 6% margin |
| `modal` | modal header, before the title | 112px at 480px and wider, 72px below; hidden in a header narrower than 320px or a viewport at most 30rem high | 336x336 | square, not clipped |

Format: WebP (lossless or quality 85 or more), static; AVIF, PNG and SVG are accepted. Transparent background. The art
must read on light (`#ffffff`) and dark (`#1b1f24`) backgrounds, through its own outline or a `src_dark` variant.

Host obligations (the bundle cannot weigh a URL): at most **48 KB** for a bubble picture, **96 KB** for a modal
picture, **16 KB** for an ornament.

**Dark variant.** `src_dark` is rendered as a second lazy `<img>`. The bundle's own dark selectors (the
`nowo-cookie-consent--theme-dark`, `--theme-dark-turquoise`, `--theme-elegant-black` and `--dark-mode` modifiers, and
`html[data-theme='dark']` on a modal without a theme modifier) show it and hide the light one. A hidden lazy picture
is not fetched, so each visitor downloads one file. `prefers-color-scheme` alone does not switch it: follow your site
theme through `color_theme` / `dark_mode_enabled` or `html[data-theme]`.

The one-file rule (and the hidden ornament under reduced motion) needs the bundle stylesheet in the first layout:
link it in your `<head>` with `data-nowo-cookie-consent-css` (see [Modal CSS and CSP](#modal-css-and-csp-style-src-nonces)
above). With the default runtime injection, the bubble is unstyled until the script runs, so the browser may fetch its
dark variant and ornament too (the modal is hidden until then, so its pictures are not affected).

### Illustration provider (port)

Implement `Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationProviderInterface` and set
`illustration.provider` to its service id (or alias the interface yourself):

```php
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustration;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationContext;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationProviderInterface;

final class SeasonIllustrations implements CookieConsentIllustrationProviderInterface
{
    public function illustrationFor(CookieConsentIllustrationContext $context): ?CookieConsentIllustration
    {
        if (!$this->seasons->isWinter()) {
            return null; // no opinion: the configured picture, then the default
        }

        return new CookieConsentIllustration(
            src: '/images/winter/cookie-' . $context->slot . '.webp',
            srcDark: null,
            alt: '',
            width: $context->slot === CookieConsentIllustrationContext::SLOT_BUBBLE ? 192 : 336,
            height: $context->slot === CookieConsentIllustrationContext::SLOT_BUBBLE ? 192 : 336,
            ornament: '/images/winter/snow.svg',
        );
    }
}
```

- The context carries the slot (`bubble` or `modal`), the resolved locale and the CookieConsent profile name (or
  null). No `Request` and no user: read your own security context for per-person switches.
- Called at most once per slot per request, and only when the slot renders (the bubble when it is enabled; the modal
  slot only with `illustration.modal.enabled: true`). The answer is memoised in the request attribute
  `_nowo_cc_illustration.<slot>` of the main request. Keep no state in the provider (FrankenPHP worker mode with
  kernel reset false).
- **Failure never breaks the page.** When the provider throws, builds an invalid `CookieConsentIllustration` or returns
  a cross-origin URL, the bundle uses the configured picture (then the icon / default) and logs one `warning` per failed
  fallback step, with the exception class and the slot only: no URL, no message text. An invalid or cross-origin
  ornament drops only the ornament (with its own warning). A provider result never mixes with the configured ornament.

### Markup hooks

Public API: renaming them is a breaking change.

```html
<span class="nowo-cookie-consent__illustration-frame nowo-cookie-consent__illustration-frame--bubble" data-nowo-cc-illustration="bubble">
    <img class="nowo-cookie-consent__preferences-bubble-img" data-nowo-cc-illustration-part="image" src="…" width="192" height="192" alt="" decoding="async" fetchpriority="low">
    <img class="… nowo-cookie-consent__preferences-bubble-img--dark" data-nowo-cc-illustration-part="image-dark" src="…" … loading="lazy">
    <img class="nowo-cookie-consent__illustration-ornament" data-nowo-cc-illustration-part="ornament" src="…" alt="" aria-hidden="true" loading="lazy" decoding="async">
</span>
```

| Hook | Values |
| --- | --- |
| `data-nowo-cc-illustration` (on the frame) | `bubble`, `modal` |
| `data-nowo-cc-illustration-part` (on each `<img>`) | `image`, `image-dark`, `ornament` |
| frame modifiers | `--bubble`, `--modal`, `--has-dark`, `--motion-subtle`; `is-revealed` (set by the script after the consent choice), then `is-settled` when the pop ends |
| modal header | `nowo-cookie-consent__header--illustrated` when a picture renders |

The bubble frame sits inside `.nowo-cookie-consent__preferences-bubble-icon` and keeps the accent ring. The modal
picture is `nowo-cookie-consent__illustration` (and `--dark`), with `loading="lazy"` (the modal opens after load).
When a dark variant exists, the light bubble picture is lazy too, so the hidden one is never fetched. No inline
`style` attribute and no new script file.

### Motion and ornaments

`illustration.motion: subtle` (default `none`):

- one pop of the bubble picture (scale 0.85 to 1 plus a fade, 360ms) after the visitor's consent choice in the current
  page view: the bundle script adds `is-revealed`, then swaps it for the terminal `is-settled` (no animation) on
  `animationend`, so showing the bubble again (e.g. with `--nowo-cc-bubble-display-while-open: none`) replays nothing;
  the next consent choice pops it again; it never plays on page load;
- a 2px lift of the bubble picture on `:hover` / `:focus-visible` (200ms);
- no infinite or looping animation (WCAG 2.2.2). Both run only under `prefers-reduced-motion: no-preference` and
  without `html[data-motion='reduce']`; under reduced motion the frame has no animation or transition.

**Ornament.** A decorative SVG (`.svg` only) stacked over the picture in the same box, `alt=""`, `aria-hidden="true"`,
`pointer-events: none`, clipped to the circle in the bubble. The bundle does not animate it; the SVG may carry its own
SMIL or internal CSS animation, which runs no script inside an `<img>`. Host obligations: at most 16 KB, no external
references, honour `@media (prefers-reduced-motion: reduce)` inside the SVG, and end or pause its motion within 5 s
(no endless loop: the visitor has no pause control). Safety net: the bundle hides the ornament layer under
`prefers-reduced-motion: reduce` and `html[data-motion='reduce']` (it is lazy, so it is not fetched either).

### Runtime motion off

*2.3.0, public API.* `illustration.motion` is the build-time choice (`none` | `subtle`). A page, a theme or a per-user
"animations" setting can turn the illustration motion off **at runtime**, without a rebuild and without touching the
kit's classes:

```html
<html data-nowo-cc-motion="none">
```

- **Primary hook: the attribute** `data-nowo-cc-motion="none"` on `<html>`. Pure CSS, every browser. With it there is
  no pop after the consent choice, no hover / focus lift, no transition on the frame, and the ornament layer is hidden
  (it is lazy, so it is not fetched while the attribute is set at first render). Any other value, or no attribute,
  keeps `illustration.motion`.
- **Token: `--nowo-cc-motion: none`** on `:root` (or any ancestor of the bubble and the modal) does the same through a
  CSS container style query (`@container style(--nowo-cc-motion: none)`). It is a progressive enhancement: browsers
  without style queries (Baseline newly available in 2026) ignore it and keep the motion, so use the attribute when the
  switch must hold everywhere. The kit never declares the token.
- Set either from the server (first render, so nothing ever moves) or from a script when the user flips the setting;
  removing it turns the motion back on for the next consent choice. The bundle script settles a frame at once when the
  stylesheet gives it no animation, so turning motion back on never plays a stale pop.
- Reduced motion is unchanged: `prefers-reduced-motion: reduce` and `html[data-motion='reduce']` still stop the frame
  and hide the ornament, whatever `data-nowo-cc-motion` says. The modal's own short open / close fade is not part of
  this switch (it follows `disable_transitions` and reduced motion as before).
- Nothing changes for consent: the bubble stays a visible, labelled button, so withdrawing consent stays as easy as
  giving it.

## Config API (GET)

When `fetch_config_via_api` is `true`, the bundle exposes JSON endpoints for client-side modal configuration:

| Route | Path |
| --- | --- |
| `nowo_cookie_consent.config` | `/cookie-consent/config?locale=en` |
| `nowo_cookie_consent.config_localized` | `/{_locale}/cookie-consent/config` |

Response shape:

```json
{
  "code": 200,
  "data": {
    "autoShow": true,
    "guiOptions": { "consentModal": { "layout": "box", "position": "bottom center" } },
    "language": {
      "default": "en",
      "translations": {
        "en": {
          "consentModal": {
            "title": "Cookie settings",
            "description": "We use cookies..."
          }
        }
      }
    }
  }
}
```

The frontend script reads `data-nowo-config-url` on the modal, performs a `GET`, and applies the payload before opening the modal.

## Admin Web UI

The admin pages (cookie inventory, cookie definition form, profile settings) follow the **UiKit 2.0 page contract**
(REQ-UI-003): each page extends a UiKit scaffold (`page/list`, `page/form`, `page/settings`), the controllers pass UiKit
view models, and every structural element (page header, area / section tabs, table, row actions, confirm dialogs,
pagination, empty state, form frame, flashes) is painted by UiKit's theme slots. You theme them **once** in
`nowo_ui_kit` for every Nowo bundle; nothing in this bundle loads CSS frameworks from a CDN. Page → scaffold map, data
blocks and view-model fields: [TEMPLATES.md](TEMPLATES.md).

| Option | Default | Description |
| --- | --- | --- |
| `web_ui.enabled` | `true` | Enables the admin UI (access enforced by `CookieConsentAdminAccessSubscriber`). When `false`, admin routes answer 404. Literal value only |
| `web_ui.layout_template` | `null` | Per-bundle layout override. `null` = `nowo_ui_kit.layouts.admin` (default `@NowoUiKit/layout/admin.html.twig`). The layout must render the UiKit canonical blocks (`nowo_ui_content`, `nowo_ui_page_header`, `nowo_ui_flashes`, …). The 1.x value `@NowoCookieConsentBundle/admin/layout.html.twig` is treated as `null` |
| `web_ui.templates.<page>` | `{}` | Per-page template (`cookie_definition_index`, `cookie_definition_form`, `settings`): a thin template extending `@!NowoCookieConsentBundle/…` that overrides a data block. Unknown pages fail at compile time |
| `web_ui.list_page_size` | `20` | Page size for cookie definition admin lists |

Admin routes are mounted under `web_ui.route_prefix` (default `/cookie-consent-config`, see
[Admin route prefix](#admin-route-prefix)) inside the import of `@NowoCookieConsentBundle/Resources/config/routing.yaml`;
protect the final path with `access_control`. The keys
`web_ui.path_prefix`, `web_ui.css_framework`, `web_ui.icon_set` and `web_ui.chrome` were removed in 2.0 (a host config
that still sets one fails the build with its replacement; see [UPGRADING](UPGRADING.md#removed)).

> **`ui_theme` vs the admin stack**
>
> `ui_theme` (`bootstrap` / `tailwind`) only selects the markup of the **public consent modal**. The admin pages take
> their CSS stack (`css_framework`), icons and row-action display from **`nowo_ui_kit`**.

Typical host configuration (once for every Nowo bundle):

```yaml
# config/packages/nowo_ui_kit.yaml
nowo_ui_kit:
    css_framework: bootstrap5
    layouts:
        admin: 'layouts/admin.html.twig'   # your layout or a one-file bridge rendering the nowo_ui_* blocks
    theme:
        tokens: { primary: '#0f766e' }
        classes: { table: 'data-table' }
        bundles:                            # optional exceptions for this bundle only
            NowoCookieConsentBundle:
                classes: { table: 'data-table data-table--dense' }

# config/packages/twig.yaml — the admin forms use your form theme
twig:
    form_themes: ['bootstrap_5_layout.html.twig']
```

```yaml
# config/packages/nowo_cookie_consent.yaml
nowo_cookie_consent:
    web_ui:
        list_page_size: 20
        # layout_template: 'layouts/cookie_admin.html.twig'   # only to differ from nowo_ui_kit.layouts.admin
```

### Admin route prefix

*2.3.0.* The six admin routes (cookie list, new, edit, delete; settings entry and settings section) live under
`web_ui.route_prefix`. Route names do not change, so `path('nowo_cookie_consent_cookie_definitions_index', …)` and the
area navigation follow the prefix by themselves.

```yaml
# config/packages/nowo_cookie_consent.yaml
nowo_cookie_consent:
    web_ui:
        route_prefix: /developer/interface/cookies   # default /cookie-consent-config
        # route_prefix_redirects: true               # default: the old paths redirect
```

- **Default.** With `/cookie-consent-config` the routes are exactly those of 2.2.1 (names, paths, methods and
  requirements; a snapshot test guards it) and no redirect route is added.
- **Build time.** The prefix is read when the container is built and the routes are dumped once, so it must be a
  literal: a leading slash, one or more lowercase kebab-case segments (`[a-z0-9]` words joined by single `-`), no
  trailing slash, no `{placeholders}`. `%env()%` fails the build with a message; so does any other value. Changing it
  needs a cache clear (in debug mode the route cache refreshes on its own).
- **Relative to the import.** The host's `prefix:` on the routing.yaml import still applies in front: `prefix: /admin`
  plus `route_prefix: /cookies` gives `/admin/cookies/{configId}/cookies`. Import with the `nowo_cookie_consent` loader
  through routing.yaml (importing the controller directory with `type: attribute` yourself bypasses the prefix).
- **Redirects of the old paths** (unless `route_prefix_redirects: false`): each moved route gets a redirect route on its
  old path (`nowo_cookie_consent_prefix_redirect.<route name>`) with the same methods and requirements, at the lowest
  priority, so any host route on the same path wins. It answers **301** for `GET` / `HEAD` and **308** for `POST` (method
  and body kept), keeps the query string and the path parameters (including the variables of the host import prefix,
  e.g. `/{_locale}` or `/{_area}`), and generates the target by route name (a host `name_prefix` is kept). Before
  redirecting it passes the **same access check** as the old pages (`CookieConsentAdminAccessSubscriber`, plus your
  firewall): an anonymous visitor learns nothing from it, and with `web_ui.enabled: false` it answers 404. Redirecting
  an authorized user to a protected page is fine. With `route_prefix_redirects: false` the old paths answer 404.
- **Security.** Move your `access_control` rule to the new prefix, and keep one on the old prefix while redirects are on
  (see [SECURITY.md](SECURITY.md)).

The bundle ships no admin layout. UiKit's `layout/admin.html.twig` loads `nowo-ui.css` and the UiKit scripts from the
`nowo_ui_kit` asset package; load your CSS framework in your own layout (see the demos: `demo/symfony8` Bootstrap,
`demo/symfony8-tailwind` Tailwind).

## Admin security

```yaml
nowo_cookie_consent:
    security:
        access_roles: [ROLE_ADMIN]
        # access_checker: App\Security\CookieConsentAccessChecker
        allow_unauthenticated: false
```

Also lock the path in the host firewall. The rule follows `web_ui.route_prefix` (and your import `prefix`):

```yaml
# config/packages/security.yaml
security:
    access_control:
        - { path: ^/cookie-consent-config, roles: ROLE_ADMIN }            # default route_prefix
        # route_prefix: /developer/interface/cookies (2.3) — the new path, plus the old one while redirects are on:
        # - { path: ^/developer/interface/cookies, roles: ROLE_ADMIN }
        # - { path: ^/cookie-consent-config, roles: ROLE_ADMIN }
```

`allow_unauthenticated: true` is for demos/CI only. Production must keep it `false` and require `symfony/security-bundle`. The default `CookieConsentAccessCheckerInterface` implementation grants access when any configured role is granted; set a custom `security.access_checker` service id to replace it.

## FormKit profile (REQ-TWIG-005)

Every form of the bundle (consent modal, admin settings, cookie inventory, row deletes) is a Symfony Form Type built
with FormKit (`#[FormKitConfig('cookie_consent')]`) and rendered with `form_start` / the child `form_row` loop /
`form_end` — never raw `<form>` / `<input>` (keep it that way in overrides). The field options come from the FormKit
profile `nowo_form_kit.profiles.cookie_consent`, which the extension prepends when FormKitBundle is registered and the
host does not define it (translation domain `NowoCookieConsentBundle`, `auto_help: false`, text controls on the UiKit
`input_full` slot). Define `profiles.cookie_consent` in your own `nowo_form_kit` config to theme the forms; the bundle
then does not prepend its default.

## Twig overrides

**REQ-TWIG-001.** Namespace: **`NowoCookieConsentBundle`**. Full procedure, freeze rule, and the overridable `<subpath>` table: [USAGE.md — Overriding templates](USAGE.md#overriding-templates-req-twig-001). Theme-specific modal/form paths: [UI theme](#ui-theme). Prefer `web_ui.layout_template` over copying admin pages — [Admin Web UI](#admin-web-ui).

## Twig helpers

- `nowo_cookie_consent_is_saved()`
- `nowo_cookie_consent_is_category_allowed('analytics')`
- `nowo_cookie_consent_is_outdated()` *(1.25)*: the visitor's consent predates the profile's last re-consent request
  (it then counts as not saved; see [USAGE — Asking visitors again](USAGE.md#asking-visitors-again-re-consent))
- `nowo_cookie_consent_is_open_by_default(route, disabled_routes)`
- `nowo_cookie_consent_enabled_locales()`
- `nowo_cookie_consent_locale()`
- `nowo_cookie_consent_cookie_inventory()`
- `nowo_cookie_consent_granular_cookie_selection()`
- `nowo_cookie_consent_disable_page_interaction()`
- `nowo_cookie_consent_should_embed_modal()`
- `nowo_cookie_consent_should_render()`
- `nowo_cookie_consent_preferences_bubble_enabled()`
- `nowo_cookie_consent_preferences_bubble_position()`
- `nowo_cookie_consent_preferences_bubble_border_color()`
- `nowo_cookie_consent_preferences_bubble_icon()`
- `nowo_cookie_consent_two_step_modal()`
- `nowo_cookie_consent_illustration('bubble'|'modal')` *(2.2)*: the resolved `CookieConsentIllustration`, or null
- `nowo_cookie_consent_illustration_modal_enabled()` *(2.2)*
- `nowo_cookie_consent_illustration_motion()` *(2.2)*: `none` or `subtle`

## Cold start / Site Backup

When the application database schema is not ready (for example during Site Backup Bundle cold start), set one of these **main-request** attributes to `false`:

| Attribute | Constant |
| --- | --- |
| `_nowo_site_backup_schema_exists` | `ColdStartRequestAttributes::SITE_BACKUP_SCHEMA_EXISTS` (shared with Site Backup Bundle) |
| `_nowo_cookie_consent_schema_ready` | `ColdStartRequestAttributes::COOKIE_CONSENT_SCHEMA_READY` (local override) |

Effects on the main request:

- `CookieConsentConfigTranslationSubscriber` skips config resolution.
- `CookieConsentFormSubscriber` skips consent form handling.
- `nowo_cookie_consent_should_render()` returns `false`.

If Doctrine is still unreachable, subscribers log at debug and soft-skip on `Doctrine\DBAL\Exception` / `Doctrine\ORM\Exception\ORMException` only.

No bundle configuration keys are required when Site Backup already publishes `_nowo_site_backup_schema_exists`.

## Runtime settings (REQ-RUNTIME-004)

**None DB-capable through a settings port; both env-style keys are env-only, so the bundle has no
`CookieConsentConfigProviderInterface`, no Instance Settings section and no `runtime_settings` option.** This is the
documentation-only path of REQ-RUNTIME-004 (rule 6).

The tunables of the consent banner (copy, layout, position, equal-weight buttons, overlay, bubble, per-locale texts and
page profiles) already live in the database when `use_database_config: true`: the `CookieConsentConfig` and
`CookieConsentConfigTranslation` entities, edited in the bundle's admin UI and read on every request. That store is the
runtime-settings mechanism of this bundle; it is not duplicated by a second port.

| Key | Type | Default | Secret | Env-only | Why env-only |
| --- | --- | --- | --- | --- | --- |
| `schema_ready_cache_ttl` | int, >= -1 | `60` | no | yes | tunes the probe that checks whether the consent config table exists, a check that must run **before** the database can be trusted (REQ-RUNTIME-004 rule 6: anything needed before the database is available). Reading its own lifetime from that table is circular. |
| `process_cache.*` | bool / string / int | see above | no | yes | 2.4.0: the cache in front of the profile tables; reading its own settings from those tables (or from a store behind the same cache) is circular, and the pool is a service id, decided when the container is built. |
| `fetch_config_via_api` | bool | `false` | no | yes | selects how the front-end receives its configuration (inline or through the public `GET /cookie-consent/config` route). It is wiring of the delivery path (renderer, Twig globals, script), decided when the container is built, and it exposes a public endpoint, so it is kept out of the database. |

All other options (`use_database_config`, `doctrine.*`, `table_prefix`, `security.*`, `web_ui.*`, `personal_data.*`,
`conflict_response.*`, cookie flags such as `http_only`) are wiring, storage selection or security controls and stay in
configuration. The bundle owns no secret and makes no outbound request.
