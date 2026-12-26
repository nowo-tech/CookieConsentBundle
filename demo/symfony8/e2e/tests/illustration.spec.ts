import AxeBuilder from '@axe-core/playwright';
import { test, expect, type Page } from '@playwright/test';

/**
 * 2.2 illustrations (contract-cookieconsent-illustration-220, Revision 1). The demo config sets a bubble picture with a
 * dark variant and an SVG ornament, a modal header picture with a dark variant, and `motion: subtle`.
 *
 * - One picture request per theme: the light files in the light theme, the dark files in the dark theme (the hidden
 *   variant is lazy and never fetched).
 * - No layout shift from the pictures (width/height reserve the box).
 * - Stable hooks, decorative bubble picture inside a labelled button, no inline style.
 * - Motion: no is-revealed on load; one pop after the consent choice, then is-settled (no replay when the bubble is
 *   hidden while the modal is open and shown again); a 2px hover lift; under reduced motion no animation and the
 *   ornament hidden (and not fetched).
 * - Short landscape viewport (568x320): the modal picture is hidden and does not take height from the consent text.
 * - Runtime motion off (2.3.0): html[data-nowo-cc-motion="none"] and --nowo-cc-motion: none stop the pop and the lift
 *   and hide the ornament (not fetched) with motion: subtle configured; removing the switch plays no stale pop.
 * - axe (wcag2a / 2aa / 21a / 21aa; serious + critical = 0) on the illustrated header and the bubble, light and dark, and the bubble
 *   still reopens the preferences after the choice (withdrawal as easy as consent).
 *
 * Runs on the Bootstrap demo (make test-e2e) and on the Tailwind demo with DEMO_BASE_URL pointing at it.
 */
const HOME = '/en/';
const BANNER = '#cookieconsent';
const BUBBLE_FRAME = '[data-nowo-cc-illustration="bubble"]';
const MODAL_FRAME = '[data-nowo-cc-illustration="modal"]';
const ACCEPT = '#cookieconsent [name="cookie_consent[use_all_cookies]"]';

function recordPictureRequests(page: Page): string[] {
  const files: string[] = [];
  page.on('request', (request) => {
    const url = new URL(request.url());
    if (url.pathname.startsWith('/images/illustration/')) {
      files.push(url.pathname.replace('/images/illustration/', ''));
    }
  });
  return files;
}

/**
 * Forces one color theme, whatever the demo database holds: in the server HTML (first layout) and in the remote config
 * the script applies (`{ code, data }` envelope).
 */
async function forceTheme(page: Page, theme: 'light' | 'dark'): Promise<void> {
  await page.route(`**${HOME}`, async (route) => {
    const response = await route.fetch();
    const body = (await response.text())
      .replace(/nowo-cookie-consent--theme-[a-z-]+/g, `nowo-cookie-consent--theme-${theme}`)
      .replace(/ nowo-cookie-consent--dark-mode/g, '')
      .replace(/data-nowo-color-theme="[a-z-]+"/g, `data-nowo-color-theme="${theme}"`);
    await route.fulfill({ response, body });
  });
  await page.route('**/cookie-consent/config**', async (route) => {
    const response = await route.fetch();
    const json = (await response.json()) as { data?: Record<string, unknown> };
    await route.fulfill({ response, json: { ...json, data: { ...(json.data ?? {}), colorTheme: theme, darkModeEnabled: false } } });
  });
}

async function axe(page: Page): Promise<string[]> {
  const result = await new AxeBuilder({ page })
    .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
    // Scoped to what the illustrations touch (the illustrated header and the bubble); the whole modal is covered by
    // demo-platform.spec.ts.
    .include('.nowo-cookie-consent__header--illustrated')
    .include('.nowo-cookie-consent__preferences-bubble')
    .analyze();
  return result.violations
    .filter((v) => v.impact === 'serious' || v.impact === 'critical')
    .map((v) => `${v.id}: ${v.nodes.map((n) => n.target.join(' ')).slice(0, 3).join(' | ')}`);
}

