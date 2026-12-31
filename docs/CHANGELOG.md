# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Table of contents

- [[Unreleased]](#unreleased)
- [[2.4.1] - 2026-12-31](#241---2026-12-31)
- [[2.4.0] - 2026-12-28](#240---2026-12-28)
- [[2.3.0] - 2026-12-26](#230---2026-12-26)
- [[2.2.1] - 2026-12-26](#221---2026-12-26)
- [[2.2.0] - 2026-12-26](#220---2026-12-26)
- [[2.1.0] - 2026-12-25](#210---2026-12-25)
- [[2.0.1] - 2026-12-13](#201---2026-12-13)
- [[2.0.0] - 2026-11-25](#200---2026-11-25)
- [[1.36.1] - 2026-11-23](#1361---2026-11-23)
- [[1.36.0] - 2026-11-23](#1360---2026-11-23)
- [[1.35.0] - 2026-11-23](#1350---2026-11-23)
- [[1.34.2] - 2026-11-22](#1342---2026-11-22)
- [[1.34.1] - 2026-11-22](#1341---2026-11-22)
- [[1.34.0] - 2026-11-21](#1340---2026-11-21)
- [[1.33.1] - 2026-11-21](#1331---2026-11-21)
- [[1.33.0] - 2026-11-20](#1330---2026-11-20)
- [[1.32.0] - 2026-11-19](#1320---2026-11-19)
- [[1.31.0] - 2026-11-19](#1310---2026-11-19)
- [[1.30.4] - 2026-11-17](#1304---2026-11-17)
- [[1.30.3] - 2026-11-17](#1303---2026-11-17)
- [[1.30.2] - 2026-11-13](#1302---2026-11-13)
- [[1.30.1] - 2026-11-13](#1301---2026-11-13)
- [[1.30.0] - 2026-11-11](#1300---2026-11-11)
- [[1.29.0] - 2026-11-11](#1290---2026-11-11)
- [[1.28.0] - 2026-11-11](#1280---2026-11-11)
- [[1.27.0] - 2026-11-10](#1270---2026-11-10)
- [[1.26.0] - 2026-11-10](#1260---2026-11-10)
- [[1.25.0] - 2026-11-09](#1250---2026-11-09)
- [[1.24.0] - 2026-11-09](#1240---2026-11-09)
- [[1.23.0] - 2026-11-09](#1230---2026-11-09)
- [[1.22.0] - 2026-11-08](#1220---2026-11-08)
- [[1.21.1] - 2026-11-07](#1211---2026-11-07)
- [[1.21.0] - 2026-11-07](#1210---2026-11-07)
- [[1.20.3] - 2026-10-30](#1203---2026-10-30)
- [[1.20.2] - 2026-10-30](#1202---2026-10-30)
- [[1.20.1] - 2026-10-28](#1201---2026-10-28)
- [[1.20.0] - 2026-10-28](#1200---2026-10-28)
- [[1.19.5] - 2026-10-28](#1195---2026-10-28)
- [[1.19.4] - 2026-10-26](#1194---2026-10-26)
- [[1.19.3] - 2026-10-25](#1193---2026-10-25)
- [[1.19.2] - 2026-10-25](#1192---2026-10-25)
- [[1.19.1] - 2026-10-24](#1191---2026-10-24)
- [[1.19.0] - 2026-10-21](#1190---2026-10-21)
- [[1.18.2] - 2026-10-20](#1182---2026-10-20)
- [[1.18.1] - 2026-10-20](#1181---2026-10-20)
- [[1.18.0] - 2026-10-19](#1180---2026-10-19)
- [[1.17.0] - 2026-10-18](#1170---2026-10-18)
- [[1.16.3] - 2026-10-18](#1163---2026-10-18)
- [[1.16.2] - 2026-10-18](#1162---2026-10-18)
- [[1.16.1] - 2026-10-18](#1161---2026-10-18)
- [[1.16.0] - 2026-10-18](#1160---2026-10-18)
- [[1.15.2] - 2026-10-13](#1152---2026-10-13)
- [[1.15.1] - 2026-10-13](#1151---2026-10-13)
- [[1.15.0] - 2026-10-13](#1150---2026-10-13)
- [[1.14.0] - 2026-10-13](#1140---2026-10-13)
- [[1.13.1] - 2026-10-13](#1131---2026-10-13)
- [[1.13.0] - 2026-10-13](#1130---2026-10-13)
- [[1.12.0] - 2026-10-09](#1120---2026-10-09)
- [[1.11.2] - 2026-10-09](#1112---2026-10-09)
- [[1.11.1] - 2026-09-28](#1111---2026-09-28)
- [[1.11.0] - 2026-09-28](#1110---2026-09-28)
- [[1.10.1] - 2026-09-27](#1101---2026-09-27)
- [[1.10.0] - 2026-09-24](#1100---2026-09-24)
- [[1.9.7] - 2026-08-29](#197---2026-08-29)
- [[1.9.6] - 2026-08-24](#196---2026-08-24)
- [[1.9.5] - 2026-08-21](#195---2026-08-21)
- [[1.9.4] - 2026-08-20](#194---2026-08-20)
- [[1.9.3] - 2026-08-19](#193---2026-08-19)
- [[1.9.2] - 2026-08-19](#192---2026-08-19)
- [[1.9.1] - 2026-08-18](#191---2026-08-18)
- [[1.9.0] - 2026-08-15](#190---2026-08-15)
- [[1.8.0] - 2026-08-15](#180---2026-08-15)
- [[1.7.0] - 2026-08-15](#170---2026-08-15)
- [[1.6.3] - 2026-08-11](#163---2026-08-11)
- [[1.6.2] - 2026-08-11](#162---2026-08-11)
- [[1.6.1] - 2026-08-11](#161---2026-08-11)
- [[1.6.0] - 2026-08-04](#160---2026-08-04)
- [[1.5.2] - 2026-08-03](#152---2026-08-03)
- [[1.5.1] - 2026-08-03](#151---2026-08-03)
- [[1.5.0] - 2026-08-01](#150---2026-08-01)
- [[1.4.9] - 2026-08-01](#149---2026-08-01)
- [[1.4.8] - 2026-07-30](#148---2026-07-30)
- [[1.4.7] - 2026-07-30](#147---2026-07-30)
- [[1.4.6] - 2026-07-30](#146---2026-07-30)
- [[1.4.5] - 2026-07-30](#145---2026-07-30)
- [[1.4.4] - 2026-07-30](#144---2026-07-30)
- [[1.4.3] - 2026-07-30](#143---2026-07-30)
- [[1.4.2] - 2026-07-29](#142---2026-07-29)
- [[1.4.1] - 2026-07-28](#141---2026-07-28)
- [[1.4.0] - 2026-07-27](#140---2026-07-27)
- [[1.3.6] - 2026-07-27](#136---2026-07-27)
- [[1.3.5] - 2026-07-24](#135---2026-07-24)
- [[1.3.4] - 2026-07-22](#134---2026-07-22)
- [[1.3.3] - 2026-07-20](#133---2026-07-20)
- [[1.3.2] - 2026-07-13](#132---2026-07-13)
- [[1.3.1] - 2026-07-09](#131---2026-07-09)
- [[1.3.0] - 2026-07-05](#130---2026-07-05)
- [[1.2.0] - 2026-06-15](#120---2026-06-15)
- [[1.1.1] - 2026-06-15](#111---2026-06-15)
- [[1.1.0] - 2026-06-15](#110---2026-06-15)
- [[1.0.0] - 2026-06-15](#100---2026-06-15)

## [Unreleased]

## [2.4.1] - 2026-12-31

### Fixed

- **`security.allow_unauthenticated` takes a literal value.** It is read while the container is built, so the value of an
  environment variable (`%env(bool:NAME)%`) was not taken into account. The build now stops with a message that names the
  option. A literal, or a `%parameter%` that holds a literal, works as before. See [UPGRADING](UPGRADING.md#to-241).
- **`web_ui.enabled` takes a literal value** for the same reason: with an environment variable the pages were always on.
  The build now stops with a message that names the option.

## [2.4.0] - 2026-12-28

Target: 2.4.0 (minor, opt-in, no breaking change).

### Added

- **Process cache of the consent profiles** (`process_cache`, opt-in, off by default: identical to 2.3.0). One snapshot
  of the enabled profiles and their translations per process (plain column arrays, `ProfilesSnapshot`, loaded with 2
  DBAL queries), kept behind a generation token in a PSR-6 pool shared by every process and server
  (`ProfilesGeneration`: a random 128-bit hex token under
  `nowo_cookie_consent.profiles.gen.v1.<xxh128(dbname|host|port + profile table)>`; the token lives only in the pool).
  A main request costs one cache GET and **0 SQL** on the profile tables instead of 3 queries. The holder
  (`ProfilesProcessCache`) creates and saves a missing token before loading any row, never keeps a snapshot loaded inside
  a transaction, larger than `max_bytes` or loaded while the pool fails (those load for one request only, the 2.3 cost),
  and reloads after `max_age`. Options: `enabled`, `pool` (default `cache.app`), `token_ttl` (86400), `max_age` (300),
  `max_bytes` (524288). Build checks: the pool must be a service; a pool on APCu / array gets a "not shared" warning.
- **Unmanaged copies** (`ProfileHydrator`): with the process cache on, the repository's read methods
  (`findDefaultEnabled()`, `findAllEnabled()`, `findAllEnabledNonDefault()`, same order and choice as the ORM queries,
  lowest id among several defaults) hydrate fresh copies per request (`ClassMetadata::newInstance()` + every mapped
  field with its DBAL type; translations as an in-memory collection with the back-reference, cookie definitions empty);
  `CookieConsentConfigTranslationRepository::findOneForConfigAndLocale()` answers a copy from memory. Edit paths keep
  the ORM.
- **Invalidation with two DELs** (`ProfilesInvalidator`): DEL #1 at once (Doctrine listener on the four consent
  entities, inside the flush), DEL #2 after the outermost commit — when the runner of `saveSettings()` (its "only one
  default" DQL UPDATE included), `CookieDefinitionRepository::saveEdit()` or the provisioner returns, else at the end of
  the writer's unit of work (`kernel.terminate`, Messenger handled / failed, `console.terminate`, `kernel.reset`). A pool
  failure is logged as critical and never fails the write. Public `CookieConsentCacheInvalidatorInterface::invalidate()`
  and the command `nowo:cookie-consent:cache:invalidate` (no-op when the feature is off; exits 1 when the pool failed to delete the token, as `invalidate()` then returns
  false) for raw SQL, migrations and
  restores.
- **SiteBackupBundle restores** — when nowo-tech/site-backup-bundle is installed and the process cache is on, its
  `RestoreCompletedEvent` (panel restore, `nowo:site-backup:restore`) and `RestoreFailedEvent` (a failed restore may
  have written part of the database) invalidate the cache (`SiteBackupRestoreCacheListener`, one listener per event
  class that exists: no dependency).
- **`schema_ready_cache_ttl: -1`** (`CookieConsentSchemaReadySubscriber::PROCESS_LIFETIME`): a positive schema probe is
  memoized for the life of the process (the minimum moves from 0 to -1; default unchanged, 60). A
  `TableNotFoundException` while resolving the profile forgets the memo, so a dropped or restored schema is probed again
  on the next request.
- `CookieDefinitionRepository::findByConfigIdOrdered()` / `existsByConfigId()`: the cookie inventory queries the
  definitions of the active profile by its id (works for an unmanaged copy).

### Changed

- FrankenPHP worker audit: `ProfilesProcessCache` is a versioned cross-request process holder, deliberately not reset
  at unit-of-work boundaries nor at `kernel.reset` (REQ-RUNTIME-002 exception, owner OK 2026-12-28).
- CI "Real databases" job also runs the process-cache tests (snapshot query, hydration of every mapped column,
  repository parity) on MySQL 8.4, MariaDB 11.4 and PostgreSQL 16.

## [2.3.0] - 2026-12-26

Target: 2.3.0 (minor, no breaking change).

### Added

- **Configurable admin route prefix** — `web_ui.route_prefix` (default `/cookie-consent-config`) moves the six admin
  routes (cookie list / new / edit / delete, settings entry / section); route names unchanged. Validated at container
  build (leading slash, lowercase kebab-case segments, no trailing slash, no `%env()%`). With the default the routes are
  exactly those of 2.2.1 (snapshot test of names, paths, methods and requirements). `routing.yaml` now imports the
  controllers through the new `nowo_cookie_consent` route loader (`CookieConsentRouteLoader`).
- **Redirects of the old admin paths** — with another prefix and `web_ui.route_prefix_redirects: true` (default), each
  old path redirects to the same page (`CookieConsentPrefixRedirectController`): 301 for GET/HEAD, 308 otherwise, query
  string and path parameters kept (host import prefix variables included, target generated by route name through the
  compiled URL generator without loading the route collection, route defaults never leaking into the query, host
  `name_prefix` kept), lowest route priority so host routes win, and the same admin access
  check as the old pages before redirecting (404 with `web_ui.enabled: false`).
- **Runtime motion off (public API)** — `html[data-nowo-cc-motion="none"]` turns off the illustration pop, the hover
  lift and the ornament (hidden, so a lazy ornament is not fetched) without a rebuild; `--nowo-cc-motion: none` does the
  same through a CSS style query where supported. Reduced motion is unchanged. The bundle script settles the bubble
  frame at once when no pop animation applies, so turning motion back on never plays a stale pop.

## [2.2.1] - 2026-12-26

Target: 2.2.1 (patch, no breaking change).

### Fixed

- Category toggles of the preferences step are accessible. The bundle form themes (`cookie_consent_theme.html.twig`
  and `cookie_consent_theme.tailwind.html.twig`) render the toggle just before the category `<details>`, no longer inside
  `<summary>` (focus and reading order: switch, summary, description), and name it with `aria-labelledby` pointing at
  the category title (`nowo-cc-title-<field id>`); the required category stays disabled and checked and is described
  by its "always on" badge (`aria-describedby`, `nowo-cc-badge-<field id>`). Screen readers now announce the category name, and axe `label` and `nested-interactive` pass.
  Clicking or pressing Space on a toggle no longer opens or closes the description. Field names, values and the
  `data-nowo-toggle` / `data-nowo-category-toggle` hooks are unchanged. The toggle and the category summary show a focus ring on keyboard focus
  (`Highlight` in forced colours).
- Per-cookie toggles of the granular table are named by the cookie name (`aria-labelledby`, `nowo-cc-name-<field id>`).
- Demos: PHPUnit uses its own database (`app_test`, `TEST_DATABASE_URL` in `.env.test`), so running `make test`
  before `make test-e2e` no longer leaves the e2e without its seeded profile.

### Tests

- PHPUnit `CategoryToggleMarkupKernelTest` (Bootstrap and Tailwind themes), Vitest for the new markup, and the demo
  Playwright `category-toggle-a11y.spec.ts` (axe `label` and `nested-interactive`, keyboard toggling, accessible
  names), also run against the Tailwind demo.

## [2.2.0] - 2026-12-26

Target: 2.2.0 (minor, no breaking change).

### Added

- Illustrations for the preferences bubble and the consent modal header (2.2, requested by Beacon). New
  `illustration` configuration: `bubble` (`src`, `src_dark`, `ornament`, `width`, `height`; default 192) and `modal`
  (`enabled`, default `false`; `src`, `src_dark`, `ornament`, `alt`, `width`, `height`; default 336), plus
  `motion: none|subtle` (default `none`) and `provider`. Pictures are same-origin only: a relative path or an `https://`
  URL on the current request origin, `.webp`, `.avif`, `.png` or `.svg` (always through `<img>`, never inline), square,
  16 to 1024. Configuration only (no database or admin field). The bundle still ships no host artwork.
- Port `Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationProviderInterface`
  (`illustrationFor(CookieConsentIllustrationContext): ?CookieConsentIllustration`), with the value objects
  `CookieConsentIllustrationContext` (slot, locale, profile) and `CookieConsentIllustration` (validated on
  construction). Precedence: provider, then `illustration.<slot>`, then (bubble only) `preferences_bubble_icon`, then
  the default SVG. A provider that throws, returns an invalid illustration or a cross-origin URL never breaks the page:
  the next step is used and one `warning` is logged per failed fallback step, with the exception class and the slot only. The provider is called
  at most once per slot per request, only when the slot renders; the answer is memoised in the request attribute
  `_nowo_cc_illustration.<slot>` (no service state: FrankenPHP worker mode with kernel reset false).
- Markup hooks (public API): `[data-nowo-cc-illustration="bubble|modal"]` on the new
  `nowo-cookie-consent__illustration-frame` wrapper and `[data-nowo-cc-illustration-part="image|image-dark|ornament"]`
  on each `<img>`. The dark variant is a second lazy `<img>` switched by the bundle's own dark selectors (theme classes
  and `html[data-theme='dark']`), so each visitor downloads one picture when the stylesheet is linked in the first
  layout (`data-nowo-cookie-consent-css`; with runtime injection the bubble may fetch both). `width`/`height` reserve the aspect ratio
  (no layout shift). No inline `style` and no new script file.
- Ornament layer: an optional decorative SVG (`.svg` only) stacked over the picture, `alt=""`, `aria-hidden="true"`,
  `pointer-events: none`, clipped to the circle in the bubble. An invalid or cross-origin ornament is dropped alone.
  The bundle hides it under `prefers-reduced-motion: reduce` (and `html[data-motion='reduce']`).
- `illustration.motion: subtle`: one pop of the bubble picture (scale 0.85 to 1 plus a fade, 360ms) after the consent
  each consent choice in the current page view (the existing script adds `is-revealed`, then swaps it for the terminal
  `is-settled` on `animationend`, so a bubble hidden while the modal is open does not replay it; never on page load)
  and a 2px lift on
  `:hover` / `:focus-visible` (200ms). No loop. Opt-in under `prefers-reduced-motion: no-preference` only.
- Host tokens `--nowo-cc-illustration-size` (default `112px`) and `--nowo-cc-illustration-size-compact` (default `72px`,
  below 480px) for the modal picture; it is hidden when the modal header is narrower than 320px and on viewports at
  most 30rem high (landscape phones), so it never squeezes the consent text.

### Changed

- The default bubble icon is redrawn as a hand-made monochrome cookie: a bite out of the top right, an uneven rim and
  five chips cut out (`fill-rule="evenodd"`), `currentColor`, 24x24 viewBox, under 1 KB, on the icon sanitizer
  allow-list. It still follows the accent colour and the themes.
- The modal root now carries its theme modifier classes (`nowo-cookie-consent--theme-*`, `--dark-mode`) in the server
  HTML too, as the script already set them, so theme-dependent styles (such as the dark picture) apply before the
  script runs.

## [2.1.0] - 2026-12-25

### Added

- Preferences bubble clearance (2.1, reported by Beacon: on a 390px login page the bubble covered the last provider
  button). `data-nowo-cookie-consent-bubble="clear"` on `<html>` (or another element) sets `padding-block-end`
  (replacing the element's own bottom padding) and `scroll-padding-block-end` to the bubble footprint, so the last
  button scrolls above a bottom bubble and focused controls scroll clear of it (WCAG 2.4.11). Bottom positions only.
  New host tokens `--nowo-cc-bubble-size` (default `4.25rem`), `--nowo-cc-bubble-size-compact` (default
  `max(3rem, 44px)`), `--nowo-cc-bubble-clearance` (default `0px`, lifts a bottom bubble above a fixed bottom bar) and
  `--nowo-cc-bubble-clear-base-padding` (default `0px`, bottom padding the element keeps). The bubble is never
  hidden by these: it only moves or shrinks and stays focusable.

### Changed

- Preferences bubble: every position keeps at least `0.75rem` from the safe area (`env(safe-area-inset-*)`), without
  adding it twice to an offset that already includes it; offsets below `0.75rem` are floored there. Below 480px the
  bubble is `max(3rem, 44px)` (48px, never under the 44px touch target of WCAG 2.5.5; WCAG 2.5.8 AA asks 24px) and
  `0.75rem` from the edges; host offset tokens still win. See UPGRADING "To 2.1.0".

### Documentation

- REQ-RUNTIME-004: new "Runtime settings" section in docs/CONFIGURATION.md. The two env-style keys are env-only
  (`schema_ready_cache_ttl` tunes a probe that runs before the database is trusted; `fetch_config_via_api` is wiring of
  the delivery path and exposes a public endpoint), and the banner tunables already live in the `CookieConsentConfig`
  entities, so the bundle has no settings port and no `runtime_settings` option. No code change.

## [2.0.1] - 2026-12-13

### Changed

- Dependency updates (2026-12): rector/rector 2.9.4 and nowo-tech/user-kit-bundle (dev) past GHSA-2vm3-p5vj-f364 / GHSA-qcfv-cqr9-969v.
- Dependency updates (2026-12) and the code/test fixes the new tool versions require; no runtime change.
- PHP 8.6: `composer.json` allows PHP below 8.7 (was below 8.6). CI adds a forward-compatibility workflow with a
  PHP 8.6 cell and a Symfony 8.2 cell (stable Symfony 8.2.0).
- Demo: Symfony 8.2.

## [2.0.0] - 2026-11-25

2.0.0 (REQ-ARCH-001 rules 3 and 6): only the changes announced in 1.x. An application that runs 1.35+ without
deprecation notices from this bundle, and does none of the by-hand checks of UPGRADING "Preparing for 2.0", upgrades
without code changes. See UPGRADING "To 2.0.0".

### Changed

- **BREAKING:** the private entity manager is the only mode on your default entity manager (REQ-ARCH-001 rule 6,
  announced in 1.35). With DoctrineBundle and `doctrine.entity_manager` unset (or naming your default manager), the
  bundle reads and writes its profiles, profile translations, cookie definitions and their translations through a
  private entity manager on the same connection, mapping and tables, which never flushes, clears or detaches your
  manager. Your pending changes are no longer written by an admin save (1.35's host-flush probe listed them). Code of
  yours that loads a bundle entity through the bundle's repositories (also through your manager's
  `getRepository()`), changes it and flushes your manager saves nothing, and persisting a new bundle entity related
  to one of them through your manager fails ("A new entity was found through the relationship"). Write through the
  admin, the repository saves or `CookieConsentProvisionerInterface`.
- **BREAKING:** `doctrine.private_entity_manager: false` fails the container build ("was removed in 2.0"). `true`
  is still accepted: it has no effect on the default manager and triggers one build-time deprecation (removed in
  3.0); with a dedicated `doctrine.entity_manager` it keeps its 1.34 meaning (the private manager on that manager).
  A dedicated `doctrine.entity_manager` without the option (the DDD option) is unchanged: no private manager, no
  notice.
- **BREAKING:** `CookieConsentConfigRepository::saveSettings()` and `CookieDefinitionRepository::saveEdit()` refuse,
  with a `LogicException` and before anything is written, an entity manager that is not the bundle's own or an
  entity that manager does not hold (2.0 lesson W1-2: a save given your manager would flush your pending changes, a
  save given an entity of your manager would write nothing or insert it again).
- **BREAKING:** the 14 classes marked `@final` since 1.19 / 1.25 are `final`: `NowoCookieConsentExtension`,
  `Configuration`, `TablePrefixListener`, `CookieConsentController`, `CookieConsentType`, `CookieDefinitionType`,
  `CookieDefinitionTranslationType`, `CookieChecker`, `CookieHandler`, `CookieLogger`, `CookieConsentTwigExtension`,
  `CookieConsentFormSubscriber`, `CookieConsentOutdatedConsentSubscriber` (and `CookieConsentConfigSettingsType`,
  removed below). Decorate or replace the services instead.
- **BREAKING:** the third constructor argument of `CookieConsentFormSubscriber` and the second of
  `CookieConsentOutdatedConsentSubscriber` (`$cookieHandler`, same name and position) take a
  `ConsentCookieWriterInterface` instead of the removed `CookieHandlerInterface`.
- A decorated or replaced `CookieHandler` service fails the container build while `ConsentCookieWriterInterface` is
  still the bundle's writer (1.x called it through the removed `CookieHandlerInterface`; 2.0 would silently stop
  calling it). Decorate `nowo_cookie_consent.cookie_writer` or alias the port to your writer.
- The admin templates no longer render the removed `web_ui.chrome.templates.form_fields` / `styles_after` partials;
  `admin/config/settings.html.twig` only extends the UiKit settings scaffold. The `nowo_cookie_consent_admin_chrome`
  Twig global keeps its 1.x shape with the values of a host without `web_ui.chrome`.
- `CookieConsentAdminTwigExtension::UI_KIT_ADMIN_LAYOUT` is kept and deprecated (removed in 3.0; read
  `nowo_ui_layout.admin`).
- The constructor argument `$hostFlushReporter` of `CookieConsentConfigRepository`, `CookieDefinitionRepository` and
  `CookieDefinitionAdminController` is now `?object`, ignored and deprecated (removed in 3.0).
- CI: the `1.x` maintenance branch runs the workflow on push and pull request.
- Browser console: the "script loaded" line prints once per page, also when the script is loaded twice (Turbo, a
  fragment, two copies of the asset): the logger remembers the printed names on `globalThis` (REQ-ASSETS-005
  once-guard). The quiet switch and the line itself are unchanged.
- Dev: `composer.lock` and both demo locks take `twig/twig` 3.31.1 (sandbox advisories CVE-2026-133765,
  CVE-2026-133767, CVE-2026-133772; `composer audit` is clean). The Composer requirements are unchanged.
- Dev: PHP-CS-Fixer uses the PER Coding Style sets (`@PER-CS`, `@PER-CS:risky`) instead of `@PSR12`, with `@Symfony`
  on top and the house overrides last (REQ-CS-009); the demo PHP is checked too, except the Flex-managed
  `demo/*/config/bundles.php` and `reference.php`.
- CI (not shipped): the Dependabot asset rebuild (`.github/workflows/dependabot-assets.yml`, was `dependabot.yml`) is split into a read-only build job (no persisted credentials, `pnpm install --frozen-lockfile --ignore-scripts`) and a commit job, the only one with write access, that never installs or builds: it accepts only regular files under the asset paths from the build artifact, commits them and dispatches `ci.yml` (now `workflow_dispatch`-able) so the required checks run on the rebuilt head (audits ZAWD-M1, ZAWD-L2). It now runs on Dependabot npm branches only.
- Dev: `igor-php/igor-php` require-dev widened to `^0.11.0` (lock updated for that package only); the Igor audit is clean (135 service files OK, 0 KO, 0 WARN).
- Igor 0.11: `reset()` of `CookieConsentConfigResolver`, `CookieInventoryProvider` and `CookieConsentConfigRepository` now holds the assignments that clear the memo (`clearRuntimeCache()` calls `reset()`, it was the other way round), so Igor sees the properties cleared. Same caches cleared at the same moments; no behaviour change.

### Fixed

- Browser console: the init, config-fetch, "Consent saved" and warning lines of the consent script printed on every
  page and ignored the quiet switch (the logger was built with `alwaysLog: true`). They now print only with the debug
  flag (`data-nowo-debug="true"` on the modal or `<html data-nowo-console="debug">`) and never in quiet mode; the
  "script loaded" line is the only default output (REQ-ASSETS-005 rule 5, audit ZBN-L1).
- Demos: the `Kernel.php` docblock named the wrong bundle.

### Removed

- **BREAKING:** `Cookie\CookieHandlerInterface` (deprecated since 1.30) and its service alias; use
  `Cookie\ConsentCookieWriterInterface`. A service or alias with that id, an application class still implementing it,
  or an `#[AsAlias]` / `#[AsDecorator]` of it fails the container build with a message naming the replacement.
- **BREAKING:** `CookieHandler::save()`, `clear()` and `saveCookie()` (deprecated since 1.30); use
  `consentCookies()` / `expiredConsentCookies()` and `Http\ConsentCookieJarApplier::apply()`.
- **BREAKING:** `Form\CookieConsentConfigSettingsType` (deprecated since 1.5.0, notice since 1.35); use
  `Form\Settings\CookieConsentConfigFullSettingsType`. An application class still extending it fails the build.
- **BREAKING:** `Admin\AdminChrome` (deprecated since 1.16) and the `web_ui.chrome` map (all keys); configure
  `nowo_ui_kit.theme.bundles.NowoCookieConsentBundle`. The bundle no longer prepends anything into `nowo_ui_kit`.
- **BREAKING:** the configuration keys root `table_prefix` (deprecated since 1.3), `doctrine.connection` (ignored
  since 1.15), `web_ui.path_prefix` (ignored since 1.15), `web_ui.css_framework` and `web_ui.icon_set` (deprecated
  since 1.16). Each fails the build with its replacement. The container parameters that only mirrored them are
  gone: `nowo_cookie_consent.doctrine.connection`, `nowo_cookie_consent.web_ui.path_prefix`,
  `nowo_cookie_consent.web_ui.css_framework`, `nowo_cookie_consent.web_ui.icon_set`,
  `nowo_cookie_consent.web_ui.row_actions_display`.
- **BREAKING:** the Twig globals `nowo_cookie_consent_layout_template`, `nowo_cookie_consent_css_framework`,
  `nowo_cookie_consent_icon_set` (deprecated since 1.16), with the `CookieConsentAdminTwigExtension` constants
  `GLOBAL_LAYOUT_TEMPLATE`, `GLOBAL_CSS_FRAMEWORK`, `GLOBAL_ICON_SET` and its constructor
  arguments. Read `nowo_ui_layout.admin` (or `web_ui.layout_template`), `nowo_ui_kit_css_framework`,
  `nowo_ui_kit_icon_set`.
- `Doctrine\ConsentLogCollationListener::postGenerateSchemaTable()` (`@internal`, a no-op since 1.33.1).
- The 1.35 deprecation layer of the removed host mode: the `private_entity_manager` notices
  (`NowoCookieConsentExtension::PRIVATE_ENTITY_MANAGER_UNSET_DEPRECATION`, `PRIVATE_ENTITY_MANAGER_FALSE_DEPRECATION`,
  `privateEntityManagerNotice()`), `DependencyInjection\Compiler\CookieConsentHostFlushNoticePass` and the
  `@internal` `Doctrine\CookieConsentHostFlushReporter` with its boundary subscriber service.

### Security

- After 2.0.0 is released, the 1.x line receives security fixes for 6 months: Moderate and above are backported to
  the last 1.x minor; Low ones are fixed in 2.x only. Unchanged by 2.0: the consent log (its columns, the exact-key
  collation of REQ-SEC-006, the log written before any consent cookie), the GDPR export and erasure, the admin access
  check, CSRF, the conflict answers.

## [1.36.1] - 2026-11-23

### Fixed

- Provisioning port on PostgreSQL (audit ZAH-11): the provisioning lock is now a transaction lock
  (`pg_try_advisory_xact_lock()`, polled with the same 10-second bound), taken in the call's own transaction after
  `SET TRANSACTION ISOLATION LEVEL READ COMMITTED`, instead of a session lock taken before it. It works behind a
  transaction-pooling PgBouncer and is released by the COMMIT or ROLLBACK, so a process that dies mid-call on a
  persistent connection no longer leaves it held; seeders stay serialized whatever the server's default isolation
  level. Inside a caller transaction nothing changes (READ COMMITTED only). The MySQL / MariaDB `GET_LOCK()` session
  lock is unchanged and now documented as needing session pooling and no persistent connections.
- Provisioning port: an optional profile copy text given as `""` is stored as null, as the admin form stores a blank
  field (audit ZAH-12), so the modal shows the bundle's default text again instead of an empty string.

- The `[nowo-cookie-consent] Diagnostic report (after init)` console group and its "Copy JSON" dump no longer print in production with the default configuration. They print only when the debug flag is on: `data-nowo-debug="true"` on the consent modal element, or `<html data-nowo-console="debug">`. The report is still stored on `window.__NOWO_COOKIE_CONSENT_DIAGNOSTIC__`.

### Changed

- **Console**: the script-loaded line of `nowo-consent-modal.js` now reads `📦 [cookie-consent] script loaded, build: 2026-11-23 14:05 UTC`: a readable UTC build time instead of the opaque source hash. The time comes from the committed `build-info.json` (`{sourceHash, builtAt}`): the source hash stays the change detector, `builtAt` is reused while the sources are unchanged and renewed only when they change, so rebuilding unchanged sources never rewrites the committed assets (no wall-clock stamp, no git date).

### Added

- **Console**: quiet switch for the script-loaded line: `<html data-nowo-console="quiet">` or `globalThis.NOWO_CONSOLE = 'quiet'` prints nothing. The default is unchanged.

## [1.36.0] - 2026-11-23

### Added

- Host write port for seeding and provisioning (REQ-ARCH-001 rules 1 and 3; Beacon request):
  `Provisioning\CookieConsentProvisionerInterface` (default `CookieConsentProvisioner`, autowirable, DoctrineBundle
  hosts only) with `ensureDefaultProfile(DefaultProfileSpec)` and `upsertCookieDefinitions(CookieDefinitionSpecs)`,
  both answering a `ProvisioningResult` (`created`, `updated`, `unchanged`, `profileId`, `hasChanges()`). The ports
  take bundle value objects only: `DefaultProfileSpec` (one `with*()` per display and targeting setting of the profile;
  settings never given keep their stored value), `ProfileTranslationSpec`, `CookieDefinitionSpec`,
  `CookieDefinitionTranslationSpec` and `CookieDefinitionSpecs`, validated when built
  (`InvalidProvisioningSpecException`), with `fromArray()` helpers for decoded JSON / YAML fixtures that refuse unknown
  keys and values of the wrong type (the cookie list uses the `cookie_inventory` shape).
  - Idempotent by natural keys compared byte for byte (REQ-SEC-006): the enabled default profile, a copy's locale, a
    cookie's name in the default profile. A second run reports everything unchanged; nothing is ever deleted. A
    changed profile or cookie advances its `row_version` (an admin page opened before is refused as stale).
  - Only what is given is written: settings, optional copy texts (null or a missing key keeps the stored text, `""`
    clears it) and cookie fields (an omitted `category` keeps the stored one). As on the admin page, a `required`
    cookie is always pre-ticked (`allowedByDefault: false` with an effective `required` category is refused). The
    layout combination is checked against the effective values (given, stored or default). `privacyRoute` must be a
    route name; `priority` and `sortOrder` are bounded to signed 32-bit integers.
  - Writes through a private entity manager of its own (transaction-doctrine `PrivateEntityManager`, service
    `nowo_cookie_consent.provisioner_entity_manager`) on the connection of the bundle's manager, in every
    `doctrine.private_entity_manager` mode: the application's managers are never flushed, cleared or reset. One
    runner transaction per call; the manager is dropped when every call returns (REQ-RUNTIME-002).
  - Concurrency-safe (REQ-RUNTIME-003): a provisioning lock taken before the transaction with a bounded wait (MySQL /
    MariaDB `GET_LOCK()`, PostgreSQL `pg_try_advisory_lock()`) serializes seeders under any isolation level, and the
    enabled profiles are read `FOR UPDATE` as the admin "make default" save does (a created default clears the other
    defaults), so two seeders, or a seeder and an admin, never leave two default profiles or the same cookie twice; a
    unique key or lock conflict is retried (3 attempts outside a transaction). Inside a caller transaction it is
    refused on MySQL / MariaDB and allowed under READ COMMITTED only on PostgreSQL. A look-alike name a
    case-insensitive collation refuses throws `CookieConsentProvisioningException`. Two-connection tests on MySQL 8.4,
    MariaDB 11.4 and PostgreSQL 16 (CI job "Real databases"), also under REPEATABLE READ and SERIALIZABLE.
  - See USAGE.md "Seeding and provisioning (1.36)" and UPGRADING.md "To 1.36.0".
- Twig function `nowo_cookie_consent_privacy_url(display_config)`: the URL of the modal's privacy link, or null.

### Fixed

- The modal no longer fails (500 on every page showing the banner) when the privacy route of the profile copy or of
  `privacy_route` cannot be generated (unknown route, a URL or path stored as the route, a route needing parameters):
  the bundle templates render the link through `nowo_cookie_consent_privacy_url()`, which logs a warning and omits the
  link.
- `CookieConsentConfigRepository::findDefaultEnabled()` orders by id, so it picks the same profile as the provisioning
  port if, against the rule, several enabled profiles are the default.

## [1.35.0] - 2026-11-23

### Deprecated

- REQ-ARCH-001 rule 6 notice minor (the last 1.x minor before 2.0): leaving `doctrine.private_entity_manager` unset, or
  setting it to `false`, is deprecated when the bundle entities are on the application's default manager
  (`doctrine.entity_manager` unset or naming the default manager, DoctrineBundle registered). The container build then
  triggers one notice (`Since nowo-tech/cookie-consent-bundle 1.35: Not setting
  "nowo_cookie_consent.doctrine.private_entity_manager" is deprecated …`, or the `false` variant): 2.0 always writes
  profiles and cookie definitions through the private entity manager and removes `false`. Opt in with
  `private_entity_manager: true`. No notice with `true`, with a dedicated `doctrine.entity_manager` (the DDD option, kept
  in 2.0) or without DoctrineBundle. The option's default is now `null` (same behaviour as `false`).
- Root `table_prefix`: the 1.3 notice now says it is removed in 2.0.
- `Form\CookieConsentConfigSettingsType` (deprecated since 1.5.0): building it now triggers a runtime notice; removed
  in 2.0.
- `Doctrine\ConsentLogCollationListener::postGenerateSchemaTable()` (`@internal`, a no-op since 1.33.1): calling it now
  triggers a runtime notice; removed in 2.0.

### Added

- Host-flush probe (REQ-ARCH-001 rule 6 deprecation layer): in the configurations that trigger the notice above, every
  admin write (`CookieConsentConfigRepository::saveSettings()`, `CookieDefinitionRepository::saveEdit()`, the cookie
  definition create and delete actions) calls `nowo-tech/transaction-doctrine`'s `HostFlushProbe` right before it
  flushes the application's manager. Each entity class outside `Nowo\CookieConsentBundle\Entity` with pending changes
  triggers one deprecation per request, message or command: "Your pending changes to App\X were flushed by
  NowoCookieConsentBundle; 2.0 no longer does." It only logs (never throws) and changes nothing: the flush writes what
  1.34 wrote. The probe is reset at every request, Messenger message and console command boundary (FrankenPHP worker
  mode with the kernel reset off) and at `kernel.reset`. Not registered with `private_entity_manager: true` or a
  dedicated manager. A write-path service the host replaced with a class whose constructor has no
  `$hostFlushReporter` parameter (a 1.34-style repository subclass) is left as configured, without the probe: the
  build never fails on it.
- UPGRADING "Preparing for 2.0": what 2.0 changes and removes, separating what was already announced with a removal
  version from what is announced only since 1.35.

### Changed

- CI: new `release-gates` job in `.github/workflows/ci.yml` runs the `make release-check` gates (`rector-dry`, `validate-phpdoc`, `validate-translations`, `check-twig-extra`) on every full-mode push and PR, so they no longer fail only at release time. CI only, no bundle change.
- `make rector-dry` passes again: `CookieConsentLogRows::string()` (private) is an instance method (Rector `LocallyCalledStaticMethodToNonStaticRector`), plus three small test-only simplifications. No behaviour change.

### Fixed

- `make validate-phpdoc` passes again: the 36 public methods that had no docblock (the Doctrine manager registry decorator, the config reader, the cookie jar, the personal-data eraser/exporter/subject resolver, the UserKit adapters, three compiler passes) now carry one, with the `@return` shape on the array-returning ones. Documentation only, no code change.
- Demos: the `symfony8` and `symfony8-tailwind` demo catalogues (`config/translations/messages.<locale>.yaml`) lacked about 100 keys in de, fr, it, nl, pt, ca and pl (the admin configuration page help texts, section titles, option labels, the cookie inventory page and the navigation entries), so those pages fell back to English; es lacked four. All keys are now translated in every demo locale. Demo only, no bundle change.

## [1.34.2] - 2026-11-22

### Fixed

- Translations: about 60 admin strings per locale in the fr, it, nl and pt catalogues were still copies of the Spanish text; they are now translated (fr 61, it 62, nl 62, pt 64, plus half-Spanish leftovers such as the cookie name label, duration and locale hints, default profile, route help and the nl public preferences usage text). Words that are genuinely identical to Spanish (cognates such as "Perfil", "Barra", "Cancelar") are allow-listed per locale. `TranslationCatalogueTest` now also fails on a value in a non-es locale that is identical to the es one but differs from the en one unless allow-listed (ca, it, pt), and on stale entries of that list.

## [1.34.1] - 2026-11-22

### Fixed

- Translations: `admin.cookie_definition.no` is now "Non" (fr), "Nee" (nl) and "Não" (pt) instead of "No"; `admin.config.settings.variant.inline` is now "En línea" (es), "En ligne" (fr) and "In linea" (it) instead of "Inline". A new strict `TranslationCatalogueTest` fails on a non-en locale missing a key, on a non-en value identical to English (any length, placeholders included; values without letters are skipped) unless allow-listed per locale (brands, units, protocols, loanwords, true cognates), and on stale allow-list entries.

## [1.34.0] - 2026-11-21

### Added

- `doctrine.private_entity_manager` (REQ-ARCH-001 rule 6, **opt-in**, default `false`): `true` makes the bundle read and
  write its profiles and cookie definitions through a private entity manager of its own, created on the connection,
  mapping and event manager of `doctrine.entity_manager` (else the default entity manager). Same tables and connection,
  nothing else to configure. A profile or cookie definition save (admin pages, or `CookieConsentConfigRepository::saveSettings()`
  / `CookieDefinitionRepository::saveEdit()` called with that manager) then never flushes the application's pending
  changes, and a failed save closes only the private manager (replaced on the next use). The private manager is dropped
  at every outermost request, Messenger message and console command boundary (FrankenPHP worker mode with the kernel
  reset off included) and at `kernel.reset`. Built on the private entity manager kit of `nowo-tech/transaction-doctrine`
  1.9. The consent log, the GDPR ports and the schema probe are unchanged (DBAL on the same connection, no flush).
  Leaving the option unset keeps the 1.x behaviour exactly; no deprecation notice is triggered.
- `Config\CookieConsentConfigReaderInterface` (REQ-ARCH-001 rules 1 and 3): a read port over the enabled consent
  profiles that answers `ConsentProfileView` value objects and ids (`defaultProfileId()`, `defaultProfile()`,
  `enabledProfile()`, `enabledProfiles()`, each with an optional locale for the copy), so host code no longer
  type-hints the concrete `CookieConsentConfigRepository` or holds the `CookieConsentConfig` entity. Aliased to
  `Config\CookieConsentConfigReader`; on a host without Doctrine it answers no profile.

### Changed

- Requires `nowo-tech/transaction-doctrine` ^1.9.2 (private entity manager kit).

## [1.33.1] - 2026-11-21

### Changed

- Demo: aligned with UiKit and FormKit (`demo-nav-*` test ids on the shared `demo-masthead`; the unused skeleton `assets/app.js` and its sky-blue `app.css` are gone).
- Requires `nowo-tech/transaction-doctrine` ^1.8.1 (fixes GHSA-9wh3-m3m5-jffx and GHSA-65w2-9r4h-848g).
- Demo: runs in UiKit's demo platform shell (`@NowoUiKit/demo_platform/layout.html.twig`, UiKit ^2.60): the demo declares itself in `templates/base.html.twig` (nav sections, locale pills, the bundle's preferences link in the aside), pages use the page header and section cards, the demo's own header, the toolbar `<style>` and the inline `confirm()` handlers are gone (UiKit confirm dialogs), the consent kit stylesheet is linked instead of injected, a demo-platform e2e spec checks the layout rules, the drawer and axe, and the README screenshots no longer show the Symfony toolbar.

### Fixed

- Schema: the collation of the key columns (`cookie_consent_key`, `ip_address`) is now applied on `postGenerateSchema`, once the schema tool has added every foreign key, instead of replacing the consent log table on `postGenerateSchemaTable` (audit XI). On DBAL 4.5+ `ConsentLogCollationListener` replaced the table with `setClassTable()`, and ORM 3.7–3.8's schema tool then added the foreign keys that start on that table to the replaced object, so on MySQL / MariaDB they were lost from the generated schema, with their indexes (the consent log has no foreign key today, so nothing was lost yet; a host association onto it would have been). On DBAL 4.5+ the tables are now rebuilt with their table editor and swapped into a new schema (`GenerateSchemaEventArgs::setSchema()`), which keeps every foreign key and index; on older DBAL (and ORM versions without `setSchema()`) the column options are set in place. Managers that do not map the bundle entities are skipped, the exact collations are unchanged, and `ConsentLogCollationListener::postGenerateSchemaTable()` stays as a deprecated no-op (the constructor's registry argument is unused but kept).
- Configuration tree split for headroom on PHP 8.3+ thread stacks of 512 KiB (FrankenPHP Alpine images): the tree was one long fluent chain that still compiled at 512 KiB but failed at 384 KiB ("Maximum call stack size ... reached during compilation"). It is now built by one private method per section, with the same builder calls in the same order, so the tree, its defaults, validation and reference dumps are unchanged. A test compiles the sources and builds the tree under a 512 KiB stack.

## [1.33.0] - 2026-11-20

**Added**

- **Admin edits are checked against a row version (REQ-RUNTIME-003 rule 4, lost update).** New integer column
  `row_version` (default 1) on `CookieConsentConfig` and `CookieDefinition`; the edit forms carry it as a hidden
  `rowVersion` field, and the save advances it with one atomic compare-and-swap `UPDATE` inside the save's transaction
  (`RowVersionGuard`, `CookieConsentConfigRepository::saveSettings()` with the new `$expectedVersion` argument, new
  `CookieDefinitionRepository::saveEdit()`). A page that another admin's save has outdated is answered **409** with
  `X-Error-Code: COOKIE_CONSENT_STALE_VERSION`: the form again with the typed text and a "changed by someone else, reload"
  message, nothing written, no `Retry-After` (a domain answer, not `CONFLICT_001` / `CONFLICT_002`). Translation key
  `nowo_cookie_consent.admin.stale_version` in the nine catalogues.
- Real-database race tests (MySQL 8.4, MariaDB 11.4, PostgreSQL 16): two admins on the same profile, a simultaneous
  profile save and cookie definition edit, a lock timeout that stays `CONFLICT_001`, and the demoted-default case.

**Changed**

- **Schema: add `row_version INT DEFAULT 1 NOT NULL` to `dashboard_cookie_config` and `dashboard_cookie_definition`
  before you deploy** (the bundle ships no migrations; see UPGRADING). Making a profile the default advances the version of
  the profiles it demotes.
- Custom admin templates that list the form fields one by one must render `form.rowVersion` (`form_rest()` does).
- A `saveSettings()` call without a version (host code) advances the profile's `row_version` unchecked, so an admin page opened before it is refused as stale.
- **Run the migration first:** until the column exists every page that renders the banner (the whole public site) fails.
- A refused stale definition edit cancels the orphan removals the form scheduled for blanked translation tabs, so a later flush of the same manager deletes no translation.
- `docs/CONCURRENCY.md`: the "later save wins" residual risk of the admin edits is closed.

## [1.32.0] - 2026-11-19

### Changed

- Scrollbars: the consent modal, its body and the preferences list now use the UiKit thin scrollbar (6px, `::-webkit-scrollbar` rules with the `--nowo-ui-scrollbar-size`, `-thumb`, `-thumb-hover` and `-track` tokens and fallbacks, standard `scrollbar-width`/`scrollbar-color` only where `::-webkit-scrollbar` is unsupported). Behaviour of the content is unchanged; see the "Scrollbars" section of the docs.

## [1.31.0] - 2026-11-19

### Added

- **Conflict answers (REQ-RUNTIME-003 rule 6).** A lock conflict (deadlock, lock wait timeout, serialization failure)
  of the consent POST or of a bundle route answers **409** with `X-Conflict-Code: CONFLICT_001` and `Retry-After` when
  nothing of the request was committed, or `CONFLICT_002` without `Retry-After` when part of it was
  (`CookieConsentConflictListener`, nowo-tech/transaction-doctrine ^1.6). An admin save refused by a unique key answers
  409 with `X-Error-Code: COOKIE_CONSENT_DUPLICATE_KEY`. New `conflict_response` options (`status` 409 / 503,
  `retry_after`, `commit_tracking` bundle / all / off); commit tracking is scoped to the bundle's connection, or reuses
  transaction-doctrine's ledger when its `commit_detection` is on.
- `docs/CONCURRENCY.md`: write paths, codes, host options and residual risks.
- CI: **Real databases (MySQL 8.4, MariaDB 11.4, PostgreSQL 16)** two-session concurrency tests on DBAL 3 and 4, and
  **Dependency floor** (lowest nowo-tech/transaction-* versions, demo lock check).

### Changed

- Requires `nowo-tech/transaction-contract` ^1.0 and `nowo-tech/transaction-doctrine` ^1.6.
- The consent log writes its rows through transaction-doctrine's runner: inside an open transaction of yours a failure
  rolls back to the log's savepoint only, and a lock conflict is thrown as `TransientStorageFailure`.
- The consent log is written **before** the consent cookies are set: a failed log sets no consent cookie.

### Fixed

- **Security advisory (Low), affected 1.0.0–1.30.4 (>= 1.0.0 < 1.31.0):** a database failure of the consent log was
  swallowed (logged at debug level) after the consent cookies had been set, so a deadlock, a lock wait timeout or any
  other database error left the visitor with consent cookies and no proof of consent. The failure now answers a
  conflict (lock conflicts) or stays a real error, and no cookie is set. After upgrading, publish a new consent revision
  that requires re-consent (see UPGRADING).
- Two admins making two profiles the default at the same time could leave both as default (read-then-write of the
  loaded profiles). The save now locks the enabled profiles in id order and clears the other defaults with one atomic
  `UPDATE`, in the save's transaction; the other profiles already loaded in the request are refreshed.
- A failed admin flush that closed the bundle's entity manager is now replaced on the bundle's routes (never an open
  manager).

## [1.30.4] - 2026-11-17

### Changed

- The `nowo_cookie_consent` asset package is registered only when `symfony/asset` is installed (`class_exists(Package::class)` guard); with it installed nothing changes.

### Documentation

- USAGE / UPGRADING: the package is local; the host's default `framework.assets.base_urls` (CDN) and `base_path` are not inherited.

### Tests

- Kernel test of the rendered asset URL (`/bundles/nowocookieconsent/nowo-cookie-consent.css`), with and without host `base_urls` / `base_path` (audit SE follow-up).

## [1.30.3] - 2026-11-17

### Changed

- The cookie definition list and form pages load `nowo-cookie-consent-admin.css` through the `nowo_cookie_consent` asset package instead of a hard-coded `bundles/nowocookieconsent/` path (REQ-ASSETS-004).

### Documentation

- Spec Kit inventory maps all 180 `src/` files; README coverage figures match CI (99.60% PHP, 97.66% TS); worker audit lists the 1.30.2 services (REQ compliance sweep 2026-11-16).

## [1.30.2] - 2026-11-13

Next patch: 1.30.2. REQ-SEC-006 (look-alike ids) for the consent key and the consent log. See
[UPGRADING](UPGRADING.md#to-1302).

### Security

- **The `Cookie_Consent_Key` cookie has a strict format.** The consent form took the key cookie as sent and wrote it
  to `cookie_consent_key`. A browser could therefore send a look-alike of another visitor's key (other letter case,
  trailing space, zero-width space ...), which a folding MySQL / MariaDB collation pre-selects together with that
  visitor's rows. Now only the formats the bundle writes are kept: 32 lower-case hexadecimal characters, or the 1.0.0
  `uniqid('', true)` form. Any other cookie is replaced by a new random key (new `Cookie\ConsentKey`).
- **`CookieConsentPersonalDataSubject` refuses unusable keys**: whitespace at either end (NBSP included), control or
  format characters (newline, zero-width space, BOM, bidi marks) and invalid UTF-8, besides empty, NUL and over-long
  keys. They are never trimmed. Rows stored under such a key by earlier versions are still erased by IP window.
- **Binary NO PAD collation on `cookie_consent_key` and `ip_address`** (new `ConsentLogCollationListener`, applied to
  generated schemas on MySQL / MariaDB): `utf8mb4_nopad_bin` on MariaDB, `utf8mb4_0900_bin` on MySQL 8.0.17+,
  `utf8mb4_bin` on older MySQL. When `doctrine.dbal.server_version` has no patch number (`8`, `8.0`) the listener
  falls back to `utf8mb4_bin` and logs a warning. Existing tables need the `ALTER` in UPGRADING.
- The GDPR export and erasure already re-checked every row with `===` and are unchanged. Tests now cover look-alike
  keys and IPs on SQLite with a folding collation, and on MySQL 8.4 and MariaDB 11.4 in CI.

### Changed

- Demo uses the UiKit base style and FormKit forms (REQ-DEMO-014/015). The `symfony8` demo only: the `symfony8-tailwind` demo keeps its Tailwind host on purpose (it shows the `ui_theme: tailwind` widget). The consent widget, its diagnostics script and the bundle admin pages are unchanged; the Bootstrap CDN, the host-theme tokens and the admin layout bridge are gone.

## [1.30.1] - 2026-11-13

### Fixed

- DoctrineBundle 3.4: bundle entities resolved to the default manager when a dedicated manager is configured.
  DoctrineBundle 3.4 `auto_discover_entities` (on by default for a manager without `mappings` and `auto_mapping`, with
  Symfony 7.3+ and doctrine/orm 3.6+) gives that manager's metadata driver chain a default attribute driver, which
  claims every `#[ORM\Entity]` class. With `doctrine.entity_manager` set, `doctrine`'s `getManagerForClass()` then
  answered the host's default manager, and host-facing code (`getRepository()`, EntityType, UniqueEntity, MapEntity)
  queried its database ("no such table: dashboard_cookie_config"). `CookieConsentEntityManagerPass` now also registers
  a driver that maps nothing for the bundle entity namespace, first in the chain of every other manager
  (`Doctrine\ExcludedEntityNamespaceDriver`, only the public `addDriver()` of the
  `doctrine.orm.<manager>_metadata_driver` chain), so the entities resolve to the configured manager on DoctrineBundle
  2.x, 3.3 and 3.4+. Nothing changes without the option. Affected in practice: 1.27.0 to 1.30.0 (every release with
  `doctrine.entity_manager`; all allow `doctrine/doctrine-bundle` `^3.0`) with DoctrineBundle 3.4.0 or later.

## [1.30.0] - 2026-11-11

### Added

- **Framework-free consent cookie port** (REQ-ARCH-001 rule 3): `Cookie\ConsentCookieWriterInterface`
  (`consentCookies()` / `expiredConsentCookies()`) returns a `Cookie\ConsentCookieJar` of `Cookie\ConsentCookie` value
  objects and reads the request through `Cookie\ConsentRequestCookies` (cookie names only), so no `Request` or
  `Response` crosses the port. The bundle's `kernel.response` listeners apply the jar to the response
  (`Http\ConsentCookieJarApplier`). `CookieHandler` implements it and stays the zero-config default; a DDD host aliases
  the interface to its own writer. The `Set-Cookie` headers are byte-identical to 1.29 (path, domain, `Secure`,
  `HttpOnly`, `SameSite=Lax`, expiry, raw flag, order).
- Docs: "Standard host" and "DDD host" sections for the consent cookies in `docs/USAGE.md`, linked from the README.
- The port the listeners call is chosen once at container build (`DependencyInjection\Compiler\ConsentCookieWriterPass`,
  after decoration). The new port's default is a separate definition, `nowo_cookie_consent.cookie_writer`, so a host
  decorator of `CookieHandler` / `CookieHandlerInterface`, a replaced class or a `CookieHandler` subclass keeps the
  1.29 path (audit MR-C-M1 / M2).
- Tests: old-vs-new `Set-Cookie` equivalence for save and clear, port selection (default, host writer, legacy host
  handler, `CookieHandler` subclass), a kernel test for every 1.29 customisation (decorator on the concrete id and on
  the interface, replaced class, alias to a subclass) and the 1.30 ones (dual handler, host writer), and a DDD-host kernel test (host writer only, no Doctrine, 400 requests for two
  visitors through `http_kernel` without the services resetter, flat memory).

### Deprecated

- `Cookie\CookieHandlerInterface` (`save(…, Response)` / `clear(Request, Response)`), `CookieHandler::save()`,
  `CookieHandler::clear()` and `CookieHandler::saveCookie()`: use `ConsentCookieWriterInterface`; removed in 2.0. A host
  service that implements only the old interface keeps working; one `E_USER_DEPRECATED` notice is reported at container
  build (not per request). See
  [UPGRADING](UPGRADING.md#to-1300).

## [1.29.0] - 2026-11-11

### Added

- **GDPR erasure and export ports for the consent log** (`PersonalData\`, Beacon re-audit extraction #4):
  `CookieConsentPersonalDataEraserInterface::erase()` / `CookieConsentPersonalDataExporterInterface::export()` with the
  `CookieConsentPersonalDataSubject` value object (consent keys and / or anonymised client-IP time windows,
  `CookieConsentIpWindow`), `CookieConsentErasureResult` (`consent_logs`) and `CookieConsentPersonalDataErasedEvent`
  (dispatched after commit, only when the eraser ran its own transactions). DBAL deletes by primary key in batches of
  500 on the consent log's connection; SQL only pre-filters, every row is re-checked byte for byte in PHP (a case or
  accent variant of a key or IP is never erased or exported). Idempotent; joins the caller's transaction. The export
  holds only `cookie_name`, `allowed`, `consent_revision` and `recorded_at` (no key, no IP).
- **Matching by consent key; IP windows opt-in for erasure only.** An anonymised IP is shared by every visitor of the
  same /24 (IPv4) or /48 (IPv6). Erasure by IP window is off by default (`personal_data.ip_windows: off`; `erase`
  turns it on, with `personal_data.ip_window_margin` default `PT0S`); the export never uses IP windows, in the port or
  in the bridge, so no other visitor's decisions are handed out.
- **UserKit bridge** (UserKit installed, bundle entities mapped, `personal_data.enabled: true`): eraser
  `cookie_consent_logs` (priority 110) and export section `cookie_consents`. The bundle stores no user id, so the
  rows of a user come from a custom `personal_data.subject_resolver` (e.g. the consent keys your app recorded per user)
  or, with `ip_windows: erase`, from `CookieConsentIpWindowProviderInterface` services (autoconfigured SPI); without
  them the bridge erases and exports nothing.
- New configuration node `personal_data` (`enabled`, `ip_windows`, `ip_window_margin`, `subject_resolver`).

### Behaviour change

- With `nowo-tech/user-kit-bundle` installed, a UserKit account erasure now also runs the `cookie_consent_logs`
  eraser and the GDPR export gains a `cookie_consents` section. Out of the box both are empty (no resolver returns
  consent keys and IP windows are off); once you configure a subject resolver, the erasure deletes those consent-log
  rows, which are your proof of consent (art. 7(1)). If you must keep them, set `personal_data.enabled: false`.

## [1.28.0] - 2026-11-11

Boots without Doctrine on the YAML path; read-only profile views; admin guard by controller class. See [UPGRADING](https://github.com/nowo-tech/CookieConsentBundle/blob/v1.28.0/docs/UPGRADING.md#to-1280).

Architecture bar W2 (standard Symfony by default, strict DDD opt-in): rule 8 (no ORM just for configuration), mapping
registration and the entity-typed read side (rule 1).

### Added

- **Hosts without Doctrine** (DoctrineBundle not registered) boot on the YAML path: configuration, copy and cookie
  inventory from the bundle configuration, consents logged into the host's `CookieLoggerInterface` (or nowhere with
  `use_logger: false`, `Cookie\NullCookieLogger`). `CookieConsentWithoutDoctrinePass` removes the services that only
  exist for the bundle tables (repositories, profile selector, schema probe, Doctrine listeners, admin controllers,
  the DBAL logger), and the admin routes answer 404. `use_database_config: true`, or `use_logger: true` with the
  bundle's own logger, fail the build with an explicit message.
- Read-only views (rule 1): `Config\ConsentProfileView` from `ResolvedCookieConsentConfig::view()` (plus
  `getConfigId()`), and `Config\CookieDefinitionView` from `CookieInventoryProvider::viewsForLocale()`.

### Fixed

- **Admin access check with renamed routes** (audit LR-C-L1, present since the admin pages were added):
  `CookieConsentAdminAccessSubscriber` recognised admin requests by route **name** only, so a host that imported the
  bundle `routing.yaml` with a `name_prefix` (or renamed the routes) let anonymous visitors reach the admin controllers
  (it then failed with a 500 only because the shipped templates generate the unprefixed names). Admin requests are now
  recognised by their controller class (`CookieDefinitionAdminController`, `CookieConsentConfigSettingsAdminController`
  and subclasses), whatever the route name; the route-name match stays as well.

### Changed

- The entity mapping is registered only when DoctrineBundle is registered (standard hosts: unchanged). Before, a host
  without it failed to compile with "Could not find the manager name parameter".
- `CookieConsentAdminAccessSubscriber` also answers 404 at `kernel.request` for admin routes when the web UI is
  disabled (before the controller is resolved).
- `CookieConsentConfigResolver`, `CookieInventoryProvider` and `CookieConsentRuntimeCacheResetSubscriber` accept
  null repositories (host without Doctrine).

### Tests

- `tests/Integration/Ddd/HostWithoutDoctrineKernelTest.php`: no DoctrineBundle, YAML inventory rendered, consents in
  a host store; a kept-alive kernel serving 600 consent POSTs for two visitors through `http_kernel` without the
  services resetter (choices never mixed, flat memory); explicit failures for `use_database_config` / the bundle
  logger; `use_logger: false` with the null logger and admin 404.

## [1.27.0] - 2026-11-10

Security: consent logging no longer flushes or resets the application's entity manager (validation bypass, GHSA); new doctrine.entity_manager option. See [UPGRADING](https://github.com/nowo-tech/CookieConsentBundle/blob/v1.27.0/docs/UPGRADING.md#to-1270).

### Security

- **Validation bypass through the consent form (affected `>= 1.0.0, < 1.27.0`).** `CookieLogger::log()` ran `persist()` + `flush()` on the application's default entity manager for every consent submission. The consent form is handled at `kernel.response` on every main request (any URL, error responses included), so adding the consent fields to a host form POST committed whatever the host had left pending, e.g. the values of an entity edit form that had failed validation and that the host deliberately did not flush. Consent rows are now written with DBAL `INSERT`s in one transaction on the connection of the bundle's entity manager; no entity manager is flushed, cleared or reset (the closed-manager reset, since 1.15, is gone too), and no log entity is left managed. Inside an open host transaction the inserts join it. **Workaround** for older versions: `use_logger: false` (or, since 1.26, alias `CookieLoggerInterface` to a logger that does not flush the application entity manager).

### Added

- `doctrine.entity_manager` (default null = the default entity manager): name of the Doctrine entity manager the bundle entities are mapped on. It replaces the ignored `doctrine.connection`.
  - The bundle mapping is registered on that manager only: a compiler pass removes it from every other manager, including a default manager with `auto_mapping: true` (the Flex default), and the container build fails with a clear message when the named manager does not exist or does not map the entities.
  - The logger and the four repositories resolve the bundle entities to that manager explicitly (a `ManagerRegistry` decorator, `nowo_cookie_consent.manager_registry`), the schema probe uses its connection and the admin controllers receive it; nothing relies on `getManagerForClass()` of the host registry.

### Fixed

- `doctrine.connection` deprecation message now points to `doctrine.entity_manager` (it said the bundle always uses the default entity manager).
- Worker mode without kernel reset (`FRANKENPHP_RESET_KERNEL=false`): covered by a 2,200-request test on one logger instance with two visitors (flat memory, no managed entities, no cross-visitor data). The registry decorator is stateless.

## [1.26.0] - 2026-11-10

Target: 1.26.0 (DDD P2). See [UPGRADING](UPGRADING.md#to-1260).

### Added

- `CookieCheckerInterface`, `CookieHandlerInterface` and `CookieLoggerInterface` (`Nowo\CookieConsentBundle\Cookie`),
  implemented by `CookieChecker`, `CookieHandler` and `CookieLogger` and aliased to them. The bundle's own services
  (form type, Twig extension, form and outdated-consent subscribers) now type-hint the interfaces, so aliasing one to
  a host service replaces it everywhere (e.g. the consent log in the host's audit store).
- `Nowo\CookieConsentBundle\Event\ConsentSavedEvent`, dispatched once per saved consent, after the cookies are set
  and, with `use_logger: true`, after the consent log rows are flushed (not dispatched when the log fails). Scalar
  payload: consent key, category choices, per-cookie choices, `logged`, `occurredAt`.

### Documentation

- USAGE: new section "Using it from a DDD / hexagonal application" (where the bundle sits in a hexagonal host, the ports, events and DTOs to build an anti-corruption layer on, and the known limitations).

## [1.25.0] - 2026-11-09

Target: 1.25.0 (owner decision JH-L1, 2026-11-09). See [UPGRADING](UPGRADING.md#to-1250).

### Added

- **Ask visitors again when a change needs new consent** (owner decision JH-L1): the profile settings (*Behavior*)
  ask *Ask visitors to consent again?* (Yes / No radios, nothing pre-selected) on every saved profile. Changing the
  `revision` label without answering refuses the save with a validation message; *No* (typos, wording) only updates
  the label; *Yes* (new purposes, categories or providers) stores the time of the request in the new nullable column
  `reconsent_required_at` of `dashboard_cookie_config`. *Yes* also works without changing the label. New profiles
  skip the question. The texts come from the bundle domain in all nine locales, also when a host relabels the form
  with its own `label_prefix`.
- A consent whose `Cookie_Consent` time (the UTC time it was saved; the cookie format is unchanged) is older than the
  active profile's `reconsent_required_at` counts as no consent everywhere the bundle reads consent:
  `CookieChecker::isCookieConsentSavedByUser()`, `isCategoryAllowedByUser()`, `isCookieAllowedByUser()` and
  `getGranularPreferences()` (only `required` stays allowed), so the Twig helpers `nowo_cookie_consent_is_saved()` /
  `nowo_cookie_consent_is_category_allowed()`, the banner open state (`data-nowo-open`), the embed decision and the
  preferences defaults follow. Previous choices are not pre-ticked: the preferences start from `allowed_by_default`
  like for a new visitor. The response also expires `Cookie_Consent`, `Cookie_Consent_Granular` and every
  `Cookie_Category_*` cookie (never on a `public` response, so a shared cache cannot store it), so scripts that read
  the category cookies see no consent either; `Cookie_Consent_Key` is kept. The next answer stores a fresh
  `Cookie_Consent` time and applies again.
- New: `CookieChecker::isConsentOutdated()`, `hasConsentCookie()`, `getConsentSavedAt()`; Twig
  `nowo_cookie_consent_is_outdated()`; `consent_outdated` in `nowo_cookie_consent_diagnostic_report()`;
  `CookieConsentConfig::getReconsentRequiredAt()` / `setReconsentRequiredAt()` / `requireReconsent()` /
  `isConsentOutdated()`; `reconsentRequiredAt` (UTC ISO-8601 or `null`) in the config API payload and
  `data-nowo-reconsent-required-at` on the modal (also applied from the API by `apply-config.ts`).
- The consent log records the profile `revision` the visitor answered in the new nullable column `consent_revision`
  of `dashboard_cookie_log` (`CookieConsentLog::getConsentRevision()`; `null` for older rows and without a database
  profile).

### Changed

- Consents saved before 1.25 stay valid: a profile's `reconsent_required_at` is `null` after the upgrade, so only a
  *Yes* answered after upgrading asks those visitors again. The `revision` help text (bundle, nine locales; demo `en`
  / `es`) describes the new question instead of "changing it does not ask visitors again".
- Schema: two nullable columns, no migration shipped (see UPGRADING). Hosts must add them before deploying 1.25.

### Fixed

- The JS runtime activated optional scripts and iframe placeholders at page load from pre-ticked checkboxes, before
  any answer (a new visitor, or one whose consent is outdated, with definitions stored as `allowed_by_default: true`),
  and after a reject it activated whatever was still ticked (audit JR-M1). The modal now prints
  `data-nowo-consent-saved` (from `nowo_cookie_consent_is_saved()`); at load only a valid saved consent activates
  optional categories (otherwise only `required`), and after an answer the categories follow the button: accept all
  every category, reject only `required`, Save what is ticked (`readAnsweredCategoriesFromModal()`).
- The outdated-consent cookie expiry runs in its own `kernel.response` listener
  (`CookieConsentOutdatedConsentSubscriber`, priority -900), after Symfony's `CacheAttributeListener` (-10), so
  responses made `public` or given `s-maxage` by `#[Cache]` never carry it (audit JR-L1).
- `reconsent_required_at` is built in UTC and stored with the DBAL type `nowo_utc_datetime_immutable`, so a non-UTC
  `date.timezone` cannot shift a value inside a DST gap by an hour (audit JR-L2).
- The consent log records the revision of the profile of the page the visitor answered on (new hidden
  `cookie_consent[page_route]` field), also with a dedicated `form_action` and route-targeted profiles (audit JR-L3).

## [1.24.0] - 2026-11-09

Target: 1.24.0 (owner decision JD-L6, CJEU Planet49). See [UPGRADING](UPGRADING.md#to-1240-target-allowed_by_default-defaults-to-false).

### Changed

- **`allowed_by_default` now defaults to `false`** (owner decision JD-L6): with a cookie inventory, the preferences
  step no longer opens with optional categories and cookies pre-ticked, so Save without touching anything records only
  the necessary category. The new default applies everywhere one is applied: the `CookieDefinition` property and its
  Doctrine column default (`options: {default: false}`, new rows only), the YAML `cookie_inventory` normaliser for
  entries without the key (an unparsable value also falls back to the default), the admin form for new definitions,
  and the fallback `CookieConsentType` uses for the initial cookie and category toggles. Required cookies (category
  `required`) stay on and disabled as before, and the normaliser keeps them allowed. Definitions already stored with
  `true` keep their value: nothing rewrites stored rows. Hosts that relied on the implicit `true` must set
  `allowed_by_default: true` (YAML) or tick *Allowed by default* (admin) explicitly. The demo seed now marks only
  `required` cookies as allowed by default (`functionality` and `preferences` used to be pre-ticked too).
- The admin help of the profile `revision` setting no longer claims that raising it asks visitors again: it is only
  printed as `data-nowo-revision` (audit JH-L1). Consents saved before 1.24 are kept. The Dutch, Italian, French and
  Portuguese help of *Allowed by default* (and of `revision`) were Spanish and are now translated (JH-I5).
- Demo: `symfony_csrf` is listed as a `required` cookie (JH-I9), and `make up` runs `assets:install public` so the
  modal assets load on a fresh clone (JH-I6, JD-I19).

### Fixed

- `cookie_inventory` entries accept `allowed_by_default` (alias `allowedByDefault`) in the bundle configuration: the
  tree used to reject the key with "Unrecognized option", so the documented YAML opt-in failed the container build
  (audit JH-M1). A value that is not a boolean now fails the build instead of silently becoming `false` (JH-I2).

## [1.23.0] - 2026-11-09

Target: 1.23.0 (MUX-151, mobile UX audit 2026-11-09). See [UPGRADING](UPGRADING.md#to-1230).

### Added

- Compact first layer on phones (below 640px): the intro is clamped to `--nowo-cc-intro-lines-phone` lines (default
  `3`, a host token) with a "Show more" / "Show less" toggle (`_intro_more.html.twig`, `intro-more.ts`,
  `aria-expanded` / `aria-controls`), shown only when the text is really cut. It is measured again when the banner
  step becomes active (a modal opened on the preferences step, then ×), when the intro box changes size
  (`ResizeObserver`) and once the web fonts are ready. The toggle uses the modal text colour (`--nowo-cc-primary`,
  at least 4.5:1 in every theme). The clamp applies only when the modal
  template has the toggle (`nowo-cookie-consent--intro-clamp`, set by the script), so an overridden template is never
  cut without a way to read the rest. Tighter insets on phones; with equal-weight buttons the reject and accept
  buttons share one row at the same size and the third action (Customize / Save) takes the row above, so the actions
  stay in view (one-step modal and the Tailwind template; the Bootstrap two-step banner keeps the 1.22 stacked
  full-width buttons, the same size for both, audit JD-L5). Translations `nowo_cookie_consent.intro_more` / `intro_less` (9 locales).

### Changed

- The modal inherits the host font: `font-family: var(--nowo-cc-font-family, var(--nowo-ui-font-family, inherit))`.
  `--nowo-cc-font-family` is no longer declared on the element (it was the system font stack), so a host value on
  `:root` now applies.
- The primary button of the default themes (`light`, `dark`, dark mode, and the host `data-theme` light / dark rules)
  reads the UiKit / brand tokens: `--nowo-ui-primary`, `--nowo-ui-primary-contrast`, `--nowo-ui-primary-hover`, with
  the former neutral colours as fallbacks (hover without UiKit: the primary colour mixed with 20% black instead of
  plain black). The named themes `dark-turquoise`, `light-funky` and `elegant-black` keep their own colours.
- Equal prominence (owner decision JD-L3, "both filled the same"): with equal-weight buttons, reject
  (`use_only_functional_cookies`) is drawn exactly like accept (`use_all_cookies`): the same filled primary tokens of
  the active theme (brand `--nowo-ui-primary` in the default themes, the theme colour in the named themes), the same
  weight, border, shadow, contrast and hover. Customize / Save keep the secondary style. Without equal-weight buttons
  the 1.22 styles stay. Same buttons, names and order; nothing recorded changes.
- Role classes on the consent buttons: `nowo-cookie-consent__btn--reject` (`use_only_functional_cookies`) and
  `nowo-cookie-consent__btn--accept` (`use_all_cookies`), printed by `CookieConsentType` in both templates. The
  equal-prominence CSS targets them, with `[name$='[use_only_functional_cookies]']` as a fallback for host templates
  that print the buttons themselves (the form renders `name="cookie_consent[…]"`, audit JD-M1).

### Fixed

- Remote configuration (`fetch_config_via_api`) now applies the accept, reject and save labels: the selectors matched
  the bare names `use_all_cookies` / `use_only_functional_cookies` / `save`, but the form renders
  `cookie_consent[…]` (audit JD-I15). They now match the role classes, then the prefixed and the bare names.

## [1.22.0] - 2026-11-08

Modal and bubble tokens, an open-state class on `<html>` and no inline `display` (Beacon override E6 / CC-1). Audit: Appendix IL, Pass.

### Added

- Modal and bubble tokens, read with today's values as fallbacks (never declared, so a host can set them on `:root`):
  `--nowo-cc-z-index`, `--nowo-cc-viewport-padding-top` / `-bottom`, `--nowo-cc-panel-max-height`,
  `--nowo-cc-box-max-width`, `--nowo-cc-bubble-z-index`, `--nowo-cc-bubble-offset-top` / `-bottom` / `-inline`,
  `--nowo-cc-bubble-shadow`, `--nowo-cc-bubble-icon-filter`. The dialog and panel cap follows the viewport paddings,
  so a host that reserves space for a fixed footer no longer cuts the modal header off.
- `nowo-cookie-consent-open` on `<html>` while the modal is open, and `--nowo-cc-bubble-display-while-open` (default
  `inline-flex`, visible as before; `none` hides the preferences bubble while the modal is open).

### Changed

- The CSS fallback (no Bootstrap modal) no longer writes an inline `display` on `#cookieconsent`: the open and closed
  states come from `.show` and the kit stylesheet only, so hosts need no `display: flex !important`. A server-rendered
  inline `display` is cleared on open and close. Client diagnostics report the computed `display`.

## [1.21.1] - 2026-11-07

### Security

- **Dev tooling**: raised the `pnpm.overrides` floor for `vite` from `>=6.4.3` to `>=6.4.4`, the first version patched for its two advisories. Resolved versions do not change (`vite` 8.3.5, `happy-dom` 21.0.4). `nowo-consent-modal.js` changes only in its build id, which hashes `pnpm-lock.yaml`.

## [1.21.0] - 2026-11-07

### Changed

- **Modal motion:** the rendered modal (`#cookieconsent.nowo-cookie-consent`; `#cc-main` is not rendered by the bundle) and its overlay open and close on UiKit's `--nowo-ui-motion-medium*`, `--nowo-ui-motion-scale` and easing tokens (own fallbacks: 200 ms in, 150 ms out, scale 0.98). The close after a saved consent waits for the fade before `.show` goes, with a timer if `transitionend` never fires. Reduced motion keeps an 80 ms fade with no movement; `html[data-motion="full"]` keeps the full effect. `disable_transitions` still turns it all off. No new `!important`.
- **Turbo:** running fades finish on `turbo:before-cache`, so that a cached page never holds a half-closed surface. Modal: audit finding HW-L5.
- **Development only, already on `master` since 1.20.3:** `dependabot.yml`, lock files, `@types/node`. Nothing reaches a host.

## [1.20.3] - 2026-10-30

Every admin form is a FormKit Type (REQ-TWIG-005 rule 11). See [UPGRADING](UPGRADING.md#to-1203).

### Changed

- **`DeleteCookieDefinitionType` is a FormKit Type**: it carries `#[FormKitConfig('cookie_consent')]` +
  `FormOptionsTrait` like the other admin forms, so every page form of the bundle is themed through the
  `nowo_form_kit.profiles.cookie_consent` profile. Its only field (the hidden CSRF token) is added as before: same
  form name (`delete_cookie_definition_<id>`), field name, id and markup.
- **Docs**: CONFIGURATION documents the `cookie_consent` FormKit profile and how a host overrides it.

## [1.20.2] - 2026-10-30

Bundle routes are opt-in again on Symfony >= 7.3 (REQ-SF-004 rule 7). See [UPGRADING](UPGRADING.md#to-1202).

### Fixed

- **Bundle routes registered without being imported (REQ-SF-004 rule 7).** On Symfony >= 7.3 every autoconfigured `#[Route]` controller gets the `routing.controller` tag, so a host whose `config/routes.yaml` holds the default `controllers: { resource: routing.controllers }` loaded the consent routes (`/cookie_consent`, `/cookie-consent/config`) and the admin routes without importing `@NowoCookieConsentBundle/Resources/config/routing.yaml` (the admin pages stayed behind the bundle access subscriber). The controllers are no longer autoconfigured; their `controller.service_arguments` / `container.service_subscriber` tags are explicit, and the routes exist only where the host imports `routing.yaml`. Regression test with a kernel that only loads `routing.controllers`.

## [1.20.1] - 2026-10-28

Dependency update

### Changed

- **Dependencies updated** within their constraints: Doctrine bundle 2.19.2, NowoFormKitBundle 2.14.0, PHPStan 2.3.3, Rector 2.8.1 (development); the JavaScript lock file, which also clears the two Dependabot alerts on development packages (source-map-js, @vitest/mocker). No change in the bundle's behaviour or configuration.

## [1.20.0] - 2026-10-28

Tab icons (NowoUiKitBundle 2.17)

### Added

- **Tab icons**: the admin area tabs (Settings, Cookie inventory) and the profile settings section tabs carry an icon
  (UiKit 2.17 `icon`, Tabler names), so they follow the host's tab style (`data-tab-style` on `<html>`: text, icon and
  text, or icon only). Without that attribute the tabs look as before. Icons need NowoUiKitBundle **2.17** or later;
  older 2.x versions ignore them.

## [1.19.5] - 2026-10-28

Security: new visitors get a random (unguessable) consent key instead of uniqid(). See [UPGRADING](UPGRADING.md#to-1195).

### Security

- **Unguessable consent key.** A new visitor's consent key (stored in the consent cookie and in every
  `CookieConsentLog` row) fell back to `uniqid('', true)`, which is derived from the clock and can be guessed. It is now
  128 random bits (`bin2hex(random_bytes(16))`). Existing keys are unchanged.

## [1.19.4] - 2026-10-26

Forms in the bundle views are Symfony Form Types rendered with form_start / child loop / form_end, no raw form controls (REQ-TWIG-005). See [UPGRADING](UPGRADING.md#to-1194).

### Changed

- Demo: the reset-consent, delete cookie definition, delete profile copy and delete profile buttons of both demos (`symfony8`, `symfony8-tailwind`) render FormKit `CsrfOnlyType` forms (`form_start` / child loop / `form_end`, same `_token` token ids; reset consent is now CSRF-protected) and the demo controllers validate the submitted Form (REQ-TWIG-005).
- The two checkbox form themes document that they are the allowlisted REQ-TWIG-005 "Form themes" exception (comment only).

### Added

- `make check-no-raw-html-form` now runs in `release-check` (REQ-TWIG-005), with an explicit allowlist for the two form-theme files.

## [1.19.3] - 2026-10-25

Consent is saved again with stateless CSRF (submit token id) and with doctrine.table_prefix (cold-start probe). See [UPGRADING](UPGRADING.md#to-1193).

### Fixed

- **Consent was never saved with stateless CSRF.** `CookieConsentType` had no `csrf_token_id`, so the token fell back
  to the form name `cookie_consent`: `framework.form.csrf_protection.token_id` only applies to the application's own
  form types, and `cookie_consent` is not in `stateless_token_ids`. Accept / reject / save returned 200 with the form
  error "The CSRF token is invalid" and no `Cookie_Consent` cookie. The form now uses the `submit` token id
  (`CookieConsentType::CSRF_TOKEN_ID`, in the default `stateless_token_ids`; still a valid session token id when CSRF
  is not stateless).
- **Consent was never saved with `doctrine.table_prefix`.** The cold-start probe (`CookieConsentSchemaReadySubscriber`,
  1.8.0) looked for `dashboard_cookie_config` without the configured prefix, so every request was flagged "schema not
  ready" and the consent form handler skipped saving. The probe now checks `<table_prefix>dashboard_cookie_config`.
  The demo functional and Playwright tests assert `Cookie_Consent` is set after accept / reject / save.

## [1.19.2] - 2026-10-25

Reproducible consent modal script (build id instead of build time) and a read-only validate-phpdoc. See [UPGRADING](UPGRADING.md#to-1192).

### Changed

- **Assets:** `nowo-consent-modal.js` is now reproducible. Instead of the build time, the bundle logger prints a build id: a hash of the TypeScript/CSS sources and `pnpm-lock.yaml`. Rebuilding unchanged sources (`make assets`, `make release-check`) no longer rewrites the committed script. The console line changes from `script loaded, build time: <ISO date>` to `script loaded, build: <id>`.
- **Developer tooling (REQ-CS-001):** `make validate-phpdoc` (`.scripts/complete-public-phpdoc.php`) is now read-only. It fails when a class or public method in `src/` has no PHPDoc block. Before, it added `@return` tags that only repeated the native type, `cs-fix` (`no_superfluous_phpdoc_tags`) removed them again, and `release-check` left 30 files modified. Added the missing docblocks on `SystemClock`, `CookieConsentConfigRuntimeCacheListener`, `DeleteCookieDefinitionType`, `CookieDefinitionType::__construct()` and `AbstractCookieConsentConfigSettingsType`.
- **Developer tooling (REQ-MAKE-002):** `make release-check` runs the full REQ-MAKE-002 chain in order (ensure-up, co-author and open-PR gates, check-twig-extra, validate-translations, assets, composer-sync, cs-fix, cs-check, rector-dry, phpstan, igor, validate-phpdoc, test-coverage, demo release-check, test-ts); the demo release-check now runs before test-ts. New `make check-no-raw-html-form` target (`.scripts/check-no-raw-html-form.sh`, REQ-TWIG-005); it joins the chain once the remaining raw form markup in the demos is migrated.

## [1.19.1] - 2026-10-24

Bundle views render form bodies through the child loop (REQ-TWIG-003). See [UPGRADING](UPGRADING.md#to-1191).

### Changed

- **Consent modal (REQ-TWIG-003):** `cookie_consent.html.twig` and `cookie_consent.tailwind.html.twig` keep their custom layout (buttons placed by name in the banner / preferences steps, categories grouped by `preference_sections`, rule 3) and end with a child loop that renders every child the layout did not place (the CSRF token, host extensions), followed by `form_end(form)` instead of an explicit `_token` widget and `render_rest: false`. `_preference_sections.html.twig` skips children already rendered and, when preference sections are configured, marks the categories no section lists and the per-cookie toggles no category table showed as rendered, so they stay hidden as before. The rendered markup is unchanged.
- **Demo (REQ-TWIG-003):** both demos (`symfony8`, `symfony8-tailwind`) render `demo/config/settings`, `demo/config/_form` and `demo/cookies/form` through the child loop (`form_row(child)`) instead of one `form_row(form.x)` per field; the settings sections open at the first field of each section, the cookie definition grid keeps its custom layout (rule 3) and translations keep the locale tabs.

### Fixed

- **Consent modal:** with granular cookie selection and no preference sections, the modal no longer fails with "Field cookies has already been rendered" (`_preference_sections.html.twig` now skips children the category tables already rendered).

## [1.19.0] - 2026-10-21

@final public services, injected form factory, PHP 8.5 demos, coverage and translation gates. See [UPGRADING](UPGRADING.md#to-1190).

### Changed

- Services, controllers, form types, the Twig extension and the DI classes that are not extension points are marked `@final` (real `final` in 2.0); `CookieConsentConfigFullSettingsType` (extended by the settings form) and the bundle class stay open (REQ-PHP-001). See [UPGRADING](UPGRADING.md).
- `CookieDefinitionAdminController` receives the form factory through its constructor (autowired) instead of `$this->container->get('form.factory')` (REQ-SF-003).
- Demos build on `dunglas/frankenphp:1-php8.5-alpine`, the newest PHP allowed by `require.php` (REQ-DEMO-010).
- `make test-coverage` prints the PHPUnit text summary, publishes `coverage-php.txt` and fails under 99% lines (`coverage-check` is now an alias); `release-check` starts with `ensure-up` and runs `validate-translations`, which now checks key parity against `en` (REQ-MAKE-002, REQ-MAKE-004, REQ-TEST-008).
- README and badge publish the measured PHP and TypeScript coverage (REQ-TEST-003, REQ-TEST-007); the release security checklist gains the AI security audit item (REQ-SEC-002); the co-author check accepts git worktrees.

## [1.18.2] - 2026-10-20

Dependency refresh (bundle and demos), php-cs-fixer ParallelConfig(2). See [UPGRADING](UPGRADING.md#to-1182).

### Changed

- Dependencies refreshed (Composer and pnpm/npm lock files of the bundle and its demos, campaign 2026-10-19); shipped assets rebuilt.
- `.php-cs-fixer.dist.php`: `new ParallelConfig(2)` (REQ-CS-001).

## [1.18.1] - 2026-10-20

Documentation: wave-1 REQ compliance (README, CONTRIBUTING, issue templates, Spec Kit inventory). See [UPGRADING](UPGRADING.md#to-1181).

### Documentation

- Documentation: wave-1 REQ compliance — canonical issue templates, README documentation list order (PSR under Additional documentation), CONTRIBUTING Cursor Agent queue settings (REQ-IDE-006) and Code of Conduct link, tables of contents on long docs, demo README links DEMO-FRANKENPHP, commented demo `.env.example`, Spec Kit inventory refresh after the UiKit admin migration (136/136).

## [1.18.0] - 2026-10-19

Cookie definition translations as fixed locale tabs (one per enabled locale; other locales kept read-only); bubble icon allow-list docs. See [UPGRADING](UPGRADING.md#to-1180).

### Changed

- **Cookie definition translations as locale tabs** (breaking for template overrides and posted field names): the
  add / delete rows table with a free-text locale is replaced by one fixed tab per enabled locale
  (`nowo_cookie_consent.enabled_locales`, default locale first) through the FormKit `locale_tabs` include (entries
  mode) and the UiKit `locale_tabs` partial. `CookieDefinitionType::translations` is unmapped and keyed by locale
  (`cookie_definition[translations][es][provider]`); on submit a filled tab adds its translation, an emptied tab
  (no provider, no purpose) removes it, and translations of locales that are not enabled are never touched (listed
  read-only under the tabs). New options `enabled_locales` (default: the locale resolver's list) and `default_locale`.
- `CookieDefinition::$translations` is indexed by locale (`indexBy: 'locale'`, no schema change) so validation errors
  map to the field in its tab; `addTranslation()` keys a translation by its locale.
- The admin controller no longer attaches a blank translation for the request locale on new / edit.
- Requires `nowo-tech/form-kit-bundle` **^2.13** (was ^2.9) and `nowo-tech/ui-kit-bundle` **^2.5.1** (was ^2.2).
- Demos: the host cookie form of both demos uses the same include; e2e test and the `admin-cookie-definition-form` screenshot updated.

### Added

- Translation keys `nowo_cookie_consent.admin.cookie_definition.fields.translations_help` and `.other_translations`
  in every shipped locale.

### Removed

- Template `admin/cookie_definition/_translations_table.html.twig` (replaced by `_translations_tabs.html.twig`).

### Documentation

- CONFIGURATION "Bubble icon allow-list": every SVG / HTML element and attribute `preferences_bubble_icon` keeps, what is rejected (filters such as `feDropShadow`, `img`, `foreignObject`, external `href` / `url()`) or silently dropped (`style`, `filter`, unknown attributes), and an example converting an `<img>` icon to inline SVG. A unit test keeps the table in sync with the sanitizer.

## [1.17.0] - 2026-10-18

Config `privacy_route` fallback for the privacy link of the modal; profile copy in the locale of the URL; the modal
no longer depends on the host Tailwind build; "allowed by default" check row. See [UPGRADING](UPGRADING.md#to-1170).

### Added

- `nowo_cookie_consent.privacy_route` (default `null`): route name the modal links as the privacy policy when the
  profile translation `nowo_cookie_consent.privacy_route` is empty (database profile or YAML catalogue). The profile
  value still wins. Used by the server-rendered modal (both themes) and the config API payload (`privacyRoute`);
  container parameter `nowo_cookie_consent.privacy_route`; Twig function `nowo_cookie_consent_privacy_route()`.
  LegalKitBundle sets it to `legal_privacy` unless the host does (one line instead of a translation edit per host).

### Fixed

- The database profile copy is resolved after Symfony's `LocaleListener`: `CookieConsentConfigTranslationSubscriber`
  ran at `kernel.request` priority 19, before the locale of `/{_locale}/…` was applied (16), so `/en/…` on an
  application whose default locale is `es` showed the Spanish profile copy mixed with English bundle strings. It now
  runs at priority 15 (real-kernel regression test with a prefixed non-default locale).
- The Tailwind modal no longer needs the host Tailwind build to scan the bundle views: the bundle stylesheet hides the
  closed modal (`.nowo-cookie-consent:not(.show)`) and positions the overlay (`fixed`, `inset: 0`, padding, dialog
  width) itself instead of relying on the `hidden` / `fixed` / `inset-0` / `p-4` / `max-w-4xl` utilities.
- Admin "new / edit cookie" form: the "allowed by default" checkbox and its label share one check row (the label
  wrapped under the checkbox with some host form themes); help and errors stay below.

## [1.16.3] - 2026-10-18

Enabled locales accept %parameters% and env vars (no compile error with a parameter). See [UPGRADING](UPGRADING.md#to-1163).

### Fixed

- `enabled_locales` given as a container parameter or env var (`'%kernel.enabled_locales%'`, `'%app.locales%'`,
  `'%env(json:APP_LOCALES)%'`) no longer breaks the container build ("Expected array, but got string"): `prepend()`
  processed the whole raw host config, where the parameter is still a string (and `kernel.enabled_locales` is not
  defined yet), and the node only accepted a literal list. `prepend()` now processes only the `web_ui` node (so any
  list option may be a build-time parameter), `enabled_locales` accepts a list or a parameter / env placeholder, and
  an env var is read at runtime by the locale resolver. See [CONFIGURATION](CONFIGURATION.md#locale-detection).

[1.16.3]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.16.3

## [1.16.2] - 2026-10-18

Requires UiKit ^2.2; locale and route-pattern placeholders are translated keys. See [UPGRADING](UPGRADING.md#to-1162).

### Changed

- Requires `nowo-tech/ui-kit-bundle` **^2.2** (default-theme polish: table header hierarchy, striped rows, subtle
  badges, secondary-level section tabs under the area nav, solid destructive confirm button with a close button). See
  [UPGRADING](UPGRADING.md#to-1162).

### Removed

- The inventory's scoped `flex-wrap: nowrap` rule for the edit / delete row actions
  (`nowo-cookie-consent-admin.css`): UiKit 2.2 keeps row actions on one line in every list (`width: 1%;
  white-space: nowrap` actions column).

### Fixed

- **Missing messages (profiler):** literal placeholders were looked up as messages of `NowoCookieConsentBundle` by
  the form theme: the translation locale example (`en`) and the route-pattern examples of the settings forms
  (`admin_*` / `cookie_consent_*`, `home` / `admin_*`). They are catalogue keys now
  (`nowo_cookie_consent.admin.cookie_definition.fields.locale_placeholder`,
  `nowo_cookie_consent.admin.config.settings.fields.route_patterns_placeholder`, `…auto_show_routes_placeholder`;
  9 locales), translated once by the theme. The `route_patterns_placeholder` / `auto_show_routes_placeholder` form
  options now default to those keys (a custom value is translated in the form domain, like any placeholder). A
  contract test renders every admin page with a `DataCollectorTranslator` and asserts no missing message.

### Demo

- The host layouts print the UiKit runtimes through the UiKit `scripts` partial; the Tailwind demo themes
  `btn_danger_solid` (danger confirm buttons) next to `btn_danger`.

[1.16.2]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.16.2

## [1.16.1] - 2026-10-18

Readable dark preferences modal (full token sets, accent save button), cookie definition form grid and translations table, one-line inventory rows; demo fixes. See [UPGRADING](UPGRADING.md#to-1161).

UI polish after the UiKit page-contract migration: readable dark preferences modal, cookie definition form and inventory list layout, demo fixes.

### Fixed

- **Preferences modal, dark themes:** with `dark-turquoise` and `elegant-black` the category headers inherited the light-theme pastel tints (white titles on pastel backgrounds, unreadable) and the footer the light grey strip. Both themes now declare the full token set: dark tints of the category hues (`--nowo-cc-card-*`), footer on the modal surface (`--nowo-cc-footer-bg: var(--nowo-cc-bg)`, also for `dark` / dark mode), separators, link and button hover tokens, a visible read-only toggle track. The base category tints derive from `--nowo-cc-category-block-bg` / `-border`, so a theme that only sets the block tokens stays coherent.
- **Preferences modal:** "Save preferences", the only action of the two-step preferences step, renders as the primary (accent) button instead of the secondary one (Bootstrap and Tailwind templates; class `nowo-cookie-consent__btn--save`). The scroll area keeps 1.5rem of bottom padding and a scroll padding so the last category / cookie row is not cut at the footer edge; cookie names in the cookie table use the theme text colour.
- **Cookie definition form:** the translations collection carried the input class (`nowo-ui-input`, capped at 20rem) and rendered one numbered fieldset per entry (`0`, `1`, …) with narrow inputs and tiny textareas.
- **Cookie inventory:** edit / delete row actions stacked vertically, short cells (name, category, duration, default) wrapped, long purposes made every row tall.

### Changed

- **Cookie definition form layout:** scalar fields in a two-column grid (one column on narrow screens), the translations as a full-width table — one row per locale with the locale as the row header, provider and purpose (readable textarea), per-row `aria-label`s and errors under each widget (`admin/cookie_definition/_translations_table.html.twig`). Form names, CSRF token and validation are unchanged.
- **Seeded `cookie_consent` FormKit profile:** text controls use the UiKit 2.1 `input_full` slot (`nowo-ui-input nowo-ui-input--full`) instead of `nowo-ui-input`; the collection wrapper gets no input classes. Hosts that define their own `nowo_form_kit.profiles.cookie_consent` are not affected.
- **Cookie inventory list:** the name uses the UiKit `code` slot; name, category, duration and default do not wrap; the purpose is clamped to two lines with the full text in `title`.
- The admin list and form pages link `bundles/nowocookieconsent/nowo-cookie-consent-admin.css` (layout of the bundle's own data blocks; reads UiKit tokens) in `nowo_ui_styles` — run `assets:install` after upgrading.
- **Demo:** the intro and legal texts say MySQL (the demos run MySQL 8.4, not SQLite); in dev the banner and the preferences bubble sit above the open WebProfiler toolbar; smaller blocked-iframe placeholder; `list_page_size: 10`. New e2e checks: dark-turquoise preferences contrast / footer / accent, inventory row layout, cookie form grid + translations table with a validation and save round-trip.

[1.16.1]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.16.1

## [1.16.0] - 2026-10-18

Admin UI on the UiKit 2.1 standard page contract (REQ-UI-003): list, form and settings scaffolds, area navigation in the page header, one host theme; `web_ui.chrome` bridged into `nowo_ui_kit.theme.bundles`. Validation errors instead of 500 on empty cookie fields; unique row delete forms; correct list pagination. See [UPGRADING](UPGRADING.md#to-1160).

### Added

- **UiKit 2.x page contract (REQ-UI-003):** the admin pages extend the UiKit scaffolds — cookie inventory → `page/list`, cookie definition → `page/form`, profile settings → `page/settings` — and the controllers pass UiKit view models built by the new `Admin\AdminPageFactory`. Page header, area and section tabs, table, row actions, delete confirm dialogs, pagination, empty state, form frame and flashes are painted by the UiKit theme slots, so `nowo_ui_kit.theme` themes them together with every other Nowo bundle. See [TEMPLATES.md](TEMPLATES.md).
- `web_ui.templates.<page>` (`cookie_definition_index`, `cookie_definition_form`, `settings`): per-page template override.
- `docs/TEMPLATES.md` (page → scaffold, data blocks, view-model fields) and a contract test (`PageContractTest`, UiKit `PageContractTestCase`) plus real-kernel tests of the admin pages.
- **Area navigation on the UiKit 2.1 contract:** Settings | Cookie inventory is the page header's `PageHeader::$tabs` (`View\AreaNav`, `<nav data-turbo="false">` as in 1.x), rendered by the UiKit page header; `Admin\CookieConsentAreaNavProvider` publishes it to the UiKit area-nav registry (area `cookie_consent`) for DashboardMenu / host menus, and the page headers read it from the registry (a host provider can replace or drop the tabs).
- Admin screenshots (`admin-cookie-definitions`, `admin-cookie-definition-form`, `admin-settings`) in the docs.

### Changed

- **Template contract** — see [UPGRADING](UPGRADING.md#template-contract-116): the admin page templates were rewritten on the scaffolds (their 1.x `nowo_cookie_consent_admin_*` chrome blocks, `…_area_nav` included, are gone); `web_ui.layout_template` defaults to `null` (UiKit `nowo_ui_kit.layouts.admin`) and must render the UiKit canonical blocks; the controllers pass `page` (view model, area navigation in `page.header.tabs`) next to the 1.x variables (`page` is no longer the page number). The area tabs now sit inside the UiKit page header, below the title row (1.x: above the header).
- Removed the local chrome: `admin/layout.html.twig` (Bootstrap from a CDN), `admin/base.html.twig`, `admin/_pagination.html.twig`, `admin/_tabs.html.twig`, `admin/_chrome.html.twig`, `admin/cookie_definition/_table.html.twig`, `admin/config/_settings_section_tabs.html.twig` and the `admin/cookie_definition/layout.html.twig` / `admin/config/layout.html.twig` aliases. No admin template loads CSS or JS from a CDN.
- The admin forms no longer force `bootstrap_5_layout.html.twig`: they use the host form theme (`twig.form_themes`).
- The seeded `cookie_consent` FormKit profile sets `auto_help: false` (the bundle ships no `{form}.{field}.help` keys: they rendered raw on the cookie definition form) and no longer adds `mb-2` to every row; `nowo-tech/form-kit-bundle` ^2.9. `FormKitPlaceholders` stays (explicit-placeholder handling the profile cannot express).
- No framework utility classes in bundle markup / form types (`DeleteCookieDefinitionType` lost `d-inline`, the bubble icon textarea `font-monospace`).
- `nowo-tech/ui-kit-bundle` ^2.1 (area navigation, per-page form themes and per-bundle page-type theme exceptions; the 2.0-based pre-release templates overrode `nowo_ui_page_header` for the tabs and `nowo_ui_content` for the form theme — no page overrides them now, and the `nowo_cookie_consent_admin_area_nav` block and the `area_nav` context variable of the pre-release are gone).
- The deprecated `web_ui.chrome.templates.form_theme` reaches the admin forms as `FormPage` / `SettingsSection::$formThemes`; the one-page `web_ui.chrome` keys are bridged per page type (`page_header` → list, `page_header_form` → form, `form_actions` → form, `settings_actions` → settings: `theme.bundles.NowoCookieConsentBundle.pages.<type>`) instead of one key winning over the other.
- Removed the unused translation keys `nowo_cookie_consent.admin.layout.title`, `admin.pagination.*` and `admin.config.settings.section_tabs_label`; added `nowo_cookie_consent.admin.config.settings.lead` (all locales).

### Fixed

- **Cookie inventory pagination:** `CookieDefinitionRepository::findByConfigOrderedPaginated()` fetch-joins the translations, so `setMaxResults()` limited SQL rows instead of definitions (a page of 20 showed 3 cookies when each had 9 translations). It now pages through Doctrine's `Paginator`.
- **Cookie definition form:** submitting an empty name (or an empty category, party or translation locale) reached the non-nullable entity setters and answered 500 (`setName(null)` TypeError). Empty text fields now map to `''` / `0` (`empty_data`, choices through a model transformer) and the entities carry validation constraints (`NotBlank` on name, category, party and translation locale; `Length` matching the columns; `Valid` on the translations), so the form is re-rendered with the errors (422). `symfony/validator` is now an explicit requirement (it already came with FormKit).
- **Duplicate DOM ids in the cookie list:** every row delete form was named `delete_cookie_definition`, so the hidden `_token` inputs of the confirm dialogs shared one id. Each row form is now `delete_cookie_definition_<id>`; the delete action reads that payload and still accepts the 1.x `delete_cookie_definition[_token]` and a top-level `_token`.

### Deprecated

- `web_ui.chrome` (`classes`, `attributes`, `templates`, `page_title_tag`, `row_actions_display`) and the `Admin\AdminChrome` class: the class and attribute maps and the `tabs` / `pagination` partials are bridged into `nowo_ui_kit.theme.bundles.NowoCookieConsentBundle`; `templates.form_theme|form_fields|styles_after` and `row_actions_display` are still applied; `page_title_tag` is ignored. Removed in 2.0.
- `web_ui.css_framework` and `web_ui.icon_set` (default now `null`): set `nowo_ui_kit.css_framework` / `icon_set`. When set they still seed UiKit.
- Twig globals `nowo_cookie_consent_layout_template`, `nowo_cookie_consent_css_framework`, `nowo_cookie_consent_icon_set` (no longer read by the bundle).
- `admin/_admin_area_nav.html.twig` (no longer used by the pages; renders the area-nav registry's navigation for 1.x host templates).

[1.16.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.16.0

## [1.15.2] - 2026-10-13

### Fixed

- **Container compilation (regression in 1.15.1):** `cache:clear` failed in every real application with `Invalid service "Nowo\CookieConsentBundle\EventSubscriber\CookieConsentAdminAccessSubscriber": the class is not set.` `CookieConsentSecurityPass` replaced the `container.excluded` placeholder with a definition registered without a class, and the pass runs after `ResolveClassPass`. The subscriber definition now sets its class, arguments and `kernel.event_subscriber` tag explicitly. A regression test boots a real kernel (FrameworkBundle + the bundle, with and without SecurityBundle) and asserts the subscriber listens to `kernel.controller`; `symfony/security-bundle` is now a dev dependency for that test.
- **Modal toggles:** `--nowo-cc-toggle-on-knob-bg` was read but never declared, so in themed modals a switched-on toggle drew its knob in the same dark colour as the track (knob invisible). It is now declared (white by default, the theme background in dark themes) and the checked icon in dark themes uses the track colour so it stays visible on the knob. A TS test now fails on any `var(--nowo-cc-*)` that the stylesheet never declares.
- **Admin forms:** the overlay checkbox (`disablePageInteraction`) rendered two `id` attributes (a hard-coded `attr.id`); all admin fields carried raw FormKit `{form}.{field}.placeholder` keys (visible on the profile name / priority / revision / bubble icon inputs) and explicit placeholders lost against them, so optional position selects showed an empty option instead of "Not applicable"; the seeded `cookie_consent` FormKit profile repeated `form-check-input` / `form-select` / `form-control` and the `.form-check` row wrapper that `bootstrap_5_layout` already adds (doubled classes, nested `.form-check`). Fields now only get placeholders the form type sets explicitly, and the profile leaves those classes to the form theme.

### Changed

- **CI:** every matrix cell (and the coverage job) now pins `symfony/security-bundle` to the cell's Symfony version, so Symfony 8.1 cells resolve again; the real-kernel test (`AdminAccessSubscriberKernelTest`) enables Doctrine native lazy objects on PHP 8.4+ with DoctrineBundle 2.x, fixing the "Symfony LazyGhost is not available" errors in the Symfony 7.4 / PHP 8.4–8.5 cells. Tests/CI only, no runtime change.

## [1.15.1] - 2026-10-13

### Security

- `CookieConsentAdminAccessSubscriber` is now actually registered in real applications: the `services.yaml` exclusion of the class leaves an abstract `container.excluded` placeholder definition, which made `CookieConsentSecurityPass` skip the registration. As a result `security.access_roles` / custom access checkers were never enforced on admin routes by the bundle, and the 1.14.0 "404 when `web_ui.enabled: false`" guard did not apply. Only a host-defined (non-excluded) subscriber definition now short-circuits the pass.

## [1.15.0] - 2026-10-13

### Fixed

- Catalan (`ca`) and Polish (`pl`) catalogues were missing 128 of the English keys (banner "Customize"/"Always enabled"/usage text, manage link, preferences bubble label, inventory columns, admin settings fields and choices); they are now fully translated. A new key-parity test fails when any shipped locale drifts from `en`.

### Changed

- Symfony requirement raised to `^7.4 || ^8.0` (FormKitBundle ^2 already required 7.4, so 6.x/7.0–7.3 never resolved); the Symfony 7.0 CI cell is dropped and the coverage job runs on 7.4. `ext-dom` is now declared (used by the preferences bubble icon sanitizer).
- `docs/CONFIGURATION.md` gains a full configuration reference, including the previously undocumented `dark_mode_enabled`, `disable_transitions`, `open_preferences_modal`, `manage_iframe_placeholders`, `route_targeting_mode`, `target_routes` and `preference_sections`.
- Dev: vitest and `@vitest/coverage-v8` upgraded to 4.1 (lockfile no longer contains the vulnerable vite/postcss/brace-expansion versions flagged by Dependabot).

### Deprecated

- `doctrine.connection` and `web_ui.path_prefix` were never used by the bundle; setting them now triggers a deprecation (since 1.15) and they will be removed in 2.0. Entities always use the default entity manager; move the admin routes with the `prefix` of the routes import.

## [1.14.0] - 2026-10-13

### Security

- Admin routes are no longer reachable when `web_ui.enabled: false`: `CookieConsentAdminAccessSubscriber` is now always registered and answers admin routes with 404 when the web UI is disabled (previously the controllers stayed routed with no access check).
- `preferences_bubble_icon` (YAML and per-profile admin setting, rendered with `|raw` on every public page) is now sanitized with a strict allowlist: well-formed inline SVG or simple inline HTML (`span`, `i`, `b`, `strong`, `em`, `small`) re-serialized from the DOM. Payloads such as `<svg/onload=…>`, `<img/src=x/onerror=…>` or entity-encoded `javascript:` are rejected; stored values are re-sanitized at render time (unsafe ones fall back to the default icon) and invalid YAML values fail container compilation.
- Consent log IPv6 addresses are now anonymized (only the first 48 bits are kept); they were previously stored unchanged.

### Fixed

- Deleting a cookie definition from the admin list always returned 403: the controller now reads the CSRF token posted by the rendered form (`delete_cookie_definition[_token]`); a top-level `_token` is still accepted for custom templates.

## [1.13.1] - 2026-10-13

### Changed

- CI: GitHub Actions aligned with the org baseline (`actions/checkout` v7, `codecov/codecov-action` v7, `actions/cache` v6).

### Dependencies

- `doctrine/orm` 3.7.4 → 3.7.5 (development lock; #69).
- `nowo-tech/ui-kit-bundle` 1.9.1 → 1.11.0 (development lock; #72).
- `vite` 8.3.2 → 8.3.4 (frontend tooling; #74).
- `@types/node` 26.6.4 → 26.6.5, `happy-dom` 20.14.5 → 20.14.6 (frontend tooling) and `nowo-tech/form-kit-bundle` 2.6.0 → 2.8.0 (development lock), applied locally to close #70, #71 and #73.

### Fixed

- **Shipped asset:** `src/Resources/public/nowo-consent-modal.js` rebuilt with the refreshed toolchain (equivalent output; no behaviour change).

## [1.13.0] - 2026-10-13

Admin chrome hooks so hosts can theme the admin Web UI without forking pages (spec [`002-admin-chrome-hooks`](../specs/002-admin-chrome-hooks/spec.md)). Default output is unchanged (golden-tested against the 1.12.0 markup).

### Added

- **`web_ui.chrome`** config subtree (Twig global `nowo_cookie_consent_admin_chrome`, resolved by `Nowo\CookieConsentBundle\Admin\AdminChrome`):
  - `classes` — CSS class map per element (page header/title/intro, area nav + section tabs, table panel/wrap/table/cells, empty state, form + settings panels/bodies/actions, section title/lead, buttons, confirm buttons, pagination). `~` keeps the UiKit macro default for the configured `css_framework`; an empty string on `form_panel_body` / `settings_panel_body` drops the inner wrapper.
  - `attributes` — extra HTML attributes per element (e.g. `data-testid`).
  - `templates` — partial paths: `tabs` (area + section tabs, default `admin/_tabs.html.twig`), `pagination` (receives `page`, `pages`, `total`, `page_size`, `item_count`, `framework`), `form_theme` (`~` = app default theme), `form_fields` (host partial receiving `{form}`), `styles_after` (included after the UiKit stylesheet in `admin/base.html.twig`).
  - `page_title_tag` (`h1`…`h6` / `none`) and `row_actions_display` (`text` / `icon` / `icon_text` / `inherit` = `nowo_ui_kit.row_actions_display`).
  - Unknown keys fail at container compile time.
- **Twig blocks** on every admin page: `nowo_cookie_consent_admin_area_nav`, `_page_header`, `_page_title`, `_page_intro`, `_page_actions`, `_table_wrapper`, `_pagination`, `_section_tabs`, `_settings_section`, `_section_header`, `_form_wrapper`, `_form_body`, `_form_actions`; `_table.html.twig` adds `_table_head`, `_row_actions`, `_empty_state`; `base.html.twig` adds `_styles_after`.
- **`@!NowoCookieConsentBundle/…`** namespace always points at the shipped templates, so a host fork can extend the original and override one block.
- Translation keys `nowo_cookie_consent.admin.pagination.label` (pagination `aria-label`, was hard-coded "Pagination") and `nowo_cookie_consent.admin.layout.title` (default admin layout `<title>`).

### Fixed

- Admin strings that rendered as raw keys in every locale now have translations: `cookie_definition.lead`, `form_lead`, `new_title`, `edit_title`. Catalan and Polish gain the full admin chrome set (tabs, settings sections, table, pagination).
- Row action "Edit" label now receives `%name%` (was rendered literally as "Edit %name%").
- `make validate-translations` (shell quoting + autoload).

### Changed

- Development: `composer.json` pins `config.platform.php` to 8.2.0 so the committed lock stays installable on the minimum PHP; CI overrides the platform per matrix cell.

## [1.12.0] - 2026-10-09

### Added

- **Performance (FrankenPHP worker):** `CookieConsentSchemaReadySubscriber` memoizes a positive "config table exists" probe per worker process for `schema_ready_cache_ttl` seconds (new option, default `60`, `0` = probe every request). The memo survives between requests (no `ResetInterface`), so anonymous public pages do no `information_schema` / `tablesExist()` probe after warm-up. A missing table is never memoized. Optional PSR-20 clock and `clearSchemaReadyMemo()`. Replaces host-side shims such as `CookieConsentSchemaReadyMemoSubscriber`.
- **CSP nonce (nowo-tech convention):** every `<script>` the bundle renders (modal / Tailwind modal loader, `_diagnostics_script.html.twig`, admin layout Bootstrap bundle, admin `nowo-ui-confirm.js`) carries `nonce` from the request attribute `csp_nonce` when present (`app.request` null-safe).
- **CSP nonce (JS):** the runtime-injected modal `<style>` copies the loader script nonce (`document.currentScript.nonce`, captured at evaluation), falling back to `<meta name="csp-nonce">` and then the first nonced `<script>`, so it survives `style-src-elem 'nonce-…'`. New `resolveCspNonce()` helper.

### Changed

- **CSP:** preferences bubble accent colour is emitted as `data-nowo-bubble-accent` and applied through CSSOM (`--nowo-cc-bubble-accent`) instead of an inline `style` attribute, so strict `style-src-attr` policies keep it.
- `_diagnostics_script.html.twig` tolerates a missing request (`app.request` null).

## [1.11.2] - 2026-10-09

### Dependencies

- `igor-php/igor-php` require-dev constraint bumped to `^0.10.0`; dev lock refreshed (`nowo-tech/ui-kit-bundle` 1.9.1, `nowo-tech/form-kit-bundle` 2.6.0, Symfony 7.4.20, PHPStan 2.3.1, Rector 2.7.0, `doctrine/orm` 3.7.3+).
- JS tooling: `vite` 8.3.2, `@types/node` 26.6.4 (rebuilt `nowo-consent-modal.js`, no behaviour change).
- Demos `symfony8` and `symfony8-tailwind`: Symfony 8.1.8, `doctrine/orm` 3.7.4, `doctrine/dbal` 4.5.0, Twig 3.30.0, `nowo-tech/ui-kit-bundle` 1.9.1, `nowo-tech/form-kit-bundle` 2.6.0.

[1.15.2]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.15.2
[1.15.1]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.15.1
[1.15.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.15.0
[1.14.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.14.0
[1.13.1]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.13.1
[1.13.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.13.0
[1.12.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.12.0
[1.11.2]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.11.2

## [1.11.1] - 2026-09-28

### Fixed

- **TLS / FrankenPHP:** `CookieHandler` now always emits consent cookies with the `Secure` flag and
  `SameSite=Lax` (and without the raw flag). Behind a TLS-terminating proxy, Symfony's `secure=null`
  ("auto") saw a plain HTTP request and omitted `Secure`, so browsers on `https://` dropped the cookies
  and the consent banner reappeared after refresh.
- Consent timestamp cookie value uses UTC ISO-8601 (`Y-m-d\TH:i:s\Z`) instead of locale-dependent `date('r')`.
- `CookieChecker` falls back to `RequestStack::getCurrentRequest()` when the main request is null
  (edge cases under worker / sub-request stacks).

[1.11.1]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.11.1

## [1.11.0] - 2026-09-28

### Security

- Empty `security.access_roles` is fail-closed (deny) unless `allow_unauthenticated` or a custom `access_checker` is set.

### Added

- **REQ-DEMO-013:** Playwright e2e under `demo/symfony8/e2e/` (`make test-e2e`), `demo-screenshots` target, and README gallery cropped to .nowo-cookie-consent (`docs/images/demo/overview.png`, `interaction.png`).

### Changed

- **Doctrine ORM SortDirection:** replace string `'ASC'`/`'DESC'` in `#[ORM\OrderBy]` and QueryBuilder `orderBy`/`addOrderBy` with `SortDirection::Ascending`/`Descending` (doctrine/orm deprecation, https://github.com/doctrine/orm/issues/11313); require `doctrine/orm` `^3.7` where applicable.

## [1.10.1] - 2026-09-27

### Added

- **REQ-CS-008:** `igor-php/igor-php` (require-dev only), root `igor.json`, Composer/`Makefile` `igor` target, and `release-check` wiring for FrankenPHP worker-state audit.

### Changed

- **Worker safety (Igor):** justified `// @igor-ignore` annotations and/or `ResetInterface` / request-scoped fixes so `make igor` passes on package `src/`.

[1.11.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.11.0
[1.10.1]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.10.1

## [1.10.0] - 2026-09-24

### Added

- **Twig:** `nowo_cookie_consent_trans(id, display_config = null)` returns the database profile copy of the current
  request for a consent message id and falls back to the `NowoCookieConsentBundle` translation domain.
- **FrankenPHP worker:** `CookieConsentRuntimeCacheResetSubscriber` (`kernel.request`, priority 4096, main requests only)
  clears the resolver, inventory and config repository memos at the start of every request, so they stay request-scoped
  even when the kernel is not reset between requests (`reset_kernel false` / scenario B).
- `LocaleResolver::normalize()` maps an arbitrary locale to an enabled locale.
- **Docs:** [FrankenPHP worker audit](FRANKENPHP-WORKER-AUDIT.md) (scenario A vs B; verdict viable under B).

### Fixed

- **FrankenPHP worker:** `CookieChecker` and `CookieLogger` no longer capture the main request in their constructor.
  In worker mode every visitor served by the same worker was evaluated against (and logged with the IP of) the first
  visitor's request. The granular preferences memo of `CookieChecker` was removed.
- **FrankenPHP worker:** database consent texts are no longer registered on the shared translator with
  `Translator::addResource()` on every request (unbounded memory growth, stale or ignored texts once the catalogue was
  loaded or cached). The bundled templates and the consent form buttons read them from the resolved profile instead.
- **FrankenPHP worker:** `CookieLogger` obtains the entity manager per call through `ManagerRegistry` (resetting it
  when a previous failure closed it) and detaches the consent log entities after flushing.
- The runtime cache listener also invalidates on `CookieConsentConfigTranslation`, `CookieDefinition` and
  `CookieDefinitionTranslation` changes and clears `CookieInventoryProvider`.
- `/cookie-consent/config` normalizes `?locale=` / `{_locale}` to an enabled locale, so arbitrary values no longer
  create translator catalogues.

[1.10.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.10.0

## [1.9.7] - 2026-08-29

### Added

- **FrankenPHP worker:** `CookieConsentConfigRepository`, `CookieConsentConfigResolver`, and
  `CookieInventoryProvider` implement `ResetInterface` so memoized lookups clear between worker
  requests (hosts no longer need a custom `CookieConsentWorkerCacheReset` shim).

[1.9.7]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.9.7

## [1.9.6] - 2026-08-24

### Changed

- Raise minimum PHP to **8.2** and sync README badge (REQ-SF-001).
- **Demos:** MySQL env policy in FrankenPHP stack (REQ-DEMO-011).
- **Docs:** PHP-FIG PSR evaluation (REQ-CS-007).

### Notes

- **No API or configuration changes** for integrators unless noted above.

[1.9.6]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.9.6

## [1.9.5] - 2026-08-21

### Added

- **`nowo_cookie_consent_render()`** Twig function and `CookieConsentModalRenderer`: embed the consent modal in the current request (no kernel sub-request). Prefer this over `{{ render(path('nowo_cookie_consent.show')) }}` in host layouts. Routes `nowo_cookie_consent.show` / `show_if_not_set` remain for ESI / legacy embeds.

[1.9.5]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.9.5

## [1.9.4] - 2026-08-20

### Security

- **Dev/demo frontend:** bump `vitest` to **^3.2.6**; pnpm overrides for `vite` ≥6.4.3, `postcss`, `nanoid`, `brace-expansion@>=4` (Dependabot High).

## [1.9.3] - 2026-08-19

### Security

- **CI:** run `composer audit --locked` after dependency install (REQ-SEC / P3).

## [1.9.2] - 2026-08-19

### Fixed

- **Consent profile lookups:** memoize `CookieConsentConfigRepository` enabled/default queries and `CookieConsentConfigResolver::resolve()` per request so the modal sub-request and Twig helpers do not repeat `findDefaultEnabled` against Doctrine. The consent fragment controller reuses `nowo_cookie_consent_config` from the main request when present; runtime caches are cleared on admin profile writes.

[1.9.2]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.9.2

## [1.9.1] - 2026-08-18

### Changed

- **Demos:** pin `nowo-tech/hot-reload-bundle` to `^1.4` with FrankenPHP Mercure/`hot_reload` (`dev`/`test` only).

[1.9.1]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.9.1
## [1.9.0] - 2026-08-15

### Added

- **Standalone modal CSS** `nowo-cookie-consent.css` in `src/Resources/public/` (emitted by Vite build). Hosts can `<link>` it via the `nowo_cookie_consent` asset package.
- **CSP-safe external CSS mode**: `nowo-consent-modal.js` skips injecting a runtime `<style>` block when `link[data-nowo-cookie-consent-css]` is present, or when `data-nowo-cookie-consent-external-css="true"` is set on `<html>`, or `data-nowo-external-css="true"` on `#cookieconsent`.
- Upstream Beacon skin polish in `cookie-consent.css`: category tint cards, ghost secondary actions, box layout side inset, preferences intro spacing, `html[data-theme]` light/dark token remaps, equal-weight button grid.

### Changed

- New `CookieConsentConfig` entity defaults for **new** DB profiles: consent/preferences modal **bottom + left**, **equal-weight buttons** on (existing rows unchanged).
- Config API payload fallbacks align with those layout defaults when no DB config is resolved.

### Documentation

- CONFIGURATION / USAGE / INSTALLATION: CSP `style-src` nonce guidance and recommended layout defaults.
- UPGRADING notes for linking kit CSS and optional removal of host-only consent SCSS.

## [1.8.0] - 2026-08-15

### Added
- **`CookieConsentSchemaReadySubscriber`**: when SiteBackup reports the MySQL schema exists but `dashboard_cookie_config` is missing (post-`database_create`, pre-migrations), sets `_nowo_cookie_consent_schema_ready=false` so Twig/listeners skip Doctrine-backed consent.
- `CookieConsentConfig::TABLE_NAME` constant for schema probes.

### Documentation
- UPGRADING / CHANGELOG notes for mid-migration cold-start.

## [1.7.0] - 2026-08-15

### Added

- Cold-start skip for database-backed consent: when the main request carries `_nowo_site_backup_schema_exists: false` (shared with Site Backup Bundle) or `_nowo_cookie_consent_schema_ready: false`, config resolution, form handling, and `nowo_cookie_consent_should_render()` skip Doctrine work. See `Nowo\CookieConsentBundle\Http\ColdStartRequestAttributes`.

### Documentation

- Site Backup interoperability and cold-start attributes documented in UPGRADING, CONFIGURATION, and USAGE.

## [1.6.3] - 2026-08-11

### Added

- `render_routes`: optional whitelist of route name patterns; when non-empty the consent fragment renders only on matches (ideal for public-only shells). Still respects `skip_render_routes` (deny wins).

### Documentation

- Documented public whitelist usage in CONFIGURATION and UPGRADING.

[1.9.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.9.0

[1.8.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.8.0

[1.7.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.7.0

[1.6.3]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.6.3

## [1.6.2] - 2026-08-11

### Fixed

- Cookie inventory Doctrine queries: memoize `listForLocale` / definition loads per request, use `existsByConfig` (COUNT) for presence checks instead of loading all rows twice, attach inventory once on the consent form view, and filter category tables from that list in form themes.

### Documentation

- Noted inventory query reduction in UPGRADING / RELEASE history.

[1.6.2]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.6.2

## [1.6.1] - 2026-08-11

### Added

- `skip_render_routes`: route name patterns (fnmatch wildcards) where `CookieConsentController::show` returns an empty private response and skips config/form/inventory work. Twig helper `nowo_cookie_consent_should_render()` lets hosts omit the ESI/`render()` sub-request on authenticated dashboards.

### Documentation

- Documented `skip_render_routes` in CONFIGURATION and UPGRADING.

[1.6.1]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.6.1

## [1.6.0] - 2026-08-04

### Changed

- **FormKitBundle:** depend on [`nowo-tech/form-kit-bundle`](https://github.com/nowo-tech/FormKitBundle) ^2.0. Admin form types use `FormOptionsTrait` + profile `cookie_consent` (`#[FormKitConfig]`). Extension prepends that profile when missing; form types are tagged `form.type` so `FormOptionsMerger` is injected.
- **UiKit:** Admin templates use `ui.btn` / `ui.row_actions` macros with `nowo_cookie_consent_css_framework` instead of hard-coded Bootstrap button classes.

### Added
- **REQ-TWIG-004:** require `twig/extra-bundle` + `twig/string-extra`; `make check-twig-extra` in `release-check`; demos register `TwigExtraBundle`.
- **Twig-CS-Fixer:** `vincentlanglet/twig-cs-fixer`, `.twig-cs-fixer.php`, `composer twig:lint` / `twig:fix`.

### Changed

- **REQ-UI-001-kit:** Admin `nowo-ui.css` now loads from UiKit (`asset('css/nowo-ui.css', 'nowo_ui_kit')`). Removed the forked `src/Resources/public/css/nowo-ui.css`. Requires `nowo-tech/ui-kit-bundle` `^1.4`. Cookie-consent modal assets (`cookieconsent.css`, `nowo-cc-themes.css`, `nowo-consent-modal.js`) stay on the `nowo_cookie_consent` package. Extension seeds `nowo_ui_kit` defaults from `web_ui.css_framework` / `icon_set` when the host has not configured UiKit. Admin `base.html.twig` imports `@NowoUiKitBundle/macros/ui.html.twig` (flashes via `ui.flash`, cookie-definition index create via `ui.btn`); duplicate inline flash loops removed from child templates.
- **REQ-UI-001 feedback:** Cookie inventory delete uses UiKit `_confirm.html.twig` + `nowo-ui-confirm.js` (POST+CSRF in dialog footer) instead of native `confirm()`.
- **REQ-TWIG-003:** Cookie definition admin form renders fields via `{% for child in form %}` / `form_row(child)`.

[1.6.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.6.0

## [1.5.2] - 2026-08-03

### Fixed

- Demo FrankenPHP stacks: install `nowo-tech/twig-inspector-bundle` from Packagist instead of a monorepo sibling path mount, so `make demo-smoke` / CI standalone checkouts no longer crash with `service "php" is not running` during entrypoint `composer install`.

### Documentation

- [DEMO-FRANKENPHP.md](DEMO-FRANKENPHP.md) — Twig Inspector via Packagist; drop sibling-path troubleshooting tip
- [UPGRADING.md](UPGRADING.md) / [RELEASE.md](RELEASE.md) — 1.5.2 notes

## [1.5.1] - 2026-08-03

### Fixed

- **REQ-UI-001**: `admin/base.html.twig` stacks host `javascripts` with `{{ parent() }}` (stylesheets already did); legacy `admin/*/layout.html.twig` BC aliases extend `admin/base.html.twig` instead of hardcoding the demo layout.

### Changed

- Default `admin/layout.html.twig` keeps CDN Bootstrap in `stylesheets` / `javascripts` directly so `parent()` stacking from `admin/base.html.twig` does not drop host or demo assets.

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md) / [USAGE.md](USAGE.md) — base shell stacking on both asset blocks; BC alias targets.

## [1.5.0] - 2026-08-01

### Added

- **Route-based settings sections** — `/cookie-consent-config/{id}/settings/{section}` (`nowo_cookie_consent_config_settings_section`) for Profile, Behavior, Appearance, Consent modal, Preferences modal, and Auto-show targeting. Each tab has its own FormType under `Form/Settings/` (resolved via `CookieConsentConfigSettingsSection::formType()`).
- Admin area nav partial `admin/_admin_area_nav.html.twig` (Settings | Cookie inventory) and section tabs `admin/config/_settings_section_tabs.html.twig`.
- Semantic `.nowo-ui-tabs` styles in `nowo-ui.css` for hosts using `web_ui.css_framework: custom` / `tailwind` / `none`.

### Changed

- `GET /cookie-consent-config/{id}/settings` (`nowo_cookie_consent_config_settings_edit`) now **redirects** to `/settings/profile` (BC for existing bookmarks and host links).
- Settings Twig uses a **single** form card with the save button inside; section navigation is outside the card (no nested section cards).
- `CookieConsentConfigSettingsType` is a **deprecated** alias of `CookieConsentConfigFullSettingsType` (all sections) for demos / legacy single-page editors. Full settings keep the form name `cookie_consent_config_settings` via `getBlockPrefix()`.

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md) / [UPGRADING.md](UPGRADING.md) — canonical settings URLs and host upgrade notes.

## [1.4.9] - 2026-08-01

### Fixed

- Admin `base.html.twig` injects `nowo-ui.css` via host `stylesheets` / `parent()` when `web_ui.css_framework` is non-Bootstrap (host `layout_template` path).
### Added

- `src/Resources/public/css/nowo-ui.css` — standalone admin stylesheet activated when `web_ui.css_framework` is `custom`, `tailwind`, or `none`. Provides `--nowo-ui-*` CSS custom properties and semantic fallback styles for all Bootstrap class names used in admin templates (`.btn`, `.table`, `.card`, `.alert`, `.form-control`, `.badge`, `.container`, pagination, flex utilities) so the admin UI is usable without the Bootstrap CDN.
- Admin `layout.html.twig` now links `nowo-ui.css` (via the existing `nowo_cookie_consent` asset package) for any `css_framework` value that is not `bootstrap`, `bootstrap4`, `bootstrap5`, or `tabler`.

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md) — new **`ui_theme` vs `web_ui.css_framework`** callout clarifying that these two options are independent (`ui_theme` controls the public modal markup; `web_ui.css_framework` controls the admin CSS stack). New **Using a custom CSS framework** section documents the `custom`/`tailwind`/`none` path, asset injection, and `--nowo-ui-*` token overrides.

## [1.4.8] - 2026-07-30

### Fixed

- Consent modal JS: prepare Symfony SameOrigin CSRF (double-submit cookie + `csrf-token` header) before XHR so hosts can keep `csrf_protection: true` without relying on native `submit` / Stimulus.

### Documentation

- [SECURITY.md](SECURITY.md), [USAGE.md](USAGE.md), [CONFIGURATION.md](CONFIGURATION.md) — document XHR CSRF double-submit path

## [1.4.7] - 2026-07-30

### Fixed

- Consent modal Twig: detect CSRF via `form.children._token` (Twig `form._token is defined` still accesses the missing field).

## [1.4.6] - 2026-07-30

### Fixed

- Consent modal Twig: render CSRF field only when `form._token` is defined (hosts with `csrf_protection: false`).

## [1.4.5] - 2026-07-30

### Changed

- **Twig overrides (REQ-TWIG-001)**: `TwigPathsPass` now `prependPath`s `templates/bundles/NowoCookieConsentBundle/` when present (AuthKit-compatible), so hosts no longer need a manual `twig.paths` entry for the namespace.
- **Tailwind modal / form theme**: dropped hard-coded indigo/slate/white utility colors; buttons and chrome use BEM + `--nowo-cc-*` tokens from the inlined `cookie-consent.css` (including `--nowo-cc-link` and panel/section borders).

### Documentation

- [USAGE.md](USAGE.md) — clarify `prependPath` behaviour for app overrides
- [UPGRADING.md](UPGRADING.md) — To 1.4.5 notes
- [RELEASE.md](RELEASE.md) — release history row

## [1.4.4] - 2026-07-30

### Changed

- **Dependencies**: Root and demo `composer.lock` refreshed (Symfony components **7.4.15** / demo apps **8.1.2**); demo `config/reference.php` regenerated.

### Documentation

- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.4.3
- [RELEASE.md](RELEASE.md) — release history entry

[1.4.4]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.4.4

## [1.4.3] - 2026-07-30

### Added

- **Admin Twig (REQ-UI-001 / REQ-TWIG-001)**: `admin/base.html.twig` intermediate shell; admin pages extend it so host chrome stays on `web_ui.layout_template`.

### Changed

- Admin CRUD/settings templates extend `@NowoCookieConsentBundle/admin/base.html.twig` instead of inlining the layout global.
- README documentation links moved below Quick start / FrankenPHP demo.

### Documentation

- [USAGE.md](USAGE.md) — Overriding templates (REQ-TWIG-001) procedure, freeze rule, and overridable `<subpath>` table (includes `admin/base.html.twig`)
- [CONFIGURATION.md](CONFIGURATION.md) — Twig overrides section points to USAGE
- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.4.2
- [RELEASE.md](RELEASE.md) — release history entry

[1.4.3]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.4.3

## [1.4.2] - 2026-07-29

### Changed

- **Tooling (REQ-MAKE-010)**: Root and demo Makefiles prefer `docker compose` (V2) and fall back to `docker-compose` (V1); demo recipes invoke Compose via a shell helper to avoid WSL Make `execve` EACCES on the Docker Desktop CLI symlink.
- **Tooling (REQ-MAKE-009)**: Monorepo `update-deps` Makefile includes are optional (`-include`) so standalone GitHub Actions checkouts do not fail.

### Documentation

- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.4.1
- [RELEASE.md](RELEASE.md) — release history entry

[1.4.2]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.4.2

## [1.4.1] - 2026-07-28

### Added

- **Docs (REQ-DOCS-005 / REQ-TEST-003)**: Table of contents on long docs; `docs/COVERAGE.md` documents the PHPUnit coverage gate (100% lines on `src/`).
- **Spec Kit (REQ-SPECKIT-001 / REQ-SPECKIT-003)**: Full `src/` inventory (~107 files); `FR-SEC-001` / Twig admin / DI clock notes in baseline `spec.md`.
- **Tooling (REQ-REL-003 / REQ-MAKE-002 / REQ-TEST-003)**: `make check-open-prs`, `make coverage-check` (fail-under 99%), wired into `release-check`.
- **Tests**: Unit coverage for `CookieConsentSecurityPass`, access-checker DI branches, admin access subscriber events, definition pagination/count, admin index page clamp.

### Changed

- **CI / PHPUnit (REQ-SF-005)**: `SYMFONY_DEPRECATIONS_HELPER=max[direct]=0` in `phpunit.xml.dist` and CI test jobs.
- **Demos (REQ-DEMO-010 / REQ-GITIGNORE-003)**: `/.pnpm-store` in demo `.gitignore` files; demo locks pull `psr/clock`; `release-verify` follows redirects (`curl -sL`) for locale root; Tailwind migrations use `demo_tailwind_dashboard_*` table names; demo functional tests updated for DomCrawler checkboxes, playground copy, and Tailwind selectors.
- **DI**: Drop unused `_defaults.bind` `$httpOnly` (explicit on `CookieHandler`).
- **Tooling**: `check-open-prs` resolves `owner/repo` from `origin` when `gh` cannot map the git remote; `make coverage-check` reads `coverage-output.txt`.
- **Dependencies**: Closed Dependabot PRs #15 / #16 (conflicted happy-dom; TypeScript major) pending a deliberate upgrade path.
- README coverage badge and Tests section aligned to **100%** PHP lines on `src/` (`make coverage-check`).
- **Rector**: `CookieDefinitionAdminController::delete` return type narrowed to `RedirectResponse`.

### Fixed

- Tailwind consent modal no longer double-renders the `cookies` form field when granular selection is enabled (aligns with Bootstrap template + `_preference_sections`).

### Documentation

- [COVERAGE.md](COVERAGE.md) — PHPUnit coverage gate
- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.4.0
- [RELEASE.md](RELEASE.md) — release history entry; TOC

[1.4.1]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.4.1

## [1.4.0] - 2026-07-27

### Added

- **Admin Web UI (REQ-UI-001 / REQ-UI-002)**: `web_ui` (`enabled`, `path_prefix`, `layout_template`, `css_framework`, `icon_set`, `list_page_size`), Twig globals, semantic `nowo-ui-*` hooks; `security.access_roles` + `CookieConsentAccessCheckerInterface` + admin access subscriber; host firewall guidance.
- **Pagination (REQ-PERF-001)**: Cookie definition admin index paginated via `web_ui.list_page_size` (default `20`) with translation eager-loading.
- **DI (REQ-DI-001)**: `psr/clock` + `SystemClock`; `CookieHandler` / `CookieLogger` use `ClockInterface`; optional PSR-3 logger on consent persist (no raw IP).
- **Dependencies**: `psr/log`, `symfony/security-core`, `symfony/security-csrf` declared in `require`.
- **CI**: Dedicated PHPStan job; `demo-smoke` workflow (REQ-TEST-011) wrapping `demo/Makefile` `release-verify`.

### Changed

- Configuration nodes `categories`, `disabled_routes`, `target_routes`, `enabled_locales`, and `preference_sections` are typed `arrayNode`s.
- Admin controllers are `final`; settings admin unchanged functionally.
- Demo configs set `security.allow_unauthenticated: true` (demo-only).
- `make release-check-demos` fails when demo release-check fails (no longer swallowed with `|| true`).
- Demo smoke (**REQ-TEST-011**) via `make demo-smoke` / `demo/Makefile` `release-verify` (HTTP 200) as part of `release-check`.

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md) — Admin Web UI, security, Twig override table updates
- [USAGE.md](USAGE.md) — `layout_template` / access control pointers
- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.3.6
- [SECURITY.md](SECURITY.md) — bundle-level admin access checker

[1.4.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.4.0

## [1.3.6] - 2026-07-27

### Added

- FrankenPHP Friendly Worker Mode banner in README + `docs/images/frankenphp-friendly.png` (**REQ-DOCS-017**)
- Demo `restart` targets; root `down-dev` alias; `demo/Makefile` aggregate `up` / `down` / `update-bundle` (**REQ-MAKE-003**, **REQ-MAKE-007**)

### Changed

- Split multi-class PHPUnit files so granular/marketing/translation tests are discovered (**211** tests)
- Expanded unit coverage to **≥99.95%** PHP line coverage (**REQ-TEST-003**)
- English-only sample strings in `docs/CONFIGURATION.md` translation override example (**REQ-DOCS-016**)

No configuration or public API breaking changes for bundle consumers.

### Documentation

- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.3.5
- [RELEASE.md](RELEASE.md) — release history entry; coverage goals aligned to ≥99% PHP lines
- [README.md](../README.md) — coverage badge and Tests section percentages

[1.3.6]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.3.6

## [1.3.5] - 2026-07-24

### Added

- **REQ-CS-005** — `nowo-tech/phpstan-frankenphp` (classic + worker rulesets) in `phpstan.neon.dist`
- Empty `phpstan-baseline.neon` (`ignoreErrors: []`) included from PHPStan config

### Changed

- PHPStan Level max hygiene: typed PHPDoc/generics, FQCN → `use` imports, inventory YAML cache as instance property
- **DI** — `$useLogger` bound explicitly on `CookieConsentFormSubscriber` (survives host `setClass` overrides; avoids unused global bind)
- PHP-CS-Fixer `fully_qualified_strict_types.import_symbols` enabled
- Dev lock refresh (PHPStan ecosystem, php-cs-fixer, demo locks)

### Fixed

- CSRF deny on cookie definition delete throws `AccessDeniedHttpException` (consistent 403)

No configuration or public API breaking changes for bundle consumers.

### Documentation

- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.3.4
- [RELEASE.md](RELEASE.md) — release history entry

[1.3.5]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.3.5

## [1.3.4] - 2026-07-22

### Changed

- **Dev tooling** — Vite **8**, happy-dom **20**, `@types/node` **26**; GitHub Actions `checkout`/`setup-node` **v7**, `pnpm/action-setup` **v6**
- **Demos** — FrankenPHP mode via `FRANKENPHP_MODE` (`classic` \| `worker`, default `worker`); shared `docker/entrypoint.sh` instead of inline Dockerfile script

### Documentation

- [DEMO-FRANKENPHP.md](DEMO-FRANKENPHP.md) — `FRANKENPHP_MODE` switching (classic vs worker)
- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.3.3

No configuration, public API, or runtime changes for bundle consumers.

[1.3.4]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.3.4

## [1.3.3] - 2026-07-20

### Added

- **REQ-GIT-001** — git hygiene: `.githooks/commit-msg`, `make setup-hooks`, `make check-no-cursor-coauthor`, CI job `git-hygiene`, and [GITHUB_CI.md](GITHUB_CI.md)
- **Code of Conduct** — [CODE_OF_CONDUCT.md](../CODE_OF_CONDUCT.md) (Contributor Covenant)
- Expanded PHPUnit coverage for admin controllers, forms, Twig CMP UX helpers, repositories, and cookie/config edge cases (**180 tests**)

### Changed

- `make release-check` runs `check-no-cursor-coauthor` before the rest of the pipeline
- [CONTRIBUTING.md](CONTRIBUTING.md) and [RELEASE.md](RELEASE.md) document hook setup and pre-push co-author verification

No configuration, public API, or runtime changes for bundle consumers.

[1.3.3]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.3.3

## [1.3.2] - 2026-07-13

### Added

- **`nowo_cookie_consent` asset package** — `NowoCookieConsentExtension` implements `PrependExtensionInterface` and registers `framework.assets.packages.nowo_cookie_consent` (`base_path: /bundles/nowocookieconsent`)

### Changed

- Twig consent templates load `nowo-consent-modal.js` via `asset('nowo-consent-modal.js', 'nowo_cookie_consent')` with `defer` instead of a hardcoded `/bundles/nowocookieconsent/` path

### Fixed

- Consent modal JavaScript resolves correctly in apps using Symfony AssetMapper and standard asset packages

### Documentation

- [INSTALLATION.md](INSTALLATION.md) — AssetMapper note and asset package loading
- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.3.1

No configuration or API breaking changes.

[1.3.2]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.3.2

## [1.3.1] - 2026-07-09

### Added

- **GitHub Spec Kit** — baseline spec at `specs/001-baseline/`, Cursor Agent skills (`.cursor/skills/speckit-*`), and operator manual [SPEC-KIT.md](SPEC-KIT.md)

### Changed

- [SPEC-DRIVEN-DEVELOPMENT.md](SPEC-DRIVEN-DEVELOPMENT.md) — three-layer spec model with Spec Kit baseline and maintainer sync checklist
- Dev dependency lock refresh (`phpunit`, `php-cs-fixer` in `require-dev` only)

### Fixed

- Demo `make update-deps` — define `SERVICE_PHP := php` in `demo/symfony8` and `demo/symfony8-tailwind` Makefiles (fixes `no such service: sh`)

### Documentation

- README link to [SPEC-KIT.md](SPEC-KIT.md)
- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.3.0

No consumer-facing bundle API, configuration, or runtime changes.

[1.3.1]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.3.1

## [1.3.0] - 2026-07-05

### Changed

- **Breaking:** Doctrine table names now use the `dashboard_cookie_*` prefix (e.g. `dashboard_cookie_log`, `dashboard_cookie_config`, `dashboard_cookie_definition`), aligned with [DashboardMenuBundle](https://github.com/nowo-tech/DashboardMenuBundle).
- **`doctrine.table_prefix`** — preferred config key (same structure as dashboard menu). Root `table_prefix` is deprecated but still supported.
- **Translations** — complete consent modal strings for `de`, `fr`, `it`, `nl`, and `pt` (previously partial English fallback).

### Migration

Rename existing tables or regenerate migrations. Examples:

| Old | New |
|-----|-----|
| `nowo_cookie_consent_log` | `dashboard_cookie_log` |
| `nowo_cookie_consent_config` | `dashboard_cookie_config` |
| `nowo_cookie_consent_config_translation` | `dashboard_cookie_config_translation` |
| `nowo_cookie_consent_cookie_definition` | `dashboard_cookie_definition` |
| `nowo_cookie_consent_cookie_definition_translation` | `dashboard_cookie_definition_translation` |

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md) — `doctrine.table_prefix`, deprecated root `table_prefix`, updated default table names
- [INSTALLATION.md](INSTALLATION.md) — database table names and prefix configuration
- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.2.0

[1.3.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.3.0

## [1.2.0] - 2026-06-15

### Added

- **`disable_page_interaction`** — global YAML option, Twig helper `nowo_cookie_consent_disable_page_interaction()`, and per-profile admin field for full-page overlay and scroll lock until consent
- **Profile settings admin in the bundle** — `CookieConsentConfigSettingsType`, `CookieConsentConfigSettingsAdminController`, and Bootstrap templates at `/cookie-consent-config/{id}/settings` (route `nowo_cookie_consent_config_settings_edit`)
- **Preferences bubble customization** — `preferences_bubble_border_color` (hex outline/icon color) and `preferences_bubble_icon` (custom HTML or SVG) via YAML or `CookieConsentConfig` when `use_database_config: true`
- **`PreferencesBubbleIconSanitizer`** — rejects dangerous markup (`<script>`, event handlers, etc.) before persisting custom bubble icons
- Twig helpers `nowo_cookie_consent_preferences_bubble_border_color()` and `nowo_cookie_consent_preferences_bubble_icon()`
- Default bubble SVG partial `_preferences_bubble_icon_default.html.twig`
- Symfony **8.1** and PHP **8.2–8.5** in CI; broader Symfony and Doctrine `composer.json` constraints

### Changed

- Preferences bubble: transparent background, configurable border color, larger icon area, flex-centered custom content
- Modal **vertical position** (`consent_modal_position_y: bottom`) fixed for box and cloud layouts (CSS flex column + Tailwind wrapper cleanup)
- Demo settings UI reuses bundle `CookieConsentConfigSettingsType` (removed duplicate demo form class)
- PHP test suite: **130 tests**
- Flex recipe documents commented `disable_page_interaction` example

### Fixed

- Tailwind consent modal no longer forces `items-center justify-center` on the overlay, which prevented bottom-aligned box modals from sitting at the viewport edge

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md) — page overlay per profile, bubble border/icon, settings admin, Twig helpers
- [USAGE.md](USAGE.md) — profile settings admin and custom bubble icon
- [SECURITY.md](SECURITY.md) — settings admin surface and bubble icon sanitization
- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.1.1

[1.2.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.2.0

## [1.1.1] - 2026-06-15

### Added

- TypeScript tests for `iframe-manager`, `apply-theme`, and expanded coverage for `apply-config`, `step-manager`, and `granular-cookie-toggles`
- Maintainer script `.scripts/complete-public-phpdoc.php` and Makefile target `validate-phpdoc` (included in `release-check`)

### Changed

- **Nowo bundle standards alignment** — REQ-MAKE-008 markers in Makefiles, REQ-DOCS-009 README CTA blockquote, expanded `docs/SECURITY.md`, full Twig/i18n override docs in [CONFIGURATION.md](CONFIGURATION.md)
- **PHPDoc (REQ-CS-001)** — English PHPDoc completed on public classes and methods across `src/`
- **TypeScript coverage** — Vitest thresholds at 90%; `.scripts/ts-coverage-percent.sh` fails below minimum; README reports **~94%** TS lines (PHP remains **~100%**)

### Fixed

- PHPUnit fixtures updated for `CookieInventoryProvider` and expanded `CookieConsentConfigPayloadFactory` / `CookieConsentType` constructors (`CookieConsentTwigExtensionTest`, `CookieConsentConfigPayloadFactoryTest`, `CookieConsentConfigApiControllerTest`, `CookieConsentTypeTest`)

### Documentation

- [SECURITY.md](SECURITY.md) — scope, attack surface, threat model, mitigations, logging, dependency policy
- [CONFIGURATION.md](CONFIGURATION.md) — Twig override procedure and full template table; translation override procedure with YAML example
- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.1.0

[1.1.1]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.1.1

## [1.1.0] - 2026-06-15

### Added

- **Granular cookie selection** — optional per-cookie toggles inside each category block when `granular_cookie_selection` is enabled on the active profile (`CookieConsentConfig::granularCookieSelection` or bundle default)
- **Cookie inventory** — `use_cookie_inventory`, static `cookie_inventory` YAML, and Doctrine entities `CookieDefinition` / `CookieDefinitionTranslation` with translatable provider and purpose
- **`allowed_by_default`** on cookie definitions — controls pre-checked state for individual cookies and category toggles before consent is saved
- **Per-cookie consent storage** — optional cookie map persisted alongside category choices; `CookieChecker::isCookieAllowedByUser()` respects granular preferences
- **Preferences bubble** — floating cookie button (`preferences_bubble_enabled`, `preferences_bubble_position`) to reopen the modal after consent; Twig helper `nowo_cookie_consent_should_embed_modal()`
- **Cookie definition admin CRUD** — `CookieDefinitionAdminController` and Bootstrap admin views under `/cookie-consent-config/{id}/cookies` (wire routes in your app)
- **Two-step modal navigation** — close control on the preferences step returns to the consent banner (`data-nowo-hide-preferences`)
- **CookieConsent v3 alignment** — color themes, two-step banner, preference sections, iframe placeholders, diagnostics script, category/granular toggle TypeScript modules
- **Twig helpers** — `nowo_cookie_consent_granular_cookie_selection()`, `nowo_cookie_consent_preferences_bubble_*()`, `nowo_cookie_consent_two_step_modal()`, and related CMP UX helpers
- **Demo enhancements** — legal pages, cookie inventory CRUD with locale tabs, playground preset seed, shared demo catalog (`DemoCookieCatalog`)

### Changed

- Rebuilt `nowo-consent-modal.js` (granular toggle CSS, step manager, category sync)
- `CookieConsentType` initial state derives category and cookie checkboxes from inventory `allowed_by_default` when no consent cookie exists
- Database-backed config payload and CMP UX resolver expose new profile flags
- PHP test suite expanded (**123 tests**); TypeScript tests cover step manager, granular toggles, and category toggles

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md) — cookie inventory, granular selection, preferences bubble, admin CRUD
- [USAGE.md](USAGE.md) — embed modal with bubble, per-cookie checks, inventory admin
- [UPGRADING.md](UPGRADING.md) — upgrade path from 1.0.0

[1.1.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.1.0

## [1.0.0] - 2026-06-15

First stable release of the modernized Nowo Cookie Consent Bundle.

### Added

- GDPR cookie consent modal with category toggles, AJAX form submission, and optional Doctrine consent logging
- TypeScript frontend (`nowo-consent-modal.js`) built with Vite; Bootstrap and Tailwind UI themes (`ui_theme`)
- Database-backed modal configuration (`use_database_config`) with per-locale translations and optional config API (`fetch_config_via_api`)
- Locales: `en`, `es`, `it`, `fr`, `de`, `pt`, `nl`, `pl`, `ca` with `Accept-Language` detection
- Symfony Flex recipe (`.symfony/recipe/nowo-tech/cookie-consent-bundle/1.0`)
- FrankenPHP demos: `demo/symfony8` (Bootstrap, port **8014**) and `demo/symfony8-tailwind` (Tailwind, port **8015**)
- Nowo bundle standards: GitHub workflows (CI, release, sync-releases), issue/PR templates, Dependabot, PR lint, stale bot, CodeRabbit, Scrutinizer config, Copilot instructions
- Cursor/Engram setup (`.cursor/`, `docs/ENGRAM.md`, `docs/SPEC-DRIVEN-DEVELOPMENT.md`)
- Docs: INSTALLATION, CONFIGURATION, USAGE, CONTRIBUTING, CHANGELOG, UPGRADING, RELEASE, SECURITY, DEMO-FRANKENPHP

### Changed

- PHP test suite: **114 tests**, **100%** line coverage on `src/`
- TypeScript tests: **~96%** line coverage (Vitest)
- Demo `make up` follows canonical Nowo port protocol (`REQ-DEMO-005`)
- Demo `release-check` syncs bundle code via `update-bundle` before tests (`REQ-DEMO-007`)
- English PHPDoc on all public classes and methods in `src/`

### Documentation

- README: canonical badges, `## Documentation`, `## Tests and coverage` with percentages
- `docs/CONFIGURATION.md` table of contents; Twig override and translation procedures documented

[1.0.0]: https://github.com/nowo-tech/CookieConsentBundle/releases/tag/v1.0.0
