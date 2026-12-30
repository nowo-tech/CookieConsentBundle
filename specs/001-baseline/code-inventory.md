# Code inventory — 100% traceability

**Baseline spec**: [`spec.md`](spec.md)  
**Package**: `nowo-tech/cookie-consent-bundle`  
**Last audited**: 2026-12-30 (2.4.0)

## TypeScript production (`src/Resources/assets/src/`)

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/assets/src/apply-config.ts` | Runtime config merge | FR-UI-001 |
| `Resources/assets/src/apply-theme.ts` | Theme application | FR-UI-002 |
| `Resources/assets/src/apply-visual-config.ts` | Visual config | FR-UI-003 |
| `Resources/assets/src/category-toggles.ts` | Category toggles | FR-UI-004 |
| `Resources/assets/src/cookie-consent.css` | Modal styles | FR-UI-005 |
| `Resources/assets/src/cookie-consent.ts` | Modal entrypoint | FR-UI-006 |
| `Resources/assets/src/custom-event-polyfill.ts` | CustomEvent polyfill | FR-UI-007 |
| `Resources/assets/src/diagnostics.ts` | Diagnostics hooks | FR-UI-008 |
| `Resources/assets/src/form-serializer.ts` | Form serialization | FR-UI-009 |
| `Resources/assets/src/granular-cookie-toggles.ts` | Per-cookie toggles | FR-UI-010 |
| `Resources/assets/src/iframe-manager.ts` | Blocked iframe manager | FR-UI-011 |
| `Resources/assets/src/logger.ts` | Client logger; "script loaded" line once per page (REQ-ASSETS-005) | FR-UI-012 |
| `Resources/assets/src/inject-styles.ts` | Runtime CSS injection + CSP nonce | FR-CSP-002 |
| `Resources/assets/src/preferences-bubble.ts` | Bubble accent via CSSOM | FR-CSP-001 |
| `Resources/assets/src/step-manager.ts` | Step wizard UI | FR-UI-013 |
| `Resources/assets/src/csrf.ts` | SameOrigin CSRF helpers for XHR consent posts | FR-SEC-002 |
| `Resources/assets/src/vite-env.d.ts` | Vite client type declarations (build-time only) | FR-BUILD-001 |
| `Resources/assets/src/intro-more.ts` | "Show more" toggle of the clamped first-layer intro (1.23) | FR-UI-014 |
| `Resources/assets/src/motion.ts` | Close with a fade, timer fallback, no-transition path | FR-UI-015 |

## TypeScript tests (co-located Vitest)

Co-located Vitest sources under `src/` (compiled/tested in CI; not shipped to Packagist as runtime API).

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/assets/src/apply-config.test.ts` | Vitest: config apply | FR-TEST-TS-001 |
| `Resources/assets/src/apply-theme.test.ts` | Vitest: theme apply | FR-TEST-TS-001 |
| `Resources/assets/src/apply-visual-config.test.ts` | Vitest: visual config | FR-TEST-TS-001 |
| `Resources/assets/src/category-toggles.test.ts` | Vitest: category toggles | FR-TEST-TS-001 |
| `Resources/assets/src/cookie-consent.test.ts` | Vitest: modal core | FR-TEST-TS-001 |
| `Resources/assets/src/diagnostics.test.ts` | Vitest: diagnostics hooks | FR-TEST-TS-001 |
| `Resources/assets/src/logger-quiet.test.ts` | Vitest: quiet switch of the script-loaded banner | FR-TEST-TS-001 |
| `Resources/assets/src/custom-event-polyfill.test.ts` | Vitest: polyfill | FR-TEST-TS-001 |
| `Resources/assets/src/form-serializer.test.ts` | Vitest: form serializer | FR-TEST-TS-001 |
| `Resources/assets/src/granular-cookie-toggles.test.ts` | Vitest: granular toggles | FR-TEST-TS-001 |
| `Resources/assets/src/iframe-manager.test.ts` | Vitest: iframe manager | FR-TEST-TS-001 |
| `Resources/assets/src/logger.test.ts` | Vitest: logger | FR-TEST-TS-001 |
| `Resources/assets/src/preferences-bubble.test.ts` | Vitest: bubble accent | FR-TEST-TS-001 |
| `Resources/assets/src/step-manager.test.ts` | Vitest: step manager | FR-TEST-TS-001 |
| `Resources/assets/src/cookie-consent-css.test.ts` | Vitest: CSP-safe modal CSS | FR-TEST-TS-001 |
| `Resources/assets/src/csrf.test.ts` | Vitest: CSRF helpers | FR-TEST-TS-001 |
| `Resources/assets/src/inject-styles.test.ts` | Vitest: nonce-aware style injection | FR-TEST-TS-001 |
| `Resources/assets/src/theme-contrast.test.ts` | Vitest: theme contrast | FR-TEST-TS-001 |
| `Resources/assets/src/equal-prominence.test.ts` | Vitest: equal-prominence buttons | FR-TEST-TS-001 |
| `Resources/assets/src/intro-more.test.ts` | Vitest: intro "Show more" toggle | FR-TEST-TS-001 |
| `Resources/assets/src/motion.test.ts` | Vitest: close motion | FR-TEST-TS-001 |