/** The bubble is optional (a demo may use a footer link instead). */
async function hasBubble(page: Page): Promise<boolean> {
  return (await page.locator(BUBBLE_FRAME).count()) > 0;
}

/**
 * The one-file-per-theme rule needs the stylesheet in the first layout (`link[data-nowo-cookie-consent-css]`); with
 * runtime injection the bubble is unstyled until the script runs (documented in CONFIGURATION.md).
 */
async function hasLinkedStylesheet(page: Page): Promise<boolean> {
  return (await page.locator('link[data-nowo-cookie-consent-css]').count()) > 0;
}

type Pop = { name: string; duration: string; iterations: string };

/** Records every animation the bubble frame itself starts (name, duration, iteration count) in window.__pops. */
async function recordPops(page: Page): Promise<void> {
  await page.locator(BUBBLE_FRAME).evaluate((node) => {
    const store = window as unknown as { __pops: Array<{ name: string; duration: string; iterations: string }> };
    store.__pops = [];
    node.addEventListener('animationstart', (event) => {
      if (event.target === node) {
        const style = getComputedStyle(node);
        store.__pops.push({ name: (event as AnimationEvent).animationName, duration: style.animationDuration, iterations: style.animationIterationCount });
      }
    });
  });
}

async function pops(page: Page): Promise<Pop[]> {
  return page.evaluate(() => (window as unknown as { __pops?: Pop[] }).__pops ?? []);
}

/**
 * 2.3.0: sets the runtime motion switch on <html> as soon as the element exists (before the body is parsed and laid
 * out, like a server-rendered attribute), so a lazy ornament hidden by it is never fetched. Init scripts run before
 * <html> exists, hence the observer.
 */
async function motionOffBeforeFirstRender(page: Page, hook: 'attribute' | 'token'): Promise<void> {
  await page.addInitScript((kind) => {
    const apply = (): boolean => {
      const root = document.documentElement;
      if (!root) {
        return false;
      }
      if (kind === 'attribute') {
        root.setAttribute('data-nowo-cc-motion', 'none');
      } else {
        root.style.setProperty('--nowo-cc-motion', 'none');
      }
      return true;
    };
    if (!apply()) {
      new MutationObserver((_records, observer) => {
        if (apply()) {
          observer.disconnect();
        }
      }).observe(document, { childList: true });
    }
  }, hook);
}

async function openFresh(page: Page): Promise<void> {
  await page.context().clearCookies();
  await page.goto(HOME);
  await expect(page.locator(BANNER)).toBeVisible({ timeout: 10000 });
  await expect(page.locator(`${MODAL_FRAME} img[data-nowo-cc-illustration-part="image"]`).first()).toBeAttached();
  await page.waitForLoadState('networkidle');
}

