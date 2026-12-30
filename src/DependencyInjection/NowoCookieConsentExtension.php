<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\DependencyInjection;

use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Nowo\CookieConsentBundle\Cache\CookieConsentCacheInvalidatorInterface;
use Nowo\CookieConsentBundle\Cache\ProfileHydrator;
use Nowo\CookieConsentBundle\Cache\ProfilesGeneration;
use Nowo\CookieConsentBundle\Cache\ProfilesInvalidator;
use Nowo\CookieConsentBundle\Cache\ProfilesProcessCache;
use Nowo\CookieConsentBundle\Command\CookieConsentCacheInvalidateCommand;
use Nowo\CookieConsentBundle\Config\CookieConsentConfigResolver;
use Nowo\CookieConsentBundle\Config\CookieInventoryNormalizer;
use Nowo\CookieConsentBundle\Config\CookieInventoryProvider;
use Nowo\CookieConsentBundle\Controller\CookieConsentConfigSettingsAdminController;
use Nowo\CookieConsentBundle\Controller\CookieDefinitionAdminController;
use Nowo\CookieConsentBundle\Cookie\CookieLogger;
use Nowo\CookieConsentBundle\DependencyInjection\Compiler\CookieConsentCommitTrackingPass;
use Nowo\CookieConsentBundle\DependencyInjection\Compiler\CookieConsentPrivateEntityManagerPass;
use Nowo\CookieConsentBundle\DependencyInjection\Compiler\CookieConsentProvisionerPass;
use Nowo\CookieConsentBundle\Doctrine\ConsentLogCollationListener;
use Nowo\CookieConsentBundle\Doctrine\CookieConsentManagerRegistry;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\EventListener\CookieConsentConflictListener;
use Nowo\CookieConsentBundle\EventListener\SiteBackupRestoreCacheListener;
use Nowo\CookieConsentBundle\EventSubscriber\CookieConsentConfigTranslationSubscriber;
use Nowo\CookieConsentBundle\EventSubscriber\CookieConsentPrivateManagerBoundarySubscriber;
use Nowo\CookieConsentBundle\EventSubscriber\CookieConsentSchemaReadySubscriber;
use Nowo\CookieConsentBundle\Illustration\CookieConsentIllustrationProviderInterface;
use Nowo\CookieConsentBundle\Locale\ConfiguredLocales;
use Nowo\CookieConsentBundle\Locale\LocaleResolver;
use Nowo\CookieConsentBundle\PersonalData\CookieConsentIpWindowProviderInterface;
use Nowo\CookieConsentBundle\PersonalData\CookieConsentPersonalDataEraser;
use Nowo\CookieConsentBundle\PersonalData\CookieConsentPersonalDataExporter;
use Nowo\CookieConsentBundle\PersonalData\CookieConsentPersonalDataSubjectResolverInterface;
use Nowo\CookieConsentBundle\PersonalData\IpWindowSubjectResolver;
use Nowo\CookieConsentBundle\PersonalData\UserKit\CookieConsentLogsPersonalDataEraser;
use Nowo\CookieConsentBundle\PersonalData\UserKit\CookieConsentsPersonalDataExportProvider;
use Nowo\CookieConsentBundle\Provisioning\CookieConsentProvisioner;
use Nowo\CookieConsentBundle\Provisioning\CookieConsentProvisionerInterface;
use Nowo\CookieConsentBundle\Repository\CookieConsentConfigRepository;
use Nowo\CookieConsentBundle\Repository\CookieConsentConfigTranslationRepository;
use Nowo\CookieConsentBundle\Repository\CookieDefinitionRepository;
use Nowo\CookieConsentBundle\Repository\CookieDefinitionTranslationRepository;
use Nowo\CookieConsentBundle\Routing\CookieConsentRouteLoader;
use Nowo\CookieConsentBundle\Security\AllowAllCookieConsentAccessChecker;
use Nowo\CookieConsentBundle\Security\ConfigurableCookieConsentAccessChecker;
use Nowo\CookieConsentBundle\Security\CookieConsentAccessCheckerInterface;
use Nowo\TransactionDoctrine\PrivateManager\PrivateEntityManager;
use Nowo\TransactionDoctrine\PrivateManager\PrivateEntityManagerMiddleware;
use Nowo\TransactionDoctrine\PrivateManager\PrivateManagerRegistry;
use Nowo\TransactionDoctrine\Symfony\Conflict\ConflictResponsePolicy;
use Nowo\TransactionDoctrine\WriteUnit\CommitLedger;
use Nowo\TransactionDoctrine\WriteUnit\Dbal\CommitTrackingMiddleware;
use Nowo\UiKitBundle\Theme\ThemeSlots;
use Nowo\UserKitBundle\PersonalData\PersonalDataEraserInterface as UserKitPersonalDataEraserInterface;
use Psr\Clock\ClockInterface;
use Symfony\Component\Asset\Package;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\DependencyInjection\Argument\IteratorArgument;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Translation\Loader\ArrayLoader;

use function array_key_exists;
use function class_exists;
use function interface_exists;
use function is_array;
use function is_bool;
use function is_string;
use function sprintf;

/**
 * Loads bundle configuration and registers services in the container.
 */
final class NowoCookieConsentExtension extends Extension implements PrependExtensionInterface
{
    /** Container parameter holding `doctrine.entity_manager` (null: the default entity manager). */
    public const ENTITY_MANAGER_PARAMETER = 'nowo_cookie_consent.doctrine.entity_manager';

    /** Defined when DoctrineBundle is registered (1.28): Symfony's mapping pass is skipped otherwise. */
    public const MAPPING_ENABLED_PARAMETER = 'nowo_cookie_consent.doctrine.mapping_enabled';

    /** Tag of the {@see CookieConsentIpWindowProviderInterface} services (autoconfigured, 1.29). */
    public const IP_WINDOW_PROVIDER_TAG = 'nowo_cookie_consent.personal_data.ip_window_provider';

