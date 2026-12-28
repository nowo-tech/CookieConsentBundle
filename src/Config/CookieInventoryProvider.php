<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Config;

use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieDefinition;
use Nowo\CookieConsentBundle\Repository\CookieDefinitionRepository;
use Symfony\Contracts\Service\ResetInterface;

use function array_map;

/**
 * Builds cookie inventory tables for the consent modal and legal pages.
 *
 * Sources (in order):
 * 1. {@see CookieDefinition} entities linked to the active profile (database)
 * 2. Static entries from bundle YAML ({@see Configuration::cookie_inventory})
 *
 * Database definitions and locale rows are memoized for the service lifetime (typically one request)
 * so Twig category loops and form builders do not re-query Doctrine.
 */
final class CookieInventoryProvider implements ResetInterface
{
    /**
     * @var list<array{
     *     name: string,
     *     duration: string,
     *     category: string,
     *     type: string,
     *     sort_order: int,
     *     allowed_by_default: bool,
     *     translations: array<string, array{provider: string, purpose: string}>
     * }>|null
     */
    private ?array $normalizedYamlInventory = null;

    /**
     * @var array<string, list<CookieDefinition>>
     */
    private array $definitionsByConfigKey = [];

    /**
     * @var array<string, list<array{
     *     name: string,
     *     provider: string,
     *     purpose: string,
     *     duration: string,
     *     category: string,
     *     type: string,
     *     allowed_by_default: bool
     * }>>
     */
    private array $localeListCache = [];

    /**
     * @var array<string, bool>
     */
    private array $hasDatabaseDefinitionsCache = [];

    /**
     * Creates a new cookie inventory provider.
     *
     * @param CookieDefinitionRepository|null $definitionRepository Repository for database definitions (null: a host
     *                                                              without Doctrine, 1.28; YAML inventory only)
     * @param bool $useCookieInventory Whether the inventory feature is enabled
     * @param list<array<string, mixed>> $yamlCookieInventory Static YAML inventory entries
     */
    public function __construct(
        private readonly ?CookieDefinitionRepository $definitionRepository,
        private readonly bool $useCookieInventory,
        private readonly array $yamlCookieInventory,
    ) {
    }

    /**
     * Clears in-memory inventory caches (FrankenPHP worker request boundary).
     */
    public function clearRuntimeCache(): void
    {
        $this->reset();
    }

    /**
     * Clears the memoized cookie definitions and locale lists (kernel reset / worker mode).
     */
    public function reset(): void
    {
        $this->normalizedYamlInventory     = null;
        $this->definitionsByConfigKey      = [];
        $this->localeListCache             = [];
        $this->hasDatabaseDefinitionsCache = [];
    }

    /**
     * Returns whether the cookie inventory feature is enabled.
     *
     * @return bool True when inventory tables may be rendered
     */
    public function isEnabled(): bool
    {
        return $this->useCookieInventory;
    }

    /**
     * Returns cookie inventory rows for the given profile and locale.
     *
     * @param CookieConsentConfig|null $config The active consent profile
     * @param string $locale The requested locale code
     *
     * @return list<array{
     *     name: string,
     *     provider: string,
     *     purpose: string,
     *     duration: string,
     *     category: string,
     *     type: string,
     *     allowed_by_default: bool
     * }> Cookie inventory rows
     */
    public function listForLocale(?CookieConsentConfig $config, string $locale): array
    {
        if (!$this->useCookieInventory) {
            return [];
        }

        $cacheKey = $this->configCacheKey($config) . '|' . $locale;

        if (isset($this->localeListCache[$cacheKey])) {
            return $this->localeListCache[$cacheKey];
        }

        if ($config instanceof CookieConsentConfig) {
            $definitions = $this->loadDefinitions($config);

            if ($definitions !== []) {
                return $this->localeListCache[$cacheKey] = $this->mapDefinitionsToLocale($definitions, $locale);
            }
        }

        return $this->localeListCache[$cacheKey] = $this->listFromYaml($locale);
    }

    /**
     * Builds table rows for a single inventory category.
     *
     * @param CookieConsentConfig|null $config The active consent profile
     * @param string $locale The requested locale code
     * @param string $category The consent category slug
     *
     * @return list<array{name: string, domain: string, desc: string}> Table rows
     */
    public function buildCookieTableBody(?CookieConsentConfig $config, string $locale, string $category): array
    {
        $rows = [];

        foreach ($this->listForLocale($config, $locale) as $row) {
            if ($row['category'] !== $category) {
                continue;
            }

            $rows[] = [
                'name'   => $row['name'],
                'domain' => $row['provider'],
                'desc'   => $row['purpose'],
            ];
        }

        return $rows;
    }

