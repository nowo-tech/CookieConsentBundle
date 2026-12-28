# FrankenPHP worker mode audit (kernel not reset between requests)

| Field | Value |
|-------|-------|
| Package | `nowo-tech/cookie-consent-bundle` (`symfony-bundle`) |
| Audited revision | `v1.30.0` (first audit `v1.10.0`; the 1.28-1.30 ports and the kept-alive tests are covered in the last section); 1.30.2 additions listed in the service table |
| Audit date | 2026-09-24, refreshed 2026-11-12, 2026-11-16 (1.30.2) and 2026-12-28 (2.4.0 process cache, see the last section) |
| Method | Manual review of every PHP file under `src/` (services, controllers, subscribers, Doctrine listener, Twig extensions, renderer, form types, repositories, DI extension, compiler passes, `Resources/config/services.yaml`). Symfony `Translator` / `LocaleSwitcher` internals checked in `vendor/` where the bundle depends on them |
| **Verdict** | ✅ **Viable under scenario B** (`reset_kernel false`) — request data is read per call, bundle memos are cleared at the start of every main request by a bundle-owned subscriber, database texts no longer mutate the shared translator. Clearing the application's EntityManager identity map between requests remains the application's responsibility |
| Original verdict | ❌ Not viable (as of `v1.9.7` / `e36c6b8`) — `CookieChecker` and `CookieLogger` captured the main `Request` in their constructor |
| Remediation (shipped in `v1.10.0`) | W-01…W-06 resolved: `CookieChecker`/`CookieLogger` use `RequestStack` per call; `nowo_cookie_consent_trans()` replaces `Translator::addResource()`; `CookieConsentRuntimeCacheResetSubscriber` (`kernel.request` 4096, main only); extended Doctrine invalidation; `CookieLogger` uses `ManagerRegistry` + `detach()`; API locale normalized. Regression tests simulate consecutive requests on the same instances without `reset()` |

## Table of contents