test.describe('illustrations', () => {
  test('light theme: hooks, decorative bubble picture, one request per picture, no inline style', async ({ page }) => {
    await forceTheme(page, 'light');
    const files = recordPictureRequests(page);
    await openFresh(page);

    const withBubble = await hasBubble(page);
    if (withBubble) {
      const bubbleImage = page.locator(`${BUBBLE_FRAME} [data-nowo-cc-illustration-part="image"]`);
      await expect(bubbleImage).toBeVisible();
      await expect(bubbleImage).toHaveAttribute('alt', '');
      await expect(bubbleImage).toHaveAttribute('width', '192');
      await expect(page.locator(`${BUBBLE_FRAME} [data-nowo-cc-illustration-part="image-dark"]`)).toBeHidden();
      await expect(page.locator(`${BUBBLE_FRAME} [data-nowo-cc-illustration-part="image-dark"]`)).toHaveAttribute('loading', 'lazy');

      // The bubble stays a clear, labelled button: withdrawing consent is as easy as giving it.
      const bubble = page.locator('.nowo-cookie-consent__preferences-bubble');
      await expect(bubble).toHaveAttribute('type', 'button');
      expect((await bubble.getAttribute('aria-label'))?.trim()).toBeTruthy();
    }

    const modalImage = page.locator(`${MODAL_FRAME} [data-nowo-cc-illustration-part="image"]`).locator('visible=true');
    await expect(modalImage).toHaveCount(1);
    await expect(modalImage).toHaveAttribute('width', '336');

    expect(await page.locator(`${BUBBLE_FRAME}, ${BUBBLE_FRAME} *, ${MODAL_FRAME}, ${MODAL_FRAME} *`).evaluateAll((nodes) => nodes.filter((node) => node.hasAttribute('style')).length)).toBe(0);

    if (await hasLinkedStylesheet(page)) {
      expect([...files].sort()).toEqual(withBubble ? ['cookie-bubble.svg', 'cookie-jar.svg', 'snow.svg'] : ['cookie-jar.svg']);
    }
  });

  test('dark theme: only the dark pictures are fetched', async ({ page }) => {
    await forceTheme(page, 'dark');
    const files = recordPictureRequests(page);
    await openFresh(page);

    const withBubble = await hasBubble(page);
    if (withBubble) {
      await expect(page.locator(`${BUBBLE_FRAME} [data-nowo-cc-illustration-part="image-dark"]`)).toBeVisible();
      await expect(page.locator(`${BUBBLE_FRAME} [data-nowo-cc-illustration-part="image"]`)).toBeHidden();
    }
    await expect(page.locator(`${MODAL_FRAME} [data-nowo-cc-illustration-part="image-dark"]`).locator('visible=true')).toHaveCount(1);
    await expect(page.locator(`${MODAL_FRAME} [data-nowo-cc-illustration-part="image"]`).locator('visible=true')).toHaveCount(0);

    if (await hasLinkedStylesheet(page)) {
      expect([...files].sort()).toEqual(withBubble ? ['cookie-bubble-dark.svg', 'cookie-jar-dark.svg', 'snow.svg'] : ['cookie-jar-dark.svg']);
    }
  });

  test('the pictures cause no layout shift', async ({ page }) => {
    await page.addInitScript(() => {
      (window as unknown as { __cls: number }).__cls = 0;
      new PerformanceObserver((list) => {
        for (const entry of list.getEntries() as unknown as Array<{ value: number; hadRecentInput: boolean }>) {
          if (!entry.hadRecentInput) {
            (window as unknown as { __cls: number }).__cls += entry.value;
          }
        }
      }).observe({ type: 'layout-shift', buffered: true });
    });
    await openFresh(page);
    await page.waitForTimeout(500);

    expect(await page.evaluate(() => (window as unknown as { __cls: number }).__cls)).toBeLessThan(0.01);
  });

  test('motion subtle: no pop on load, one pop after the choice, a 2px hover lift', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'no-preference' });
    await openFresh(page);
    test.skip(!(await hasBubble(page)), 'The motion belongs to the bubble; this demo shows a footer link instead');

    const frame = page.locator(BUBBLE_FRAME);
    await expect(frame).toHaveClass(/nowo-cookie-consent__illustration-frame--motion-subtle/);
    await expect(frame).not.toHaveClass(/is-revealed/);
    await recordPops(page);

    await page.locator(ACCEPT).locator('visible=true').first().click();
    await expect(page.locator(BANNER)).toBeHidden();
    await expect.poll(() => pops(page)).toHaveLength(1);
    const [pop] = await pops(page);
    expect(pop.name).toBe('nowo-cc-illustration-pop');
    expect(Number.parseFloat(pop.duration)).toBeLessThanOrEqual(0.4);
    expect(pop.iterations).toBe('1');
    // ZQH-L1: when the pop ends, is-revealed is swapped for the terminal is-settled (no animation).
    await expect(frame).toHaveClass(/is-settled/);
    await expect(frame).not.toHaveClass(/is-revealed/);

    await page.locator('.nowo-cookie-consent__preferences-bubble').hover();
    await expect.poll(() => frame.evaluate((node) => getComputedStyle(node).translate)).toBe('0px -2px');
  });

  test('the pop plays once per choice even when the bubble hides while the modal is open (ZQH-L1)', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'no-preference' });
    await openFresh(page);
    test.skip(!(await hasBubble(page)), 'The motion belongs to the bubble; this demo shows a footer link instead');

    // Host token through the CSSOM (no inline style attribute in the markup, CSP-neutral).
    await page.evaluate(() => document.documentElement.style.setProperty('--nowo-cc-bubble-display-while-open', 'none'));
    const frame = page.locator(BUBBLE_FRAME);
    const bubble = page.locator('.nowo-cookie-consent__preferences-bubble');
    await recordPops(page);

    await page.locator(ACCEPT).locator('visible=true').first().click();
    await expect(page.locator(BANNER)).toBeHidden();
    await expect.poll(() => pops(page)).toHaveLength(1);
    await expect(frame).toHaveClass(/is-settled/);

    // The modal opens (the bubble hides: display none) and closes again (the bubble shows): no replay.
    await page.evaluate(() => document.documentElement.classList.add('nowo-cookie-consent-open'));
    await expect(bubble).toBeHidden();
    await page.evaluate(() => document.documentElement.classList.remove('nowo-cookie-consent-open'));
    await expect(bubble).toBeVisible();
    await page.waitForTimeout(500);

    expect(await pops(page)).toHaveLength(1);
    expect(await frame.evaluate((node) => getComputedStyle(node).animationName)).toBe('none');
  });

  test('short landscape viewport (568x320): the modal picture is hidden and leaves the text its full height (ZQH-L2)', async ({ page }) => {
    await page.setViewportSize({ width: 568, height: 320 });
    await openFresh(page);

    await expect(page.locator(`${MODAL_FRAME}`).locator('visible=true')).toHaveCount(0);

    const intro = page.locator('#cookieconsent [data-nowo-intro]').locator('visible=true').first();
    const textHeight = () => intro.evaluate((node) => (node.parentElement as HTMLElement).clientHeight);
    const withPicture = await textHeight();
    await page.evaluate(() => document.querySelectorAll('[data-nowo-cc-illustration="modal"]').forEach((node) => node.remove()));
    expect(withPicture).toBe(await textHeight());
  });

  test('reduced motion: no animation, and the ornament is hidden and never fetched', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    const files = recordPictureRequests(page);
    await openFresh(page);
    test.skip(!(await hasBubble(page)), 'The motion and the ornament belong to the bubble; this demo shows a footer link instead');

    await expect(page.locator(`${BUBBLE_FRAME} [data-nowo-cc-illustration-part="ornament"]`)).toBeHidden();
    if (await hasLinkedStylesheet(page)) {
      expect(files).not.toContain('snow.svg');
    }

    await page.locator(ACCEPT).locator('visible=true').first().click();
    await expect(page.locator(BANNER)).toBeHidden();
    const frame = page.locator(BUBBLE_FRAME);
    expect(await frame.evaluate((node) => getComputedStyle(node).animationName)).toBe('none');
    await page.locator('.nowo-cookie-consent__preferences-bubble').hover();
    expect(await frame.evaluate((node) => getComputedStyle(node).translate)).toBe('none');
  });

  // 2.3.0 public API: the runtime switch (attribute, primary) and the token (style query, where supported).
  for (const hook of ['attribute', 'token'] as const) {
    test(`runtime motion off (${hook}): no pop, no lift, the ornament hidden and never fetched, the bubble still reopens`, async ({ page }) => {
      await page.emulateMedia({ reducedMotion: 'no-preference' });
      await motionOffBeforeFirstRender(page, hook);
      const files = recordPictureRequests(page);
      await openFresh(page);
      test.skip(!(await hasBubble(page)), 'The motion and the ornament belong to the bubble; this demo shows a footer link instead');

      const frame = page.locator(BUBBLE_FRAME);
      // The build-time choice is still subtle: only the runtime switch turns it off.
      await expect(frame).toHaveClass(/nowo-cookie-consent__illustration-frame--motion-subtle/);
      await expect(page.locator(`${BUBBLE_FRAME} [data-nowo-cc-illustration-part="ornament"]`)).toBeHidden();
      if (await hasLinkedStylesheet(page)) {
        expect(files).not.toContain('snow.svg');
      }
      await recordPops(page);

      await page.locator(ACCEPT).locator('visible=true').first().click();
      await expect(page.locator(BANNER)).toBeHidden();
      await page.waitForTimeout(500);
      expect(await pops(page)).toHaveLength(0);
      expect(await frame.evaluate((node) => getComputedStyle(node).animationName)).toBe('none');
      // Nothing waits for an animationend that never comes.
      await expect(frame).toHaveClass(/is-settled/);
      await expect(frame).not.toHaveClass(/is-revealed/);

      const bubble = page.locator('.nowo-cookie-consent__preferences-bubble');
      await bubble.hover();
      expect(await frame.evaluate((node) => getComputedStyle(node).translate)).toBe('none');

      // Withdrawing consent stays as easy as giving it.
      await bubble.focus();
      await page.keyboard.press('Enter');
      await expect(page.locator(BANNER)).toBeVisible();
    });
  }

  test('runtime motion back on: the next consent choice pops normally', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'no-preference' });
    await motionOffBeforeFirstRender(page, 'attribute');
    await openFresh(page);
    test.skip(!(await hasBubble(page)), 'The motion belongs to the bubble; this demo shows a footer link instead');

    const frame = page.locator(BUBBLE_FRAME);
    await page.locator(ACCEPT).locator('visible=true').first().click();
    await expect(page.locator(BANNER)).toBeHidden();
    await expect(frame).toHaveClass(/is-settled/);

    await page.evaluate(() => document.documentElement.removeAttribute('data-nowo-cc-motion'));
    await page.waitForTimeout(300);
    await recordPops(page);
    // No stale pop when the switch is removed.
    expect(await pops(page)).toHaveLength(0);

    // The bubble reopens the preferences; saving them is the next consent choice.
    await page.locator('.nowo-cookie-consent__preferences-bubble').click();
    await expect(page.locator(BANNER)).toBeVisible();
    await page.locator(BANNER).getByRole('button', { name: 'Save preferences' }).click();
    await expect(page.locator(BANNER)).toBeHidden();
    await expect.poll(() => pops(page)).toHaveLength(1);
  });

  for (const dark of [false, true]) {
    test(`axe on the illustrated header and the bubble, ${dark ? 'dark' : 'light'} theme`, async ({ page }) => {
      await forceTheme(page, dark ? 'dark' : 'light');
      await openFresh(page);
      expect(await axe(page)).toEqual([]);

      await page.locator(ACCEPT).locator('visible=true').first().click();
      await expect(page.locator(BANNER)).toBeHidden();
      expect(await axe(page)).toEqual([]);
    });
  }

  test('the illustrated bubble still reopens the preferences after the choice', async ({ page }) => {
    await openFresh(page);
    test.skip(!(await hasBubble(page)), 'This demo shows a footer link instead of the bubble');
    await page.locator(ACCEPT).locator('visible=true').first().click();
    await expect(page.locator(BANNER)).toBeHidden();

    const bubble = page.locator('.nowo-cookie-consent__preferences-bubble');
    await bubble.focus();
    await page.keyboard.press('Enter');
    await expect(page.locator(BANNER)).toBeVisible();
  });
});