    /** Registry decorator wired into the bundle's repositories and logger when `doctrine.entity_manager` is set. */
    public const MANAGER_REGISTRY_SERVICE = 'nowo_cookie_consent.manager_registry';

    /** 1.31: real commits counted by {@see self::COMMIT_TRACKING_MIDDLEWARE}, read by the conflict answer. */
    public const COMMIT_LEDGER_SERVICE = 'nowo_cookie_consent.commit_ledger';

    /** 1.31: transaction-doctrine's commit-tracking DBAL middleware (scoped by {@see CookieConsentCommitTrackingPass}). */
    public const COMMIT_TRACKING_MIDDLEWARE = 'nowo_cookie_consent.commit_tracking_middleware';

    /** 1.31: container parameter holding `conflict_response.commit_tracking` (bundle, all or off). */
    public const COMMIT_TRACKING_PARAMETER = 'nowo_cookie_consent.conflict_response.commit_tracking';

    /**
     * 1.34: container parameter holding whether the private entity manager is on. Since 2.0 it is on whenever DoctrineBundle
     * is registered, except with a dedicated `doctrine.entity_manager` (the DDD option) and `private_entity_manager`
     * unset ({@see CookieConsentPrivateEntityManagerPass} turns it off then).
     */
    public const PRIVATE_ENTITY_MANAGER_PARAMETER = 'nowo_cookie_consent.doctrine.private_entity_manager';

    /**
     * 1.34: container parameter holding the application's manager the private one is created on: `doctrine.entity_manager`,
     * else the default entity manager (resolved by {@see CookieConsentPrivateEntityManagerPass}).
     */
    public const PRIVATE_SOURCE_MANAGER_PARAMETER = 'nowo_cookie_consent.private_entity_manager.source_manager';

    /** 1.34: the bundle's private entity manager (the only mode on the application's default manager since 2.0). */
    public const PRIVATE_ENTITY_MANAGER_SERVICE = 'nowo_cookie_consent.private_entity_manager';

    /** 1.34: the registry the bundle's repositories and conflict listener get in private mode (bundle entities → the private manager). */
    public const PRIVATE_REGISTRY_SERVICE = 'nowo_cookie_consent.private_manager_registry';

    /** 1.34: tells the private manager how the connection's transactions end (tagged by {@see CookieConsentPrivateEntityManagerPass}). */
    public const PRIVATE_MIDDLEWARE_SERVICE = 'nowo_cookie_consent.private_entity_manager_middleware';

    /**
     * 1.35: container parameter holding `doctrine.private_entity_manager` as configured (null: unset, true), defined only
     * with DoctrineBundle; read by {@see CookieConsentPrivateEntityManagerPass}.
     */
    public const PRIVATE_ENTITY_MANAGER_SETTING_PARAMETER = 'nowo_cookie_consent.doctrine.private_entity_manager_setting';

    /** 2.0: the notice of `doctrine.private_entity_manager: true` when it has no effect (the entities are on the default manager). */
    public const PRIVATE_ENTITY_MANAGER_TRUE_DEPRECATION = 'The "nowo_cookie_consent.doctrine.private_entity_manager" option has no effect since 2.0 (the private entity manager is the only mode on your default entity manager); remove it. It is removed in 3.0.';

    /** 1.34: the bundle named in the private manager's log messages. */
    public const BUNDLE_NAME = 'NowoCookieConsentBundle';

    /** 1.36: the private entity manager of the provisioning port (its own, whatever `doctrine.private_entity_manager` says). */
    public const PROVISIONER_ENTITY_MANAGER_SERVICE = 'nowo_cookie_consent.provisioner_entity_manager';

    /**
     * 1.36: container parameter holding the application's manager the provisioning manager is created on: `doctrine.entity_manager`,
     * else "" until {@see CookieConsentProvisionerPass} resolves the application's default manager.
     */
    public const PROVISIONER_SOURCE_MANAGER_PARAMETER = 'nowo_cookie_consent.provisioner.source_manager';

    /** 2.4.0: container parameter holding `process_cache.pool`, defined only when the process cache is on (checked by CookieConsentProcessCachePass). */
    public const PROCESS_CACHE_POOL_PARAMETER = 'nowo_cookie_consent.process_cache.pool_id';

    /** 2.4.0: alias of the configured `process_cache.pool`. */
    public const PROCESS_CACHE_POOL_SERVICE = 'nowo_cookie_consent.process_cache.pool';

    /** 1.34: the bundle's entity namespace (resolved to the private manager). */
    public const ENTITY_NAMESPACE = 'Nowo\\CookieConsentBundle\\Entity';