    /**
     * Returns whether inventory data exists for the given profile or YAML config.
     *
     * @param CookieConsentConfig|null $config The active consent profile
     *
     * @return bool True when at least one definition is available
     */
    public function hasDefinitions(?CookieConsentConfig $config = null): bool
    {
        if (!$this->useCookieInventory) {
            return false;
        }

        if ($config instanceof CookieConsentConfig && $this->hasDatabaseDefinitions($config)) {
            return true;
        }

        return $this->getNormalizedYamlInventory() !== [];
    }

    /**
     * The inventory of the resolved profile (or the YAML inventory without one) as read-only views (1.28, architecture
     * bar rule 1): no entity crosses into host code.
     *
     * @return list<CookieDefinitionView>
     */
    public function viewsForLocale(?ResolvedCookieConsentConfig $resolved, string $locale): array
    {
        return array_map(CookieDefinitionView::fromRow(...), $this->listForLocale($resolved?->getConfig(), $locale));
    }

    /**
     * @return list<CookieDefinition>
     */
    private function loadDefinitions(CookieConsentConfig $config): array
    {
        $key = $this->configCacheKey($config);

        if (!isset($this->definitionsByConfigKey[$key])) {
            // 2.4.0: by id (the profile may be an unmanaged copy of the process cache).
            $id                                      = $config->getId();
            $this->definitionsByConfigKey[$key]      = ($id !== null ? $this->definitionRepository?->findByConfigIdOrdered($id) : $this->definitionRepository?->findByConfigOrdered($config)) ?? [];
            $this->hasDatabaseDefinitionsCache[$key] = $this->definitionsByConfigKey[$key] !== [];
        }

        return $this->definitionsByConfigKey[$key];
    }

    private function hasDatabaseDefinitions(CookieConsentConfig $config): bool
    {
        $key = $this->configCacheKey($config);

        if (isset($this->hasDatabaseDefinitionsCache[$key])) {
            return $this->hasDatabaseDefinitionsCache[$key];
        }

        if (isset($this->definitionsByConfigKey[$key])) {
            return $this->hasDatabaseDefinitionsCache[$key] = $this->definitionsByConfigKey[$key] !== [];
        }

        $id = $config->getId();

        return $this->hasDatabaseDefinitionsCache[$key] = ($id !== null ? $this->definitionRepository?->existsByConfigId($id) : $this->definitionRepository?->existsByConfig($config)) ?? false;
    }

    /**
     * @param list<CookieDefinition> $definitions
     *
     * @return list<array{
     *     name: string,
     *     provider: string,
     *     purpose: string,
     *     duration: string,
     *     category: string,
     *     type: string,
     *     allowed_by_default: bool
     * }>
     */
    private function mapDefinitionsToLocale(array $definitions, string $locale): array
    {
        $inventory = [];

        foreach ($definitions as $definition) {
            $translation = $definition->findTranslation($locale)
                ?? $definition->findTranslation('en');

            $inventory[] = [
                'name'               => $definition->getName(),
                'provider'           => $translation?->getProvider() ?? '',
                'purpose'            => $translation?->getPurpose() ?? '',
                'duration'           => $definition->getDuration(),
                'category'           => $definition->getCategory(),
                'type'               => $definition->getType(),
                'allowed_by_default' => $definition->isAllowedByDefault(),
            ];
        }

        return $inventory;
    }

    /**
     * @return list<array{
     *     name: string,
     *     provider: string,
     *     purpose: string,
     *     duration: string,
     *     category: string,
     *     type: string,
     *     allowed_by_default: bool
     * }>
     */
    private function listFromYaml(string $locale): array
    {
        $inventory = [];

        foreach ($this->getNormalizedYamlInventory() as $entry) {
            $translation = $entry['translations'][$locale]
                ?? $entry['translations']['en']
                ?? ['provider' => '', 'purpose' => ''];

            $inventory[] = [
                'name'               => $entry['name'],
                'provider'           => $translation['provider'],
                'purpose'            => $translation['purpose'],
                'duration'           => $entry['duration'],
                'category'           => $entry['category'],
                'type'               => $entry['type'],
                'allowed_by_default' => $entry['allowed_by_default'],
            ];
        }

        return $inventory;
    }

    /**
     * @return list<array{
     *     name: string,
     *     duration: string,
     *     category: string,
     *     type: string,
     *     sort_order: int,
     *     allowed_by_default: bool,
     *     translations: array<string, array{provider: string, purpose: string}>
     * }>
     */
    private function getNormalizedYamlInventory(): array
    {
        $this->normalizedYamlInventory ??= CookieInventoryNormalizer::normalize($this->yamlCookieInventory);

        return $this->normalizedYamlInventory;
    }

    private function configCacheKey(?CookieConsentConfig $config): string
    {
        if (!$config instanceof CookieConsentConfig) {
            return 'yaml';
        }

        $id = $config->getId();

        return $id !== null ? 'id:' . $id : 'obj:' . spl_object_id($config);
    }
}
