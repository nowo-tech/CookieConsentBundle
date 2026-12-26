import AxeBuilder from '@axe-core/playwright';
import { test, expect, type Locator, type Page } from '@playwright/test';

/**
 * 2.2.1 (accessibility): the category toggles of the preferences step. Withdrawing consent must be as easy as giving
 * it, so each granular choice is a named, keyboard-operable control:
 *
 * - the toggle is not inside <summary> (axe `nested-interactive`) and is named by the category title (axe `label`,
 *   WCAG 4.1.2 / 1.3.1); both rules run on the preferences step with nothing disabled;
 * - the switch comes before its summary in keyboard and reading order (also with the description open in granular
 *   mode, before the per-cookie switches); Space toggles it, and neither the key nor a click opens the description;
 *   the summary still opens it;
 * - at 320 px the switch does not overlap the title or the badge;
 * - the required category is disabled and checked;
 * - axe (wcag2a / 2aa / 21a / 21aa; serious + critical = 0) on the preferences step, colour contrast aside (bundle-owned,
 *   same rule as demo-platform.spec.ts).
 *
 * Runs on the Bootstrap demo (make test-e2e) and on the Tailwind demo with DEMO_BASE_URL pointing at it.
 */
const STEP = '#cookieconsent [data-nowo-step="preferences"]';

async function openPreferences(page: Page): Promise<Locator> {
  await page.context().clearCookies();
  await page.goto('/en/');
  const host = page.locator('#cookieconsent');
  await expect(host).toBeVisible({ timeout: 10000 });
  const prefs = host.locator('[data-nowo-show-preferences]:visible').first();
  if (await prefs.count()) {
    await prefs.click();
  }
  const step = page.locator(STEP);
  await expect(step).toBeVisible({ timeout: 5000 });
  return step;
}

function category(step: Locator, name: string): { block: Locator; details: Locator; summary: Locator; toggle: Locator } {
  const block = step.locator(`[data-nowo-category="${name}"]`);
  return {
    block,
    details: block.locator('details.nowo-cookie-consent__category-details'),
    summary: block.locator('summary.nowo-cookie-consent__category-title-row'),
    toggle: block.locator(`[data-nowo-toggle] input[name="cookie_consent[${name}]"]`),
  };
}