## Symfony config, assets, translations, Twig (`src/Resources/`)

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/config/routing.yaml` | Routes | FR-ROUT-001 |
| `Resources/config/services.yaml` | Service wiring | FR-DI-001 |
| `Resources/public/cookieconsent.css` | Built/legacy CSS | FR-ASSET-001 |
| `Resources/public/nowo-cc-themes.css` | Theme CSS | FR-ASSET-001 |
| `Resources/public/nowo-consent-modal.js` | Vite build output | FR-BUILD-001 |
| `Resources/translations/NowoCookieConsentBundle.ca.yaml` | Translations | FR-I18N-001 |
| `Resources/translations/NowoCookieConsentBundle.de.yaml` | Translations | FR-I18N-001 |
| `Resources/translations/NowoCookieConsentBundle.en.yaml` | Translations | FR-I18N-001 |
| `Resources/translations/NowoCookieConsentBundle.es.yaml` | Translations | FR-I18N-001 |
| `Resources/translations/NowoCookieConsentBundle.fr.yaml` | Translations | FR-I18N-001 |
| `Resources/translations/NowoCookieConsentBundle.it.yaml` | Translations | FR-I18N-001 |
| `Resources/translations/NowoCookieConsentBundle.nl.yaml` | Translations | FR-I18N-001 |
| `Resources/translations/NowoCookieConsentBundle.pl.yaml` | Translations | FR-I18N-001 |
| `Resources/translations/NowoCookieConsentBundle.pt.yaml` | Translations | FR-I18N-001 |
| `Resources/views/_category_cookie_table.html.twig` | Modal partial | FR-TWIG-003 |
| `Resources/views/_diagnostics_script.html.twig` | Diagnostics partial | FR-TWIG-003 |
| `Resources/views/_preference_sections.html.twig` | Preferences partial | FR-TWIG-003 |
| `Resources/views/_preferences_bubble_icon_default.html.twig` | Bubble icon partial | FR-TWIG-003 |
| `Resources/views/_preferences_intro.html.twig` | Intro partial | FR-TWIG-003 |
| `Resources/views/admin/_admin_area_nav.html.twig` | Admin area tabs | FR-TWIG-003, 002 FR-CHROME-002 |
| `Resources/views/admin/config/settings.html.twig` | Admin settings | FR-TWIG-003 |
| `Resources/views/admin/cookie_definition/form.html.twig` | Admin form | FR-TWIG-003 |
| `Resources/views/admin/cookie_definition/index.html.twig` | Admin index | FR-TWIG-003 |
| `Resources/views/cookie_consent.html.twig` | Bootstrap modal | FR-TWIG-003 |
| `Resources/views/cookie_consent.tailwind.html.twig` | Tailwind modal | FR-TWIG-003 |
| `Resources/views/cookie_consent_manage_link.html.twig` | Manage link | FR-TWIG-003 |
| `Resources/views/cookie_consent_preferences_bubble.html.twig` | Preferences bubble | FR-TWIG-003 |
| `Resources/views/form/cookie_consent_theme.html.twig` | Form theme Bootstrap | FR-TWIG-003 |
| `Resources/views/form/cookie_consent_theme.tailwind.html.twig` | Form theme Tailwind | FR-TWIG-003 |
| `Resources/public/nowo-cookie-consent.css` | CSP-safe modal stylesheet (no injected inline styles needed) | FR-ASSET-002, FR-CSP-002 |
| `Resources/public/nowo-cookie-consent-admin.css` | Admin UI stylesheet on UiKit tokens | FR-ASSET-002, FR-ADMIN-001 |
| `Resources/views/admin/cookie_definition/_translations_tabs.html.twig` | Per-locale translation tabs (FormKit `locale_tabs`) | FR-TWIG-003, FR-I18N-002 |
| `Resources/views/_intro_more.html.twig` | "Show more" intro toggle partial (1.23) | FR-TWIG-003, FR-UI-014 |

## PHP classes
| `Config/CmpUxOptionsResolver.php` | Config helper | FR-CFG-003 |
| `Config/CookieConsentConfigPayloadFactory.php` | Config helper | FR-CFG-003 |
| `Config/CookieConsentConfigResolver.php` | Config helper | FR-CFG-003 |
| `Config/CookieConsentConfigSelector.php` | Config helper | FR-CFG-003 |
| `Config/CookieConsentRoutePatternMatcher.php` | Config helper | FR-CFG-003 |
| `Config/CookieConsentRouteTargeting.php` | Config helper | FR-CFG-003 |
| `Config/CookieInventoryNormalizer.php` | Config helper | FR-CFG-003 |
| `Config/CookieInventoryProvider.php` | Config helper | FR-CFG-003 |
| `Config/PreferencesBubbleIconSanitizer.php` | Config helper | FR-CFG-003 |
| `Config/ResolvedCookieConsentConfig.php` | Config helper | FR-CFG-003 |
| `Controller/CookieConsentConfigApiController.php` | HTTP controller | FR-CTRL-001 |
| `Controller/CookieConsentConfigSettingsAdminController.php` | HTTP controller | FR-CTRL-001 |
| `Controller/CookieConsentController.php` | HTTP controller | FR-CTRL-001 |
| `Controller/CookieDefinitionAdminController.php` | HTTP controller | FR-CTRL-001 |
| `Cookie/CookieChecker.php` | Cookie handling | FR-COOKIE-001 |
| `Cookie/CookieHandler.php` | Cookie handling | FR-COOKIE-001 |
| `Cookie/CookieLogger.php` | Cookie handling (consent log in one runner transaction) | FR-COOKIE-001, FR-CONC-001 |
| `Clock/SystemClock.php` | Default PSR-20 clock | FR-DI-002 |
| `DependencyInjection/Compiler/CookieConsentSecurityPass.php` | Security wiring | FR-SEC-001 |
| `DependencyInjection/Compiler/TwigPathsPass.php` | Compiler pass | FR-TWIG-001 |
| `DependencyInjection/Configuration.php` | Config tree | FR-CFG-001 |
| `DependencyInjection/NowoCookieConsentExtension.php` | DI extension | FR-CFG-002 |
| `DependencyInjection/TablePrefixListener.php` | Table prefix for the bundle entities | FR-CFG-002 |
| `Entity/CookieConsentConfig.php` | Doctrine entity | FR-ORM-001 |
| `Entity/CookieConsentConfigTranslation.php` | Doctrine entity | FR-ORM-001 |
| `Entity/CookieConsentLog.php` | Doctrine entity | FR-ORM-001 |
| `Entity/CookieDefinition.php` | Doctrine entity | FR-ORM-001 |
| `Entity/CookieDefinitionTranslation.php` | Doctrine entity | FR-ORM-001 |
| `Enum/CategoryEnum.php` | Enum | FR-ENUM-001 |
| `Enum/CookieNameEnum.php` | Enum | FR-ENUM-001 |
| `Enum/DisabledRoutesEnum.php` | Enum | FR-ENUM-001 |
| `EventSubscriber/CookieConsentAdminAccessSubscriber.php` | Admin access gate | FR-SEC-001 |
| `EventSubscriber/CookieConsentConfigTranslationSubscriber.php` | Events | FR-EVT-001 |
| `EventSubscriber/CookieConsentFormSubscriber.php` | Events | FR-EVT-001 |
| `EventSubscriber/CookieConsentRuntimeCacheResetSubscriber.php` | Worker memo reset | FR-WORKER-002 |
| `EventSubscriber/CookieConsentSchemaReadySubscriber.php` | Events | FR-EVT-001, FR-EVT-002 |
| `EventListener/CookieConsentConfigRuntimeCacheListener.php` | Doctrine cache invalidation | FR-WORKER-002 |
| `EventListener/CookieConsentConflictListener.php` | Conflict answers (409 + CONFLICT codes), closed manager replacement | FR-CONC-002 |
| `DependencyInjection/Compiler/CookieConsentCommitTrackingPass.php` | Commit-tracking scope (bundle connection / transaction-doctrine ledger) | FR-CONC-002 |
| `Form/CookieConsentType.php` | Form type | FR-FORM-001 |
| `Form/CookieDefinitionTranslationType.php` | Form type | FR-FORM-001 |
| `Form/CookieDefinitionType.php` | Form type | FR-FORM-001 |
| `Locale/LocaleResolver.php` | Locale | FR-LOCALE-001 |
| `NowoCookieConsentBundle.php` | Bundle entry | FR-BUNDLE-001 |
| `Render/CookieConsentModalRenderer.php` | Modal render | FR-TWIG-003 |
| `Repository/CookieConsentConfigRepository.php` | Repository | FR-ORM-002 |
| `Repository/CookieConsentConfigTranslationRepository.php` | Repository | FR-ORM-002 |
| `Repository/CookieDefinitionRepository.php` | Repository | FR-ORM-002 |
| `Repository/CookieDefinitionTranslationRepository.php` | Repository | FR-ORM-002 |
| `Security/CookieConsentAccessCheckerInterface.php` | Admin access contract | FR-SEC-001 |
| `Security/ConfigurableCookieConsentAccessChecker.php` | Role-based checker | FR-SEC-001 |
| `Security/AllowAllCookieConsentAccessChecker.php` | Demo allow-all checker | FR-SEC-001 |
| `Twig/CmpUxTwigExtension.php` | Twig extension | FR-TWIG-002 |
| `Twig/CookieConsentAdminTwigExtension.php` | Admin Twig globals | FR-TWIG-002 |
| `Twig/CookieConsentTranslationTwigExtension.php` | DB profile `nowo_cookie_consent_trans` | FR-WORKER-003 |
| `Twig/CookieConsentTwigExtension.php` | Twig extension | FR-TWIG-002 |
| `Admin/AdminPageFactory.php` | UiKit admin page view models (list / form / settings) | FR-ADMIN-001 |
| `Admin/CookieConsentAreaNavProvider.php` | UiKit area-nav registry provider (`cookie_consent`) | FR-ADMIN-001 |
| `Admin/CookieConsentConfigSettingsSection.php` | Admin settings sections (slug + FormType per tab) | FR-ADMIN-002 |
| `Form/DeleteCookieDefinitionType.php` | CSRF-protected delete row action | FR-FORM-001 |
| `Form/FormKitPlaceholders.php` | FormKit placeholder key handling | FR-FORM-002 |
| `Form/Settings/AbstractCookieConsentConfigSettingsType.php` | Per-section settings form | FR-ADMIN-002, FR-FORM-001 |
| `Form/Settings/CookieConsentConfigAppearanceSettingsType.php` | Per-section settings form | FR-ADMIN-002, FR-FORM-001 |
| `Form/Settings/CookieConsentConfigBehaviorSettingsType.php` | Per-section settings form | FR-ADMIN-002, FR-FORM-001 |
| `Form/Settings/CookieConsentConfigConsentModalSettingsType.php` | Per-section settings form | FR-ADMIN-002, FR-FORM-001 |
| `Form/Settings/CookieConsentConfigFullSettingsType.php` | Per-section settings form | FR-ADMIN-002, FR-FORM-001 |
| `Form/Settings/CookieConsentConfigPreferencesModalSettingsType.php` | Per-section settings form | FR-ADMIN-002, FR-FORM-001 |
| `Form/Settings/CookieConsentConfigProfileSettingsType.php` | Per-section settings form | FR-ADMIN-002, FR-FORM-001 |
| `Form/Settings/CookieConsentConfigRouteTargetingSettingsType.php` | Per-section settings form | FR-ADMIN-002, FR-FORM-001 |
| `Http/ColdStartRequestAttributes.php` | Cold-start request attribute contract (skip DB-backed consent) | FR-CFG-004 |
| `Locale/ConfiguredLocales.php` | `enabled_locales` normalizer (list / parameter / env) | FR-I18N-002 |
| `Config/ConsentProfileView.php` | Read-only scalar view of the resolved consent profile (1.28) | FR-VIEW-001 |
| `Config/CookieDefinitionView.php` | Read-only scalar view of a cookie definition (1.28) | FR-VIEW-001 |
| `Cookie/ConsentCookie.php` | Cookie value object of the writer port (1.30) | FR-PORT-001 |
| `Cookie/ConsentCookieJar.php` | Immutable jar of consent cookies to set / clear (1.30) | FR-PORT-001 |
| `Cookie/ConsentCookieWriterInterface.php` | Framework-free cookie writer port (1.30) | FR-PORT-001 |
| `Cookie/CookieCheckerInterface.php` | Consent checker port | FR-COOKIE-001 |
| `Cookie/CookieLoggerInterface.php` | Consent logger port (scalars) | FR-COOKIE-001 |
| `Cookie/NullCookieLogger.php` | No-op logger for hosts without Doctrine | FR-COOKIE-001, FR-DDD-001 |
| `Cookie/ConsentRequestCookies.php` | Consent cookies read from the request as scalars | FR-COOKIE-001 |
| `Cookie/ConsentIpAnonymizer.php` | IP anonymisation before logging | FR-COOKIE-002 |
| `Cookie/ConsentKey.php` | Strict consent key format, new random key otherwise (1.30.2) | FR-COOKIE-002, FR-EXACT-001 |
| `DependencyInjection/Compiler/ConsentCookieWriterPass.php` | 2.0: refuses a decorated / replaced `CookieHandler` while the writer port is the bundle's | FR-PORT-001 |
| `DependencyInjection/Compiler/CookieConsentRemovedPortsPass.php` | 2.0: build error for services still using a removed type (W1-1 loader-error check) | FR-PORT-001 |
| `Doctrine/BundleManagerGuard.php` | 2.0: repository saves only through the bundle's manager and an entity it holds (W1-2) | FR-DDD-003 |
| `DependencyInjection/Compiler/CookieConsentEntityManagerPass.php` | Mapping only on the dedicated entity manager (1.27, 1.30.1) | FR-DDD-002 |
| `DependencyInjection/Compiler/CookieConsentWithoutDoctrinePass.php` | Host without Doctrine: null logger, no ORM services | FR-DDD-001 |
| `Doctrine/CookieConsentManagerRegistry.php` | Registry resolving bundle entities to the dedicated manager | FR-DDD-002 |
| `Doctrine/ExcludedEntityNamespaceDriver.php` | Driver mapping nothing for the bundle namespace on other managers (1.30.1) | FR-DDD-002 |
| `Doctrine/UtcDateTimeImmutableType.php` | UTC datetime type of the consent log | FR-ORM-001 |
| `Doctrine/ConsentLogCollationListener.php` | Binary NO PAD collation on cookie_consent_key / ip_address (1.30.2) | FR-EXACT-001 |
| `Event/ConsentSavedEvent.php` | Scalar event after the consent was logged | FR-EVT-003 |
| `EventSubscriber/CookieConsentOutdatedConsentSubscriber.php` | Re-consent when the profile requires it | FR-EVT-001 |
| `Http/ConsentCookieJarApplier.php` | Writes a ConsentCookieJar on the response | FR-PORT-001 |
| `Http/ConsentCookieResponseWriter.php` | Per-response writer built by the listeners | FR-PORT-001 |
| `PersonalData/CookieConsentErasureResult.php` | Erasure counts | FR-GDPR-001 |
| `PersonalData/CookieConsentIpWindow.php` | IP + time window value object | FR-GDPR-002 |
| `PersonalData/CookieConsentIpWindowProviderInterface.php` | IP window provider port | FR-GDPR-002 |
| `PersonalData/CookieConsentLogRows.php` | Exact re-check of log rows (===) | FR-GDPR-001, FR-EXACT-001 |
| `PersonalData/CookieConsentPersonalDataErasedEvent.php` | Scalar event after the erasure committed | FR-GDPR-001 |
| `PersonalData/CookieConsentPersonalDataEraser.php` | Erases consent log rows of a subject | FR-GDPR-001 |
| `PersonalData/CookieConsentPersonalDataEraserInterface.php` | Eraser port | FR-GDPR-001 |
| `PersonalData/CookieConsentPersonalDataExporter.php` | Exports consent log rows of a subject | FR-GDPR-003 |
| `PersonalData/CookieConsentPersonalDataExporterInterface.php` | Exporter port | FR-GDPR-003 |
| `PersonalData/CookieConsentPersonalDataSubject.php` | Subject VO, refuses unusable keys (1.30.2) | FR-GDPR-002, FR-EXACT-001 |
| `PersonalData/CookieConsentPersonalDataSubjectResolverInterface.php` | Subject resolver port | FR-GDPR-002 |
| `PersonalData/IpWindowSubjectResolver.php` | Default resolver by IP window | FR-GDPR-002 |
| `PersonalData/UserKit/CookieConsentLogsPersonalDataEraser.php` | Optional UserKit eraser bridge | FR-GDPR-004 |
| `PersonalData/UserKit/CookieConsentsPersonalDataExportProvider.php` | Optional UserKit export bridge | FR-GDPR-004 |
| `PersonalData/UserKit/UserKitSubjects.php` | UserKit user to subjects | FR-GDPR-004 |

## Sources added 1.33–1.34 (sweep 2026-11-22)

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Concurrency/RowVersionGuard.php` | Compare-and-swap of the version column of an edited row (REQ-RUNTIME-003 rule 4, optimistic concurrency). | FR-CONC-004 |
| `Concurrency/StaleVersionException.php` | An admin edit was made on a page that is no longer current: another admin saved the same row after the page was opened (REQ-RUNTIME-003 rule 4, optimistic concu | FR-CONC-004 |
| `Concurrency/VersionedRowInterface.php` | An entity whose admin edits are checked against a row version (REQ-RUNTIME-003 rule 4). | FR-CONC-004 |
| `Config/CookieConsentConfigReader.php` | Default `CookieConsentConfigReaderInterface` (1.34): maps the repository's enabled profiles to `ConsentProfileView` value objects. | FR-CFG-005 |
| `Config/CookieConsentConfigReaderInterface.php` | Read port over the consent profiles (1.34, REQ-ARCH-001 rules 1 and 3): host code (a DDD application layer, an admin entry point, a bootstrap check) reads the p | FR-CFG-005 |
| `DependencyInjection/Compiler/CookieConsentPrivateEntityManagerPass.php` | 2.0: private manager mode on the default manager (dedicated manager kept), source and DBAL middleware (REQ-ARCH-001 rule 6) | FR-DDD-003 |
| `EventSubscriber/CookieConsentPrivateManagerBoundarySubscriber.php` | 1.34 (the only mode on the default manager since 2.0): drops the bundle's private entity manager, and clears the memos that hold its entities, at every outermost unit- | FR-DDD-003 |
| `Form/RowVersionField.php` | The hidden base token of an admin edit form (REQ-RUNTIME-003 rule 4): the row version of the page, unmapped. | FR-CONC-004 |

## Sources added 1.36 (provisioning port)

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `DependencyInjection/Compiler/CookieConsentProvisionerPass.php` | 1.36: resolves the source manager of the provisioning port's private manager (`doctrine.entity_manager`, else the default manager). | FR-PROV-002 |
| `Provisioning/CookieConsentProvisionerInterface.php` | Host write port for seeding and provisioning (1.36, REQ-ARCH-001 rules 1 and 3). | FR-PROV-001 |
| `Provisioning/CookieConsentProvisioner.php` | Default provisioner: own private manager, runner transaction, lock, retries, row version. | FR-PROV-001, FR-PROV-002, FR-PROV-003 |
| `Provisioning/DefaultProfileSpec.php` | Value object: the managed settings and copies of the default profile. | FR-PROV-001 |
| `Provisioning/ProfileTranslationSpec.php` | Value object: the profile copy of one locale. | FR-PROV-001 |
| `Provisioning/CookieDefinitionSpec.php` | Value object: one cookie of the default profile (natural key: its name). | FR-PROV-001 |
| `Provisioning/CookieDefinitionTranslationSpec.php` | Value object: provider and purpose of a cookie in one locale. | FR-PROV-001 |
| `Provisioning/CookieDefinitionSpecs.php` | Value object: the cookie list of `upsertCookieDefinitions()` (one per name). | FR-PROV-001 |
| `Provisioning/ProvisioningResult.php` | Value object: created / updated / unchanged counts and the profile id. | FR-PROV-001 |
| `Provisioning/ProvisioningLock.php` | Provisioning lock (internal): MySQL / MariaDB `GET_LOCK()`, PostgreSQL `pg_advisory_xact_lock()`. | FR-PROV-003 |
| `Provisioning/SpecAssert.php` | Validation shared by the value objects (internal). | FR-PROV-001 |
| `Provisioning/InvalidProvisioningSpecException.php` | A value object built with a value the bundle cannot store. | FR-PROV-001 |
| `Provisioning/CookieConsentProvisioningException.php` | No default profile, or a unique key that still refused the write after every attempt. | FR-PROV-002, FR-PROV-003 |

## Process cache of the consent profiles (2.4.0)

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Cache/CookieConsentCacheInvalidatorInterface.php` | Public invalidation port for writes the bundle does not see | FR-CACHE-003 |
| `Cache/ProfileHydrator.php` | Fresh unmanaged profile and translation copies from a snapshot | FR-CACHE-002 |
| `Cache/ProfilesGeneration.php` | Generation token in the shared PSR-6 pool | FR-CACHE-001 |
| `Cache/ProfilesInvalidator.php` | Two deletes of the token, at once and after commit | FR-CACHE-003 |
| `Cache/ProfilesProcessCache.php` | The single process holder `{token, snapshot}` | FR-CACHE-001 |
| `Cache/ProfilesSnapshot.php` | Committed rows as plain column arrays | FR-CACHE-001 |
| `Command/CookieConsentCacheInvalidateCommand.php` | `nowo:cookie-consent:cache:invalidate` | FR-CACHE-003 |
| `DependencyInjection/Compiler/CookieConsentProcessCachePass.php` | Build-time checks of `process_cache` | FR-CACHE-004 |
| `EventListener/SiteBackupRestoreCacheListener.php` | Invalidates on a finished or failed restore | FR-CACHE-003 |

## Illustrations (2.2)

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Illustration/CookieConsentIllustration.php` | Validated picture value object | FR-ILL-001 |
| `Illustration/CookieConsentIllustrationContext.php` | Slot, locale and profile given to the provider | FR-ILL-002 |
| `Illustration/CookieConsentIllustrationProviderInterface.php` | Host port that picks a picture | FR-ILL-002 |
| `Illustration/CookieConsentIllustrationResolver.php` | Provider, then configuration, with safe fallback | FR-ILL-002 |
| `Illustration/CrossOriginIllustrationException.php` | URL on another origin than the request | FR-ILL-001 |
| `Twig/CookieConsentIllustrationTwigExtension.php` | Twig access to the illustrations | FR-ILL-003 |
| `Resources/views/_illustration.html.twig` | Illustration frame and image markup | FR-ILL-003 |
| `Resources/assets/src/illustration.ts` | One pop of the bubble picture after a choice | FR-ILL-003 |
| `Resources/assets/src/illustration.test.ts` | Vitest of `illustration.ts` | FR-TEST-TS-001 |

## Admin route prefix (2.3.0)

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Routing/CookieConsentRouteLoader.php` | `nowo_cookie_consent` route loader, `web_ui.route_prefix` | FR-ROUT-002 |
| `Controller/CookieConsentPrefixRedirectController.php` | 301 / 308 redirects of the old admin paths | FR-ROUT-003 |

## Coverage summary

| Category | Files | Mapped |
| --- | ---: | ---: |
| TypeScript production | 19 | 19 |
| TypeScript tests (Vitest) | 19 | 19 |
| Resources (YAML/CSS/JS/i18n/Twig) | 33 | 33 |
| PHP classes | 109 | 109 |
| Sources added 1.33–1.34 (sweep 2026-11-22) | 8 | 8 |
| Process cache of the consent profiles (2.4.0) | 9 | 9 |
| Illustrations (2.2) | 9 | 9 |
| Admin route prefix (2.3.0) | 2 | 2 |
| **Total production sources** | **224** | **224** |

Audit command: `git ls-files src | wc -l` → **224** (2026-12-30, 2.4.0). The category rows above are not re-split; the total
is the verified file count and every tracked file under `src/` is named in this inventory (checked by script). Co-located
Vitest files are included.
