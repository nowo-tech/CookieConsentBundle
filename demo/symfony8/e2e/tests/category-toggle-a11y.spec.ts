import AxeBuilder from '@axe-core/playwright';
import { test, expect, type Locator, type Page } from '@playwright/test';

/**
 * 2.2.1 (accessibility): the category toggles of the preferences step. Withdrawing consent must be as easy as giving
 * it, so each granular choice is a named, keyboard-operable control:
 *
 * - the toggle is not inside <summary> (axe `nested-interactive`) and is named by the category title (axe `label`,
 *   WCAG 4.1.2 / 1.3.1); both rules run on the preferences step with nothing disabled;
 * - Tab from a category summary reaches its toggle, Space toggles it, and neither the key nor a click opens the
 *   description; the summary still opens it;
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

  test('keyboard: Tab from the summary reaches the toggle, Space toggles it, the description stays closed', async ({ page }) => {
    const step = await openPreferences(page);
    const optional = await step
      .locator('[data-nowo-category]:not([data-nowo-category="required"])')
      .first()
      .getAttribute('data-nowo-category');
    expect(optional).toBeTruthy();
    const { details, summary, toggle } = category(step, optional!);
    await expect(details).not.toHaveAttribute('open', '');

    await summary.focus();
    await page.keyboard.press('Tab');
    await expect(toggle).toBeFocused();

    const before = await toggle.isChecked();
    await page.keyboard.press('Space');
    await expect(toggle).toBeChecked({ checked: !before });
    await expect(details).not.toHaveAttribute('open', '');
    await page.keyboard.press('Space');
    await expect(toggle).toBeChecked({ checked: before });

    // A pointer click on the switch toggles the choice only; the summary still opens the description.
    await toggle.click({ force: true });
    await expect(toggle).toBeChecked({ checked: !before });
    await expect(details).not.toHaveAttribute('open', '');
    await summary.click();
    await expect(details).toHaveAttribute('open', '');
  });
});