    /**
     * Processes configuration and loads service definitions.
     *
     * @param array<int, array<string, mixed>> $configs The bundle configuration arrays
     * @param ContainerBuilder $container The service container builder
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config        = $this->processConfiguration($configuration, $configs);
        self::assertLiteralBoolean('security.allow_unauthenticated', $config['security']['allow_unauthenticated']);
        self::assertLiteralBoolean('web_ui.enabled', $config['web_ui']['enabled']);

        $tablePrefix = trim((string) ($config['doctrine']['table_prefix'] ?? ''));

        $container->setParameter('nowo_cookie_consent.doctrine.table_prefix', $tablePrefix);
        $entityManagerName = $config['doctrine']['entity_manager'] ?? null;
        $entityManagerName = is_string($entityManagerName) && trim($entityManagerName) !== '' ? trim($entityManagerName) : null;
        $container->setParameter(self::ENTITY_MANAGER_PARAMETER, $entityManagerName);
        if ($this->hasDoctrineBundle($container)) {
            // 1.28: the entities are mapped only when DoctrineBundle is registered (standard hosts: as before).
            $container->setParameter(self::MAPPING_ENABLED_PARAMETER, true);
        }
        $container->setParameter('nowo_cookie_consent.table_prefix', $tablePrefix);
        $container->setParameter('nowo_cookie_consent.categories', $config['categories']);
        $container->setParameter('nowo_cookie_consent.use_logger', $config['use_logger']);
        $container->setParameter('nowo_cookie_consent.use_database_config', $config['use_database_config']);
        $container->setParameter('nowo_cookie_consent.schema_ready_cache_ttl', $config['schema_ready_cache_ttl']);
        $container->setParameter('nowo_cookie_consent.process_cache.enabled', $config['process_cache']['enabled']);
        $container->setParameter('nowo_cookie_consent.use_cookie_inventory', $config['use_cookie_inventory']);
        $container->setParameter(
            'nowo_cookie_consent.cookie_inventory',
            CookieInventoryNormalizer::normalize($config['cookie_inventory']),
        );
        $container->setParameter('nowo_cookie_consent.fetch_config_via_api', $config['fetch_config_via_api']);
        $container->setParameter('nowo_cookie_consent.http_only', $config['http_only']);
        $container->setParameter('nowo_cookie_consent.form_action', $config['form_action']);
        $container->setParameter('nowo_cookie_consent.csrf_protection', $config['csrf_protection']);
        $container->setParameter('nowo_cookie_consent.disabled_routes', $config['disabled_routes']);
        $container->setParameter('nowo_cookie_consent.privacy_route', $config['privacy_route'] ?? null);
        $container->setParameter('nowo_cookie_consent.skip_render_routes', $config['skip_render_routes']);
        $container->setParameter('nowo_cookie_consent.render_routes', $config['render_routes']);
        $container->setParameter('nowo_cookie_consent.route_targeting_mode', $config['route_targeting_mode']);
        $container->setParameter('nowo_cookie_consent.target_routes', $config['target_routes']);
        $container->setParameter('nowo_cookie_consent.default_locale', $config['default_locale']);
        // enabled_locales may be a parameter (%app.locales%, %kernel.enabled_locales%): the kernel resolves it before
        // load(), a direct load() caller may not. An env var (%env(json:APP_LOCALES)%) stays a placeholder until runtime.
        $enabledLocales = $container->getParameterBag()->resolveValue($config['enabled_locales']);
        $usedEnvs       = [];
        $container->resolveEnvPlaceholders($enabledLocales, null, $usedEnvs);
        $runtimeLocales = $usedEnvs !== [];
        $container->setParameter('nowo_cookie_consent.enabled_locales', $runtimeLocales ? $enabledLocales : ConfiguredLocales::normalize($enabledLocales));
        $container->setParameter('nowo_cookie_consent.detect_locale_from_accept_language', $config['detect_locale_from_accept_language']);
        $container->setParameter('nowo_cookie_consent.ui_theme', $config['ui_theme']);
        $container->setParameter('nowo_cookie_consent.color_theme', $config['color_theme']);
        $container->setParameter('nowo_cookie_consent.dark_mode_enabled', $config['dark_mode_enabled']);
        $container->setParameter('nowo_cookie_consent.disable_transitions', $config['disable_transitions']);
        $container->setParameter('nowo_cookie_consent.disable_page_interaction', $config['disable_page_interaction']);
        $container->setParameter('nowo_cookie_consent.two_step_modal', $config['two_step_modal']);
        $container->setParameter('nowo_cookie_consent.open_preferences_modal', $config['open_preferences_modal']);
        $container->setParameter('nowo_cookie_consent.manage_iframe_placeholders', $config['manage_iframe_placeholders']);
        $container->setParameter('nowo_cookie_consent.granular_cookie_selection', $config['granular_cookie_selection']);
        $container->setParameter('nowo_cookie_consent.preferences_bubble_enabled', $config['preferences_bubble_enabled']);
        $container->setParameter('nowo_cookie_consent.preferences_bubble_position', $config['preferences_bubble_position']);
        $container->setParameter('nowo_cookie_consent.preferences_bubble_border_color', $config['preferences_bubble_border_color']);
        $container->setParameter('nowo_cookie_consent.preferences_bubble_icon', $config['preferences_bubble_icon']);
        $container->setParameter('nowo_cookie_consent.preference_sections', $config['preference_sections']);
        $illustration = $config['illustration'];
        $container->setParameter('nowo_cookie_consent.illustration', [
            'motion' => $illustration['motion'],
            'bubble' => $illustration['bubble'],
            'modal'  => $illustration['modal'],
        ]);

        $webUi = $config['web_ui'];
        $container->setParameter('nowo_cookie_consent.web_ui.enabled', $webUi['enabled']);
        $container->setParameter('nowo_cookie_consent.web_ui.layout_template', $webUi['layout_template']);
        $container->setParameter('nowo_cookie_consent.web_ui.templates', $webUi['templates'] + Configuration::PAGE_TEMPLATES);
        $container->setParameter('nowo_cookie_consent.web_ui.list_page_size', $webUi['list_page_size']);
        // 2.3.0: build-time route prefix (an env placeholder fails here: the routes are dumped once).
        $container->setParameter('nowo_cookie_consent.web_ui.route_prefix', CookieConsentRouteLoader::assertValidPrefix($container->resolveEnvPlaceholders($webUi['route_prefix'])));
        $container->setParameter('nowo_cookie_consent.web_ui.route_prefix_redirects', $webUi['route_prefix_redirects']);

        $security = $config['security'];
        $container->setParameter('nowo_cookie_consent.security.access_roles', $security['access_roles']);
        $container->setParameter('nowo_cookie_consent.security.allow_unauthenticated', $security['allow_unauthenticated']);

        $personalData = $config['personal_data'];
        $container->setParameter('nowo_cookie_consent.personal_data.enabled', $personalData['enabled']);
        $container->setParameter('nowo_cookie_consent.personal_data.ip_windows', $personalData['ip_windows']);
        $container->setParameter('nowo_cookie_consent.personal_data.ip_window_margin', $personalData['ip_window_margin']);

        $loader = new YamlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.yaml');

        $this->registerPersonalData($container, $personalData);

        // 2.2: the illustration port is optional; `illustration.provider` aliases it to a host service.
        $illustrationProvider = $illustration['provider'];
        if (is_string($illustrationProvider) && trim($illustrationProvider) !== '') {
            $container->setAlias(CookieConsentIllustrationProviderInterface::class, trim($illustrationProvider));
        }

        if ($runtimeLocales) {
            // Env var locales are only known at runtime: normalized by a factory when the resolver is created.
            $container->getDefinition(LocaleResolver::class)->setArgument('$enabledLocales', (new Definition('array'))
                ->setFactory([ConfiguredLocales::class, 'normalize'])
                ->setArguments(['%nowo_cookie_consent.enabled_locales%']));
        }

        $this->registerAccessChecker($container, $security);
        if ($this->hasDoctrineBundle($container)) {
            $this->registerProcessCache($container, $config['process_cache']);
        }
        $this->wireEntityManager($container, $entityManagerName);
        // 2.0 (REQ-ARCH-001 rule 6): the private entity manager is the only mode on the application's default manager,
        // with DoctrineBundle (a host without it has no bundle tables). A dedicated doctrine.entity_manager (the DDD
        // option) is only known once the application's default manager is: CookieConsentPrivateEntityManagerPass
        // keeps that manager as is (without the private one) unless private_entity_manager is true.
        $private = $this->hasDoctrineBundle($container);
        $container->setParameter(self::PRIVATE_ENTITY_MANAGER_PARAMETER, $private);
        if ($private) {
            $container->setParameter(self::PRIVATE_ENTITY_MANAGER_SETTING_PARAMETER, $config['doctrine']['private_entity_manager']);
            $this->registerPrivateEntityManager($container, $entityManagerName);
        }
        $this->registerConflictAnswer($container, $config['conflict_response'], $entityManagerName, $private);
        if ($this->hasDoctrineBundle($container)) {
            $this->registerProvisioner($container, $entityManagerName);
        }

        if ($tablePrefix !== '') {
            $container->setDefinition(
                TablePrefixListener::class,
                (new Definition(TablePrefixListener::class))
                    ->setArguments([$tablePrefix])
                    ->addTag('doctrine.event_listener', ['event' => 'loadClassMetadata']),
            );
        }

        if (!$config['use_database_config']) {
            $container->removeDefinition(CookieConsentConfigTranslationSubscriber::class);
        } else {
            $container->register('nowo_cookie_consent.translation.loader.array', ArrayLoader::class)
                ->addTag('translation.loader', ['alias' => 'array']);
        }
    }

    /**
     * GDPR ports (1.29): autoconfigured IP window providers, the optional custom subject resolver, and the UserKit
     * eraser / export provider when UserKit is installed, the bundle entities are mapped and `personal_data.enabled`.
     *
     * @param array{enabled: bool, ip_windows: string, ip_window_margin: string, subject_resolver: ?string} $personalData
     */
    private function registerPersonalData(ContainerBuilder $container, array $personalData): void
    {
        $container->registerForAutoconfiguration(CookieConsentIpWindowProviderInterface::class)
            ->addTag(self::IP_WINDOW_PROVIDER_TAG);

        // Erasure by IP window is opt-in (`ip_windows: erase`); the export never uses IP windows.
        $eraseByIpWindow = $personalData['ip_windows'] === 'erase';
        $container->getDefinition(CookieConsentPersonalDataEraser::class)->setArgument('$eraseByIpWindow', $eraseByIpWindow);
        $container->getDefinition(IpWindowSubjectResolver::class)->setArgument('$enabled', $eraseByIpWindow);

        $resolver = $personalData['subject_resolver'];
        if (is_string($resolver) && trim($resolver) !== '') {
            $container->setAlias(CookieConsentPersonalDataSubjectResolverInterface::class, trim($resolver));
        }

        if (!$personalData['enabled'] || !$this->hasDoctrineBundle($container) || !interface_exists(UserKitPersonalDataEraserInterface::class)) {
            return;
        }

        $container->register(CookieConsentLogsPersonalDataEraser::class, CookieConsentLogsPersonalDataEraser::class)
            ->setAutowired(true)
            ->setArgument('$eraseByIpWindow', $eraseByIpWindow)
            ->addTag('nowo_user_kit.personal_data.eraser', ['priority' => CookieConsentLogsPersonalDataEraser::PRIORITY]);
        $container->register(CookieConsentsPersonalDataExportProvider::class, CookieConsentsPersonalDataExportProvider::class)
            ->setAutowired(true)
            ->addTag('nowo_user_kit.personal_data.export_provider', ['priority' => CookieConsentsPersonalDataExportProvider::PRIORITY]);
    }

