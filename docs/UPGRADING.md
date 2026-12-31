# Upgrade Guide

## Table of contents

- [Unreleased](#unreleased)
- [To 2.4.1](#to-241)
- [To 2.4.0](#to-240)
- [To 2.3.0](#to-230)
- [To 2.2.1](#to-221)
- [To 2.2.0](#to-220)
- [To 2.1.0](#to-210)
- [To 2.0.0](#to-200)
  - [Before you upgrade](#before-you-upgrade)
  - [The private entity manager is the only mode on your default manager](#the-private-entity-manager-is-the-only-mode-on-your-default-manager)
  - [Private manager only](#private-manager-only)
  - [Removed](#removed)
  - [Consent cookie port: what fails the build](#consent-cookie-port-what-fails-the-build)
  - [Templates](#templates)
  - [Unchanged](#unchanged)
  - [Host checklist](#host-checklist)
- [To 1.36.1](#to-1361)
- [To 1.36.0](#to-1360)
  - [Privacy link of the modal](#privacy-link-of-the-modal)
  - [Seeding through the provisioning port](#seeding-through-the-provisioning-port)
  - [2.0: the port, not your entity manager](#20-the-port-not-your-entity-manager)
- [To 1.35.0](#to-1350)
  - [The private entity manager notices](#the-private-entity-manager-notices)
  - [Reading the host-flush probe](#reading-the-host-flush-probe)
  - [Other notices added in 1.35](#other-notices-added-in-135)
  - [Preparing for 2.0](#preparing-for-20)
- [To 1.34.2](#to-1342)
- [To 1.34.1](#to-1341)
- [To 1.34.0](#to-1340)
  - [Optional: private entity manager (REQ-ARCH-001 rule 6)](#optional-private-entity-manager-req-arch-001-rule-6)
  - [Optional: read profiles through the port](#optional-read-profiles-through-the-port)
- [To 1.33.1](#to-1331)
- [To 1.33.0](#to-1330)
  - [Admin edits: row version (REQ-RUNTIME-003 rule 4)](#admin-edits-row-version-req-runtime-003-rule-4)
- [To 1.32.0](#to-1320)
- [To 1.31.0](#to-1310)
  - [Concurrency: conflict answers and the consent log (REQ-RUNTIME-003)](#concurrency-conflict-answers-and-the-consent-log-req-runtime-003)
- [To 1.30.4](#to-1304)
  - [Asset package and CDN base URLs](#asset-package-and-cdn-base-urls)
- [To 1.30.3](#to-1303)
- [To 1.30.2](#to-1302)
- [To 1.30.1](#to-1301)
- [To 1.30.0](#to-1300)
  - [Framework-free consent cookie port (deprecations)](#framework-free-consent-cookie-port-deprecations)
- [To 1.29.0](#to-1290)
- [To 1.28.0](#to-1280)
- [To 1.27.0](#to-1270)
- [To 1.26.0](#to-1260)
- [To 1.25.0](#to-1250)
- [To 1.25.0](#to-1250-1)
- [To 1.24.0](#to-1240)
  - [To 1.24.0 (target): allowed_by_default defaults to false](#to-1240-target-allowed_by_default-defaults-to-false)
- [To 1.23.0](#to-1230)
- [To 1.22.0](#to-1220)
- [To 1.21.1](#to-1211)
- [To 1.21.0](#to-1210)
- [To 1.20.3](#to-1203)
- [To 1.20.2](#to-1202)
- [To 1.20.1](#to-1201)
- [To 1.20.0](#to-1200)
- [To 1.19.5](#to-1195)
- [To 1.19.4](#to-1194)
- [To 1.19.3](#to-1193)
- [To 1.19.2](#to-1192)
- [To 1.19.1](#to-1191)
- [To 1.19.0](#to-1190)
- [To 1.18.2](#to-1182)
- [To 1.18.1](#to-1181)
- [To 1.18.0](#to-1180)
  - [Cookie definition translations: fixed locale tabs](#cookie-definition-translations-fixed-locale-tabs)
  - [Bubble icon allow-list (documentation)](#bubble-icon-allow-list-documentation)
- [To 1.17.0](#to-1170)
- [To 1.16.3](#to-1163)
- [To 1.16.2](#to-1162)
- [To 1.16.1](#to-1161)
- [To 1.16.0](#to-1160)
  - [Template contract (1.16)](#template-contract-116)
- [To 1.15.2](#to-1152)
- [To 1.15.1](#to-1151)
- [To 1.15.0](#to-1150)
- [To 1.14.0](#to-1140)
- [To 1.13.1](#to-1131)
- [To 1.13.0](#to-1130)
- [To 1.12.0](#to-1120)
- [To 1.11.2](#to-1112)
- [To 1.11.1](#to-1111)
- [To 1.11.0](#to-1110)
- [To 1.10.1](#to-1101)
- [To 1.10.0 (FrankenPHP worker remediation)](#to-1100-frankenphp-worker-remediation)
- [From 1.9.6 to 1.9.7](#from-196-to-197)
  - [Notes](#notes)
- [From 1.9.5 to 1.9.6](#from-195-to-196)
- [General upgrade process](#general-upgrade-process)
- [To 1.9.5](#to-195)
- [To 1.9.4](#to-194)
- [To 1.9.3](#to-193)
- [To 1.9.2](#to-192)
- [To 1.9.1](#to-191)
- [To 1.9.0](#to-190)
  - [CSP / standalone CSS (recommended for style-src nonces)](#csp--standalone-css-recommended-for-style-src-nonces)
  - [Recommended layout defaults (DB profiles)](#recommended-layout-defaults-db-profiles)
- [To 1.8.0](#to-180)
- [To 1.7.0](#to-170)
  - [Site Backup interoperability (cold start)](#site-backup-interoperability-cold-start)
- [To 1.6.3](#to-163)
  - [Optional: public-only consent fragment](#optional-public-only-consent-fragment)
- [To 1.6.2](#to-162)
- [To 1.6.1](#to-161)
  - [Optional: skip consent fragment on dashboards](#optional-skip-consent-fragment-on-dashboards)
- [To 1.6.0](#to-160)
  - [UiKit composition (REQ-UI-001-kit)](#uikit-composition-req-ui-001-kit)
  - [Twig Extra Bundle (REQ-TWIG-004)](#twig-extra-bundle-req-twig-004)
  - [FormKitBundle](#formkitbundle)
  - [Twig-CS-Fixer (maintainers)](#twig-cs-fixer-maintainers)
- [To 1.5.2](#to-152)
  - [Breaking changes](#breaking-changes)
- [To 1.5.1](#to-151)
- [To 1.5.0](#to-150)
  - [Breaking changes](#breaking-changes-1)
- [To 1.4.8](#to-148)
  - [Breaking changes](#breaking-changes-2)
- [To 1.4.5](#to-145)
  - [Breaking changes](#breaking-changes-3)
- [To 1.4.4](#to-144)
  - [Breaking changes](#breaking-changes-4)
- [To 1.4.3](#to-143)
  - [Breaking changes](#breaking-changes-5)
- [To 1.4.2](#to-142)
  - [Breaking changes](#breaking-changes-6)
- [To 1.4.1](#to-141)
  - [Breaking changes](#breaking-changes-7)
- [To 1.4.0](#to-140)
  - [Configuration](#configuration)
  - [Breaking changes](#breaking-changes-8)
- [To 1.3.6](#to-136)
  - [Breaking changes](#breaking-changes-9)
- [To 1.3.5](#to-135)
  - [Breaking changes](#breaking-changes-10)
- [To 1.3.4](#to-134)
  - [Breaking changes](#breaking-changes-11)
- [To 1.3.3](#to-133)
  - [Breaking changes](#breaking-changes-12)
- [To 1.3.2](#to-132)
  - [Breaking changes](#breaking-changes-13)
- [To 1.3.1](#to-131)
  - [Breaking changes](#breaking-changes-14)
- [To 1.3.0](#to-130)
  - [Breaking changes](#breaking-changes-15)
- [UI theme changes](#ui-theme-changes)
- [To 1.2.0](#to-120)
  - [New optional configuration](#new-optional-configuration)
  - [Profile settings admin](#profile-settings-admin)
  - [Frontend assets](#frontend-assets)
  - [Breaking changes](#breaking-changes-16)
- [To 1.1.1](#to-111)
  - [Breaking changes](#breaking-changes-17)
- [To 1.1.0](#to-110)
  - [New optional configuration](#new-optional-configuration-1)
  - [Cookie inventory entities](#cookie-inventory-entities)
  - [Frontend assets](#frontend-assets-1)
  - [Twig embed change (recommended)](#twig-embed-change-recommended)
  - [Breaking changes](#breaking-changes-18)
- [To 1.0.0 (initial release)](#to-100-initial-release)
  - [Requirements](#requirements)
  - [Enable and configure](#enable-and-configure)
  - [Breaking changes](#breaking-changes-19)
- [Future versions](#future-versions)
- [Getting help](#getting-help)

## Unreleased

## To 2.4.1

From **2.4.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

From **2.4.0**. No database schema change. Nothing to do when the options below are unset, literals or a `%parameter%` that
holds a literal.

**`security.allow_unauthenticated` as an environment variable** (`%env(bool:NAME)%`), directly or through a parameter: the
build now stops with `"nowo_cookie_consent.security.allow_unauthenticated" must be a literal true or false`. The option counted as
`true` whatever the variable said: the consent admin pages did not ask your roles or your `security.access_checker`.
Remove the option, or write the value in the environment that needs it:

```yaml
when@dev:
    nowo_cookie_consent:
        security:
            allow_unauthenticated: true # local demos only
```

**`web_ui.enabled` as an environment variable** now stops the build too, with `"nowo_cookie_consent.web_ui.enabled" must
be a literal true or false`. Until now it counted as `true`: the consent admin pages stayed on also with the variable at
`0`. If you meant to turn them off, write `false`; per environment, use `when@<env>`.

**Users without the right role get 403 from the consent admin pages from now on. Check the consent profiles for changes you
do not know.** Clear and warm up the cache of each environment before you deploy.

## To 2.4.0

No configuration or code change is required: the process cache is **off by default** (`process_cache.enabled: false`)
and `schema_ready_cache_ttl` keeps its default (`60`). Identical to 2.3.0 until you opt in. No schema change.

- **Turning the process cache on (optional).** Define a pool shared by every process and server and point
  `process_cache.pool` at it:

  ```yaml
  framework:
      cache:
          pools:
              cache.cookie_consent: { adapter: cache.app, default_lifetime: 86400 }
  nowo_cookie_consent:
      process_cache: { enabled: true, pool: cache.cookie_consent, max_age: 300 }
      schema_ready_cache_ttl: -1   # optional: probe the schema once per process
  ```

  The build fails when the pool is not a service. Do not use APCu, `array` or a local filesystem pool when the
  application runs on several servers (a change made on one server is seen by the others only after `max_age`). See
  [CONFIGURATION — Process cache of the profiles](CONFIGURATION.md#process-cache-of-the-profiles).
- **Unmanaged copies (only with the process cache on).** `CookieConsentConfigRepository::findDefaultEnabled()`,
  `findAllEnabled()` and `findAllEnabledNonDefault()`, and the profile of the request attribute
  `nowo_cookie_consent_config` (`ResolvedCookieConsentConfig::getConfig()` / `getTranslation()`), return copies that no
  entity manager holds. Host code that passed such a profile to `persist()` / `flush()`, or relied on its lazy
  `getCookieDefinitions()` (empty on a copy), must load the managed entity first: use `find($id)` before persisting,
  e.g. `$managed = $repository->find($config->getId()); $managed->setName(...); $repository->saveSettings($managed, $em);`.
  Mutating a copy never reaches the database or another request. The read port (`CookieConsentConfigReaderInterface`,
  view objects) is unaffected. For the cookie definitions of a profile, use
  `CookieDefinitionRepository::findByConfigIdOrdered($id)` / `existsByConfigId($id)` (new): they bind the id, never the
  entity.
- **Raw writes.** Run `bin/console nowo:cookie-consent:cache:invalidate` after `doctrine:migrations:migrate`, raw SQL on
  the profile tables, or a database restore the bundle does not see (SiteBackup's panel / `nowo:site-backup:restore`
  restores are seen through its `RestoreCompletedEvent` / `RestoreFailedEvent`; chain restores, `nowo:site-backup:db-import` and the setup
  wizard's SQL steps are not). Without it they are seen after `process_cache.max_age`. Host code can call
  `CookieConsentCacheInvalidatorInterface::invalidate()`.
- **`schema_ready_cache_ttl: -1` (optional).** The validation minimum moves from `0` to `-1`. `-1` memoizes a positive
  probe for the life of the process; a missing table found while resolving the profile forgets the memo.
- **New optional constructor arguments** (all default to `null`, so existing subclasses and direct `new` calls keep
  working): `CookieConsentConfigRepository` (`$processCache`, `$hydrator`, `$invalidator`),
  `CookieConsentConfigTranslationRepository` (`$processCache`), `CookieDefinitionRepository` (`$invalidator`),
  `CookieConsentConfigRuntimeCacheListener` (`$invalidator`), `CookieConsentConfigTranslationSubscriber`
  (`$schemaReady`), `CookieConsentProvisioner` (`$invalidator`).

## To 2.3.0

No configuration or code change is required: with the default `web_ui.route_prefix` (`/cookie-consent-config`) the
bundle routes are the 2.2.1 routes.

- **`routing.yaml` uses a route loader.** It now imports `{resource: ., type: nowo_cookie_consent}` instead of the
  controller directory with `type: attribute`. Hosts that import `@NowoCookieConsentBundle/Resources/config/routing.yaml`
  (the documented way) change nothing. A host that imported the controller directory itself keeps working but does not
  get `web_ui.route_prefix`.
- **Moving the admin pages (optional).** Set `web_ui.route_prefix`, e.g. `/developer/interface/cookies`. It is
  build-time: a literal path (no `%env()%`, which fails the build); clear the cache after changing it. Route names do not
  change. Update `access_control`: add the new path and keep the old one while `web_ui.route_prefix_redirects` is on
  (the redirects pass the bundle access check too). Bookmarks of the old paths get 301 (GET/HEAD) or 308 (POST); set
  `route_prefix_redirects: false` to answer 404 on them instead. See
  [CONFIGURATION — Admin route prefix](CONFIGURATION.md#admin-route-prefix).
- **Runtime motion off (optional).** `data-nowo-cc-motion="none"` on `<html>` (or `--nowo-cc-motion: none` where
  style queries are supported) turns the illustration motion and the ornament off at runtime. See
  [CONFIGURATION — Runtime motion off](CONFIGURATION.md#runtime-motion-off). If you used the attribute name for
  something else, rename it.

## To 2.2.1

No configuration or code change is required. The category rows of the preferences step have new markup:

- **Toggle moved out of `<summary>`.** In the bundle form themes (`checkbox_row` of
  `form/cookie_consent_theme.html.twig` and `form/cookie_consent_theme.tailwind.html.twig`) the
  `span.nowo-cookie-consent__toggle-wrapper` (now also `nowo-cookie-consent__toggle-wrapper--category`) is the first
  child of `div.nowo-cookie-consent__category`, right before `<details>`, instead of the last child of `<summary>`, so
  keyboard and screen reader order is switch, summary, description (also with the description open). CSS places it
  over the title row as before, centred on the row's minimum height: on a title that wraps, it lines up with the
  first line. Selectors such as `summary [data-nowo-toggle]` or
  `.nowo-cookie-consent__category-title-row .nowo-cookie-consent__toggle-input` no longer match; use
  `[data-nowo-category] [data-nowo-toggle]`, which works with both versions.
- **New ids and ARIA.** The category title gets `id="nowo-cc-title-<field id>"` (for example
  `nowo-cc-title-cookie_consent_analytics`) and the checkbox `aria-labelledby` pointing at it; the required badge gets
  `id="nowo-cc-badge-<field id>"`, referenced by `aria-describedby`. In the granular table, the cookie name `<code>`
  gets `id="nowo-cc-name-<field id>"`, referenced by the per-cookie checkbox. The `nowo-cc-` prefix cannot clash with a
  form field id (those all start with `cookie_consent_`). Field names, values, `data-nowo-category`, `data-nowo-toggle` and `data-nowo-category-toggle`
  are unchanged, so the consent POST and the script work as before.
- **Host form themes.** A theme of your own that overrides `checkbox_row` keeps working: the script still stops a
  toggle click from reaching a `<summary>`. To get the accessibility fix, move the toggle out of `<summary>` and give
  the checkbox `aria-labelledby` (see the bundle theme). An interactive control inside `<summary>` fails axe
  `nested-interactive`, and an unnamed checkbox fails axe `label` (WCAG 4.1.2 / 1.3.1).
- **Visual tests.** The look is the same; the toggle and the category summary now have a focus ring on keyboard
  focus (`Highlight` in forced colours). Snapshots of the focused
  state may need an update.

## To 2.2.0

No configuration or code change is required. What changes, and what is new:

- **Default bubble icon.** The cookie SVG is redrawn (a bite, an uneven rim, cut-out chips). It is still a 24x24
  `currentColor` icon that follows the accent colour. If you compared it in a visual test, update the snapshot; set
  `preferences_bubble_icon` to keep a drawing of your own.
- **Modal theme classes in the HTML.** `#cookieconsent` now carries `nowo-cookie-consent--theme-<color_theme>` (and
  `nowo-cookie-consent--dark-mode`) from the server, as the script already did after loading. If your CSS relied on the
  short window before the script ran (for example `html[data-theme='dark'] .nowo-cookie-consent:not([class*=theme-])`),
  set `color_theme` instead.
- **New opt-in: illustrations.** Give the bubble or the modal header a picture:

  ```yaml
  nowo_cookie_consent:
      illustration:
          motion: subtle              # none (default) | subtle
          bubble:
              src: /images/cookie-bubble.webp
              src_dark: /images/cookie-bubble-dark.webp   # optional
          modal:
              enabled: true
              src: /images/cookie-jar.webp
              alt: ''                 # '' = decorative
  ```

  Or implement `CookieConsentIllustrationProviderInterface` and set `illustration.provider` to its service id (for
  example to switch pictures by season). See CONFIGURATION "Illustrations".
- **CSP.** Same-origin pictures only need `img-src 'self'`. No new script and no inline style. See SECURITY.
- If you serve the stylesheet yourself (`link[data-nowo-cookie-consent-css]`), refresh it from
  `public/bundles/nowocookieconsent/` (`assets:install`).
- If you override `cookie_consent_preferences_bubble.html.twig`, `cookie_consent.html.twig` or
  `cookie_consent.tailwind.html.twig`, merge the new `nowo_cookie_consent_illustration(...)` calls to get the pictures;
  an old override keeps working without them.

## To 2.1.0

No configuration or code change is required. What changes on screen, and how to keep the old look:

- **Safe area.** On pages with `viewport-fit=cover`, the preferences bubble keeps at least `0.75rem` from the notch and
  home indicator. If your `--nowo-cc-bubble-offset-*` tokens already add `env(safe-area-inset-*)`, nothing moves: the
  larger value wins, it is not added twice.
- **Offset floor.** Because the larger value wins, an offset token below `0.75rem` (including `0`, a bubble flush
  with the edge) is now floored at the safe area + `0.75rem` (`0.5rem` below 480px). Without a notch that is `0.75rem`
  (`0.5rem` below 480px).
- **Phones.** Below 480px the bubble is `max(3rem, 44px)` (48px, never under 44px; was `4.25rem`) and `0.75rem` from the edges (was `1.25rem`).
  Offset tokens you set still win. To keep the full size, set `--nowo-cc-bubble-size-compact: 4.25rem;` on `:root`.
  If you style a custom icon by pixel size, check it at 48px.
- **New opt-in.** `data-nowo-cookie-consent-bubble="clear"` on `<html>` (or on another element) reserves the bubble
  footprint at the end of the page (it sets `padding-block-end`, replacing the element's own bottom padding, and
  `scroll-padding-block-end`), so the last button of a login or checkout page can scroll above the bubble. Bottom
  positions only. New tokens: `--nowo-cc-bubble-size`, `--nowo-cc-bubble-size-compact`, `--nowo-cc-bubble-clearance`,
  `--nowo-cc-bubble-clear-base-padding`. See CONFIGURATION
  "Keeping the bubble clear of page content".
- If you serve the stylesheet yourself (`link[data-nowo-cookie-consent-css]`), refresh it from
  `public/bundles/nowocookieconsent/` (`assets:install`).

## To 2.0.0

From **1.36.1** (a major version: widen your constraint):

```bash
composer require nowo-tech/cookie-consent-bundle:^2.0 -W
```

2.0 contains only changes that 1.x announced through deprecation notices: an application that runs the last 1.x
minor without deprecation notices from this bundle upgrades without code changes. After 2.0.0 is released, the 1.x
line receives security fixes for 6 months: fixes rated Moderate and above are backported to the last 1.x minor;
Low ones are fixed in 2.x only.

Same PHP (8.2–8.5) and Symfony (7.4, 8.x) ranges, same Composer requirements, same tables, routes and consent cookies.
No database migration.

### Before you upgrade

Run your traffic and test suite on 1.36 with deprecations logged and clear every notice of this bundle:

1. The private entity manager notices of 1.35 ("To 1.35.0"):
   - > Not setting "nowo_cookie_consent.doctrine.private_entity_manager" is deprecated: profile and cookie
     > definition saves flush the application's entity manager, including its own pending changes. 2.0 always writes
     > them through a private entity manager on the same connection and tables that never flushes them. Opt in now
     > with "nowo_cookie_consent: { doctrine: { private_entity_manager: true } }", or set "doctrine.entity_manager"
     > to a manager of the bundle's own (see UPGRADING.md "To 1.35.0").
   - > "nowo_cookie_consent.doctrine.private_entity_manager: false" is deprecated and removed in 2.0: profile and
     > cookie definition saves flush the application's entity manager, including its own pending changes, and 2.0
     > always writes them through a private entity manager on the same connection and tables that never flushes
     > them. Set it to true now, or set "doctrine.entity_manager" to a manager of the bundle's own (see UPGRADING.md
     > "To 1.35.0").
2. Every host-flush probe line: "Your pending changes to App\X were flushed by NowoCookieConsentBundle; 2.0 no longer
   does." Each class listed is a change of yours that is only stored because an admin save flushed your manager: make
   that code flush its own changes (see [Private manager only](#private-manager-only)).
3. Set `doctrine.private_entity_manager: true` on 1.x and run again: that is the 2.0 behaviour. Then fix what the probe
   cannot see (the reverse pattern below). When you bump to `^2.0`, **remove that key again** (unless you use a
   dedicated `doctrine.entity_manager`, below): on your default manager 2.0 triggers a build-time deprecation for it,
   which fails a strict deprecation check (PHPUnit `failOnDeprecation`, a deprecations baseline).
4. The other notices: the root `table_prefix` (since 1.3), `doctrine.connection` and `web_ui.path_prefix` (ignored
   since 1.15), `web_ui.css_framework`, `web_ui.icon_set` and `web_ui.chrome` (since 1.16), building
   `CookieConsentConfigSettingsType` (1.35), a host `CookieHandlerInterface` service ("the consent cookies are written
   through the deprecated …", 1.30) and `ConsentLogCollationListener::postGenerateSchemaTable()` (1.35).
5. The by-hand checks of "To 1.35.0" → "Preparing for 2.0" (no runtime notice in 1.x): calls of
   `CookieHandler::save()` / `clear()` / `saveCookie()`, uses of `Admin\AdminChrome`, templates reading
   `nowo_cookie_consent_layout_template`, `nowo_cookie_consent_css_framework` or `nowo_cookie_consent_icon_set`, and
   subclasses of the `@final` classes (Symfony's debug class loader reports those in debug mode only).
6. Seeders or fixtures that write the bundle entities with your entity manager: move them to
   `CookieConsentProvisionerInterface` ("To 1.36.0").

### The private entity manager is the only mode on your default manager

| Setting (1.x) | 1.x | 2.0 |
|---|---|---|
| `doctrine.private_entity_manager` unset, `doctrine.entity_manager` unset | the admin saves flush your default manager (notice + probe since 1.35) | a private manager on your default manager's connection, mapping and listeners, same tables; your manager is never flushed |
| `private_entity_manager: true` | the private manager (1.34) | the same; the key has no effect and triggers one build-time deprecation; remove it (it is removed in 3.0) |
| `private_entity_manager: false` | the admin saves flush your default manager (notice since 1.35) | **build error**: remove the key |
| `doctrine.entity_manager: <your default manager's name>` | same as unset | same as unset: the private manager on it |
| `doctrine.entity_manager: <a dedicated manager>` | the bundle writes through that manager, no notice | unchanged (the DDD option) |
| a dedicated `doctrine.entity_manager` + `private_entity_manager: true` | the private manager on the dedicated manager (1.34) | unchanged, no deprecation: with a dedicated manager the key keeps its meaning in 2.x (keep it if you want the private manager on top of that manager) |
| no DoctrineBundle (YAML-only host) | no bundle tables | unchanged |

There is no option to keep the 1.x behaviour on your default manager. To keep the bundle's rows in a unit of work of
yours, give the bundle a dedicated `doctrine.entity_manager` (it may use the same connection).

### Private manager only

What it changes for code of yours (the consent log, the GDPR ports, the schema probe and the provisioning port are
not concerned: they never used your manager):

- **Your pending changes are no longer flushed by the bundle.** A change of yours that was only stored because a
  CookieConsent save flushed your manager is no longer stored: typically in a Doctrine listener of yours that reacts to
  `CookieConsentConfig` / `CookieDefinition` changes, a port of yours, or code that changes an entity and then calls a
  repository save. The 1.35 probe listed them; make that code flush its own changes.
- **The reverse, which the probe could not see:** code that loads a profile or a cookie definition through the
  bundle's repository services (now on the private manager, and so is your manager's
  `getRepository(CookieConsentConfig::class)`), changes it and flushes **your** manager saves nothing (the private
  manager drops it at the end of the request, logging a warning). Persisting a new bundle entity that points at one of
  them (`(new CookieDefinition())->setConfig($config)`) through your manager fails with "A new entity was found through
  the relationship". Write bundle rows through the admin, `CookieConsentProvisionerInterface`, or the repository saves
  with the manager that loaded the entity. Code of yours that edits bundle rows itself (an admin page or a seeder of
  your own) can inject the bundle's manager, the service `nowo_cookie_consent.private_entity_manager`, and persist and
  flush through it, as the demos do (`bind: { Doctrine\ORM\EntityManagerInterface $entityManager:
  '@nowo_cookie_consent.private_entity_manager' }`).
- **The repository saves need the bundle's manager.** `CookieConsentConfigRepository::saveSettings()` and
  `CookieDefinitionRepository::saveEdit()` throw a `LogicException` (nothing is written, your manager is untouched)
  when the manager you pass is not the bundle's own, or when that manager does not hold the entity (one you loaded with
  `$yourManager->find()`). Load the entity through the bundle's repository; the admin controllers already do.
- **Entities of the bundle are the private manager's instances.** Compare them by id, never by identity with an
  instance of your manager, and never `persist()` / `flush()` / `remove()` them with your manager.
- **An entity of yours that points at a bundle entity** (a ManyToOne to `CookieConsentConfig`) is written by your
  manager as usual; set the association with `$yourManager->getReference(CookieConsentConfig::class, $id)`.
- **A failed admin save** closes only the private manager; the next use creates a fresh one. It is dropped at every
  request, Messenger message and console command boundary (FrankenPHP worker mode with the kernel reset off included)
  and at `kernel.reset`.
- **Your own `CookieLoggerInterface` or repository subclass** (W1-11): 1.x never flushed for the logger port, and a
  repository save flushed the manager you passed. If an implementation of yours only changed a managed row and relied
  on that flush, it must now commit its own change.

### Removed

| Removed | Deprecated since | Replacement |
|---|---|---|
| `doctrine.private_entity_manager: false` | 1.35 | remove the key (the private manager is the only mode on your default manager) |
| root `table_prefix` | 1.3 | `doctrine.table_prefix` |
| `doctrine.connection` | 1.15 (ignored) | `doctrine.entity_manager` |
| `web_ui.path_prefix` | 1.15 (ignored) | the `prefix` of the bundle routes import |
| `web_ui.css_framework`, `web_ui.icon_set` | 1.16 | `nowo_ui_kit.css_framework`, `nowo_ui_kit.icon_set` (the bundle no longer seeds them) |
| `web_ui.chrome` (all keys: `classes`, `attributes`, `templates.*`, `row_actions_display`, `page_title_tag`) | 1.16 | `nowo_ui_kit.theme.bundles.NowoCookieConsentBundle` (classes, attributes, partials, `pages.<type>`); `nowo_ui_kit.row_actions_display`; `twig.form_themes`; a `web_ui.templates.<page>` override of `nowo_ui_form_body` / `nowo_ui_settings_section` for `form_fields`; your layout's `nowo_ui_styles` for `styles_after` |
| `Admin\AdminChrome` | 1.16 | the UiKit theme |
| Twig globals `nowo_cookie_consent_layout_template`, `nowo_cookie_consent_css_framework`, `nowo_cookie_consent_icon_set` (and the `CookieConsentAdminTwigExtension` constants `GLOBAL_LAYOUT_TEMPLATE`, `GLOBAL_CSS_FRAMEWORK`, `GLOBAL_ICON_SET` and constructor arguments; `UI_KIT_ADMIN_LAYOUT` is kept, deprecated, until 3.0) | 1.16 | `nowo_ui_layout.admin` / `web_ui.layout_template`, `nowo_ui_kit_css_framework`, `nowo_ui_kit_icon_set` |
| Container parameters `nowo_cookie_consent.doctrine.connection`, `.web_ui.path_prefix`, `.web_ui.css_framework`, `.web_ui.icon_set`, `.web_ui.row_actions_display` | with their keys | none |
| `Cookie\CookieHandlerInterface` and its service alias | 1.30 | `Cookie\ConsentCookieWriterInterface` |
| `CookieHandler::save()`, `clear()`, `saveCookie()` | 1.30 | `consentCookies()` / `expiredConsentCookies()`, then `Http\ConsentCookieJarApplier::apply($jar, $response)` |
| `Form\CookieConsentConfigSettingsType` | 1.5.0 | `Form\Settings\CookieConsentConfigFullSettingsType` (same fields) |
| `Doctrine\ConsentLogCollationListener::postGenerateSchemaTable()` (`@internal`) | 1.33.1 | none (the collation is applied on `postGenerateSchema`) |
| `NowoCookieConsentExtension::PRIVATE_ENTITY_MANAGER_UNSET_DEPRECATION`, `PRIVATE_ENTITY_MANAGER_FALSE_DEPRECATION`, `privateEntityManagerNotice()`, `Compiler\CookieConsentHostFlushNoticePass`, `Doctrine\CookieConsentHostFlushReporter` (`@internal`) | 1.35 (the deprecation layer of the removed mode) | none |
| Subclassing `NowoCookieConsentExtension`, `Configuration`, `TablePrefixListener`, `CookieConsentController`, `CookieConsentType`, `CookieDefinitionType`, `CookieDefinitionTranslationType`, `CookieChecker`, `CookieHandler`, `CookieLogger`, `CookieConsentTwigExtension`, `CookieConsentFormSubscriber`, `CookieConsentOutdatedConsentSubscriber` (now `final`) | 1.19 (1.25 for the outdated-consent subscriber) | decorate (`#[AsDecorator]`) or replace the services |

Every removed key fails the container build with a message naming its replacement and this section, instead of
Symfony's generic "unrecognized option".

### Consent cookie port: what fails the build

The listeners only call `ConsentCookieWriterInterface` (by default `nowo_cookie_consent.cookie_writer`). So that a
customisation of yours never stops being called silently, these fail the container build with what to do:

- a service or alias with the id `Nowo\CookieConsentBundle\Cookie\CookieHandlerInterface`;
- an application class that still implements `CookieHandlerInterface` (autodiscovered or configured), or carries
  `#[AsAlias]` / `#[AsDecorator]` (also with `onInvalid: IGNORE`) for that id;
- a decorator or replacement of the `CookieHandler` service while the port is still the bundle's writer: decorate
  `nowo_cookie_consent.cookie_writer` instead (the replacement hook), or alias the port to your writer.

The third constructor argument of `CookieConsentFormSubscriber` and the second of
`CookieConsentOutdatedConsentSubscriber` keep their name (`$cookieHandler`) and position but take a
`ConsentCookieWriterInterface`. The consent cookies themselves are byte-identical to 1.x.

### Templates

- `admin/config/settings.html.twig` only extends `@NowoUiKit/page/settings.html.twig`, and the cookie definition pages
  no longer render the `web_ui.chrome.templates.form_fields` / `styles_after` partials. A `web_ui.templates.<page>`
  override that calls `parent()` keeps working.
- The `nowo_cookie_consent_admin_chrome` global is kept with the 1.x value of a host without `web_ui.chrome` (no
  classes, attributes or partials).
- `admin/_admin_area_nav.html.twig` is kept (deprecated, no removal version announced).
- `CookieConsentAdminTwigExtension::UI_KIT_ADMIN_LAYOUT` is kept, deprecated since 2.0 and removed in 3.0 (read
  `nowo_ui_layout.admin`).

### Unchanged

The consent log (columns, the exact-key collation of REQ-SEC-006, written before any consent cookie, never through a
manager of yours), the consent cookies, the GDPR export and erasure, the admin access check and CSRF, the row-version
checks of the admin edits, the conflict answers (409 + `CONFLICT_001` / `CONFLICT_002`), the provisioning and read
ports, the routes and the tables.

### Host checklist

Search your application for each item; every hit is a change to make on 1.36 (where it works and the notices tell
you) or in the 2.0 bump.

| Search your code / config for | Change |
|---|---|
| `private_entity_manager` under `nowo_cookie_consent.doctrine` | `false`: remove it (build error). `true` on your default manager: remove it with the bump (build-time deprecation). Keep `true` only with a dedicated `doctrine.entity_manager` |
| `persist()` / `flush()` / `remove()` with your manager on `CookieConsentConfig`, `CookieConsentConfigTranslation`, `CookieDefinition`, `CookieDefinitionTranslation` (seeders, fixtures, admin pages of yours) | `CookieConsentProvisionerInterface` (1.36), the bundle admin, or inject `nowo_cookie_consent.private_entity_manager` and flush through it |
| `$yourManager->getRepository(CookieConsentConfig::class)` / `->find()` of a bundle entity, then a change and your `flush()` | load and save through the bundle's repositories with the bundle's manager; your flush no longer writes it |
| `saveSettings(` / `saveEdit(` called with your entity manager | pass the bundle's manager and an entity it loaded (`LogicException` otherwise) |
| A Doctrine relation of yours to a bundle entity filled with an instance the bundle returned | `$yourManager->getReference(CookieConsentConfig::class, $id)` |
| A Doctrine listener of yours reacting to bundle entities that relied on the admin save flushing your manager | flush its own changes |
| `table_prefix` at the root of `nowo_cookie_consent`, `doctrine.connection`, `web_ui.path_prefix`, `web_ui.css_framework`, `web_ui.icon_set`, `web_ui.chrome` | the replacements in [Removed](#removed) (each fails the build) |
| `CookieHandlerInterface` (`implements`, `#[AsAlias]`, `#[AsDecorator]`, constructor types, `services.yaml` ids), `CookieHandler::save()` / `clear()` / `saveCookie()` | `ConsentCookieWriterInterface`, `consentCookies()` / `expiredConsentCookies()` + `ConsentCookieJarApplier::apply()` |
| A decorator of the `CookieHandler` service | decorate `nowo_cookie_consent.cookie_writer` |
| `CookieConsentConfigSettingsType`, `AdminChrome`, `ConsentLogCollationListener::postGenerateSchemaTable()` | see [Removed](#removed) |
| `extends` of one of the 14 now-`final` classes | decorate or replace the service |
| Templates reading `nowo_cookie_consent_layout_template`, `nowo_cookie_consent_css_framework`, `nowo_cookie_consent_icon_set` | `nowo_ui_layout.admin`, `nowo_ui_kit_css_framework`, `nowo_ui_kit_icon_set` |
| Container parameters `nowo_cookie_consent.doctrine.connection`, `.web_ui.path_prefix`, `.web_ui.css_framework`, `.web_ui.icon_set`, `.web_ui.row_actions_display` | none (read the UiKit configuration) |
| A deprecations baseline / allow-list line for this bundle's 1.35 notices | drop it |

## To 1.36.1

From **1.36.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

No configuration or API change. If you seed through `CookieConsentProvisionerInterface`:

- PostgreSQL: the provisioning lock is now a transaction lock in the call's own READ COMMITTED transaction, so it works
  behind a transaction-pooling PgBouncer. Nothing to do.
- MySQL / MariaDB: the `GET_LOCK()` session lock needs the transaction's own session (a direct connection or session
  pooling) and no persistent connections; that was already the case in 1.36.0.
- An optional profile copy text given as `""` is now stored as null (the bundle's default text shows), as the admin
  form does.

## To 1.36.0

From **1.35.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

No configuration or schema change: 1.36.0 adds a host write port. Nothing to do unless your code writes the bundle's
entities itself (a seeder, fixtures, an installer), or your overridden modal template links the privacy route.

### Privacy link of the modal

The bundle templates now render the privacy link with `nowo_cookie_consent_privacy_url(display_config ?? null)`, which
answers null (no link, a warning in the log) when the route cannot be generated, instead of `path(privacy_route)`,
which failed every page showing the banner. If you override `cookie_consent.html.twig` (or the Tailwind one), switch
your copy the same way:

```twig
{% set privacy_url = nowo_cookie_consent_privacy_url(display_config ?? null) %}
{% if privacy_url %}<a href="{{ privacy_url }}">…</a>{% endif %}
```

### Seeding through the provisioning port

If your code creates or changes `CookieConsentConfig`, `CookieConsentConfigTranslation`, `CookieDefinition` or
`CookieDefinitionTranslation` with your own entity manager (typically a demo or platform seeder that reads
`CookieConsentConfigRepository::findDefaultEnabled()`, creates the profile when missing, calls its setters and
flushes), move it to `Nowo\CookieConsentBundle\Provisioning\CookieConsentProvisionerInterface`:

```php
// Before: the bundle entities written with the application's manager.
$config = $configRepository->findDefaultEnabled() ?? (new CookieConsentConfig())->setEnabled(true)->setDefault(true);
$config->setColorTheme('dark')->setGranularCookieSelection(true);
$entityManager->persist($config);
$entityManager->flush();

// After: value objects; the bundle writes them with its own manager, idempotently, under its lock.
$result = $provisioner->ensureDefaultProfile(DefaultProfileSpec::create()
    ->withColorTheme('dark')
    ->withGranularCookieSelection(true));
$provisioner->upsertCookieDefinitions(CookieDefinitionSpecs::fromArray($decodedCookieFixture));
```

- Give only the settings your seeder owns: the others keep their stored value. The same holds for the optional copy
  texts (null or a missing key keeps the stored text, `""` clears it) and the cookie fields (an omitted `category`
  keeps the stored one); other locales and cookies the list does not name are kept.
- `privacyRoute` is a route name (no URL, no path); a `required` cookie is always pre-ticked; `create()` of a bar layout
  must also give `inline`, `bottom` and a null horizontal position (the entity defaults are for a box).
- Call it outside your own transaction on MySQL / MariaDB (a call inside one is refused), and under READ COMMITTED
  on PostgreSQL if you call it inside one.
- Read what you need through `CookieConsentConfigReaderInterface` (view objects), not the repositories.
- It works with `doctrine.private_entity_manager` true, false or unset, and with a dedicated `doctrine.entity_manager`.

See [USAGE.md "Seeding and provisioning (1.36)"](USAGE.md#seeding-and-provisioning-136).

### 2.0: the port, not your entity manager

In 2.0 `doctrine.private_entity_manager: true` is the only mode: the bundle entities always belong to the bundle's
private manager, so a seeder that writes them with your entity manager no longer works (your flush does not save them,
or inserts them again). Use `CookieConsentProvisionerInterface` before upgrading; it keeps the same signatures in 2.0.

## To 1.35.0

From **1.34.2**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

1.35.0 is the last 1.x minor before 2.0. Without configuration it behaves exactly as 1.34. It adds a deprecation
notice for the setting 2.0 changes, a host-flush probe that lists what that change would mean for your application,
and the notices still missing for what 2.0 removes. Nothing else changes.

### The private entity manager notices

With DoctrineBundle registered, `doctrine.entity_manager` unset and `doctrine.private_entity_manager` unset, building
the container now logs:

> Not setting "nowo_cookie_consent.doctrine.private_entity_manager" is deprecated: profile and cookie definition saves
> flush the application's entity manager, including its own pending changes. 2.0 always writes them through a private
> entity manager on the same connection and tables that never flushes them. Opt in now with "nowo_cookie_consent: {
> doctrine: { private_entity_manager: true } }", or set "doctrine.entity_manager" to a manager of the bundle's own (see
> UPGRADING.md "To 1.35.0").

With `doctrine.private_entity_manager: false` (and `doctrine.entity_manager` unset):

> "nowo_cookie_consent.doctrine.private_entity_manager: false" is deprecated and removed in 2.0: profile and cookie
> definition saves flush the application's entity manager, including its own pending changes, and 2.0 always writes
> them through a private entity manager on the same connection and tables that never flushes them. Set it to true now,
> or set "doctrine.entity_manager" to a manager of the bundle's own (see UPGRADING.md "To 1.35.0").

The same notices are triggered when `doctrine.entity_manager` names your default entity manager (for example
`entity_manager: default`): the bundle then writes through that manager exactly as when the option is unset.

No notice:

- with `private_entity_manager: true`;
- with `doctrine.entity_manager` naming a dedicated manager other than your default one (the DDD option, kept in 2.0:
  that manager is the bundle's own and your default manager is never flushed);
- without DoctrineBundle (YAML-only hosts have no bundle tables).

What they mean: today the admin saves (profile settings, cookie definition create, edit and delete) flush the manager
that maps the bundle entities, which is your default manager. Any change your own code left pending in it (an entity
persisted or changed and not flushed yet, a Doctrine listener of yours reacting to the bundle's entities) is written by
that flush. In 2.0 the bundle always writes through a private manager and never flushes your manager;
`private_entity_manager: false` no longer exists. The consent log, the GDPR ports and the schema probe are not concerned:
they use DBAL and never flush a manager.

To opt in now (the tables, the connection and the mapping do not change; no migration):

```yaml
nowo_cookie_consent:
    doctrine:
        private_entity_manager: true
```

See "To 1.34.0" ([Optional: private entity manager](#optional-private-entity-manager-req-arch-001-rule-6)) and
[CONFIGURATION.md "Private entity manager"](CONFIGURATION.md#private-entity-manager) for what changes when you opt in.

### Reading the host-flush probe

In the configurations that trigger the notice, every admin write calls the host-flush probe of
nowo-tech/transaction-doctrine right before it flushes your manager:

- `CookieConsentConfigRepository::saveSettings()` (every profile settings section, and your own calls of it);
- `CookieDefinitionRepository::saveEdit()` (cookie definition edit, and your own calls of it);
- `CookieDefinitionAdminController` create and delete.

If you replaced one of these services with a class of your own whose constructor has no `$hostFlushReporter` parameter
(for example a repository subclass written for 1.34), that service is left as you configured it and runs without the
probe; add the optional `?CookieConsentHostFlushReporter $hostFlushReporter = null` parameter (and pass it to the parent
constructor) to have its saves probed too.

Every entity class outside `Nowo\CookieConsentBundle\Entity` with pending work in that manager (a scheduled insert or
delete, an orphan removal, a changed field, association or collection) triggers one deprecation per request, message
or command:

> Your pending changes to App\Entity\AuditEntry were flushed by NowoCookieConsentBundle; 2.0 no longer does.

The probe only logs: it never throws, and the flush that follows writes exactly what 1.34 wrote. The bundle never
changes your entities itself, so every class listed is your application's own work that relies on a bundle save to
reach the database. Read the collected messages as your migration list:

1. Run your usual traffic and test suite on 1.35 with deprecations logged (the Symfony profiler, the `deprecation`
   log channel, or PHPUnit's deprecation report), then search the logs for `were flushed by NowoCookieConsentBundle`.
2. For each class listed, find the code that changes it without flushing: typically a Doctrine listener of yours that
   reacts to `CookieConsentConfig` / `CookieDefinition` changes, or code that changes an entity and then calls a
   repository save. Make it flush its own changes (or run it in your own transaction).
3. When no message is left, set `private_entity_manager: true`. The probe does not run in that mode.

The probe is read-only: it flushes, clears, closes or resets nothing. It is NowoTransactionDoctrineBundle's shared
`nowo_transaction_doctrine.host_flush_probe` when you register that bundle, otherwise one of the bundle's own; both are
reset at every request, message and command boundary (FrankenPHP worker mode with the kernel reset off included) and at
`kernel.reset`.

The reverse, which the probe cannot see: once you opt in, code of yours that loads a profile or cookie definition
through the bundle's repositories (now on the private manager), changes it and flushes **your** manager saves nothing.
Change bundle rows through the admin or the repository saves (`saveSettings()` / `saveEdit()` with the manager that
loaded them).

### Other notices added in 1.35

- **Root `table_prefix`.** Deprecated since 1.3; its notice now says it is removed in 2.0. Use `doctrine.table_prefix`.
- **`Form\CookieConsentConfigSettingsType`.** Deprecated since 1.5.0 (docblock only); building it now triggers a
  runtime notice, and it is removed in 2.0. Use `Form\Settings\CookieConsentConfigFullSettingsType` (same fields) or
  the per-section types of `CookieConsentConfigSettingsSection::formType()`.
- **`ConsentLogCollationListener::postGenerateSchemaTable()`.** A no-op since 1.33.1 (the listener is `@internal`
  and no longer subscribed to that event); calling it now triggers a runtime notice, and it is removed in 2.0.

### Preparing for 2.0

2.0 contains only the deprecations announced in 1.x. Running 1.35 without deprecation notices from this bundle clears
most of the list, but not all of it: `CookieHandler::save()` and its helpers, `Admin\AdminChrome` and the three
deprecated Twig globals trigger **no** runtime notice (the bundle still uses them itself in 1.x, so a notice would fire
for every application). Check by hand that your code does not call them directly and that your templates do not read
the globals (search for `->save(` on the cookie handler, `AdminChrome`, `nowo_cookie_consent_layout_template`,
`nowo_cookie_consent_css_framework` and `nowo_cookie_consent_icon_set`). The `@final` classes are reported by Symfony's
debug class loader (debug mode only) when you extend them.

**Changed in 2.0 (announced in 1.35):**

- The private entity manager is the only host mode: profiles and cookie definitions are always written through it.
  `doctrine.private_entity_manager: true` becomes a deprecated no-op, `false` is refused at build time.
  `doctrine.entity_manager: <name>` stays as the DDD option. The host-flush probe is removed with the host mode.

**Removed in 2.0, already announced with that version:**

| Removed | Deprecated since | Replacement |
|---|---|---|
| `doctrine.connection` | 1.15 (ignored) | `doctrine.entity_manager` |
| `web_ui.path_prefix` | 1.15 (ignored) | the `prefix` of the bundle routes import |
| `web_ui.css_framework`, `web_ui.icon_set` | 1.16 | `nowo_ui_kit.css_framework`, `nowo_ui_kit.icon_set` |
| `web_ui.chrome` (all keys) | 1.16 | `nowo_ui_kit.theme.bundles.NowoCookieConsentBundle` (UiKit page scaffolds and theme slots) |
| `Admin\AdminChrome` | 1.16 | the UiKit theme (`AdminChrome::toUiKitTheme()` already bridges it) |
| Twig globals `nowo_cookie_consent_layout_template`, `nowo_cookie_consent_css_framework`, `nowo_cookie_consent_icon_set` | 1.16 | `nowo_ui_layout.admin` / `web_ui.layout_template`, `nowo_ui_kit_css_framework`, `nowo_ui_kit_icon_set` |
| `Cookie\CookieHandlerInterface` (and the runtime notice of a host service implementing it) | 1.30 | `Cookie\ConsentCookieWriterInterface` |
| `CookieHandler::save()` and its helpers (`CookieHandler.php` lines 50, 134, 195) | 1.30 | `consentCookies()` / `expiredConsentCookies()` |
| The 14 `@final` classes become `final`: `NowoCookieConsentExtension`, `Configuration`, `TablePrefixListener`, `CookieConsentController`, `CookieConsentType`, `CookieDefinitionType`, `CookieDefinitionTranslationType`, `CookieConsentConfigSettingsType` (removed, below), `CookieChecker`, `CookieHandler`, `CookieLogger`, `CookieConsentTwigExtension`, `CookieConsentFormSubscriber`, `CookieConsentOutdatedConsentSubscriber` | 1.19 (1.25 for the outdated-consent subscriber) | decorate (`#[AsDecorator]`) or replace the services |

**Removed in 2.0, announced with that version only since 1.35** (they were deprecated without a removal version):

| Removed | Deprecated since | Replacement |
|---|---|---|
| root `table_prefix` | 1.3 | `doctrine.table_prefix` |
| `Form\CookieConsentConfigSettingsType` | 1.5.0 | `Form\Settings\CookieConsentConfigFullSettingsType` |
| `Doctrine\ConsentLogCollationListener::postGenerateSchemaTable()` (`@internal`) | 1.33.1 | none needed (the collation is applied on `postGenerateSchema`) |

Not changed by 2.0: the consent log columns and their exact-key collation (REQ-SEC-006), the tables, the routes and
the conflict answers (409 + `CONFLICT_001` / `CONFLICT_002`).

After 2.0.0 is tagged, the 1.x line gets security fixes for 6 months: Moderate and higher are backported to the last
1.x minor; Low ones are fixed in 2.x only, with the advice to upgrade.

## To 1.34.2

From **1.34.1**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.34.1

From **1.34.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.34.0

From **1.33.1**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

From **1.33.x**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

Nothing to change: the defaults keep the 1.33 behaviour. `nowo-tech/transaction-doctrine` moves to ^1.9.2.

### Optional: private entity manager (REQ-ARCH-001 rule 6)

Without a dedicated `doctrine.entity_manager`, the admin pages save profiles and cookie definitions by flushing the
manager that maps the bundle entities, which is usually your default manager: any change your own code left pending
in it is written by that flush. To keep the bundle away from your unit of work, opt in:

```yaml
nowo_cookie_consent:
    doctrine:
        private_entity_manager: true
        # entity_manager: cookie_consent   # optional: the private manager is created on this one instead of the default
```

- Same tables, same connection, no migration, no other configuration.
- Host code that saves through the repositories passes the bundle's manager: the controllers get it as their
  `$entityManager` argument; elsewhere use `CookieConsentConfigRepository::saveSettings($config, $entityManager)` with the
  manager that loaded `$config` (in private mode, entities loaded through the bundle's repositories belong to the
  private manager, not to yours: do not persist them with your own manager, and reference profiles by id).
- With `doctrine.entity_manager` set and `private_entity_manager` left `false`, nothing changes (a dedicated manager is
  already the bundle's own).

### Optional: read profiles through the port

Type-hint `Nowo\CookieConsentBundle\Config\CookieConsentConfigReaderInterface` instead of the concrete
`CookieConsentConfigRepository` when you only read profiles:

```php
// Before
$config = $this->configRepository->findDefaultEnabled();
$configId = $config?->getId();

// After
$configId = $this->configReader->defaultProfileId();
$view     = $this->configReader->defaultProfile('en'); // ConsentProfileView (id, name, revision, copy…) or null
```

## To 1.33.1

From **1.33.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.33.0

From **1.32.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

### Admin edits: row version (REQ-RUNTIME-003 rule 4)

From **1.32.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

**Run the migration before you deploy the new code: until the column exists, every page that renders the consent
banner fails, which means the whole public site, not only the admin.** The mapped entities select the column, and the
banner reads the consent profile and its cookie definitions on every page. The bundle ships no migrations: add one column
to two tables. Run `php bin/console doctrine:migrations:diff`
and review it, or `doctrine:schema:update --force` where you use that. With a dedicated manager use
`--em=cookie_consent`. On MySQL 8.4, MariaDB 11.4 and PostgreSQL 16 the migration is (add your `doctrine.table_prefix`
to the table names):

```sql
ALTER TABLE dashboard_cookie_config ADD row_version INT DEFAULT 1 NOT NULL;
ALTER TABLE dashboard_cookie_definition ADD row_version INT DEFAULT 1 NOT NULL;
```

Do not fill it: `1` is the correct value for every existing row. The migration is safe to run before the new code is
deployed (the old code ignores the column), so run it first on a rolling deploy.

What changes:

- **A stale admin page is refused.** Two admins editing the same profile or cookie definition used to overwrite each
  other (the later save wrote back every field its page showed). Now each edit form carries the row version of its page
  in a hidden field, and the save checks and advances it in the save's transaction. A page opened before another admin's
  save answers **409** with `X-Error-Code: COOKIE_CONSENT_STALE_VERSION`: the form is shown again with the text the admin
  typed and a "changed by someone else" message (a flash of type `error`; translation key
  `nowo_cookie_consent.admin.stale_version`), and nothing is written. It is a domain answer, not `CONFLICT_001` /
  `CONFLICT_002`: there is no `Retry-After`, and the admin reloads the page and applies the change again.
- **Custom templates** that render the admin form fields one by one (`web_ui.templates.*`, the deprecated
  `form_fields` partial) must also render the hidden field: `{{ form_row(form.rowVersion) }}`, or `form_rest(form)`. The
  shipped templates already do. Without the field every save is answered as stale (never a silent overwrite).
- **Host code** that calls `CookieConsentConfigRepository::saveSettings($config, $em)` is unchanged (no check without
  the new third argument `$expectedVersion`), but the write advances the profile's version, so an admin page opened
  before it is refused as stale instead of overwriting it. A host form type extending the section types gets the field with them.
- Making a profile the default also advances the version of the profiles it demotes, so a page of the old default
  opened before cannot write its flag back.
- Deleting a cookie definition is not versioned (delete by id, idempotent).
- `CookieConsentConfig` and `CookieDefinition` implement the new `VersionedRowInterface` (`getRowVersion()`,
  `setRowVersion()`); host subclasses keep working.

## To 1.32.0

From **1.31.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.31.0

From **1.30.4**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

### Concurrency: conflict answers and the consent log (REQ-RUNTIME-003)

- **New dependencies:** `nowo-tech/transaction-contract` ^1.0 and `nowo-tech/transaction-doctrine` ^1.6 (installed by
  `composer update nowo-tech/cookie-consent-bundle -w`). Registering transaction-doctrine's Symfony bundle is optional.
- **Lock conflicts answer 409.** A deadlock, lock wait timeout or serialization failure of the consent POST or of a
  bundle admin route used to be a 500 (admin) or was swallowed (consent POST). It now answers 409 with
  `X-Conflict-Code: CONFLICT_001` + `Retry-After` (retry) or `CONFLICT_002` (reload). Set
  `nowo_cookie_consent.conflict_response.status: 503` to keep a 503. See [CONCURRENCY](CONCURRENCY.md).
- **The consent log is no longer swallowed.** Any other database failure of the consent log (for example a missing
  table because the migration was not run) is now a real error of the request, and no consent cookie is set. Before,
  the cookies were set without log rows. Run the bundle's migration before enabling `use_logger`, and keep the
  SiteBackup cold-start attributes during a restore.
- **Order:** the log rows are written before the consent cookies are set. A custom `CookieHandlerInterface` /
  `ConsentCookieWriterInterface` now runs after `CookieLoggerInterface::log()`.
- **`CookieLogger::log()`** throws `Nowo\TransactionContract\TransientStorageFailure` (with the DBAL exception as
  previous) for a lock conflict, instead of the DBAL exception itself. Catch `TransientStorageFailure`, or walk
  `getPrevious()`.
- **Admin settings save:** `CookieConsentConfigRepository::saveSettings()` saves a profile in one transaction and keeps
  one default profile; the controller no longer clears the other defaults in memory.
- **Duplicate cookie names:** saving a cookie definition with a name already used in the profile answers 409
  (`X-Error-Code: COOKIE_CONSENT_DUPLICATE_KEY`) instead of a 500.
- **Commit tracking:** by default the bundle registers transaction-doctrine's `CommitTrackingMiddleware` on the
  connection of its entity manager (`conflict_response.commit_tracking: bundle`). With transaction-doctrine's bundle and
  `commit_detection` on, its ledger is reused and nothing is added. `commit_tracking: off` registers no middleware.
  That connection is usually your default one. On **DBAL 3** a connection wrapped by the middleware returns `null`
  from `Connection::commit()` instead of `true` (DBAL 4 returns `void`). If your code reads that return value, set
  `nowo_cookie_consent.conflict_response.commit_tracking: off`, or register transaction-doctrine's Symfony bundle with
  `commit_detection` on (the bundle then adds no middleware of its own).
- **Consents without log rows (security advisory, Low, >= 1.0.0 < 1.31.0).** Before 1.31 a failed consent-log write
  was swallowed after the consent cookies had been set, so some visitors may hold a consent with no proof of consent.
  After upgrading, publish a new consent revision marked as requiring re-consent (profile settings, *Behavior*: answer
  **Yes** to *Ask visitors to consent again?*, see [USAGE](USAGE.md#asking-visitors-again-re-consent)), so every
  visitor is asked again and each new answer is logged.
- transaction-doctrine's `DoctrineTransactionRunner::forHostEntityManager()` is not used by this bundle (it writes the
  log with DBAL, never through your entity manager), so its LogicException on unflushed host changes cannot come from
  the bundle.

## To 1.30.4

From **1.30.3**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

### Asset package and CDN base URLs

The `nowo_cookie_consent` asset package is a local package (`base_path: /bundles/nowocookieconsent`): the host's default `framework.assets.base_urls` (CDN) and `base_path` are **not** inherited by it, so `asset('nowo-cookie-consent.css', 'nowo_cookie_consent')` always resolves to the application's own `/bundles/nowocookieconsent/...` (run `assets:install`). To serve the files from a CDN, publish them there and link them by absolute URL in your layout. The package is registered only when `symfony/asset` is installed.

## To 1.30.3

From **1.30.2**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.30.2

From **1.30.1**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

Target **1.30.2** (patch), from **1.30.1**.

```bash
composer update nowo-tech/cookie-consent-bundle
```

**What changes (REQ-SEC-006, look-alike ids)**

- A `Cookie_Consent_Key` cookie that is not 32 lower-case hexadecimal characters (or the 1.0.0 `uniqid('', true)`
  form) is replaced by a new key on the next consent. Keys the bundle wrote are kept.
- `CookieConsentPersonalDataSubject::fromConsentKey()` / `of()` throw `InvalidArgumentException` for keys with
  whitespace at either end, control or format characters or invalid UTF-8. If you build subjects from stored values,
  catch it or erase those rows by IP window.
- New schemas get a binary NO PAD collation on `cookie_consent_key` and `ip_address`. Configure the full server
  version (`server_version: '8.4.3'`, not `'8.0'`), or the listener falls back to the PAD SPACE `utf8mb4_bin` and
  logs a warning.

**Existing tables (MySQL / MariaDB).** Recommended. The export and erasure already re-check every row, so no other
visitor's rows were returned or erased; the collation makes the SQL pre-filter exact too. Add your
`doctrine.table_prefix` to the table name.

1. Detection, before the `ALTER`. Keys and IPs that collide under the current collation but differ in bytes:

   ```sql
   SELECT cookie_consent_key, COUNT(DISTINCT HEX(cookie_consent_key)) AS variants, COUNT(*) AS row_count
   FROM dashboard_cookie_log GROUP BY cookie_consent_key HAVING COUNT(DISTINCT HEX(cookie_consent_key)) > 1;

   SELECT ip_address, COUNT(DISTINCT HEX(ip_address)) AS variants
   FROM dashboard_cookie_log GROUP BY ip_address HAVING COUNT(DISTINCT HEX(ip_address)) > 1;
   ```

   Keys in a format the bundle never wrote (sent by a modified cookie):

   ```sql
   SELECT id, HEX(cookie_consent_key) FROM dashboard_cookie_log
   WHERE cookie_consent_key COLLATE utf8mb4_bin NOT REGEXP '^([0-9a-f]{32}|[0-9a-f]{13}[0-9][.][0-9]{8})\\z';
   ```

   Do not use `TRIM`, `DISTINCT`, `LOWER` alone or `COLLATE …_ai_ci` to compare keys: they fold too.

2. The `ALTER`. `MODIFY` redefines the column: restate every existing attribute (length, nullability, `DEFAULT`,
   `COMMENT` ...):

   ```sql
   -- MySQL 8.0.17+
   ALTER TABLE dashboard_cookie_log
     MODIFY cookie_consent_key VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL,
     MODIFY ip_address VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL;
   -- MariaDB: COLLATE utf8mb4_nopad_bin; MySQL 5.7: COLLATE utf8mb4_bin
   ```

   `doctrine:migrations:diff` generates the same `ALTER` once the bundle is updated.

## To 1.30.1

From **1.30.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.30.0

From **1.29.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

Target **1.30.0**. No action is required: every 1.29 configuration and custom service keeps working, and the consent
cookies are the same, byte for byte.

### Framework-free consent cookie port (deprecations)

`CookieHandlerInterface` takes a Symfony `Request` / `Response`, which REQ-ARCH-001 rule 3 no longer allows in public
ports. It is **deprecated in 1.30 and removed in 2.0**:

| Deprecated | Use instead |
|---|---|
| `CookieHandlerInterface::save(array $categories, string $key, Response $response, array $granularCookies = [])` | `ConsentCookieWriterInterface::consentCookies(array $categories, string $key, array $granularCookies = []): ConsentCookieJar` |
| `CookieHandlerInterface::clear(Request $request, Response $response)` | `ConsentCookieWriterInterface::expiredConsentCookies(ConsentRequestCookies $requestCookies): ConsentCookieJar` |
| `CookieHandler::save()` / `clear()` / `saveCookie()` | `CookieHandler::consentCookies()` / `expiredConsentCookies()`, then `Http\ConsentCookieJarApplier::apply($jar, $response)` |

How to migrate a custom handler (a service aliased to `CookieHandlerInterface`, a decorator of `CookieHandler` or
`CookieHandlerInterface`, a replaced class, or a subclass of `CookieHandler`):

1. Implement `Nowo\CookieConsentBundle\Cookie\ConsentCookieWriterInterface`. Return a `ConsentCookieJar` built with
   `ConsentCookie::persistent($name, $value, $expiresAt, $httpOnly)` and `ConsentCookie::expired($name, $httpOnly)`
   instead of calling `$response->headers->setCookie()` / `clearCookie()`; both use path `/`, no domain, `Secure` and
   `SameSite=Lax`, as the bundle always did.
2. Read the request cookie names from `ConsentRequestCookies` (`names()`, `has()`) instead of `$request->cookies`.
3. Alias `Nowo\CookieConsentBundle\Cookie\ConsentCookieWriterInterface` to your service (you may keep the old alias
   during the transition; the new port wins). To wrap the bundle's writer instead, decorate
   `nowo_cookie_consent.cookie_writer` (the service behind the new port), not `CookieHandler`: since 1.30 the
   recommendation to decorate `CookieHandler` applies only to the deprecated port.

Until you migrate, the bundle keeps calling your `CookieHandlerInterface` service (alias, decorator of `CookieHandler`
or of the interface, replaced class, or `CookieHandler` subclass) exactly as in 1.29. The choice is made once when the
container is built, which reports one `E_USER_DEPRECATED` notice (in the cache warm-up / container build log), not one
per request. Code that calls `CookieHandler::save()` / `clear()` directly should
call `consentCookies()` / `expiredConsentCookies()` and apply the jar with `Http\ConsentCookieJarApplier`. In 2.0 the
old interface and methods are removed and the listeners take only `ConsentCookieWriterInterface`.

## To 1.29.0

From **1.28.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

Next minor (GDPR ports). **Nothing to change in most apps.**

- With UserKit installed (and the bundle entities mapped), the consent-log eraser `cookie_consent_logs` and the export
  section `cookie_consents` register automatically. They act only once you set `personal_data.subject_resolver`
  (consent rows carry no user id), or, for the erasure only, opt in to `personal_data.ip_windows: erase` and tag a
  `CookieConsentIpWindowProviderInterface` service. IP windows are never used for the export. Set
  `personal_data.enabled: false` if your app already erases the consent log or must keep it.
- **Export section key clash.** If your app already registers a UserKit export provider with the section key
  `cookie_consents`, UserKit's `PersonalDataExporter` throws a `LogicException` ("Duplicate personal data export
  section") and the whole GDPR export fails. Remove your own provider in the same upgrade, or set
  `personal_data.enabled: false`. (A duplicate eraser key is allowed: both run, the second finds nothing.)
- **UserKit 1.12 or later.** `composer.json` now declares `conflict: nowo-tech/user-kit-bundle <1.12` (the bridge reads
  `ErasureRequest::identifier()`): a host on UserKit 1.11 or older must update UserKit together with this bundle.
- Hosts without Doctrine keep their own consent store: the default ports are removed with the other Doctrine-only
  services.

## To 1.28.0

From **1.27.0**: `composer update nowo-tech/cookie-consent-bundle`. **Standard hosts (DoctrineBundle registered): no
configuration or schema change.**

- **Hosts without Doctrine (opt-in, DDD).** Leave DoctrineBundle out of `config/bundles.php`, keep
  `use_database_config: false`, and either alias `CookieLoggerInterface` to your own consent store or set
  `use_logger: false`. See USAGE, "Standard host or DDD host without Doctrine". Before 1.28 such a host failed to
  compile ("Could not find the manager name parameter").
- **Read-only views.** Prefer `ResolvedCookieConsentConfig::view()` / `getConfigId()` and
  `CookieInventoryProvider::viewsForLocale()` over the entity-typed `getConfig()` / `listForLocale()` in your code.
- Admin routes with `web_ui.enabled: false` now answer 404 at `kernel.request`, before their controller is resolved
  (same status as before).
- **Renamed admin routes are guarded.** If you import `routing.yaml` with a `name_prefix` or rename the admin routes,
  the access checker now applies to them too (it is keyed on the controller class). Make sure your admin users pass
  `security.access_roles` / your `security.access_checker`.
- Code that constructs `CookieConsentConfigResolver`, `CookieInventoryProvider` or
  `CookieConsentRuntimeCacheResetSubscriber` itself keeps working: their repository arguments only became nullable.

## To 1.27.0

From **1.26.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

- No change needed. Saving a consent no longer flushes your entity manager: pending changes of your own entities stay pending until your code flushes them (if you relied on the consent POST to flush them, flush explicitly). The log rows are written with DBAL; `CookieLogger::persistCookieConsentLog()` (protected) now only queues the entity, it no longer calls `persist()`.
- Security: this release fixes a validation bypass (consent form submissions flushed your entity manager); see the CHANGELOG. If you cannot upgrade yet, set `use_logger: false`.
- Optional: map the bundle entities on a dedicated entity manager with `doctrine.entity_manager: cookie_consent`. Define that manager under `doctrine.orm.entity_managers` (any connection). Your default manager may keep `auto_mapping: true`: the bundle removes its own mapping from every other manager, so its tables live only on the dedicated one (create or migrate them there, e.g. `doctrine:migrations:diff --em=cookie_consent`). The container build fails if the named manager does not exist. Remove `doctrine.connection` (ignored, removed in 2.0).

## To 1.26.0

From **1.25.0** (target 1.26.0, DDD P2):

```bash
composer update nowo-tech/cookie-consent-bundle
```

Nothing to change: defaults behave as before.

- New interfaces `CookieCheckerInterface`, `CookieHandlerInterface`, `CookieLoggerInterface`, aliased to the existing
  services. Prefer them in your type hints. The constructors of `CookieConsentFormSubscriber`,
  `CookieConsentOutdatedConsentSubscriber`, `CookieConsentType` and `CookieConsentTwigExtension` now take the
  interfaces (the concrete classes still fit); a subclass that redeclares those parameters with the concrete type
  keeps working.
- New `ConsentSavedEvent` after each saved consent. `CookieConsentFormSubscriber` has two new optional constructor
  arguments at the end (`$eventDispatcher`, `$clock`); a host that redefines the service without them gets no event.

## To 1.25.0

From **1.24.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.25.0

From **1.24.0** (target 1.25.0, owner decision JH-L1):

```bash
composer update nowo-tech/cookie-consent-bundle
```

**Add two nullable columns before you deploy** (the bundle ships no migrations; the mapped entities select them, so
pages fail until they exist). Run `php bin/console doctrine:migrations:diff` and review it, or
`doctrine:schema:update --force` where you use that. On MySQL 8.4 with DBAL 4 the migration is (add your
`doctrine.table_prefix` to the table names; DBAL 3 also adds `COMMENT '(DC2Type:nowo_utc_datetime_immutable)'` to the first column):

```sql
ALTER TABLE dashboard_cookie_config ADD reconsent_required_at DATETIME DEFAULT NULL;
ALTER TABLE dashboard_cookie_log ADD consent_revision INT DEFAULT NULL;
```

`reconsent_required_at` uses the bundle's DBAL type `nowo_utc_datetime_immutable` (registered when the bundle boots):
a plain `DATETIME` that always holds UTC, whatever `date.timezone` is, so a time inside a local DST gap is not
shifted. With DBAL 3 its column comment is `(DC2Type:nowo_utc_datetime_immutable)`. Keep the clocks of your web and
admin nodes in sync (NTP): the comparison is between the admin node's clock (*Yes*) and the web node's
(`Cookie_Consent`).

Do not fill them: `NULL` is the correct value for every existing row (no re-consent requested yet; log rows written
before 1.25 do not know the revision).

What changes:

- **Admin question.** The profile settings (*Behavior* tab, and `CookieConsentConfigFullSettingsType`) show *Ask
  visitors to consent again?* with *Yes* / *No* radios and nothing pre-selected, on every saved profile. If you
  change `revision`, the save is refused until you answer. *No* is for minor changes (typos, wording): only the label
  changes and saved consents are kept. *Yes* is for material changes (new purposes, categories or providers): it
  stores the current time in `reconsent_required_at`. *Yes* also works without changing the label. A host that
  builds its own settings form from these types gets the question too; a host with its own form must call
  `CookieConsentConfig::requireReconsent(new \DateTimeImmutable())` itself.
- **What a visitor sees after *Yes*.** A consent whose `Cookie_Consent` value (the UTC time the consent was saved, an
  unchanged 1.x cookie) is older than `reconsent_required_at` counts as no consent: the banner opens again, and until
  the visitor answers only necessary cookies apply. On the server, `nowo_cookie_consent_is_saved()` and
  `nowo_cookie_consent_is_category_allowed()` return `false` and `CookieChecker::isCookieAllowedByUser()` only allows
  `required`. In the browser, the modal prints `data-nowo-consent-saved="false"` and the JS runtime activates no
  optional script or iframe placeholder at page load (only `required`). The preferences start from
  `allowed_by_default` like for a new visitor: earlier choices are not pre-ticked, but a definition still stored with
  `allowed_by_default: true` is shown ticked as a UI default (it activates nothing until the visitor saves; set those
  rows to `false` before answering *Yes* if they should start unticked). The answer activates what it allows: a
  reject never activates pre-ticked categories. The expired cookies are `Cookie_Consent`, `Cookie_Consent_Granular`
  and `Cookie_Category_*` (not `Cookie_Consent_Key`), written by a late `kernel.response` listener (priority -900,
  after `#[Cache]` is applied) and skipped on responses that are `public` or carry `s-maxage`. Answering again stores
  a fresh time. The check uses the profile resolved for the current route (route targeting): a *Yes* on one profile
  asks again on the pages that profile serves, and the expired cookies then apply site-wide.
- **No mass re-ask on upgrade.** Every profile has `reconsent_required_at = NULL` after the migration, so consents
  saved before 1.25 (any `Cookie_Consent` value, including the older RFC 2822 format) stay valid. Only a *Yes*
  answered after upgrading asks them again. A `Cookie_Consent` value that is not a date counts as outdated once a
  profile asked for re-consent.
- **Consent log.** With `use_logger: true`, new `CookieConsentLog` rows carry the profile `revision` the visitor
  answered (`consent_revision`; `null` without a database profile). The consent form carries the page route in a new
  hidden field `cookie_consent[page_route]`, so with a dedicated `form_action` the row still records the profile of
  the page the form was shown on. Hosts that render the consent form fields one by one must keep `form_end()` (or
  render `page_route`).
- **Host overrides of the modal template.** If you copied the whole modal template before 1.25
  (`templates/bundles/NowoCookieConsentBundle/cookie_consent.html.twig` or `cookie_consent.tailwind.html.twig`), add
  this attribute to the `#cookieconsent` element:

  ```twig
  data-nowo-consent-saved="{{ nowo_cookie_consent_is_saved() ? 'true' : 'false' }}"
  ```

  Without it, and with iframe/script placeholder management on, the JS treats every visitor as unconsented at page
  load: valid consents no longer activate optional scripts and embeds until the visitor answers again (it fails
  closed, never open).
- **Hosts and scripts that read consent themselves** should use the Twig helpers or `CookieChecker` (or the new
  `nowo_cookie_consent_is_outdated()` / `CookieChecker::isConsentOutdated()`), not the raw cookies: the raw cookies
  of an outdated consent are only expired on the first private response. The config API exposes
  `reconsentRequiredAt` and the modal `data-nowo-reconsent-required-at` (UTC ISO-8601) for front-end code.
- YAML-only setups (`use_database_config: false`) have no profile and therefore no re-consent request; nothing changes
  for them.

## To 1.24.0

From **1.23.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

### To 1.24.0 (target): allowed_by_default defaults to false

From **1.23.0** (owner decision JD-L6, CJEU Planet49):

```bash
composer update nowo-tech/cookie-consent-bundle
```

`allowed_by_default` on cookie definitions now defaults to **`false`**. With a cookie inventory and granular selection,
the preferences step opens with every optional category and cookie unticked, and Save without touching anything
records only the necessary category. Required cookies (category `required`) stay on and disabled as before.

What changes for a host:

- **YAML `cookie_inventory`:** an entry without `allowed_by_default` (or `allowedByDefault`) is no longer pre-ticked,
  unless its category is `required`. The key is now part of the bundle configuration tree (before 1.24 the tree
  rejected it with "Unrecognized option", audit JH-M1), and a value that is not a boolean (`true`/`false`, `yes`/`no`,
  `on`/`off`, `1`/`0`) fails the container build instead of being ignored.
- **Database definitions:** rows already stored keep their value; nothing rewrites them, so a definition saved with
  `true` is still pre-ticked. `CookieDefinition::$allowedByDefault` and the column default are now `false`, so a new
  definition (admin form, fixtures, `new CookieDefinition()`, or an SQL insert without the column) starts unticked.
- **Admin form:** *Allowed by default* is unchecked for a new definition.

Consents already saved are kept: the consent cookies (`Cookie_Consent`, `Cookie_Category_*`, `Cookie_Consent_Granular`)
are unchanged, and 1.24 does not ask visitors who saved consent under 1.23 again, including choices that were pre-ticked
when they were saved. The profile `revision` setting does not ask again either in 1.24: it is only printed on the
modal as `data-nowo-revision` and nothing compares it. Since 1.25 the admin can ask again explicitly (see
[To 1.25.0](#to-1250)).

Hosts that relied on the implicit `true` must now set it explicitly: `allowed_by_default: true` in YAML, *Allowed by
default* in the admin, or `setAllowedByDefault(true)` in fixtures and seeds. Before doing so for EU traffic, note that
pre-ticked boxes are not valid consent (CJEU Planet49); see [SECURITY.md](SECURITY.md).

The bundle ships no migrations. The column default changed from `1` to `0` (new rows only); generate a migration in
the host (`doctrine:migrations:diff`) or run `doctrine:schema:update` to align it. The generated migration only
changes the column default, for example on MySQL 8.4 with DBAL 4
`ALTER TABLE dashboard_cookie_definition CHANGE allowed_by_default allowed_by_default TINYINT DEFAULT 0 NOT NULL`
(older DBAL versions print `TINYINT(1)`; with your `doctrine.table_prefix`). Do not add an `UPDATE` that flips stored rows: they keep the choice made when they
were saved. Without the migration everything still works, because Doctrine always writes the column explicitly.

## To 1.23.0

From **1.22.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

From **1.22.0** (MUX-151), no configuration change:

- **Font:** the modal now inherits the page font (or `--nowo-ui-font-family`). To keep the former system stack, set
  `--nowo-cc-font-family` on `:root` (or on `.nowo-cookie-consent`).
- **Primary button:** with UiKit (or any host that defines `--nowo-ui-primary`) the accept / save button takes the brand
  primary instead of the neutral dark grey. To keep the neutral button, set `--nowo-cc-btn-primary-bg`,
  `--nowo-cc-btn-primary-color`, `--nowo-cc-btn-primary-hover-bg` and `--nowo-cc-btn-primary-hover-color` on
  `.nowo-cookie-consent`.
- **Equal-weight buttons (`consentModalEqualWeightButtons` / `preferencesModalEqualWeightButtons`):** reject is now
  filled exactly like accept (same primary colour, weight, border and hover; owner decision JD-L3). A host that styled
  the reject button differently should drop that override: the two choices must keep the same prominence. The buttons
  now carry `nowo-cookie-consent__btn--reject` / `nowo-cookie-consent__btn--accept`; a host template that prints them
  itself should add those classes (the CSS also matches `name="…[use_only_functional_cookies]"`). Without equal-weight
  buttons nothing changes.
- **Phones:** a long intro is clamped to three lines with a "Show more" toggle (`--nowo-cc-intro-lines-phone` changes
  the count). An overridden `cookie_consent.html.twig` / `cookie_consent.tailwind.html.twig` keeps its full intro until
  it adds `id="nowoCookieConsentIntro" … data-nowo-intro` on the intro and
  `{{ include('@NowoCookieConsentBundle/_intro_more.html.twig') }}` after it.

## To 1.22.0

From **1.21.1**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

No action required: every new token falls back to today's value and the bubble stays visible while the modal is open.

- **Inline `display` gone (CSS fallback).** Without the Bootstrap modal, `#cookieconsent` is shown and hidden by `.show`
  and the kit stylesheet only (it already declared `display: flex !important` / `none !important`). If you load neither
  the injected nor the linked kit CSS, add those two rules. Host rules such as `#cookieconsent.show { display: flex
  !important; }` can go.
- **Host overrides that can become tokens:** a padded viewport (`padding-bottom` for a fixed footer) and the panel
  `max-height` → `--nowo-cc-viewport-padding-bottom` (the cap follows); bubble `bottom` / `right` / `z-index` →
  `--nowo-cc-bubble-offset-*`, `--nowo-cc-bubble-z-index`; bubble SVG drop shadow → `--nowo-cc-bubble-icon-filter`;
  hiding the bubble while the modal is open (`#cookieconsent.show ~ .bubble`, `body:has(...)`) →
  `--nowo-cc-bubble-display-while-open: none`. See [CONFIGURATION — Modal and bubble tokens](CONFIGURATION.md#modal-and-bubble-tokens).

## To 1.21.1

From **1.21.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.21.0

From **1.20.3**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

The close now waits for its fade: the `hidden` state, `dialog.close()` or removal comes up to 150 ms later than before, and a test should wait for the closed state or set the durations to `0ms`. With no transition (`0ms`, or a page without the bundle's CSS) it all happens at once, as before. Durations come from UiKit's `--nowo-ui-motion-*` tokens with fallbacks here, so no UiKit release is needed.

## To 1.20.3

From **1.20.2**: no change needed. `DeleteCookieDefinitionType` is now a FormKit Type on the `cookie_consent` profile;
its form name, field names and markup are unchanged.

## To 1.20.2

No change needed when `config/routes/nowo_cookie_consent.yaml` imports `@NowoCookieConsentBundle/Resources/config/routing.yaml` (see [INSTALLATION](INSTALLATION.md#routes)). If the consent or admin routes answered on your site without that import (Symfony >= 7.3 with the default `controllers: { resource: routing.controllers }`), add the import.

## To 1.20.1

From **1.20.0**: no change needed (development dependencies updated).

## To 1.20.0

From **1.19.5**: no change needed. The tabs carry icons that show with NowoUiKitBundle **2.17** or later (older 2.x versions ignore
them), and only when the host sets `data-tab-style="icon-text"` or `"icon"`.

## To 1.19.5

From **1.19.4**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.19.4

From **1.19.3**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.19.3

From **1.19.2**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

No action required. The consent form now posts with the CSRF token id `submit`. If your app lists custom
`framework.csrf_protection.stateless_token_ids` without `submit`, add it (or keep session-based CSRF, which accepts
any token id).

## To 1.19.2

From **1.19.1**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.19.1

From **1.19.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.19.0

From **1.18.2**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

- `CookieChecker`, `CookieHandler`, `CookieLogger`, the controllers, form types (except `CookieConsentConfigFullSettingsType`), `CookieConsentTwigExtension`, `CookieConsentFormSubscriber` and the DI classes are now `@final`: Symfony's debug class loader reports a deprecation if your application extends them. They become `final` in 2.0, so decorate the services (`#[AsDecorator]`) or replace them instead.

## To 1.18.2

From **1.18.1**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.18.1

From **1.18.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.18.0

From **1.17.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

### Cookie definition translations: fixed locale tabs

The cookie definition form no longer has a free-text locale per row. It shows one tab per enabled locale
(`nowo_cookie_consent.enabled_locales`) with the provider and purpose of that language.

- **Composer**: `nowo-tech/form-kit-bundle` **^2.13** and `nowo-tech/ui-kit-bundle` **^2.5.1**.
- **Data**: nothing is migrated or deleted. Translations whose locale is not in `enabled_locales` are kept as they
  are on every save and listed read-only under the tabs ("Texts for languages that are not enabled (JA) are kept…").
  Add the locale to `enabled_locales` to edit them again. Emptying both provider and purpose of a tab deletes that
  language's translation; a tab left empty creates nothing.
- **Posted field names / DOM ids** changed: `cookie_definition[translations][0][provider]` →
  `cookie_definition[translations][<locale>][provider]` (ids `cookie_definition_translations_<locale>_provider`);
  the `locale` input is hidden and its submitted value is ignored (the tab decides). Tabs:
  `#tab-nowo-cc-definition-translations-<locale>`, panels `…-<locale>-panel`, wrapper
  `[data-testid="nowo-cc-definition-translations"]`. Rows `tr[data-nowo-cc-translation]` are gone. Update E2E tests
  and functional tests that post the form.
- **Templates**: `admin/cookie_definition/_translations_table.html.twig` is removed; the form renders
  `_translations_tabs.html.twig` (variables `form`, `bundle`). Host overrides of the table no longer apply; host
  templates that loop `form.translations` get one entry per enabled locale keyed by locale — or include
  `@NowoFormKitBundle/form/_locale_tabs.html.twig` with `field: form.translations, mode: 'entries',
  locales: form.vars.enabled_locales, default_locale: form.vars.default_locale` and load `nowo-ui-tabs.js`.
- **Form type**: `CookieDefinitionType::translations` is unmapped (`mapped: false`, no `allow_add` / `allow_delete`);
  new options `enabled_locales` and `default_locale`. Code that set `translations` data directly should add
  translations to the entity instead.
- **Entity**: `CookieDefinition::$translations` uses `indexBy: 'locale'` (Doctrine metadata only, no migration);
  `getTranslations()` is keyed by locale.
- **Controller**: new / edit no longer add an empty translation for the request locale.

### Bubble icon allow-list (documentation)

No code change. `preferences_bubble_icon` values with SVG filters (`<filter>`, `feDropShadow`, …) or an `<img>` were
already rejected in 1.17.0 (YAML: container compilation error; admin: form error; stored value: default icon). See
[CONFIGURATION — Bubble icon allow-list](CONFIGURATION.md#bubble-icon-allow-list) for the allowed elements and
attributes and an `<img>` → inline SVG example; move shadows to CSS on `.nowo-cookie-consent__preferences-bubble`.

## To 1.17.0

From **1.16.3**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

No breaking change. Optional: replace per-locale `nowo_cookie_consent.privacy_route` translations that all point at
the same route by one config line:

```yaml
nowo_cookie_consent:
    privacy_route: legal_privacy   # used when the profile translation is empty
```

Host overrides of `cookie_consent.html.twig` / `cookie_consent.tailwind.html.twig` that read
`nowo_cookie_consent_trans('nowo_cookie_consent.privacy_route', …)` keep working; call
`nowo_cookie_consent_privacy_route(display_config ?? null)` to get the fallback too.

Behaviour fixes to be aware of:

- Profile copy follows the URL locale: a listener of yours that relied on `nowo_cookie_consent_config` being set before
  the `LocaleListener` (priority > 16) must now run below priority 15.
- Tailwind hosts may drop a `@source` / `content` entry they added only so Tailwind would scan
  `vendor/nowo-tech/cookie-consent-bundle/src/Resources/views` for the modal utilities.
- Overrides of `admin/cookie_definition/form.html.twig` that render `form.allowedByDefault` themselves can wrap it in
  `<div class="nowo-cc-admin-form__check">` to get the one-line check row.

## To 1.16.3

From **1.16.2**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.16.2

From **1.16.1**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

Requires UiKit **^2.2** (`composer require nowo-tech/ui-kit-bundle:^2.2`). No configuration change. What hosts may
notice (UiKit UPGRADING "Template contract (2.2)"): the settings section tabs under the Settings / Cookie inventory
area nav use the `tabs_secondary` slot (Bootstrap pills); badges are subtle; table headers are small uppercase labels
with striped rows; the delete confirm uses `btn_danger_solid` (hosts that themed `btn_danger` set it too). Hosts with
their own UiKit script list in the admin layout include `{{ include(nowo_ui_partial('scripts')) }}` instead.

## To 1.16.1

From **1.16.0**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.16.0

From **1.15.2**:

```bash
composer update nowo-tech/cookie-consent-bundle
```

### Template contract (1.16)

The admin pages follow the **UiKit 2.x page contract** (REQ-UI-003) and require **`nowo-tech/ui-kit-bundle` ^2.1**
(`composer update nowo-tech/ui-kit-bundle`). Hosts that only configured `nowo_cookie_consent` / `nowo_ui_kit` need no
template work; check the points below.

**Pages → scaffolds** ([TEMPLATES.md](TEMPLATES.md))

| Page | Template | Scaffold / view model | Data blocks |
| --- | --- | --- | --- |
| Cookie inventory | `admin/cookie_definition/index.html.twig` | `page/list` / `ListPage` | `nowo_ui_list_row` |
| Cookie definition | `admin/cookie_definition/form.html.twig` | `page/form` / `FormPage` | `nowo_ui_form_body` |
| Profile settings | `admin/config/settings.html.twig` | `page/settings` / `SettingsPage` | `nowo_ui_settings_section` |

No bundle block of its own: the pages do not override `nowo_ui_page_header` or `nowo_ui_content`. The area
navigation (Settings | Cookie inventory) is `page.header.tabs` (UiKit `AreaNav`), rendered by the UiKit page header
under the title row (region `area-nav`, `<nav data-turbo="false">` as in 1.x), and is published to the UiKit
area-nav registry (area `cookie_consent`, `Admin\CookieConsentAreaNavProvider`).

**What hosts may notice**

1. **Layout.** `web_ui.layout_template` defaults to `null`: the pages render in `nowo_ui_kit.layouts.admin` (default
   `@NowoUiKit/layout/admin.html.twig`, which loads `nowo-ui.css` but **no CSS framework**). The removed default
   `@NowoCookieConsentBundle/admin/layout.html.twig` (Bootstrap 5.3.3 from jsDelivr) is treated as `null` when set
   explicitly. Point `nowo_ui_kit.layouts.admin` (or `web_ui.layout_template`) at a layout that loads your CSS and
   renders the canonical blocks (`nowo_ui_document_title`, `nowo_ui_head`, `nowo_ui_styles`, `nowo_ui_navigation`,
   `nowo_ui_page_header`, `nowo_ui_flashes`, `nowo_ui_content`, `nowo_ui_modals`, `nowo_ui_scripts`). A 1.x layout
   that only rendered `body` / `title` / `stylesheets` / `javascripts` needs those blocks (UiKit
   `docs/PAGE_CONTRACT.md#example-host-integration` has a one-file bridge).
2. **Form theme.** `bootstrap_5_layout.html.twig` is no longer forced on the admin forms: set `twig.form_themes`
   (or keep the deprecated `web_ui.chrome.templates.form_theme`, passed to the scaffolds as `FormPage::$formThemes` /
   `SettingsSection::$formThemes`).
3. **Markup.** Header, tabs, table, row actions, confirm `<dialog>`s, pagination, empty state and form frame are UiKit
   markup (`nowo-ui-*` + theme slots). CSS or tests targeting 1.x classes (`.card.shadow-sm`, `.table-responsive`,
   `nowo-ui-action-create` / `-save` / `-cancel`, `nowo-ui-tabs__list`) should use the theme slots and the regions
   (`[data-nowo-ui-region="table|pagination|area-nav|tabs|form"]`, `[data-testid="cookie-consent-definitions"]`,
   `cookie-consent-definition-form`, `cookie-consent-settings`). The row delete forms are named
   `delete_cookie_definition_<id>` (unique DOM ids); the delete action still accepts the 1.x payload
   `delete_cookie_definition[_token]` and keeps the CSRF token ids (`delete-cookie-definition-<id>`).
4. **Row actions** inherit `nowo_ui_kit.row_actions_display` (default `icon`); 1.x showed text. Keep the text with
   `nowo_ui_kit.row_actions_display: text` (or the deprecated `web_ui.chrome.row_actions_display: text`).
5. **Template context.** Templates set through `web_ui.templates.<page>` receive `page` (the view model; area
   navigation in `page.header.tabs`); the 1.x variables stay (`config`, `definitions`, `delete_forms`, `pages`,
   `total`, `pageSize`, `definition`, `form`, `isNew`, `section`, `sections`) except `page`, which was the page number
   (use `page.pagination.page`).
6. **Area navigation.** The tabs moved from above the page header (block `nowo_cookie_consent_admin_area_nav`,
   removed) into the UiKit page header, below the title row. A host
   `page_header` partial override (`theme.partials.page_header`) renders them only if it renders `header.tabs` (UiKit
   UPGRADING "To 2.1.0"). To replace or drop the tabs, register an `AreaNavProviderInterface` for area
   `cookie_consent` with a higher priority than the bundle's (return an empty `AreaNav` to drop them).
   `admin/_admin_area_nav.html.twig` is deprecated: it renders the registry's navigation for 1.x host templates that
   include it.

**Removed templates:** `admin/layout.html.twig`, `admin/base.html.twig`, `admin/_pagination.html.twig`,
`admin/_tabs.html.twig`, `admin/_chrome.html.twig`, `admin/cookie_definition/_table.html.twig`,
`admin/config/_settings_section_tabs.html.twig`, `admin/cookie_definition/layout.html.twig`,
`admin/config/layout.html.twig`. **Removed blocks:** `nowo_cookie_consent_admin_area_nav|page_header|page_title|
page_intro|page_actions|table_wrapper|pagination|table_head|row_actions|empty_state|form_wrapper|form_body|form_actions|
section_tabs|settings_section|section_header|styles_after` → use the scaffold data blocks, the UiKit theme or a
scaffold override (`templates/bundles/NowoUiKitBundle/page/*.html.twig`).

**Migrating overrides.** Delete forks under `templates/bundles/NowoCookieConsentBundle/admin/`. For a genuinely
bundle-specific change use `web_ui.templates.<page>` with a thin
`{% extends '@!NowoCookieConsentBundle/admin/…' %}` that overrides a data block.

**Deprecated configuration** (still read in 1.x, removed in 2.0)

| Key | Replacement |
| --- | --- |
| `web_ui.css_framework` | `nowo_ui_kit.css_framework` (still seeded from this key when unset there) |
| `web_ui.icon_set` | `nowo_ui_kit.icon_set` (same) |
| `web_ui.chrome.classes.*` / `attributes.*` | `nowo_ui_kit.theme.bundles.NowoCookieConsentBundle.classes` / `.attributes` (bridged automatically, table below) |
| `web_ui.chrome.templates.tabs` / `pagination` | `…NowoCookieConsentBundle.partials.tabs` / `pagination` (bridged; the partials now receive UiKit's input: `items` / `pagination`) |
| `web_ui.chrome.templates.form_theme` | `twig.form_themes` (still applied, as `FormPage` / `SettingsSection::$formThemes`) |
| `web_ui.chrome.templates.form_fields` | `web_ui.templates.<page>` overriding `nowo_ui_form_body` / `nowo_ui_settings_section` (still applied) |
| `web_ui.chrome.templates.styles_after` | your layout's `nowo_ui_styles` or `theme.tokens` (still applied) |
| `web_ui.chrome.row_actions_display` | `nowo_ui_kit.row_actions_display` (still applied when not `inherit`) |
| `web_ui.chrome.page_title_tag` | `theme.partials.page_header` (ignored) |
| Twig globals `nowo_cookie_consent_layout_template`, `_css_framework`, `_icon_set` | `nowo_ui_layout`, `nowo_ui_kit_css_framework`, `nowo_ui_kit_icon_set` |

**`web_ui.chrome` → UiKit slot bridge** (classes are bridged with `framework_defaults: false`, i.e. they replace the
whole class list as in 1.x; a host `nowo_ui_kit.theme.bundles.NowoCookieConsentBundle` entry wins):

| 1.x key | UiKit slot |
| --- | --- |
| `page_header` / `page_header_form` | `page_header` of the list / form page (`…NowoCookieConsentBundle.pages.list` / `.pages.form`, UiKit 2.1) |
| `page_title` / `page_intro` | `page_title` / `page_intro` |
| `area_nav`, `section_tabs` | `tabs` |
| `tab_item` / `tab_item_active` | `tab` / `tab_active` (= `tab_item` + `tab_item_active`) |
| `table_panel`, `table_wrap` | `table_wrap` |
| `table` | `table` |
| `table_muted_cell` / `table_actions_cell` / `empty_cell` | `table_cell_muted` / `table_actions_cell` / `empty` |
| `form_panel` | `form_panel` |
| `settings_panel` / `settings_panel_body` | `section` / `card_body` |
| `form` | `form` |
| `settings_actions` / `form_actions` | `form_actions` of the settings / form page (`.pages.settings` / `.pages.form`) |
| `section_title` / `section_lead` | `card_title` / `card_intro` |
| `button_primary` / `button_secondary` / `confirm_delete` | `btn_primary` / `btn_secondary` / `btn_danger` |
| `pagination` / `pagination_summary` / `pagination_button` | `pagination` / `pagination_info` / `pagination_link` |
| `tab_list`, `form_panel_body`, `confirm_cancel`, `pagination_actions` | — (no slot; ignored) |

```yaml
# Before (1.13–1.15)
nowo_cookie_consent:
    web_ui:
        layout_template: 'admin/_cookie_consent_layout.html.twig'
        css_framework: tailwind
        chrome:
            classes: { table: 'data-table', button_primary: 'btn-primary' }
            attributes: { table_panel: { data-testid: cookie-consent-definitions-table } }

# After (1.16)
nowo_ui_kit:
    css_framework: tailwind
    layouts: { admin: 'layouts/admin.html.twig' }   # renders the nowo_ui_* blocks
    theme:
        bundles:
            NowoCookieConsentBundle:
                classes:
                    table: { value: 'data-table', framework_defaults: false }
                    btn_primary: { value: 'btn-primary', framework_defaults: false }
                attributes: { table_wrap: { data-testid: cookie-consent-definitions-table } }
```

## To 1.15.2

From **1.15.1** — fix container compilation regression from 1.15.1 (admin access subscriber class)

```bash
composer update nowo-tech/cookie-consent-bundle
```

- Fixes a regression in 1.15.1: any application failed to compile the container ("Invalid service ...CookieConsentAdminAccessSubscriber: the class is not set"). Upgrade from 1.15.1 immediately; no configuration changes.
- **Admin form markup:** the `cookie_consent` FormKit profile seeded by the bundle no longer adds `form-control`, `form-select`, `form-check-input` or a `.form-check` row class (the admin form theme, `bootstrap_5_layout.html.twig` by default, adds them). If you set `web_ui.chrome.templates.form_theme: ~` and your own form theme relied on those classes, add them in your theme or define your own `nowo_form_kit.profiles.cookie_consent`. Admin fields no longer render `{form}.{field}.placeholder` translation keys as placeholders.

## To 1.15.1

From **1.15.0** — security - admin access subscriber now registered in real applications.

```bash
composer update nowo-tech/cookie-consent-bundle
```

- **Behaviour change (admin security):** the bundle admin access subscriber is now really registered. Admin routes enforce `security.access_roles` (default `ROLE_ADMIN`) or your custom `security.access_checker` (users without the role get 403), and answer 404 when `web_ui.enabled: false`. Previously only the host firewall / `access_control` protected them. Check that admin users have one of the configured roles; demos without SecurityBundle keep working with `security.allow_unauthenticated: true`.

## To 1.15.0

From **1.14.0** — complete ca/pl translations, dead config deprecated, full configuration reference, Symfony >=7.4, ext-dom.

```bash
composer update nowo-tech/cookie-consent-bundle
```

- Requires Symfony `^7.4 || ^8.0` and `ext-dom`.
- `doctrine.connection` and `web_ui.path_prefix` are deprecated and ignored (they never had an effect): remove them from `config/packages/nowo_cookie_consent.yaml` to silence the deprecation. To serve the admin under another path, import the routes with a `prefix` and protect that path with `access_control`.

## To 1.14.0

From **1.13.1** — security: delete CSRF fix, admin fail-closed, allowlist bubble icon, IPv6 anonymization.

```bash
composer update nowo-tech/cookie-consent-bundle
```

- `preferences_bubble_icon` must now be well-formed XML (inline SVG or simple span-style markup). `style` and unknown attributes are dropped, unsafe YAML values fail container compilation, and unsafe stored icons render the default icon.
- With `web_ui.enabled: false` the admin routes now return 404 (the access subscriber is always registered).
- IPv6 addresses in the consent log are now truncated to the first 48 bits.

## To 1.13.1

From **1.13.0** — dependency refresh and repository maintenance.

```bash
composer update nowo-tech/cookie-consent-bundle
```

- No breaking changes. No application upgrade steps.

## To 1.13.0

From **1.12.0** — admin chrome hooks (class map, attribute map, partial paths, Twig blocks).

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

- **No breaking changes.** Without `web_ui.chrome` the admin pages render the same markup as 1.12.0 (only previously untranslated strings now show text instead of raw keys, and the pagination `aria-label` is translated).
- **Shrink admin forks:** if you override `admin/*.html.twig` only to repaint chrome (tabs, panels, buttons, table classes, form theme, pagination, extra stylesheet), delete the override and configure `nowo_cookie_consent.web_ui.chrome` instead — see the 1.x USAGE.md "Customising the admin chrome" (`web_ui.chrome` was removed in 2.0: see [To 2.0.0 — Removed](#removed)).
- **Keep a fork but make it thin:** `{% extends '@!NowoCookieConsentBundle/admin/<page>.html.twig' %}` and override only the `nowo_cookie_consent_admin_*` block you need.
- **Existing full overrides keep working.** If you keep one, port the vendor behaviour you rely on (delete forms come from the controller's `delete_forms`; row "Edit" label now passes `%name%`).
- Custom `tabs` / `pagination` partials receive the contracts documented in USAGE.

## To 1.12.0

From **1.11.2** — schema-ready memo per worker; CSP nonce on bundle scripts/styles.

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

- **No breaking changes.** Optional new option `schema_ready_cache_ttl` (seconds, default `60`; `0` restores the previous probe-every-request behaviour).
- **Remove host shims:** apps that pre-set `_nowo_cookie_consent_schema_ready` from their own per-worker memo subscriber (e.g. `CookieConsentSchemaReadyMemoSubscriber`) can delete it; the bundle now does the same memo internally.
- **CSP:** if your app sets the request attribute `csp_nonce` (shared nowo-tech convention), bundle `<script>` tags render with `nonce="…"` automatically, and the JS-injected modal `<style>` copies the loader script nonce. Without `csp_nonce` the markup is unchanged.
- **Template overrides:** if you override `cookie_consent.html.twig`, `cookie_consent.tailwind.html.twig`, `_diagnostics_script.html.twig`, `admin/*.html.twig` or `cookie_consent_preferences_bubble.html.twig`, port the `_csp_nonce` lines. The bubble now renders `data-nowo-bubble-accent` instead of `style="--nowo-cc-bubble-accent: …"`; an overridden template that keeps the inline `style` still works (but is blocked by strict `style-src-attr`).

## To 1.11.2

From **1.11.1** — dependency refresh.

```bash
composer update nowo-tech/cookie-consent-bundle
```

- No breaking changes. No application upgrade steps.

## To 1.11.1

From **1.11.0** — consent cookies always `Secure` + `SameSite=Lax` (TLS-terminated / FrankenPHP).

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

- No config changes. After upgrade, clear site cookies once if an old non-`Secure` consent cookie lingered.
- Plain `http://` local hosts will not persist consent cookies (by design); use HTTPS locally or accept the banner on HTTP.

## To 1.11.0

From **1.10.1** — `access_roles` fail-closed; Doctrine `SortDirection`; demo e2e.

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

- Empty `security.access_roles` denies admin routes. Set roles / custom checker, or demo-only `allow_unauthenticated`.
- Ensure `doctrine/orm` is `^3.7` (SortDirection).

## To 1.10.1

From **1.10.0** — REQ-CS-008 Igor FrankenPHP worker audit (igor-php require-dev, igor.json, make igor).

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

- No application upgrade steps for require-dev Igor tooling (REQ-CS-008). Consumers do not pull `igor-php/igor-php` transitively.

This guide provides step-by-step instructions for upgrading Cookie Consent Bundle between versions.

## To 1.10.0 (FrankenPHP worker remediation)

The bundle is safe in FrankenPHP worker mode even when the kernel is **not** reset between requests
(`reset_kernel false` / scenario B). See [FRANKENPHP-WORKER-AUDIT.md](FRANKENPHP-WORKER-AUDIT.md).
**No required application changes** unless you override the bundle templates or services listed below.

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
php bin/console assets:install
```

1. **Overridden modal templates:** database texts (`use_database_config: true`) are no longer injected into the
   translator. If you copied `cookie_consent.html.twig` / `cookie_consent.tailwind.html.twig`, replace
   `'nowo_cookie_consent.title'|trans({}, 'NowoCookieConsentBundle')` (and `.intro`, `.read_more`, `.privacy_route`) with
   `nowo_cookie_consent_trans('nowo_cookie_consent.title', display_config ?? null)`. Plain `|trans` keeps returning the
   YAML translations.
2. **Direct instantiation:** `CookieConsentModalRenderer` and `CookieConsentConfigTranslationSubscriber` (both `final`)
   no longer take a `TranslatorInterface` argument. Container users are not affected.
3. **`CookieLogger` subclasses:** the constructor gained an optional 5th argument `?ManagerRegistry $managerRegistry`;
   the request is read in `log()` instead of the constructor. Do not store the request, user or consent data in
   properties of subclasses of `CookieLogger`, `CookieChecker` or `CookieConsentFormSubscriber`.
4. `/cookie-consent/config?locale=` now falls back to an enabled locale (primary subtag, then `default_locale`)
   instead of accepting any value.
5. **Host Doctrine under scenario B:** clearing the application's EntityManager identity map between requests remains
   The host application's responsibility (the bundle detaches its own consent log rows after flush).

## From 1.9.6 to 1.9.7

FrankenPHP worker memoization now clears via `ResetInterface`. **No required application changes.**

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

### Notes

1. Host shims that call `clearRuntimeCache()` between worker requests can be removed.
2. Behaviour for non-worker / classic PHP-FPM is unchanged.

## From 1.9.5 to 1.9.6

PHP minimum is **8.2**. **No API or configuration changes** for integrators.

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

## General upgrade process

1. **Backup** your `config/packages/nowo_cookie_consent.yaml` (and any Doctrine config entities if you use `use_database_config`)
2. **Review** [CHANGELOG.md](CHANGELOG.md) for breaking changes
3. **Update**: `composer update nowo-tech/cookie-consent-bundle`
4. **Clear cache**: `php bin/console cache:clear`
5. **Rebuild assets** if you ship the bundled JS: `php bin/console assets:install`
6. **Test** the consent modal and logging in your environments

## To 1.9.5

Optional performance: replace ESI/sub-request embeds with the in-process Twig helper:

```twig
{% if nowo_cookie_consent_should_render() %}
    {{ nowo_cookie_consent_render() }}
{% endif %}
```

`{{ render(path('nowo_cookie_consent.show')) }}` remains supported.

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

## To 1.9.4

No application upgrade steps (dev/demo frontend Dependabot bumps only).

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.9.3

No application upgrade steps.

```bash
composer update nowo-tech/cookie-consent-bundle
```

## To 1.9.2

No application upgrade steps. Consent profile Doctrine lookups are memoized per request; admin profile writes clear runtime caches automatically.

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

## To 1.9.1

No application upgrade steps. **Demos only:** Hot Reload Bundle `^1.4` (FrankenPHP Mercure/`hot_reload`, `dev`/`test`).

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

## To 1.9.0

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console assets:install
php bin/console cache:clear
```

### CSP / standalone CSS (recommended for style-src nonces)

Browsers ignore CSS injected via `<style>` when CSP uses **style nonces** (and does not allow `'unsafe-inline'`). From 1.9.0, link the shipped stylesheet **before** the modal script and mark it so JS skips injection:

```twig
<link rel="stylesheet"
      href="{{ asset('nowo-cookie-consent.css', 'nowo_cookie_consent') }}"
      data-nowo-cookie-consent-css>
```

Equivalents: `data-nowo-cookie-consent-external-css="true"` on `<html>`, or `data-nowo-external-css="true"` on `#cookieconsent`.

Hosts that previously mirrored modal chrome in application SCSS (category cards, overlay position, buttons) can drop that fork once the kit CSS is linked and tokens are remapped with `--nowo-cc-*`.

### Recommended layout defaults (DB profiles)

New `CookieConsentConfig` rows default to **box / wide / bottom / left** with **equal-weight buttons**. Existing profiles keep stored values. Align admin settings (or seed fixtures) if you want the same corner on older installs:

| Field | Recommended |
|-------|-------------|
| Consent modal layout | `box` |
| Consent modal variant | `wide` |
| Consent modal position | `bottom` + `left` |
| Equal-weight buttons | enabled |
| Preferences modal | same corner + equal-weight |

No Doctrine migration is required for existing databases (column defaults only affect newly inserted rows without explicit values).

## To 1.8.0

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

No configuration change required. After SiteBackup reports the MySQL schema exists, Cookie Consent probes `dashboard_cookie_config` and sets `_nowo_cookie_consent_schema_ready=false` until migrations create that table — so `/setup` does not 500 mid-wizard.

## To 1.7.0

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

### Site Backup interoperability (cold start)

When [Site Backup Bundle](https://github.com/nowo-tech/SiteBackupBundle) (or another bootstrap layer) runs before the application schema exists, it can set request attribute `_nowo_site_backup_schema_exists` to `false`. Cookie Consent Bundle then skips Doctrine-backed config resolution, response form handling, and returns `false` from `nowo_cookie_consent_should_render()` on the main request.

Hosts may also set `_nowo_cookie_consent_schema_ready: false` on a request to force the same skip without Site Backup.

Attribute names are public constants on `Nowo\CookieConsentBundle\Http\ColdStartRequestAttributes`. No configuration change is required when Site Backup already publishes the shared attribute.

Recommended Twig guard during cold start (unchanged pattern):

```twig
{% if nowo_cookie_consent_should_render() %}
    {{ render(path('nowo_cookie_consent.show')) }}
{% endif %}
```

## To 1.6.3

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

### Optional: public-only consent fragment

Prefer a whitelist over a growing deny list:

```yaml
nowo_cookie_consent:
    render_routes:
        - home
        - home_locale
        - guest_*
        - legal_*
        - nowo_auth_kit_*
        - health_*
        - nowo_pwa_*
    skip_render_routes: []
```

## To 1.6.2

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

No configuration changes required. Consent modal inventory tables now reuse a single Doctrine load per request (form `finishView` + provider memoization).

## To 1.6.1

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

### Optional: skip consent fragment on dashboards

Set `skip_render_routes` (route name patterns, `fnmatch` wildcards) so authenticated shells do not load the consent modal markup or hit inventory Doctrine queries:

```yaml
nowo_cookie_consent:
    skip_render_routes:
        - staff_*
        - admin_*
```

Hosts may also wrap the embed:

```twig
{% if nowo_cookie_consent_should_render() %}
    {{ render(path('nowo_cookie_consent.show')) }}
{% endif %}
```

## To 1.6.0

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
php bin/console assets:install
```

### UiKit composition (REQ-UI-001-kit)

Admin `nowo-ui.css` now comes from **UiKitBundle** (`asset('css/nowo-ui.css', 'nowo_ui_kit')`). Hosts that linked the old `nowo_cookie_consent` CSS path for admin chrome must switch the asset package name (or rely on `admin/base.html.twig`). Modal assets remain on `nowo_cookie_consent`. This package requires `nowo-tech/ui-kit-bundle` `^1.4`. Admin templates import `@NowoUiKitBundle/macros/ui.html.twig` for `ui.flash` / `ui.btn` / confirm dialogs (`nowo-ui-confirm.js`); remove duplicate flash markup and native `confirm()` from forked child templates.

### Twig Extra Bundle (REQ-TWIG-004)

Hosts that render this bundle's Twig templates must install:

```bash
composer require twig/extra-bundle twig/string-extra
```

and enable `Twig\Extra\TwigExtraBundle\TwigExtraBundle`. Flex recipes usually register it automatically.

### FormKitBundle

Admin form types use FormKit `FormOptionsTrait` + profile `cookie_consent`. Require `nowo-tech/form-kit-bundle` `^2.0` (pulled in by this package).

### Twig-CS-Fixer (maintainers)

Package maintainers: `composer twig:lint` / `composer twig:fix` use `.twig-cs-fixer.php` over `src/` (and `templates/` when present).

**No public PHP API breaking changes** beyond the admin CSS asset package path and UiKit dependency.

## To 1.5.2

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Patch release for **demo / CI maintainers** (REQ-MAKE-009 / REQ-TEST-011): FrankenPHP demos resolve Twig Inspector from Packagist (`*`) instead of mounting a sibling `TwigInspectorBundle` path. Standalone GitHub Actions checkouts can run `make demo-smoke` without a monorepo layout.

**No configuration or public API breaking changes** for bundle consumers. Host apps that do not run the bundled demos need no action beyond a normal `composer update` if they track this package.

### Breaking changes

None.

## To 1.5.1

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Patch for host admin layouts (REQ-UI-001):

- `admin/base.html.twig` now calls `{{ parent() }}` on **both** `stylesheets` and `javascripts`, so host JS is not dropped when `web_ui.layout_template` points at your project layout.
- Legacy BC aliases `admin/config/layout.html.twig` and `admin/cookie_definition/layout.html.twig` extend `admin/base.html.twig` (not the demo root layout).
- If you forked `admin/base.html.twig` or those BC aliases, rebase or drop the fork so stacking still applies.

**No public PHP API breaking changes.**

## To 1.5.0

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
php bin/console assets:install
```

Settings admin is split into **route-based sections**, each with its own FormType:

- `GET /cookie-consent-config/{id}/settings` still works and redirects to `/settings/profile` (`nowo_cookie_consent_config_settings_edit`).
- Each section is edited at `/cookie-consent-config/{id}/settings/{section}` (`nowo_cookie_consent_config_settings_section`).
- Use `CookieConsentConfigSettingsSection::formType()` to resolve the FormType class (e.g. `CookieConsentConfigProfileSettingsType`, `…BehaviorSettingsType`, …).
- `CookieConsentConfigSettingsType` remains as a **deprecated** alias of `CookieConsentConfigFullSettingsType` (all sections on one form) for demos / legacy single-page editors.

Hosts that forked `admin/config/settings.html.twig` should rebase on the new single-card + tab partials, or drop the fork and restyle `.nowo-ui-tabs` / `.nowo-ui-form-wrap` from the host layout.

### Breaking changes

- Bundle admin no longer submits every settings field in one POST (fields are per section / FormType). Deep links that assumed a single scrollable page should point at the relevant `{section}` slug instead.
- There is no `section` form option; pick the FormType via the enum instead.

## To 1.4.8

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
php bin/console assets:install
```

Patch release: the bundled `nowo-consent-modal.js` prepares Symfony SameOrigin CSRF (double-submit cookie + `csrf-token` header) before XHR, because native `submit` never fires on modal buttons.

**Recommended:** set `nowo_cookie_consent.csrf_protection: true` (the default). Hosts that disabled CSRF only to make XHR work can re-enable it after upgrading. **No public API breaking changes**.

### Breaking changes

None.

## To 1.4.5

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
php bin/console assets:install
```

Patch release: Twig app overrides via `prependPath`, and Tailwind modal/form theme colors driven by `--nowo-cc-*` instead of indigo/slate utility classes. **No configuration or public API breaking changes**.

Optional cleanup for hosts that worked around earlier gaps:

- Remove a manual `twig.paths` entry that only registered `templates/bundles/NowoCookieConsentBundle` for the `NowoCookieConsentBundle` namespace.
- Drop a full-file override of `form/cookie_consent_theme.tailwind.html.twig` if it only stripped Tailwind button color utilities.

### Breaking changes

None.

## To 1.4.4

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Patch release: development and demo Composer locks refreshed to Symfony **7.4.15** / **8.1.2**. **No configuration or public API breaking changes** for bundle consumers.

### Breaking changes

None.

## To 1.4.3

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Patch release: admin pages extend `admin/base.html.twig` (still resolves `web_ui.layout_template`), Twig override docs consolidated under [USAGE.md](USAGE.md) (REQ-TWIG-001), and README documentation links reordered. **No configuration or public API breaking changes** for bundle consumers.

If you fully override admin page templates in the app, keep extending `@NowoCookieConsentBundle/admin/base.html.twig` (or your own layout) so `web_ui.layout_template` continues to apply. Prefer `web_ui.layout_template` over copying entire admin pages.

### Breaking changes

None.

## To 1.4.2

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Patch release: maintainer/demo Makefile Compose V2 preference with V1 fallback (REQ-MAKE-010), shell-wrapped Compose helpers for WSL Make compatibility, and optional monorepo `update-deps` includes for standalone CI checkouts (REQ-MAKE-009). **No configuration or public API breaking changes** for bundle consumers.

### Breaking changes

None.

## To 1.4.1

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Patch release: documentation TOCs and `docs/COVERAGE.md`, Spec Kit inventory updates, `make check-open-prs` / `make coverage-check` in `release-check`, PHPUnit coverage for admin security/DI paths, Symfony deprecation gate (`max[direct]=0`), demo lock refresh for `psr/clock`, and a Tailwind modal fix for granular cookie fields. Removed unused DI `_defaults.bind` `$httpOnly` (still passed explicitly to `CookieHandler`). **No configuration or public API breaking changes** for bundle consumers.

Maintainers: prefer `make coverage-check` (fail-under 99% lines) over bare `test-coverage` before tagging. Rebuild demos after lock refresh so `psr/clock` is present.

### Breaking changes

None.

## To 1.4.0

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Minor release: admin Web UI + security access checker (`web_ui.*`, `security.*`), paginated cookie definition lists, PSR Clock on cookie write/log paths, and typed array config nodes.

### Configuration

New optional keys (defaults preserve previous behavior for public consent modal):

```yaml
nowo_cookie_consent:
    web_ui:
        enabled: true
        path_prefix: /cookie-consent-config
        layout_template: '@NowoCookieConsentBundle/admin/layout.html.twig'
        css_framework: bootstrap5
        icon_set: bootstrap-icons
        list_page_size: 20
    security:
        access_roles: [ROLE_ADMIN]
        allow_unauthenticated: false
```

Production hosts **must** keep `security.allow_unauthenticated: false` and protect `web_ui.path_prefix` with `security.access_control`. Demos may set `allow_unauthenticated: true`.

Admin Twig templates now extend `nowo_cookie_consent_layout_template`. Legacy `admin/cookie_definition/layout.html.twig` and `admin/config/layout.html.twig` remain as BC aliases (they now extend `admin/base.html.twig` so host `layout_template` stacking still applies).

If you construct `CookieHandler` or `CookieLogger` manually, inject `Psr\Clock\ClockInterface` (and optionally `Psr\Log\LoggerInterface` for the logger).

### Breaking changes

None for typical YAML + autowired consumers. Manual service construction of `CookieHandler` / `CookieLogger` requires the new constructor arguments.

## To 1.3.6

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Patch release: Nowo bundle standards compliance (FrankenPHP Friendly banner, English doc samples, demo Makefile targets, PHP coverage ≥99.95%). **No configuration or public API breaking changes** for bundle consumers.

Demo maintainers: `demo/Makefile` now exposes aggregate `up` / `down` / `update-bundle` (`DEMO=symfony8` by default); each demo also has `restart`.

### Breaking changes

None.

## To 1.3.5

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Patch release: PHPStan FrankenPHP rules (REQ-CS-005), empty baseline, type/DI hygiene, and CS Fixer import symbols. **No configuration or public API breaking changes** for bundle consumers.

If you replace `CookieConsentFormSubscriber` via a compiler pass / `setClass`, `$useLogger` is now an explicit service argument (same parameter `%nowo_cookie_consent.use_logger%`); no app YAML change is required when using the default definition.

### Breaking changes

None.

## To 1.3.4

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Patch release: frontend/CI dependency bumps and demo FrankenPHP `FRANKENPHP_MODE` support. **No configuration, API, or runtime changes** for bundle consumers.

Demo maintainers: set `FRANKENPHP_MODE=classic` or `worker` in `.env` (see [DEMO-FRANKENPHP.md](DEMO-FRANKENPHP.md)); recreate containers after changing it.

### Breaking changes

None.

## To 1.3.3

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Patch release: contributor Code of Conduct, REQ-GIT-001 git hygiene (hooks/CI), and expanded PHPUnit coverage. **No configuration, API, or runtime changes** for bundle consumers.

### Breaking changes

None.

## To 1.3.2

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
php bin/console assets:install
```

Patch release: registers the `nowo_cookie_consent` Symfony asset package and loads `nowo-consent-modal.js` through the asset helper. **No configuration or API breaking changes** for bundle consumers.

If you override `cookie_consent.html.twig` or `cookie_consent.tailwind.html.twig` and copied the old hardcoded script tag, update it to:

```twig
<script src="{{ asset('nowo-consent-modal.js', 'nowo_cookie_consent') }}" defer></script>
```

### Breaking changes

None.

## To 1.3.1

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

Patch release: GitHub Spec Kit maintainer tooling, demo `update-deps` fix, and dev lock sync. **No configuration, API, or runtime changes** for bundle consumers.

### Breaking changes

None.

## To 1.3.0

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
```

**Breaking:** entity table names changed from `nowo_cookie_consent_*` to `dashboard_cookie_*`.

1. Rename existing tables (or drop and recreate in dev). See [CHANGELOG.md](CHANGELOG.md) for the full mapping.
2. Move `table_prefix` to `doctrine.table_prefix` in YAML (root key is deprecated but still supported as fallback).
3. Regenerate or adjust application migrations if you manage bundle tables manually.
4. Clear cache: `php bin/console cache:clear`.

When `use_logger` or `use_database_config` is enabled, ensure Doctrine migrations for bundle tables are applied after upgrading. Table names respect `doctrine.table_prefix` (see [CONFIGURATION.md](CONFIGURATION.md)).

### Breaking changes

- Doctrine table names: `nowo_cookie_consent_*` → `dashboard_cookie_*`
- Root `table_prefix` deprecated in favor of `doctrine.table_prefix` (fallback retained)

No frontend asset or Twig API changes.

## UI theme changes

If you switch `ui_theme` from `bootstrap` to `tailwind` (or vice versa):

1. Update `nowo_cookie_consent.ui_theme` in YAML
2. Load the matching CSS framework in your layout (Bootstrap 5 or Tailwind)
3. Override the correct Twig templates (see the theme table in [CONFIGURATION.md](CONFIGURATION.md))

## To 1.2.0

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
php bin/console assets:install
```

Minor release: page interaction overlay, bundle profile settings admin, and preferences bubble customization. **No breaking changes** for existing integrations.

### New optional configuration

| Option | Default | Purpose |
| --- | --- | --- |
| `disable_page_interaction` | `false` | Full-page overlay and scroll lock until consent |
| `preferences_bubble_border_color` | `null` | Hex color for bubble outline and default SVG icon |
| `preferences_bubble_icon` | `null` | Custom HTML/SVG for bubble icon; empty = default cookie SVG |

When `use_database_config: true`, new columns on `CookieConsentConfig` include `disable_page_interaction` (if not already present), `preferences_bubble_border_color`, and `preferences_bubble_icon`. Apply Doctrine migrations or `schema:update`.

### Profile settings admin

Import bundle routes to expose `/cookie-consent-config/{id}/settings` (`CookieConsentConfigSettingsAdminController`). The demo already wires this under its admin shell. See [USAGE.md](USAGE.md).

### Frontend assets

Reinstall public assets — bubble styling and modal positioning fixes require the updated CSS bundled in `nowo-consent-modal.js` build output:

```bash
php bin/console assets:install
```

### Breaking changes

None.

## To 1.1.1

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
php bin/console assets:install
```

Patch release: documentation, security write-up, Nowo bundle standards compliance, and PHPDoc/test tooling. **No configuration or API changes** for consumers.

### Breaking changes

None.

## To 1.1.0

```bash
composer update nowo-tech/cookie-consent-bundle
php bin/console cache:clear
php bin/console assets:install
```

### New optional configuration

All new options default to off or safe values — existing integrations keep working without YAML changes.

| Option | Default | Purpose |
| --- | --- | --- |
| `use_cookie_inventory` | `false` | Show cookie table in preferences modal |
| `cookie_inventory` | `[]` | Static YAML fallback when DB has no rows |
| `preferences_bubble_enabled` | `false` | Floating button to reopen preferences |
| `preferences_bubble_position` | `bottom-right` | Bubble corner |
| `granular_cookie_selection` | `false` | Per-cookie toggles (profile flag when using DB config) |

When `use_database_config: true`, new columns on `CookieConsentConfig` include `granular_cookie_selection`, `preferences_bubble_enabled`, and `preferences_bubble_position`. Apply Doctrine migrations or `schema:update`.

### Cookie inventory entities

If you store definitions in the database, create:

- `{prefix}dashboard_cookie_definition` (includes `allowed_by_default`)
- `{prefix}dashboard_cookie_definition_translation`

Register admin routes for `CookieDefinitionAdminController` in your application, or implement your own CRUD using `CookieDefinitionType`.

### Frontend assets

Rebuild or reinstall public assets after upgrading — granular toggles and the preferences close button require the updated `nowo-consent-modal.js`:

```bash
# Consumers
php bin/console assets:install

# Bundle maintainers
make assets
```

### Twig embed change (recommended)

When the preferences bubble is enabled, keep the modal in the DOM after consent:

```twig
{% if nowo_cookie_consent_should_embed_modal() %}
    {{ render(path('nowo_cookie_consent.show_if_not_set')) }}
{% endif %}
```

### Breaking changes

None.

## To 1.0.0 (initial release)

This is the first stable release. Install or require the package:

```bash
composer require nowo-tech/cookie-consent-bundle:^1.0
```

### Requirements

- PHP `>=8.1` (<8.6). Symfony **8.0** and **8.1** require **PHP 8.4+**.
- Symfony **7.4**, **8.0**, or **8.1** (minimum tested minors). The bundle also resolves on Symfony 6.x and 7.0–7.3 when `composer.json` constraints allow.
- Doctrine ORM when `use_logger: true` or `use_database_config: true`

### Enable and configure

1. Register the bundle (or use the Symfony Flex recipe — see [Installation](INSTALLATION.md)).
2. Import routes in `config/routes/nowo_cookie_consent.yaml`.
3. Run `php bin/console assets:install`.
4. Create the consent log table when `use_logger: true`.

See [Installation](INSTALLATION.md) and [Configuration](CONFIGURATION.md).

### Breaking changes

None — there is no prior stable release.

## Future versions

For upgrade instructions between versions, see the [Changelog](CHANGELOG.md).

## Getting help

- [Usage](USAGE.md) — integration examples
- [Configuration](CONFIGURATION.md) — all options
- [GitHub Issues](https://github.com/nowo-tech/CookieConsentBundle/issues)