- [Execution model assumed](#execution-model-assumed)
- [Summary](#summary)
- [Services reviewed](#services-reviewed)
- [Findings](#findings)
  - [W-01 — `CookieChecker` freezes the first visitor's consent cookies (High)](#w-01--cookiechecker-freezes-the-first-visitors-consent-cookies-high)
  - [W-02 — `CookieLogger` records the first visitor's IP for every consent (High)](#w-02--cookielogger-records-the-first-visitors-ip-for-every-consent-high)
  - [W-03 — Database translations are appended to the Translator on every request (Medium)](#w-03--database-translations-are-appended-to-the-translator-on-every-request-medium)
  - [W-04 — Runtime config caches depend on `kernel.reset`, invalidation is partial and keys are user-controlled (Medium, scenario B)](#w-04--runtime-config-caches-depend-on-kernelreset-invalidation-is-partial-and-keys-are-user-controlled-medium-scenario-b)
  - [W-05 — Doctrine EntityManager state relies on DoctrineBundle's reset (Medium, scenario B)](#w-05--doctrine-entitymanager-state-relies-on-doctrinebundles-reset-medium-scenario-b)
  - [W-06 — Unvalidated `locale` in the config API creates translator catalogues (Medium)](#w-06--unvalidated-locale-in-the-config-api-creates-translator-catalogues-medium)
- [Usage recommendations in worker mode](#usage-recommendations-in-worker-mode)
- [Re-audit triggers](#re-audit-triggers)
- [Kept-alive kernel, reset false (1.30.0)](#kept-alive-kernel-reset-false-1300)
- [Process cache (2.4.0) — REQ-RUNTIME-002 exception](#process-cache-240--req-runtime-002-exception)

## Execution model assumed

FrankenPHP worker mode boots the Symfony kernel once per worker and serves many requests with the same container. This audit assumes the **strict** variant: the kernel is **not** rebooted between requests, so every shared service, static property and PHP global survives from one request to the next. Two scenarios are evaluated:

- **A — kernel not rebooted, `services_resetter` still runs:** services tagged `kernel.reset` (or implementing `ResetInterface`) are reset between requests.
- **B — no reset at all:** nothing is reset; any per-request state kept in a service leaks into the next request.

A bundle that is safe under **B** is safe under **A** and under classic mode / PHP-FPM.

## Summary

| Area | Status | Notes |
|------|--------|-------|
| Mutable state in shared services | ✅ | `CookieChecker` / `CookieLogger` no longer store the request (W-01, W-02). `CookieLogger::$pendingLogs` is cleared in `finally` on every call |
| Static properties / `static` locals | ✅ | Only pure static helpers (`CookieInventoryNormalizer`, `PreferencesBubbleIconSanitizer`, `ColdStartRequestAttributes`, enums); no static properties |
| `ResetInterface` / `kernel.reset` coverage | ✅ | `CookieConsentConfigResolver`, `CookieInventoryProvider`, `CookieConsentConfigRepository` implement `ResetInterface` (scenario A) **and** are reset by `CookieConsentRuntimeCacheResetSubscriber` at the start of every main request (scenario B). `CookieChecker` / `CookieLogger` are stateless |
| Request / user / locale captured in services | ✅ | All services read `RequestStack` per call (W-01, W-02 resolved) |
| Superglobals, `$_ENV`, `putenv`, `ini_set`, `setlocale`, timezone | ✅ | None used. `CookieHandler` calls `date('r')` (default timezone, not changed by the bundle) |
| Doctrine / EntityManager | ✅ (bundle side) | `CookieLogger` gets the manager per call via `ManagerRegistry`, resets it when closed, detaches its log rows after flush; entity memos are request-scoped (W-05). Clearing the app's identity map remains the application's job under B |
| Output, headers, `exit`, shutdown functions | ✅ | Cookies are set on the `Response` object (`ConsentCookieJarApplier::apply()`), no `setcookie()` / `header()` |
| Resources (files, sockets, cURL) held open | ✅ | None |
| Memory growth across requests | ✅ | No `Translator::addResource()` any more (W-03); caches keyed by user input live for one request only (W-04); API locales are normalized to `enabled_locales` (W-06) |
| Blocking I/O and timeouts | ✅ | No outbound HTTP; only DB queries |
| Third-party static state | ✅ | FormKit trait state is scoped per `buildForm()`; Symfony `Translator` state is covered in W-03 / W-06 |
| PHPStan FrankenPHP rulesets | ✅ | `ruleset-classic.neon` + `ruleset-worker.neon` included in `phpstan.neon.dist`; `composer phpstan` passes with no new ignores |

## Services reviewed

| Service | Shared | Mutable state | Scenario A | Scenario B |
|---------|--------|---------------|------------|------------|
| `Cookie\CookieChecker` | yes | none (`RequestStack` read per call) | ✅ | ✅ |
| `Cookie\CookieLogger` | yes | `$pendingLogs`, cleared in `finally` per call; manager obtained per call | ✅ | ✅ |
| `Cookie\CookieHandler` | yes | none (`readonly` flag + clock) | ✅ | ✅ |
| `ConsentCookieWriterInterface` port (1.30) | yes (default `CookieHandler`) | none: returns a new immutable `ConsentCookieJar` per call; `Http\ConsentCookieJarApplier` (static) and `Http\ConsentCookieResponseWriter` (built per call in the listeners) write it on that response only. `tests/Integration/Ddd/HostCookieWriterKernelTest.php`: 400 requests, two visitors, `http_kernel` without the services resetter, memory margin 2 MiB | ✅ | ✅ |
| `Config\CookieConsentConfigResolver` | yes | `$resolvedByLocaleAndRoute` cache; `ResetInterface` + reset per main request | ✅ | ✅ |
| `Config\CookieInventoryProvider` | yes | 4 cache properties; `ResetInterface` + reset per main request | ✅ | ✅ |
| `Repository\CookieConsentConfigRepository` | yes | cached config entities; `ResetInterface` + reset per main request | ✅ | ✅ |
| `nowo_cookie_consent.private_entity_manager` (1.34; with DoctrineBundle the only mode on the default manager since 2.0) | yes | transaction-doctrine's `PrivateEntityManager`: the wrapped manager is resolved per call, recreated when closed or after a rollback, and DROPPED at the start and end of every outermost main request, Messenger message and console command by `EventSubscriber\CookieConsentPrivateManagerBoundarySubscriber` (also by transaction-doctrine's boundary listener through its tag when that bundle is registered) and at `kernel.reset`. The same subscriber clears the repository / resolver / inventory memos that hold its entities. `tests/Integration/Kernel/PrivateEntityManagerKernelTest.php`: 600 requests through `http_kernel` without the services resetter, the manager dropped after each, another worker's edit read by the next unit, memory margin 4 MiB | ✅ | ✅ |
| `EventSubscriber\CookieConsentPrivateManagerBoundarySubscriber` (1.34) | yes | `$commandDepth` (nesting of the running console commands, process lifetime: it describes what is still running); nested main requests are told by the `RequestStack` (read only) | ✅ | ✅ |
| `Config\CookieConsentConfigReader` (1.34) | yes | none (`final readonly`; reads the repository's per-unit memo) | ✅ | ✅ |
| `Doctrine\ConsentLogCollationListener` (1.30.2) | yes | none: `ManagerRegistry` and logger only; the server version is read per schema event, no memo | ✅ | ✅ |
| `Cookie\ConsentKey` (1.30.2) | no (static helpers) | none: validates or generates the key per call | ✅ | ✅ |
| `Config\CmpUxOptionsResolver`, `Config\CookieConsentConfigPayloadFactory`, `Config\CookieConsentConfigSelector`, `Config\CookieConsentRouteTargeting`, `Config\CookieConsentRoutePatternMatcher`, `Locale\LocaleResolver`, `Clock\SystemClock` | yes | none (`readonly` config; `RequestStack` read per call) | ✅ | ✅ |
| `Render\CookieConsentModalRenderer` | yes | none; stores the resolved config on the request only | ✅ | ✅ |
| `EventSubscriber\CookieConsentConfigTranslationSubscriber` (`kernel.request`, 19) | yes | none; stores the resolved config on the request only | ✅ | ✅ |
| `EventSubscriber\CookieConsentRuntimeCacheResetSubscriber` (`kernel.request`, 4096) — new | yes | none; resets the three memoizing services on main requests | ✅ | ✅ |
| `Twig\CookieConsentTranslationTwigExtension` — new | yes | none; reads the request attribute per call | ✅ | ✅ |
| `EventSubscriber\CookieConsentFormSubscriber` (`kernel.response`) | yes | none itself; depends on `CookieLogger` | ✅ | ✅ |
| `EventSubscriber\CookieConsentSchemaReadySubscriber` (`kernel.request`, 33) | yes | `readyUntil` (intentional per-worker memo of a positive probe, bounded by `schema_ready_cache_ttl`; negative results never memoized; 2.4.0: `-1` keeps it for the process lifetime, forgotten on a `TableNotFoundException` while resolving the profile) | ✅ | ✅ |
| `Cache\ProfilesProcessCache` (2.4.0, only with `process_cache.enabled`) | yes | `token` + `snapshot`: the versioned cross-request process holder of the enabled profiles (plain column arrays, no entity, no secret), **deliberately not reset** at boundaries nor at `kernel.reset` — REQ-RUNTIME-002 exception, owner OK 2026-12-28 (see "Process cache (2.4.0)" below) | ✅ | ✅ |
| `Cache\ProfilesInvalidator` (2.4.0) | yes | `pending` (DEL #2 owed by the current unit), cleared at `kernel.terminate`, Messenger handled / failed, `console.terminate` and `kernel.reset` | ✅ | ✅ |
| `Cache\ProfilesGeneration`, `Cache\ProfileHydrator`, `Command\CookieConsentCacheInvalidateCommand`, `EventListener\SiteBackupRestoreCacheListener` (2.4.0) | yes | none (the key is derived per call; the hydrator builds new objects per call) | ✅ | ✅ |
| `EventSubscriber\CookieConsentAdminAccessSubscriber` | yes | none | ✅ | ✅ |
| `EventListener\CookieConsentConfigRuntimeCacheListener` (Doctrine) | yes | none; clears resolver/repository/inventory caches on config, copy and cookie definition changes | ✅ | ✅ |
| `Twig\CookieConsentTwigExtension` | yes | none itself; depends on `CookieChecker` | ✅ | ✅ |
| `Twig\CmpUxTwigExtension`, `Twig\CookieConsentAdminTwigExtension` | yes | none; globals are constant config strings | ✅ | ✅ |
| `Form\CookieConsentType` | yes | none itself; depends on `CookieChecker`; button labels from the request's resolved config | ✅ | ✅ |
| 10 other form types (`CookieDefinition*`, `DeleteCookieDefinitionType`, `Settings\*`) | yes | FormKit trait fields and `$activeTranslationDomain`, overwritten at the start of every `buildForm()` | ✅ | ✅ |
| 4 controllers (`CookieConsentController`, `CookieConsentConfigApiController`, `CookieConsentConfigSettingsAdminController`, `CookieDefinitionAdminController`) | yes (public) | none; only `readonly` injected services | ✅ | ✅ |
| `Security\ConfigurableCookieConsentAccessChecker` / `AllowAllCookieConsentAccessChecker` | yes | none; `isGranted()` per call | ✅ | ✅ |
| `DependencyInjection\TablePrefixListener` | yes | none (`readonly` prefix) | ✅ | ✅ |

Entities, `ResolvedCookieConsentConfig` and the `CookieConsentConfigSettingsSection` enum are value objects created per call; they are only kept in the caches listed above.

## Findings

### W-01 — `CookieChecker` freezes the first visitor's consent cookies (High)

- **Where:** `src/Cookie/CookieChecker.php:23` (`private readonly ?Request $request`), `:33-36` (constructor stores `$requestStack->getMainRequest()`), `:26` and `:96-135` (`$granularPreferences` memo). Consumed by `src/Twig/CookieConsentTwigExtension.php:127,157,190,300,312,467` (`nowo_cookie_consent_is_saved`, `nowo_cookie_consent_is_category_allowed`, `nowo_cookie_consent_is_open_by_default`, `nowo_cookie_consent_should_embed_modal`, diagnostics) and `src/Form/CookieConsentType.php:267-280` (initial checkbox values).
- **Worker impact:** the service is shared and has no reset. It is built once per worker, the first time a template or the consent form needs it, and it keeps that request's `Request` object for the rest of the worker's life. Every later visitor on that worker is evaluated against the **first visitor's** cookies:
  - if the first visitor accepted analytics/marketing, `nowo_cookie_consent_is_category_allowed()` returns `true` for everyone, so tracking scripts guarded by it load without consent (GDPR/ePrivacy breach);
  - if the first visitor had saved consent, the modal is not opened / not embedded for new visitors (`isCookieConsentOpenByDefault()` returns `'false'`);
  - the preferences form shows the first visitor's choices;
  - if the service is first built with no main request, it answers "no consent" forever.
  This is a cross-user leak and a wrong consent decision under **A and B** (`services_resetter` does not touch this service).
- **Recommendation:** keep `RequestStack` in the service and call `getMainRequest()` inside each method. Drop the `$granularPreferences` memo, or key it by request (for example store the decoded map in a request attribute). Implementing `ResetInterface` alone is not enough: sub-requests and scenario B would still be wrong.
- **Status:** Resolved — `src/Cookie/CookieChecker.php` keeps the `RequestStack` and reads `getMainRequest()` in every method; the `$granularPreferences` memo was removed (the cookie is decoded per call). Constructor signature unchanged. Tests: `CookieCheckerTest::testConsecutiveRequestsOnSameInstanceDoNotLeakConsentState`, `testInstanceBuiltWithoutRequestSeesLaterRequests`, `CookieConsentTypeDatabaseLabelsTest`.

### W-02 — `CookieLogger` records the first visitor's IP for every consent (High)

- **Where:** `src/Cookie/CookieLogger.php:22` (`private readonly ?Request $request`), `:38` (constructor stores `$requestStack->getMainRequest()`), `:49-53` (IP read from the stored request). Called from `src/EventSubscriber/CookieConsentFormSubscriber.php:105-107` on `kernel.response`.
- **Worker impact:** the first request that builds `CookieConsentFormSubscriber` fixes the `Request` used by the logger. After that, every consent log row written by the worker (`CookieConsentLog.ipAddress`) stores the (partially masked) IP of that first visitor, attached to another user's consent key. The consent audit trail — the proof of consent the bundle exists to keep — becomes wrong and mixes personal data between users. If the service was first built without a main request, every later `log()` throws `RuntimeException('No request found')` from `kernel.response`. Happens under **A and B**.
- **Recommendation:** inject `RequestStack` and read `getMainRequest()` inside `log()`, or pass the `Request` from `CookieConsentFormSubscriber::handleFormSubmit()` (it already has it) as a method argument.
- **Status:** Resolved — `src/Cookie/CookieLogger.php` stores the `RequestStack` and reads the main request inside `log()` (public `log()` signature unchanged). Tests: `CookieLoggerTest::testConsecutiveRequestsOnSameInstanceRecordTheirOwnIp`, `testInstanceBuiltBeforeAnyRequestLogsLaterRequests`.

### W-03 — Database translations are appended to the Translator on every request (Medium)

- **Where:** `src/EventSubscriber/CookieConsentConfigTranslationSubscriber.php:80-89` (every main request when `use_database_config: true`) and `src/Render/CookieConsentModalRenderer.php:131-140`, both calling `Translator::addResource('array', $messages, $locale, 'NowoCookieConsentBundle')`.
- **Worker impact:** in production the service is FrameworkBundle's `Translator`, which is shared and has no `kernel.reset` tag. Its `addResource()` only appends to an internal `$resources` list (`vendor/symfony/framework-bundle/Translation/Translator.php:116-122`). That list is drained only when a catalogue is (re)built (`initialize()`), which does not happen for a catalogue that is already loaded or read from the cache file. In a long-lived worker the list therefore grows by one full message array per request, under **A and B**. The messages added after the first catalogue load are also not applied, so admin edits and route-specific profiles (different messages for the same locale and domain) are not reflected until the worker restarts. Side note, not verified at runtime: because the catalogue cache path does not depend on these runtime resources, the messages may also be ignored in classic mode when the catalogue cache is warm.
- **Recommendation:** do not mutate the global translator per request. Read the texts from `ResolvedCookieConsentConfig::getTranslationMessages()` (or the translation entity) in the renderer/templates, as `CookieConsentConfigPayloadFactory` already does, or decorate the translator with a request-scoped overlay that is cleared in `kernel.finish_request`.
- **Status:** Resolved — both `addResource()` calls were removed (`CookieConsentConfigTranslationSubscriber`, `CookieConsentModalRenderer`; their unused `TranslatorInterface` constructor argument was dropped, both classes are `final`). New Twig function `nowo_cookie_consent_trans(id, display_config = null)` (`src/Twig/CookieConsentTranslationTwigExtension.php`) returns the resolved profile text of the current request or falls back to the `NowoCookieConsentBundle` domain; the bundled modal templates use it. `CookieConsentType` uses the DB button texts as literal labels (`translation_domain: false`). This also fixes the classic-mode side note (texts ignored with a warm catalogue cache). Hosts with overridden modal templates must switch to the function (documented in `docs/UPGRADING.md`). Tests: `CookieConsentTranslationTwigExtensionTest::testConsecutiveRequestsDoNotLeakDatabaseTextsOrMutateTranslator`, `CookieConsentTypeDatabaseLabelsTest`, `CookieConsentConfigTranslationSubscriberTest::testConsecutiveRequestsGetTheirOwnLocaleCopy`.

### W-04 — Runtime config caches depend on `kernel.reset`, invalidation is partial and keys are user-controlled (Medium, scenario B)

- **Where:** `src/Config/CookieConsentConfigResolver.php:22,61-82` (cache keyed by `locale + "\0" + route`), `src/Config/CookieInventoryProvider.php:35-58,116-137,190-215` (caches keyed by config id and locale), `src/Repository/CookieConsentConfigRepository.php:22-30,65-131` (cached entities). Invalidation: `src/EventListener/CookieConsentConfigRuntimeCacheListener.php:19-53`. User-controlled keys: `src/Controller/CookieConsentConfigApiController.php:37-41,64-84` (`?locale=` and `?route=` query parameters) passed to `CookieConsentConfigPayloadFactory::build()` (`src/Config/CookieConsentConfigPayloadFactory.php:43-45`).
- **Worker impact:** the three services implement `ResetInterface` and their `reset()` methods clear every cache property, so scenario **A** is fine. Under **B**:
  - caches never expire. The Doctrine listener clears only the resolver and repository caches, only for `CookieConsentConfig` changes, and only in the worker that made the change. Changes to `CookieConsentConfigTranslation` or `CookieDefinition` (admin cookie inventory) are never invalidated, and other workers keep the old profile, texts and cookie tables until they restart;
  - `GET /cookie-consent/config?route=<anything>&locale=<anything>` adds one entry per distinct pair to `$resolvedByLocaleAndRoute` (and inventory entries per locale), so any client can grow worker memory without limit.
- **Recommendation:** keep `services_resetter` enabled. Also validate `locale` against `LocaleResolver::getEnabledLocales()` and `route` against the router (or cap the cache size) in the API controller, and extend the Doctrine listener to `CookieConsentConfigTranslation`, `CookieDefinition` and `CookieDefinitionTranslation` (also clearing `CookieInventoryProvider`).
- **Status:** Resolved — new `src/EventSubscriber/CookieConsentRuntimeCacheResetSubscriber.php` (`kernel.request`, priority 4096, main requests only) calls `reset()` on the resolver, inventory provider and config repository, so every memo lives for one request: other workers' admin changes are seen on the next request and user-controlled keys (`?route=`, `?locale=`) cannot accumulate. `ResetInterface` is kept for scenario A. `CookieConsentConfigRuntimeCacheListener` now also reacts to `CookieConsentConfigTranslation`, `CookieDefinition`, `CookieDefinitionTranslation` and clears `CookieInventoryProvider` (new optional constructor argument). Locale is normalized (W-06); `route` is not validated against the router because the per-request reset already bounds the cache. Tests: `CookieConsentRuntimeCacheResetSubscriberTest`, `CookieConsentConfigRuntimeCacheListenerTest::testInvalidatesAllRuntimeCachesWhenCopyOrInventoryChanges`.

### W-05 — Doctrine EntityManager state relies on DoctrineBundle's reset (Medium, scenario B)

- **Where:** `src/Cookie/CookieLogger.php:66` (`flush()` inside `kernel.response`), admin controllers (`src/Controller/CookieConsentConfigSettingsAdminController.php:92`, `src/Controller/CookieDefinitionAdminController.php:148-149,202-207`), plus the entity caches of W-04.
- **Worker impact:** under **A** DoctrineBundle clears the identity map and replaces a closed EntityManager between requests, and the bundle's own caches are reset at the same time. Under **B**, a failed flush (the `DBALException|ORMException` catch in `CookieConsentFormSubscriber::onResponse()` hides it) leaves the EntityManager closed for every later request of that worker, and the identity map keeps every `CookieConsentLog` row written by the worker, so memory grows with each consent submission.
- **Recommendation:** keep `services_resetter` enabled; if running under B, add a `kernel.terminate` listener that calls `ManagerRegistry::resetManager()` when the manager is closed and `clear()` otherwise, and set `max_requests` on the worker.
- **Status:** Resolved (bundle side) — `CookieLogger` takes an optional `?ManagerRegistry $managerRegistry` (wired to `@?doctrine`), obtains the manager of `CookieConsentLog` per call, resets it when closed (also right after a failed flush, before rethrowing) and `detach()`es the rows it persisted after flushing, so the identity map does not grow with consent submissions. Bundle entity memos are request-scoped (W-04). The bundle deliberately does **not** call `clear()` on the application's EntityManager: clearing the identity map between requests under scenario B remains the application's responsibility. Tests: `CookieLoggerTest::testDetachesOnlyTheEntitiesOfEachCallAfterFlush`, `testResetsClosedManagerBeforeLogging`, `testFailedFlushResetsClosedManagerAndRethrows`, fallback tests.

### W-06 — Unvalidated `locale` in the config API creates translator catalogues (Medium)

- **Where:** `src/Controller/CookieConsentConfigApiController.php:71-84` (`?locale=` used as is on `/cookie-consent/config`), then `src/Config/CookieConsentConfigPayloadFactory.php:283-286` (`$this->translator->trans($id, [], 'NowoCookieConsentBundle', $locale)`).
- **Worker impact:** every distinct locale string that passes Symfony's locale syntax check makes the shared `Translator` load and keep a new catalogue (and write a catalogue cache file). In a worker these catalogues stay in memory for the worker's life under **A and B**, so a client iterating locale values grows memory (and the cache directory). The localized route (`/{_locale}/cookie-consent/config`) limits the value to `[a-z]{2}(-[A-Z]{2})?`, the non-localized route does not.
- **Recommendation:** normalize the requested locale with `LocaleResolver` and fall back to the default locale when it is not in `enabled_locales` before building the payload.
- **Status:** Resolved — new `LocaleResolver::normalize()` (exact locale → primary subtag → `default_locale` → first enabled locale); `CookieConsentConfigApiController` applies it to `?locale=`, the request locale and `{_locale}`. Tests: `LocaleResolverTest::testNormalize*`, `CookieConsentConfigApiControllerTest::testUnknownQueryLocalesAreNormalizedBeforeReachingTheTranslator`, `testGetLocalizedConfigNormalizesDisabledLocale`.

Info notes:

- `CookieConsentSchemaReadySubscriber` runs a schema check (`createSchemaManager()->tablesExist()`) and stores a negative result on the request. Since 1.12 a positive result is memoized per worker for `schema_ready_cache_ttl` seconds (default 60) so steady-state requests skip the metadata query; a table dropped at runtime is noticed within one TTL window.
- `CookieHandler::save()` uses `date('r')` for the consent cookie value and `CookieConsentFormSubscriber::getCookieConsentKey()` uses `uniqid('', true)`; neither keeps state between requests.
- `AbstractCookieConsentConfigSettingsType::$activeTranslationDomain` (`src/Form/Settings/AbstractCookieConsentConfigSettingsType.php:105-111`) is overwritten at the start of every `buildForm()` of the settings types, so it cannot leak between requests.
- Both demos (`demo/symfony8`, `demo/symfony8-tailwind`) run FrankenPHP with a `worker` block in `docker/frankenphp/Caddyfile`; `Caddyfile.dev` uses classic mode, which hides W-01/W-02 during development.

## Usage recommendations in worker mode

- The remediated version is safe in worker mode with or without `services_resetter`. Keeping `services_resetter` enabled is still recommended for framework services (Doctrine identity map, security token, translator locale).
- Under scenario B the application must clear its own EntityManager between requests (the bundle only detaches its own log rows and resets a closed manager).
- With overridden modal templates and `use_database_config: true`, use `nowo_cookie_consent_trans()` for the profile texts (plain `|trans` returns only the YAML copy).
- Hosts that override `CookieConsentFormSubscriber`, `CookieChecker` or `CookieLogger` (the classes are not `final`) must not store the request, user or consent data in properties.

## Re-audit triggers

Re-run this audit when a change: touches `CookieChecker`, `CookieLogger` or any constructor that receives `RequestStack`; adds a property or cache to a service; adds or changes a `ResetInterface::reset()`; changes how database translations reach the translator; adds API parameters used as cache keys; or adds a new Doctrine listener.

## Kept-alive kernel, reset false (1.30.0)

**The bundle is safe with kernel reset false** (`FRANKENPHP_RESET_KERNEL=false`, `services_resetter` never called).
The memoizing services (`CookieConsentConfigResolver`, `CookieInventoryProvider`, `CookieConsentConfigRepository`,
`CookieConsentSchemaReadySubscriber`) are emptied or bounded by the bundle itself (`CookieConsentRuntimeCacheResetSubscriber`
at `kernel.request` 4096 on main requests, the schema-ready memo by its TTL), so nothing depends on `kernel.reset`. The
1.28-1.30 ports (`CookieLoggerInterface`, `ConsentCookieWriterInterface`, `NullCookieLogger`) hold no request data: the
writer returns a new immutable `ConsentCookieJar` per call.

| Test | What it proves |
| --- | --- |
| `tests/Integration/Kernel/WorkerKeptAliveDoctrineKernelTest.php` (`testAKeptAliveDoctrineKernelKeepsTwoVisitorsApartWithFlatMemory`) | Doctrine host (DoctrineBundle, SQLite, the bundle's `CookieLogger`): ONE kernel, 1,200 consent submissions through `http_kernel` handle() + terminate() alternating two visitors (different choices, keys and IPs), no resetter: every logged row carries its own visitor's key, choice and anonymised IP, the shared EntityManager's unit of work stays empty, memory growth < 4 MiB after warm-up |
| `tests/Integration/Ddd/HostWithoutDoctrineKernelTest.php` (`testKeptAliveKernelKeepsTwoVisitorsApart`) | host without Doctrine: 600 submissions, two visitors, the host's own logger store, flat memory |
| Earlier regression tests (1.10) | consecutive requests on the same instances without `reset()` |

Rule 7: the bundle never clears the host's default EntityManager. `CookieLogger` inserts its rows with DBAL, resolves the
manager through `ManagerRegistry` per call, and keeps no log row in the identity map; clearing the
application's own identity map stays the host's job.

## Process cache (2.4.0) — REQ-RUNTIME-002 exception

**Owner decision, 2026-12-28:** `Cache\ProfilesProcessCache` is approved as a REQ-RUNTIME-002 exception (rules 1 and 2)
for this versioned cross-request process holder. The precedent is `CookieConsentSchemaReadySubscriber`'s schema memo.
Every property write carries `// @igor-ignore - Versioned process cache of committed consent-profile rows (plain column
arrays, no entity), re-validated against the shared generation token at the start of every unit; bounded by max_bytes /
max_age (REQ-RUNTIME-002 exception, owner OK 2026-12-28).`

Why it is safe to keep across requests (opt-in, `process_cache.enabled: false` by default):

- **Plain data only.** The holder keeps `{token, snapshot}`; the snapshot holds the committed rows of the enabled
  profiles and their translations as column arrays (no entity, no object, no secret, no request or user data). Every
  unit of work hydrates its own fresh, unmanaged entities from it (`Cache\ProfileHydrator`), and the repository's
  per-unit memo is still cleared at every boundary: nothing a request mutates reaches the next one.
- **Re-validated every unit.** The first read of each request, Messenger message or command reads the generation token
  from the shared pool; a different token, or a snapshot older than `max_age`, reloads.
- **Bounded.** One generation per process (replaced, never accumulated), capped by `max_bytes`; a larger snapshot is
  not kept.
- **Never stale from a transaction.** A load inside an open transaction is used for that unit only and never kept; the
  token is created before any row is loaded; a write deletes the token at once and again after the outermost commit
  (`Cache\ProfilesInvalidator`), so another process is stale at most for the writer's own unit. Raw SQL and restores
  the bundle does not see are bounded by `max_age` (or `nowo:cookie-consent:cache:invalidate`).
- **Not in the reset chains.** The holder is not tagged `kernel.reset` and is not among
  `CookieConsentPrivateManagerBoundarySubscriber`'s resettables; `reset()` exists for tests and the explicit API only.
  `Cache\ProfilesInvalidator` (unit state) is tagged `kernel.reset` and cleared at every end of unit.

| Test | What it proves |
| --- | --- |
| `tests/Integration/Kernel/WorkerKeptAliveDoctrineKernelTest.php` (`testAKeptAliveKernelLoadsTheProfilesOnceThenRunsNoSqlWithFlatMemory`) | ONE kept-alive kernel, no services resetter, 2,000 main requests alternating two locales and two routes: 1 load (2 DBAL queries), then 0 SQL on the config tables; the right profile and locale copy per request; one schema probe (`-1`); memory growth under 4 MiB after warm-up; a save in the same kernel costs exactly one reload |
| `tests/Integration/Kernel/ProcessCacheKernelTest.php` | admin definition new / edit / delete, profile settings save (with "only one default") and the provisioner each end with DEL #1 + DEL #2 and nothing owed; two kernels sharing a file SQLite database and a filesystem pool: a save in A is read by B's next request, a raw write is seen after `max_age` or the command |
| `tests/Unit/Cache/ProfilesProcessCacheTest.php`, `ProfilesGenerationTest.php`, `ProfilesInvalidatorTest.php` | hit (one GET, 0 SQL), miss (token saved before any row), mismatch, `max_age` (MockClock), oversize, pool failure, in-transaction load never kept, rollback, reset; key per database and table prefix; DEL #1 / DEL #2 and failures |
| `tests/Integration/ProcessCache/ProfileHydratorTest.php` | every column of `ClassMetadata::fieldMappings` of both entities round-trips; copies are unmanaged; a mutation in unit 1 is invisible in unit 2 |
| `tests/Integration/ProcessCache/ProfilesRepositoryProcessCacheTest.php` | the snapshot path chooses what the ORM path chooses (route, priority, default, several defaults); definitions queried by id |