    /**
     * 1.31 (REQ-RUNTIME-003 rule 6): 409 (or 503) + CONFLICT_001 / CONFLICT_002 instead of a 500 for lock conflicts of
     * the consent POST and the bundle's routes. Unset options follow transaction-doctrine's policy service when its
     * bundle is registered.
     *
     * Commit tracking (`conflict_response.commit_tracking`): `bundle` (default) and `all` register transaction-doctrine's
     * commit-tracking middleware; {@see CookieConsentCommitTrackingPass} scopes it to the bundle's connection (`bundle`),
     * or drops it and reuses transaction-doctrine's own ledger when that bundle's `commit_detection` is on. `off`
     * registers neither the ledger nor the middleware.
     *
     * @param array{status: int|null, retry_after: int|null, commit_tracking: string} $conflictResponse
     */
    private function registerConflictAnswer(ContainerBuilder $container, array $conflictResponse, ?string $entityManagerName, bool $private = false): void
    {
        $container->setParameter(self::COMMIT_TRACKING_PARAMETER, $conflictResponse['commit_tracking']);
        $tracking = $conflictResponse['commit_tracking'] !== 'off';
        if ($tracking) {
            $container->setDefinition(self::COMMIT_LEDGER_SERVICE, new Definition(CommitLedger::class));
            $container->setDefinition(self::COMMIT_TRACKING_MIDDLEWARE, (new Definition(CommitTrackingMiddleware::class, [new Reference(self::COMMIT_LEDGER_SERVICE)]))
                ->addTag('doctrine.middleware'));
        }

        $policy = $conflictResponse['status'] === null && $conflictResponse['retry_after'] === null
            ? new Reference(ConflictResponsePolicy::class, ContainerInterface::NULL_ON_INVALID_REFERENCE)
            : new Definition(ConflictResponsePolicy::class, [
                $conflictResponse['status'] ?? ConflictResponsePolicy::STATUS_CONFLICT,
                $conflictResponse['retry_after'] ?? ConflictResponsePolicy::DEFAULT_RETRY_AFTER,
            ]);

        $registry = match (true) {
            // 1.34: the private manager is the bundle's own; a closed one is replaced by the private registry.
            $private                    => new Reference(self::PRIVATE_REGISTRY_SERVICE),
            $entityManagerName !== null => new Reference(self::MANAGER_REGISTRY_SERVICE),
            default                     => new Reference('doctrine', ContainerInterface::NULL_ON_INVALID_REFERENCE),
        };

        $container->setDefinition(CookieConsentConflictListener::class, (new Definition(CookieConsentConflictListener::class, [
            $policy,
            $tracking ? new Reference(self::COMMIT_LEDGER_SERVICE) : null,
            new Reference('request_stack', ContainerInterface::NULL_ON_INVALID_REFERENCE),
            $registry,
            $private ? '%' . self::PRIVATE_SOURCE_MANAGER_PARAMETER . '%' : $entityManagerName,
        ]))
            ->addTag('kernel.event_listener', ['event' => KernelEvents::REQUEST, 'method' => 'onRequest', 'priority' => CookieConsentConflictListener::REQUEST_PRIORITY])
            ->addTag('kernel.event_listener', ['event' => KernelEvents::EXCEPTION, 'method' => 'onException', 'priority' => CookieConsentConflictListener::PRIORITY]));
    }