test.describe('category toggles (2.2.1 accessibility)', () => {
  test('axe label and nested-interactive pass on the preferences step', async ({ page }) => {
    await openPreferences(page);
    const result = await new AxeBuilder({ page }).include(STEP).withRules(['label', 'nested-interactive']).analyze();
    expect(result.violations.map((v) => `${v.id}: ${v.nodes.map((n) => n.target.join(' ')).join(' | ')}`)).toEqual([]);
    expect(result.passes.map((p) => p.id)).toEqual(expect.arrayContaining(['label']));
  });

  test('axe wcag serious + critical = 0 on the preferences step', async ({ page }) => {
    await openPreferences(page);
    const result = await new AxeBuilder({ page }).include(STEP).withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa']).analyze();
    const issues = result.violations
      .filter((v) => (v.impact === 'serious' || v.impact === 'critical') && v.id !== 'color-contrast')
      .map((v) => `${v.id}: ${v.nodes.map((n) => n.target.join(' ')).slice(0, 3).join(' | ')}`);
    expect(issues).toEqual([]);
  });

  test('every toggle is named by its category title; required is disabled and checked', async ({ page }) => {
    const step = await openPreferences(page);
    const names = await step.locator('[data-nowo-category]').evaluateAll((nodes) => nodes.map((n) => (n as HTMLElement).dataset.nowoCategory!));
    expect(names.length).toBeGreaterThanOrEqual(2);
    for (const name of names) {
      const { block, toggle } = category(step, name);
      await expect(toggle).toHaveCount(1);
      expect(await toggle.evaluate((input) => input.closest('summary') === null)).toBe(true);
      const title = (await block.locator('.nowo-cookie-consent__category-title').innerText()).trim();
      expect(title).not.toBe('');
      await expect(toggle).toHaveAccessibleName(title);
    }
    const required = category(step, 'required').toggle;
    await expect(required).toBeDisabled();
    await expect(required).toBeChecked();
  });

  test('keyboard: the switch comes before the summary, Space toggles it, the description stays closed', async ({ page }) => {
    const step = await openPreferences(page);
    const optional = await step
      .locator('[data-nowo-category]:not([data-nowo-category="required"])')
      .first()
      .getAttribute('data-nowo-category');
    expect(optional).toBeTruthy();
    const { details, summary, toggle } = category(step, optional!);
    await expect(details).not.toHaveAttribute('open', '');

    await summary.focus();
    await page.keyboard.press('Shift+Tab');
    await expect(toggle).toBeFocused();

    const before = await toggle.isChecked();
    await page.keyboard.press('Space');
    await expect(toggle).toBeChecked({ checked: !before });
    await expect(details).not.toHaveAttribute('open', '');
    await page.keyboard.press('Space');
    await expect(toggle).toBeChecked({ checked: before });
    await page.keyboard.press('Tab');
    await expect(summary).toBeFocused();

    // A pointer click on the switch toggles the choice only; the summary still opens the description.
    await toggle.click();
    await expect(toggle).toBeChecked({ checked: !before });
    await expect(details).not.toHaveAttribute('open', '');
    await summary.click();
    await expect(details).toHaveAttribute('open', '');
  });

  test('granular, description open: the master switch comes before the per-cookie switches in keyboard order', async ({
    page,
  }) => {
    const step = await openPreferences(page);
    const granular = step.locator('.nowo-cookie-consent__category--granular').filter({
      has: page.locator('.nowo-cookie-consent__cookie-toggle-input'),
    });
    expect(await granular.count(), 'the demo profile uses granular cookie selection').toBeGreaterThan(0);
    const name = (await granular.first().getAttribute('data-nowo-category'))!;
    const { block, details, summary, toggle } = category(step, name);
    await summary.click();
    await expect(details).toHaveAttribute('open', '');
    const cookies = block.locator('.nowo-cookie-consent__cookie-toggle-input');
    expect(await cookies.count()).toBeGreaterThan(0);

    // DOM (= focus and reading) order: master switch, summary, then every per-cookie switch.
    const order = await block.evaluate((root) =>
      [...root.querySelectorAll<HTMLElement>('input[type="checkbox"], summary')].map((el) =>
        el.tagName === 'SUMMARY' ? 'summary' : el.classList.contains('nowo-cookie-consent__cookie-toggle-input') ? 'cookie' : 'master',
      ),
    );
    expect(order.slice(0, 2)).toEqual(['master', 'summary']);
    expect(order.slice(2).every((kind) => kind === 'cookie')).toBe(true);

    // Keyboard: from the master switch, Tab reaches the summary, then the first per-cookie switch.
    await toggle.focus();
    await page.keyboard.press('Tab');
    await expect(summary).toBeFocused();
    await page.keyboard.press('Tab');
    await expect(cookies.first()).toBeFocused();
    await expect(cookies.first()).toHaveAccessibleName(/\S/);
  });

  test.describe('320 px', () => {
    test.use({ viewport: { width: 320, height: 640 } });

    test('the switch does not overlap the category title or badge', async ({ page }) => {
      const step = await openPreferences(page);
      const overlaps = await step.evaluate((root) => {
        const hit = (a: DOMRect, b: DOMRect) => a.left < b.right && b.left < a.right && a.top < b.bottom && b.top < a.bottom;
        const issues: string[] = [];
        root.querySelectorAll<HTMLElement>('[data-nowo-category]').forEach((block) => {
          const wrapper = block.querySelector<HTMLElement>(':scope > [data-nowo-toggle]');
          if (!wrapper) {
            issues.push(`${block.dataset.nowoCategory}: no switch`);
            return;
          }
          const box = wrapper.getBoundingClientRect();
          block.querySelectorAll<HTMLElement>('.nowo-cookie-consent__category-title, .nowo-cookie-consent__category-badge').forEach((el) => {
            if (hit(box, el.getBoundingClientRect())) issues.push(`${block.dataset.nowoCategory}: ${el.className}`);
          });
        });
        return issues;
      });
      expect(overlaps).toEqual([]);
    });
  });
});
