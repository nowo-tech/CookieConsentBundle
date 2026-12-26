<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Tests\Integration\Kernel;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;

use function array_count_values;
use function array_filter;
use function count;
use function libxml_use_internal_errors;
use function trim;

/**
 * 2.2.1 (accessibility): the category toggles of the preferences step, as the modal really renders them through each
 * bundle form theme. The checkbox is not inside <summary> (axe `nested-interactive`), it is named by the category title
 * (`aria-labelledby`, axe `label`, WCAG 4.1.2 / 1.3.1), the ids are unique, the required category stays disabled and
 * checked and is described by its "always on" badge, the per-cookie toggles are named by the cookie name, and the field
 * names and JS hooks are unchanged.
 */
final class CategoryToggleMarkupKernelTest extends TestCase
{
    private ?CookieConsentTestKernel $kernel = null;

    protected function tearDown(): void
    {
        $this->kernel?->shutdown();
        $this->kernel = null;
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function themes(): iterable
    {
        yield 'bootstrap' => ['bootstrap'];
        yield 'tailwind' => ['tailwind'];
    }

    #[DataProvider('themes')]
    public function testCategoryTogglesAreNamedAndNotNestedInSummary(string $uiTheme): void
    {
        $xpath = $this->render($uiTheme);

        $categories = ['required', 'analytics', 'marketing', 'preferences'];
        foreach ($categories as $category) {
            $block = self::first($xpath, '//div[@data-nowo-category="' . $category . '"]');
            self::assertInstanceOf(DOMElement::class, $block, $category);

            $input = self::first($xpath, './/input[@name="cookie_consent[' . $category . ']"]', $block);
            self::assertInstanceOf(DOMElement::class, $input, $category);
            self::assertSame('checkbox', $input->getAttribute('type'));
            self::assertStringContainsString('nowo-cookie-consent__toggle-input', $input->getAttribute('class'));
            self::assertSame(0, self::nodeCount($xpath, 'ancestor::summary', $input), $category . ': toggle inside <summary>');

            // JS hook: [data-nowo-toggle] wraps the input and is the sibling right before <details> (focus order: switch,
            // summary, description).
            $wrapper = $input->parentNode;
            self::assertInstanceOf(DOMElement::class, $wrapper);
            self::assertTrue($wrapper->hasAttribute('data-nowo-toggle'));
            self::assertTrue($wrapper->hasAttribute('data-nowo-category-toggle'));
            self::assertSame($block, $wrapper->parentNode);
            self::assertSame(1, self::nodeCount($xpath, 'following-sibling::*[1][self::details][summary]', $wrapper));

            $titleId = $input->getAttribute('aria-labelledby');
            self::assertSame('nowo-cc-title-' . $input->getAttribute('id'), $titleId);
            $title = self::first($xpath, '//*[@id="' . $titleId . '"]');
            self::assertInstanceOf(DOMElement::class, $title);
            self::assertStringContainsString('nowo-cookie-consent__category-title', $title->getAttribute('class'));
            self::assertSame(1, self::nodeCount($xpath, 'ancestor::summary', $title));
            self::assertNotSame('', trim($title->textContent), $category . ': empty accessible name');

            if ($category === 'required') {
                self::assertTrue($input->hasAttribute('disabled'));
                self::assertTrue($input->hasAttribute('checked'));
                $badge = self::first($xpath, '//*[@id="' . $input->getAttribute('aria-describedby') . '"]');
                self::assertInstanceOf(DOMElement::class, $badge);
                self::assertSame('nowo-cc-badge-' . $input->getAttribute('id'), $badge->getAttribute('id'));
                self::assertStringContainsString('nowo-cookie-consent__category-badge', $badge->getAttribute('class'));
            } else {
                self::assertFalse($input->hasAttribute('disabled'));
                self::assertFalse($input->hasAttribute('checked'), $category . ': optional category ticked by default');
                self::assertFalse($input->hasAttribute('aria-describedby'));
            }
        }

        // No interactive control is left inside any <summary>.
        self::assertSame(0, self::nodeCount($xpath, '//summary//input | //summary//button | //summary//a | //summary//select'));

        // Per-cookie toggles are named by the cookie name.
        $cookie = self::first($xpath, '//input[@name="cookie_consent[cookies][_ga]"]');
        self::assertInstanceOf(DOMElement::class, $cookie);
        $name = self::first($xpath, '//*[@id="' . $cookie->getAttribute('aria-labelledby') . '"]');
        self::assertInstanceOf(DOMElement::class, $name);
        self::assertSame('_ga', trim($name->textContent));
        self::assertSame('nowo-cc-name-' . $cookie->getAttribute('id'), $name->getAttribute('id'));

        // Optional cookies are not ticked by default (no allowed_by_default in the inventory).
        foreach (['_ga', '_fbp'] as $optional) {
            $toggle = self::first($xpath, '//input[@name="cookie_consent[cookies][' . $optional . ']"]');
            self::assertInstanceOf(DOMElement::class, $toggle);
            self::assertFalse($toggle->hasAttribute('checked'), $optional . ' ticked by default');
        }

        // No helper id is a field id: they all carry the nowo-cc- prefix.
        foreach (self::nodes($xpath, '//*[starts-with(@id, "nowo-cc-")]') as $helper) {
            self::assertSame(0, self::nodeCount($xpath, '//input[@id="' . $helper->getAttribute('id') . '"]'));
        }

        // Ids are unique.
        $ids = [];
        foreach (self::nodes($xpath, '//*[@id]') as $node) {
            $ids[] = $node->getAttribute('id');
        }
        self::assertSame([], array_filter(array_count_values($ids), static fn (int $n): bool => $n > 1));
        self::assertGreaterThan(count($categories), count($ids));
    }

    private function render(string $uiTheme): DOMXPath
    {
        $this->kernel = new CookieConsentTestKernel(false, [
            'use_database_config'  => true,
            'use_cookie_inventory' => true,
            'csrf_protection'      => false,
            'categories'           => ['analytics', 'marketing', 'preferences'],
            'web_ui'               => ['enabled' => false],
            'ui_theme'             => $uiTheme,
            'cookie_inventory'     => [
                ['name' => 'PHPSESSID', 'category' => 'required'],
                ['name' => '_ga', 'category' => 'analytics'],
                ['name' => '_fbp', 'category' => 'marketing'],
            ],
        ]);
        $this->kernel->boot();

        $container = $this->kernel->getContainer()->get('test.service_container');
        self::assertInstanceOf(ContainerInterface::class, $container);
        $em = $container->get('doctrine.orm.entity_manager');
        self::assertInstanceOf(EntityManagerInterface::class, $em);
        (new SchemaTool($em))->createSchema($em->getMetadataFactory()->getAllMetadata());
        $em->persist((new CookieConsentConfig())->setName('Site')->setEnabled(true)->setDefault(true)->setGranularCookieSelection(true));
        $em->flush();
        $em->clear();

        $response = $this->kernel->handle(Request::create('/cookie_consent'));
        self::assertSame(200, $response->getStatusCode());

        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $response->getContent());
        libxml_use_internal_errors(false);

        return new DOMXPath($dom);
    }

    private static function first(DOMXPath $xpath, string $expression, ?DOMNode $context = null): ?DOMElement
    {
        return self::nodes($xpath, $expression, $context)[0] ?? null;
    }

    private static function nodeCount(DOMXPath $xpath, string $expression, ?DOMNode $context = null): int
    {
        return count(self::nodes($xpath, $expression, $context));
    }

    /**
     * @return list<DOMElement>
     */
    private static function nodes(DOMXPath $xpath, string $expression, ?DOMNode $context = null): array
    {
        $list = $xpath->query($expression, $context);
        self::assertNotFalse($list, $expression);
        $nodes = [];
        foreach ($list as $node) {
            if ($node instanceof DOMElement) {
                $nodes[] = $node;
            }
        }

        return $nodes;
    }
}