    /**
     * 1.36 (REQ-ARCH-001 rules 1 and 3): the host write port for seeding and provisioning
     * ({@see CookieConsentProvisionerInterface}). It always writes through a private entity manager of its own on the
     * connection of the bundle's manager (`doctrine.entity_manager`, else the application's default manager, resolved by
     * {@see CookieConsentProvisionerPass}), in every `doctrine.private_entity_manager` mode: the application's managers
     * are never flushed, cleared or reset. The provisioner drops that manager after every call; it is also reset at
     * every unit-of-work boundary (transaction-doctrine's tag) and at `kernel.reset`.
     */
    private function registerProvisioner(ContainerBuilder $container, ?string $entityManagerName): void
    {
        $container->setParameter(self::PROVISIONER_SOURCE_MANAGER_PARAMETER, $entityManagerName ?? '');
        $container->register(self::PROVISIONER_ENTITY_MANAGER_SERVICE, PrivateEntityManager::class)
            ->setAutowired(false)
            ->setAutoconfigured(false)
            ->setArguments([
                new Reference('doctrine'),
                '%' . self::PROVISIONER_SOURCE_MANAGER_PARAMETER . '%',
                CookieConsentConfig::class,
                self::BUNDLE_NAME . ' provisioning',
                new Reference('logger', ContainerInterface::NULL_ON_INVALID_REFERENCE),
            ])
            ->addTag(PrivateEntityManager::TAG)
            ->addTag('kernel.reset', ['method' => 'reset']);
        $container->register(CookieConsentProvisioner::class, CookieConsentProvisioner::class)
            ->setAutowired(false)
            ->setAutoconfigured(false)
            ->setArguments([
                new Reference(self::PROVISIONER_ENTITY_MANAGER_SERVICE),
                new Reference('logger', ContainerInterface::NULL_ON_INVALID_REFERENCE),
                new Reference(ProfilesInvalidator::class, ContainerInterface::NULL_ON_INVALID_REFERENCE),
            ]);
        $container->setAlias(CookieConsentProvisionerInterface::class, CookieConsentProvisioner::class);
    }

    /**
     * 2.4.0 (opt-in, `process_cache.enabled`): the versioned process snapshot of the enabled consent profiles. The
     * invalidator, its public interface and the command are always registered (no-ops when the feature is off); the
     * generation, the holder and the hydrator only when it is on. The holder is deliberately NOT tagged `kernel.reset`
     * nor reset at unit-of-work boundaries (REQ-RUNTIME-002 exception, owner OK 2026-12-28); the invalidator (unit state)
     * is reset at the end of every unit and at `kernel.reset`.
     *
     * @param array{enabled: bool, pool: string, token_ttl: int, max_age: int, max_bytes: int} $processCache
     */
    private function registerProcessCache(ContainerBuilder $container, array $processCache): void
    {
        $enabled  = $processCache['enabled'];
        $logger   = new Reference('logger', ContainerInterface::NULL_ON_INVALID_REFERENCE);
        $internal = static fn (Definition $definition): Definition => $definition->setAutowired(false)->setAutoconfigured(false);

        $invalidator = $internal(new Definition(ProfilesInvalidator::class));
        $container->setDefinition(ProfilesInvalidator::class, $invalidator);
        $container->setAlias(CookieConsentCacheInvalidatorInterface::class, ProfilesInvalidator::class)->setPublic(true);

        if ($enabled) {
            $container->setParameter(self::PROCESS_CACHE_POOL_PARAMETER, $processCache['pool']);
            $container->setAlias(self::PROCESS_CACHE_POOL_SERVICE, $processCache['pool']);
            $container->setDefinition(ProfilesGeneration::class, $internal(new Definition(ProfilesGeneration::class))
                ->setArgument('$pool', new Reference(self::PROCESS_CACHE_POOL_SERVICE))
                ->setArgument('$registry', new Reference('doctrine'))
                ->setArgument('$tokenTtl', $processCache['token_ttl']));
            $container->setDefinition(ProfilesProcessCache::class, $internal(new Definition(ProfilesProcessCache::class, [
                new Reference(ProfilesGeneration::class),
                $processCache['max_age'],
                $processCache['max_bytes'],
                new Reference(ClockInterface::class),
                $logger,
            ])));
            $container->setDefinition(ProfileHydrator::class, $internal(new Definition(ProfileHydrator::class)));
            $invalidator->setArguments([new Reference(ProfilesGeneration::class), new Reference(ProfilesProcessCache::class), $logger])
                ->addTag('kernel.event_subscriber')
                ->addTag('kernel.reset', ['method' => 'reset']);

            $siteBackupListener = null;
            foreach (SiteBackupRestoreCacheListener::EVENTS as $event => $method) {
                if (!class_exists($event)) {
                    continue;
                }
                $siteBackupListener ??= $container->setDefinition(SiteBackupRestoreCacheListener::class, $internal(new Definition(SiteBackupRestoreCacheListener::class, [new Reference(ProfilesInvalidator::class)])));
                $siteBackupListener->addTag('kernel.event_listener', ['event' => $event, 'method' => $method]);
            }
        }

        if (class_exists(Command::class)) {
            $container->setDefinition(CookieConsentCacheInvalidateCommand::class, $internal(new Definition(CookieConsentCacheInvalidateCommand::class, [
                new Reference(CookieConsentCacheInvalidatorInterface::class),
                $enabled,
            ]))->addTag('console.command', ['command' => CookieConsentCacheInvalidateCommand::NAME]));
        }
    }

    /**
     * DoctrineBundle is registered (`kernel.bundles`; load() runs in a container holding only this extension).
     */
    private function hasDoctrineBundle(ContainerBuilder $container): bool
    {
        $bundles = $container->hasParameter('kernel.bundles') ? $container->getParameter('kernel.bundles') : [];

        return (is_array($bundles) && isset($bundles['DoctrineBundle'])) || $container->hasExtension('doctrine');
    }

    /**
     * Points the services that use the bundle's entity manager (or its connection) at `doctrine.entity_manager`.
     *
     * Repositories resolve their manager by entity class already; this covers the injected ones.
     */
    private function wireEntityManager(ContainerBuilder $container, ?string $entityManagerName): void
    {
        if ($entityManagerName === null) {
            return;
        }

        $entityManager = new Reference(sprintf('doctrine.orm.%s_entity_manager', $entityManagerName));

        // Repositories and the logger resolve the bundle entities to that manager explicitly (KX-C-M1).
        $registry = new Reference(self::MANAGER_REGISTRY_SERVICE);
        $container->register(self::MANAGER_REGISTRY_SERVICE, CookieConsentManagerRegistry::class)
            ->setArguments([new Reference('doctrine'), $entityManagerName]);

        foreach ([
            CookieConsentConfigRepository::class,
            CookieConsentConfigTranslationRepository::class,
            CookieDefinitionRepository::class,
            CookieDefinitionTranslationRepository::class,
            // 2.4.0: the generation token's key is derived from the bundle manager's connection.
            ProfilesGeneration::class,
        ] as $repository) {
            if ($container->hasDefinition($repository)) {
                $container->getDefinition($repository)->setArgument('$registry', $registry);
            }
        }

        if ($container->hasDefinition(CookieLogger::class)) {
            $container->getDefinition(CookieLogger::class)
                ->setArgument('$entityManager', $entityManager)
                ->setArgument('$managerRegistry', $registry);
        }

        foreach ([CookieConsentPersonalDataEraser::class, CookieConsentPersonalDataExporter::class] as $port) {
            if ($container->hasDefinition($port)) {
                $container->getDefinition($port)->setArgument('$managerRegistry', $registry);
            }
        }

        if ($container->hasDefinition(ConsentLogCollationListener::class)) {
            $container->getDefinition(ConsentLogCollationListener::class)->setArgument('$doctrine', $registry);
        }

        if ($container->hasDefinition(CookieConsentSchemaReadySubscriber::class)) {
            $container->getDefinition(CookieConsentSchemaReadySubscriber::class)->setArgument(
                '$connection',
                (new Definition(Connection::class))->setFactory([$entityManager, 'getConnection']),
            );
        }

        foreach ([CookieConsentConfigSettingsAdminController::class, CookieDefinitionAdminController::class] as $controller) {
            if (!$container->hasDefinition($controller)) {
                continue;
            }

            $definition = $container->getDefinition($controller);
            $definition->setBindings($definition->getBindings() + [
                EntityManagerInterface::class . ' $entityManager' => $entityManager,
            ]);
        }
    }

    /**
     * 1.34 (REQ-ARCH-001 rule 6), the only mode on the application's default manager since 2.0.
     *
     * The repositories (through a {@see PrivateManagerRegistry}), the admin controllers (their `$entityManager`
     * argument) and the conflict listener work through transaction-doctrine's {@see PrivateEntityManager}, created on
     * the connection, configuration and event manager of `doctrine.entity_manager` (else the default entity manager).
     * Same tables and connection, no other host configuration: a profile or cookie definition save never flushes the
     * application's pending changes, and a failed save closes only the private manager (replaced on the next use).
     *
     * The private manager is dropped at every outermost unit-of-work boundary ({@see CookieConsentPrivateManagerBoundarySubscriber};
     * also by transaction-doctrine's bundle through the {@see PrivateEntityManager::TAG} tag when the host registers it)
     * and at `kernel.reset`. The consent log, the GDPR ports and the schema probe keep the source manager's connection
     * (DBAL only, they never flush a manager), so nothing changes for them.
     */
    private function registerPrivateEntityManager(ContainerBuilder $container, ?string $entityManagerName): void
    {
        $container->setParameter(self::PRIVATE_SOURCE_MANAGER_PARAMETER, $entityManagerName ?? '');
        $source = '%' . self::PRIVATE_SOURCE_MANAGER_PARAMETER . '%';

        $container->register(self::PRIVATE_ENTITY_MANAGER_SERVICE, PrivateEntityManager::class)
            ->setAutowired(false)
            ->setAutoconfigured(false)
            ->setArguments([
                new Reference('doctrine'),
                $source,
                CookieConsentConfig::class,
                self::BUNDLE_NAME,
                new Reference('logger', ContainerInterface::NULL_ON_INVALID_REFERENCE),
            ])
            ->addTag(PrivateEntityManager::TAG)
            ->addTag('kernel.reset', ['method' => 'reset']);
        $container->register(self::PRIVATE_REGISTRY_SERVICE, PrivateManagerRegistry::class)
            ->setAutowired(false)
            ->setAutoconfigured(false)
            ->setArguments([
                new Reference('doctrine'),
                new Reference(self::PRIVATE_ENTITY_MANAGER_SERVICE),
                [self::ENTITY_NAMESPACE],
                $source,
            ]);
        // Tagged doctrine.middleware for the source manager's connection by CookieConsentPrivateEntityManagerPass.
        $container->register(self::PRIVATE_MIDDLEWARE_SERVICE, PrivateEntityManagerMiddleware::class)
            ->setAutowired(false)
            ->setAutoconfigured(false)
            ->setArguments([new Reference(self::PRIVATE_ENTITY_MANAGER_SERVICE)]);

        $manager  = new Reference(self::PRIVATE_ENTITY_MANAGER_SERVICE);
        $registry = new Reference(self::PRIVATE_REGISTRY_SERVICE);
        foreach ([
            CookieConsentConfigRepository::class,
            CookieConsentConfigTranslationRepository::class,
            CookieDefinitionRepository::class,
            CookieDefinitionTranslationRepository::class,
            // 2.4.0: the generation token's key is derived from the bundle manager's connection.
            ProfilesGeneration::class,
        ] as $repository) {
            if ($container->hasDefinition($repository)) {
                $container->getDefinition($repository)->setArgument('$registry', $registry);
            }
        }

        foreach ([CookieConsentConfigSettingsAdminController::class, CookieDefinitionAdminController::class] as $controller) {
            if (!$container->hasDefinition($controller)) {
                continue;
            }

            $definition = $container->getDefinition($controller);
            $definition->setBindings([EntityManagerInterface::class . ' $entityManager' => $manager] + $definition->getBindings());
        }

        // Only services the unit of work already built: a boundary never builds one (REQ-RUNTIME-002).
        $container->register(CookieConsentPrivateManagerBoundarySubscriber::class, CookieConsentPrivateManagerBoundarySubscriber::class)
            ->setAutowired(false)
            ->setAutoconfigured(false)
            ->setArguments([
                new IteratorArgument([
                    new Reference(self::PRIVATE_ENTITY_MANAGER_SERVICE, ContainerInterface::IGNORE_ON_UNINITIALIZED_REFERENCE),
                    // Their memos hold entities of the dropped manager: cleared at the same boundaries.
                    new Reference(CookieConsentConfigRepository::class, ContainerInterface::IGNORE_ON_UNINITIALIZED_REFERENCE),
                    new Reference(CookieConsentConfigResolver::class, ContainerInterface::IGNORE_ON_UNINITIALIZED_REFERENCE),
                    new Reference(CookieInventoryProvider::class, ContainerInterface::IGNORE_ON_UNINITIALIZED_REFERENCE),
                ]),
                new Reference('request_stack', ContainerInterface::NULL_ON_INVALID_REFERENCE),
            ])
            ->addTag('kernel.event_subscriber');
    }

    /**
     * 2.0: a dedicated `doctrine.entity_manager` (the DDD option) with `doctrine.private_entity_manager` unset: the bundle
     * reads and writes its entities through that manager, exactly as in 1.x. Drops the private manager registered by
     * {@see self::load()} and points the repositories, the admin controllers and the conflict listener back at the
     * dedicated manager ({@see self::wireEntityManager()}). Called by {@see CookieConsentPrivateEntityManagerPass}, which
     * knows the application's default manager.
     *
     * @internal
     */
    public static function useDedicatedEntityManager(ContainerBuilder $container, string $entityManagerName): void
    {
        foreach ([self::PRIVATE_ENTITY_MANAGER_SERVICE, self::PRIVATE_REGISTRY_SERVICE, self::PRIVATE_MIDDLEWARE_SERVICE, CookieConsentPrivateManagerBoundarySubscriber::class] as $id) {
            $container->removeDefinition($id);
        }
        $container->setParameter(self::PRIVATE_ENTITY_MANAGER_PARAMETER, false);

        $registry = new Reference(self::MANAGER_REGISTRY_SERVICE);
        foreach ([
            CookieConsentConfigRepository::class,
            CookieConsentConfigTranslationRepository::class,
            CookieDefinitionRepository::class,
            CookieDefinitionTranslationRepository::class,
            // 2.4.0: the generation token's key is derived from the bundle manager's connection.
            ProfilesGeneration::class,
        ] as $repository) {
            if ($container->hasDefinition($repository)) {
                $container->getDefinition($repository)->setArgument('$registry', $registry);
            }
        }

        $entityManager = new Reference(sprintf('doctrine.orm.%s_entity_manager', $entityManagerName));
        foreach ([CookieConsentConfigSettingsAdminController::class, CookieDefinitionAdminController::class] as $controller) {
            if ($container->hasDefinition($controller)) {
                $definition = $container->getDefinition($controller);
                $definition->setBindings([EntityManagerInterface::class . ' $entityManager' => $entityManager] + $definition->getBindings());
            }
        }

        if ($container->hasDefinition(CookieConsentConflictListener::class)) {
            $container->getDefinition(CookieConsentConflictListener::class)
                ->replaceArgument(3, $registry)
                ->replaceArgument(4, $entityManagerName);
        }
    }

    /**
     * Options that decide what the container holds: an environment variable is a placeholder string here, so its value is
     * not known.
     */
    private static function assertLiteralBoolean(string $path, mixed $value): void
    {
        if (!is_bool($value)) {
            throw new InvalidConfigurationException(sprintf('"%s.%s" must be a literal true or false (or a %%parameter%% that holds one): it is read while the container is built, so an environment variable such as "%%env(bool:NAME)%%" cannot change it. To set it per environment, use when@<env> or config/packages/<env>/.', Configuration::ALIAS, $path));
        }
    }

    /**
     * @param array{access_checker: ?string, access_roles: list<string>, allow_unauthenticated: bool} $security
     */
    private function registerAccessChecker(ContainerBuilder $container, array $security): void
    {
        $accessCheckerId = $security['access_checker'] ?? null;
        if (is_string($accessCheckerId) && $accessCheckerId !== '') {
            $container->setAlias(CookieConsentAccessCheckerInterface::class, $accessCheckerId);

            return;
        }

        $hasAuthorizationChecker = $container->hasDefinition('security.authorization_checker')
            || $container->hasAlias('security.authorization_checker');

        if ($security['allow_unauthenticated'] === true && !$hasAuthorizationChecker) {
            $accessCheckerId = 'nowo_cookie_consent.access_checker.allow_all';
            $container->setDefinition($accessCheckerId, new Definition(AllowAllCookieConsentAccessChecker::class));
            $container->setAlias(CookieConsentAccessCheckerInterface::class, $accessCheckerId);

            return;
        }

        $accessCheckerId = 'nowo_cookie_consent.access_checker.default';
        $definition      = new Definition(ConfigurableCookieConsentAccessChecker::class);
        $definition->setArgument('$accessRoles', $security['access_roles']);
        if ($hasAuthorizationChecker) {
            $definition->setArgument('$authorizationChecker', new Reference('security.authorization_checker'));
        } else {
            // Placeholder until SecurityBundle registers the checker; SecurityPass fails compile if still missing.
            $definition->setAutowired(true);
        }
        $container->setDefinition($accessCheckerId, $definition);
        $container->setAlias(CookieConsentAccessCheckerInterface::class, $accessCheckerId);
    }

    /**
     * Returns the configuration alias used in config files.
     *
     * @return string The configuration root alias
     */
    public function getAlias(): string
    {
        return Configuration::ALIAS;
    }

    /**
     * Registers the FormKit profile and the bundle asset package before the FrameworkExtension processes assets (only
     * when symfony/asset is installed; the package is local, the host's default `base_urls` are not inherited).
     */
    public function prepend(ContainerBuilder $container): void
    {
        $this->prependFormKitDefaults($container);
        if ($container->hasExtension('framework') && class_exists(Package::class)) {
            $container->prependExtensionConfig('framework', [
                'assets' => [
                    'packages' => [
                        Configuration::ALIAS => [
                            'base_path' => '/bundles/nowocookieconsent',
                        ],
                    ],
                ],
            ]);
        }
    }

    /**
     * When FormKit is installed, register the cookie_consent profile. Forms select it via #[FormKitConfig].
     */
    private function prependFormKitDefaults(ContainerBuilder $container): void
    {
        if (!$container->hasExtension('nowo_form_kit')) {
            return;
        }

        $hostHasCssFramework = false;
        $hostHasProfile      = false;
        foreach ($container->getExtensionConfig('nowo_form_kit') as $cfg) {
            /** @var array<string, mixed> $cfg */
            if (array_key_exists('css_framework', $cfg)) {
                $hostHasCssFramework = true;
            }
            $profiles = $cfg['profiles'] ?? null;
            if (is_array($profiles) && array_key_exists('cookie_consent', $profiles)) {
                $hostHasProfile = true;
            }
        }

        $seed = [];

        if (!$hostHasCssFramework) {
            $seed['css_framework'] = 'bootstrap';
        }

        if (!$hostHasProfile) {
            $seed['profiles'] = [
                'cookie_consent' => [
                    'alias'              => 'cookie_consent',
                    'translation_domain' => 'NowoCookieConsentBundle',
                    // The form types set every help text they have explicitly: no "{form}.{field}.help"
                    // convention keys (the bundle ships none, so they rendered raw).
                    'auto_help' => false,
                    // The host form theme (e.g. bootstrap_5_layout) adds form-control / form-select /
                    // form-check-input, the .form-check wrapper and the row spacing itself: repeating them here
                    // doubled the classes and nested a second .form-check around checkboxes. No framework
                    // utility classes here (REQ-UI-003): rows get their spacing from the form theme. Text controls
                    // use the UiKit `input_full` slot (`nowo-ui-input nowo-ui-input--full`): the form grid cells and
                    // the translations table size them, so every input of a row lines up.
                    'defaults' => [
                        'attr' => ['class' => ThemeSlots::semantic('input_full')],
                    ],
                    'field_types' => [
                        // The collection wrapper is not a control: no input classes (they capped it at 20rem).
                        'collection' => [
                            'attr' => ['class' => ''],
                        ],
                        'checkbox' => [
                            'attr' => ['class' => ''],
                        ],
                        'choice' => [
                            'attr' => ['class' => ''],
                        ],
                        'entity' => [
                            'attr' => ['class' => ''],
                        ],
                    ],
                ],
            ];
        }

        if ($seed !== []) {
            $container->prependExtensionConfig('nowo_form_kit', $seed);
        }
    }
}
