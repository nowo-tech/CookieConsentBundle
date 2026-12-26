import { readFileSync } from 'node:fs';
import { resolve } from 'node:path';
import { describe, expect, it } from 'vitest';
import { BUBBLE_ACCENT_PROPERTY } from './preferences-bubble';

const css = readFileSync(resolve(__dirname, 'cookie-consent.css'), 'utf8');

/** Custom properties set at runtime (CSSOM) instead of in the stylesheet. */
const RUNTIME_PROPERTIES = new Set([BUBBLE_ACCENT_PROPERTY]);

/**
 * 1.22 host tokens: never declared by the kit (a declaration on the element would shadow a host value on :root, and the
 * bubble sits outside the modal), always read with today's value as the fallback.
 */
const HOST_PROPERTIES = new Set([
  '--nowo-cc-z-index',
  '--nowo-cc-viewport-padding-top',
  '--nowo-cc-viewport-padding-bottom',
  '--nowo-cc-panel-max-height',
  '--nowo-cc-box-max-width',
  '--nowo-cc-bubble-shadow',
  '--nowo-cc-bubble-z-index',
  '--nowo-cc-bubble-icon-filter',
  '--nowo-cc-bubble-offset-top',
  '--nowo-cc-bubble-offset-bottom',
  '--nowo-cc-bubble-offset-inline',
  '--nowo-cc-bubble-display-while-open',
  // 1.23 (MUX-151)
  '--nowo-cc-font-family',
  '--nowo-cc-intro-lines-phone',
  // 2.1 (bubble clearance)
  '--nowo-cc-bubble-size',
  '--nowo-cc-bubble-size-compact',
  '--nowo-cc-bubble-clearance',
  '--nowo-cc-bubble-clear-base-padding',
  // 2.2 (illustrations)
  '--nowo-cc-illustration-size',
  '--nowo-cc-illustration-size-compact',
]);

/** 2.3.0 host tokens read by a CSS style query (`@container style(...)`) instead of var(): never declared by the kit. */
const QUERIED_PROPERTIES = new Set(['--nowo-cc-motion']);

function declaredProperties(): Set<string> {
  return new Set([...css.matchAll(/(?<!style\()(--nowo-cc-[a-z0-9-]+)\s*:/g)].map((match) => match[1]));
}

function ruleBody(selectorFragment: string): string {
  const start = css.indexOf(selectorFragment);
  expect(start).toBeGreaterThan(-1);
  const open = css.indexOf('{', start);
  return css.slice(open + 1, css.indexOf('}', open));
}

describe('cookie-consent.css without host utilities', () => {
  it('hides the closed modal and places the Tailwind overlay itself', () => {
    expect(ruleBody('.nowo-cookie-consent:not(.show) {')).toContain('display: none !important;');
    const overlay = ruleBody(".nowo-cookie-consent[data-nowo-ui-theme='tailwind'] {");
    expect(overlay).toContain('position: fixed;');
    expect(overlay).toContain('inset: 0;');
    expect(ruleBody(".nowo-cookie-consent[data-nowo-ui-theme='tailwind'] .nowo-cookie-consent__dialog {")).toContain('max-width: 56rem;');
    expect(ruleBody(".nowo-cookie-consent[data-nowo-ui-theme='tailwind'].show {")).toContain('padding-left: 1rem;');
  });
});

describe('cookie-consent.css custom properties', () => {
  it('declares every --nowo-cc-* custom property it reads', () => {
    const declared = declaredProperties();
    const used = new Set([...css.matchAll(/var\(\s*(--nowo-cc-[a-z0-9-]+)/g)].map((match) => match[1]));
    const undeclared = [...used].filter(
      (name) => !declared.has(name) && !RUNTIME_PROPERTIES.has(name) && !HOST_PROPERTIES.has(name),
    );

    expect(undeclared).toEqual([]);
  });

  it('reads every host token with a fallback and never declares it', () => {
    const declared = declaredProperties();
    for (const name of HOST_PROPERTIES) {
      expect(declared.has(name)).toBe(false);
      const reads = [...css.matchAll(new RegExp(`var\\(\\s*${name}\\s*([,)])`, 'g'))];
      expect(reads.length).toBeGreaterThan(0);
      for (const read of reads) {
        expect(read[1]).toBe(',');
      }
    }
  });

  it('keeps the 1.21 geometry as the token fallbacks', () => {
    expect(ruleBody('.nowo-cookie-consent {')).toContain('z-index: var(--nowo-cc-z-index, 60);');
    expect(ruleBody('.nowo-cookie-consent.show {')).toContain(
      'padding: var(--nowo-cc-viewport-padding-top, 1rem) 0 var(--nowo-cc-viewport-padding-bottom, 1rem);',
    );
    expect(ruleBody('.nowo-cookie-consent .nowo-cookie-consent__panel {')).toContain(
      'max-height: var(--nowo-cc-panel-max-height, calc(100dvh - var(--nowo-cc-viewport-padding-top, 1rem) - var(--nowo-cc-viewport-padding-bottom, 1rem)));',
    );
    expect(css).not.toContain('calc(100dvh - 2rem)');
    expect(ruleBody('.nowo-cookie-consent__preferences-bubble--bottom-right {')).toContain(
      'bottom: calc(max(var(--nowo-cc-bubble-offset-bottom, 1.25rem), env(safe-area-inset-bottom, 0px) + 0.75rem) + var(--nowo-cc-bubble-clearance, 0px));',
    );
    expect(ruleBody('.nowo-cookie-consent__preferences-bubble--top-left {')).toContain(
      'left: max(var(--nowo-cc-bubble-offset-inline, 1.25rem), env(safe-area-inset-left, 0px) + 0.75rem);',
    );
  });

  it('lets the host hide the bubble while the modal is open, visible by default', () => {
    expect(
      ruleBody('.nowo-cookie-consent-open .nowo-cookie-consent__preferences-bubble.nowo-cookie-consent__preferences-bubble {'),
    ).toContain('display: var(--nowo-cc-bubble-display-while-open, inline-flex);');
  });

  it('draws the switched-on toggle knob in a colour that differs from the track', () => {
    const base = ruleBody('.nowo-cookie-consent {');
    expect(base).toContain('--nowo-cc-toggle-on-knob-bg: #ffffff;');
    expect(base).toContain('--nowo-cc-toggle-on-bg: #30363c;');

    for (const darkTheme of [
      '.nowo-cookie-consent--dark-mode.nowo-cookie-consent--theme-light {',
      ".nowo-cookie-consent.nowo-cookie-consent--dark-mode {",
      '.nowo-cookie-consent--theme-dark-turquoise {',
      '.nowo-cookie-consent--theme-elegant-black {',
    ]) {
      expect(ruleBody(darkTheme)).toContain('--nowo-cc-toggle-on-knob-bg: var(--nowo-cc-bg);');
    }

    expect(css).not.toContain('var(--nowo-cc-toggle-on-knob-bg, #30363a)');
  });
});

describe('cookie-consent.css compact first layer (1.23, MUX-151)', () => {
  const phoneStart = css.indexOf('@media (max-width: 639.98px) {');
  const phone = css.slice(phoneStart, css.indexOf(' * Equal prominence (1.23', phoneStart));

  it('inherits the host font (token, then UiKit, then inherit)', () => {
    expect(ruleBody('.nowo-cookie-consent {')).toContain(
      'font-family: var(--nowo-cc-font-family, var(--nowo-ui-font-family, inherit));',
    );
    expect(css).not.toContain("BlinkMacSystemFont");
  });

  it('clamps the intro on phones only when the toggle is wired, and never on wider screens', () => {
    expect(phone).toContain(
      '.nowo-cookie-consent.nowo-cookie-consent--intro-clamp .nowo-cookie-consent__intro[data-nowo-intro]:not(.nowo-cookie-consent__intro--expanded) {',
    );
    expect(phone).toContain('-webkit-line-clamp: var(--nowo-cc-intro-lines-phone, 3);');
    const clampAt = css.indexOf('-webkit-line-clamp');
    expect(css.lastIndexOf('@media (max-width: 639.98px) {', clampAt)).toBeGreaterThan(-1);
    expect(ruleBody('.nowo-cookie-consent .nowo-cookie-consent__intro-more[hidden] {')).toContain('display: none;');
  });

  it('keeps reject and accept the same size on one row on phones (equal weight)', () => {
    expect(phone).toContain('grid-template-columns: repeat(2, minmax(0, 1fr));');
    expect(phone).toContain('.nowo-cookie-consent__btn-group > :first-child:nth-last-child(3) {');
    expect(phone).toContain('.nowo-cookie-consent__btn-group > :only-child {');
    // The button colours are not changed by the phone layout.
    expect(phone).not.toContain('--nowo-cc-btn-');
  });

  it('gives the more toggle a 44px tap target', () => {
    expect(ruleBody('.nowo-cookie-consent .nowo-cookie-consent__intro-more {')).toContain('min-height: 2.75rem;');
  });

  it('draws the more toggle in the modal text colour, never the brand primary (JD-I12)', () => {
    const body = ruleBody('.nowo-cookie-consent .nowo-cookie-consent__intro-more {');
    expect(body).toContain('color: var(--nowo-cc-primary);');
    expect(body).not.toContain('btn-primary');
    expect(body).not.toContain('--nowo-ui-');
  });
});

describe('cookie-consent.css equal prominence (1.23, JD-L3)', () => {
  it('fills reject with the primary tokens only under equal-weight buttons, outside the phone block', () => {
    const rule = ruleBody(
      ".nowo-cookie-consent.nowo-cookie-consent--equal-weight-buttons .nowo-cookie-consent__btn--secondary[name='use_only_functional_cookies'] {",
    );
    expect(rule).toContain('background: var(--nowo-cc-btn-primary-bg);');
    expect(rule).toContain('color: var(--nowo-cc-btn-primary-color);');
    expect(rule).toContain('font-weight: 600;');
    expect(css.indexOf('Equal prominence (1.23')).toBeGreaterThan(css.indexOf('@media (max-width: 639.98px) {'));
  });
});

describe('cookie-consent.css preferences bubble clearance (2.1)', () => {
  const compactStart = css.indexOf('@media (max-width: 479.98px) {');
  const compact = css.slice(compactStart, css.indexOf('/*', compactStart));
  const bubble = '.nowo-cookie-consent__preferences-bubble.nowo-cookie-consent__preferences-bubble {';

  it('keeps the 4.25rem bubble by default and reads the size token', () => {
    const body = ruleBody(bubble);
    expect(body).toContain('height: var(--nowo-cc-bubble-size, 4.25rem);');
    expect(body).toContain('width: var(--nowo-cc-bubble-size, 4.25rem);');
    expect(body).not.toContain('display: none');
  });

  it('keeps every position clear of the safe area without double-counting a host offset', () => {
    const sides: Record<string, string[]> = {
      'bottom-right': ['bottom', 'right'],
      'bottom-left': ['bottom', 'left'],
      'top-right': ['top', 'right'],
      'top-left': ['top', 'left'],
    };
    for (const [position, [block, inline]] of Object.entries(sides)) {
      const body = ruleBody(`.nowo-cookie-consent__preferences-bubble--${position} {`);
      expect(body).toContain(`env(safe-area-inset-${block}, 0px) + 0.75rem`);
      expect(body).toContain(`env(safe-area-inset-${inline}, 0px) + 0.75rem`);
      expect(body).toMatch(new RegExp(`${block}: (calc\\()?max\\(`));
    }
    // The clearance token only lifts bottom bubbles.
    expect(ruleBody('.nowo-cookie-consent__preferences-bubble--top-right {')).not.toContain('clearance');
  });

  it('shrinks and tucks the bubble below 480px, never under a 44px target', () => {
    expect(compactStart).toBeGreaterThan(-1);
    expect(compact).toContain('height: var(--nowo-cc-bubble-size-compact, max(3rem, 44px));');
    expect(compact).toContain('width: var(--nowo-cc-bubble-size-compact, max(3rem, 44px));');
    expect(compact).toContain('max(var(--nowo-cc-bubble-offset-bottom, 0.75rem), env(safe-area-inset-bottom, 0px) + 0.5rem)');
    // 3rem = 48px, floored at 44px even with a 62.5% root (WCAG 2.5.5; 2.5.8 AA asks 24px).
    const reads = [...css.matchAll(/var\(--nowo-cc-bubble-size-compact, ([^)]*\))\)/g)].map((match) => match[1]);
    expect(reads.length).toBeGreaterThan(0);
    for (const fallback of reads) {
      expect(fallback).toBe('max(3rem, 44px)');
    }
    expect(compact).not.toContain('display: none');
    expect(compact).not.toContain('visibility');
  });

  it('reserves the bubble footprint on a page that opts in with data-nowo-cookie-consent-bubble="clear"', () => {
    const clear = ruleBody("[data-nowo-cookie-consent-bubble='clear'] {");
    expect(clear).toContain('--_nowo-cc-bubble-reserve: calc(var(--nowo-cc-bubble-size, 4.25rem)');
    expect(clear).toContain(
      'padding-block-end: calc(var(--nowo-cc-bubble-clear-base-padding, 0px) + var(--_nowo-cc-bubble-reserve));',
    );
    // On any element, so an element that is its own scroll container keeps focus clearance.
    expect(clear).toContain('scroll-padding-block-end: var(--_nowo-cc-bubble-reserve);');
    expect(css).not.toContain("html[data-nowo-cookie-consent-bubble='clear']");
    expect(css).not.toMatch(/[^_]--nowo-cc-bubble-reserve/);
    expect(compact).toContain('--_nowo-cc-bubble-reserve: calc(var(--nowo-cc-bubble-size-compact, max(3rem, 44px))');
  });

  it('never hides the bubble for clearance (equal prominence of withdrawal)', () => {
    const start = css.indexOf(' * Bubble insets (2.1)');
    const end = css.indexOf(' * Bubble while the modal is open (1.22)');
    const block = css.slice(start, end);
    expect(block).not.toMatch(/display:\s*none|visibility:\s*hidden|opacity:\s*0[;\s]/);
  });
});

describe('cookie-consent.css illustrations (2.2)', () => {
  const start = css.indexOf(' * Illustrations (2.2).');
  const block = css.slice(start, css.indexOf(' * Compact first layer on phones (1.23'));

  it('sizes the modal picture 112px, 72px below 480px, and hides it in a header narrower than 320px', () => {
    expect(start).toBeGreaterThan(-1);
    expect(ruleBody('.nowo-cookie-consent__illustration-frame--modal {')).toContain('width: var(--nowo-cc-illustration-size, 112px);');
    expect(block).toContain('height: var(--nowo-cc-illustration-size-compact, 72px);');
    expect(block).toMatch(/@container \(max-width: 319\.98px\) \{\s*\.nowo-cookie-consent__illustration-frame--modal \{\s*display: none;/);
  });

  it('clips the bubble picture and its ornament to the circle and never makes the ornament a click target', () => {
    const frame = ruleBody('.nowo-cookie-consent__illustration-frame--bubble {');
    expect(frame).toContain('border-radius: 50%;');
    expect(frame).toContain('overflow: hidden;');
    expect(ruleBody('.nowo-cookie-consent__preferences-bubble-img {')).toContain('object-fit: cover;');
    expect(ruleBody('.nowo-cookie-consent__illustration-frame > .nowo-cookie-consent__illustration-ornament {')).toContain('pointer-events: none;');
  });

  it('shows the dark picture through the bundle dark selectors only, for the modal and the bubble after it', () => {
    expect(ruleBody(".nowo-cookie-consent__illustration-frame--has-dark > [data-nowo-cc-illustration-part='image-dark'] {")).toContain('display: none;');
    for (const selector of [
      '.nowo-cookie-consent--theme-dark',
      '.nowo-cookie-consent--dark-mode.nowo-cookie-consent--theme-light',
      ".nowo-cookie-consent--theme-dark-turquoise",
      '.nowo-cookie-consent--theme-elegant-black',
      "html[data-theme='dark'] .nowo-cookie-consent:not([class*='nowo-cookie-consent--theme-'])",
    ]) {
      expect(block).toContain(selector);
    }
    expect(block).toContain(') ~ .nowo-cookie-consent__preferences-bubble .nowo-cookie-consent__illustration-frame--has-dark');
    expect(block).not.toContain('prefers-color-scheme');
  });

  it('hides the modal picture on short viewports so it never squeezes the consent text', () => {
    expect(block).toMatch(/@media \(max-height: 30rem\) \{\s*\.nowo-cookie-consent__illustration-frame--modal \{\s*display: none;/);
  });

  it('gives the settled frame no animation, so the pop never replays when the bubble is shown again', () => {
    expect(block).toMatch(/\.nowo-cookie-consent__illustration-frame--motion-subtle\.is-settled \{\s*animation: none;/);
  });

  it('opts in to motion under no-preference only: one bounded pop after is-revealed, a 2px lift, no loop', () => {
    const motion = block.slice(block.indexOf('@media (prefers-reduced-motion: no-preference)'));
    expect(motion).toContain('.nowo-cookie-consent__illustration-frame--motion-subtle.is-revealed {');
    expect(motion).toMatch(/animation: nowo-cc-illustration-pop 0\.(3|4)\d*s ease-out both;/);
    expect(motion).toContain('translate: 0 -2px;');
    expect(motion).toContain('transition: translate 0.2s ease-out;');
    expect(block).not.toMatch(/infinite|animation-iteration-count/);
    expect(block).toMatch(/@keyframes nowo-cc-illustration-pop \{\s*from \{\s*opacity: 0;\s*scale: 0\.85;/);
  });

  it('hides the ornament and stops the frame under reduced motion (media query and data-motion switch)', () => {
    const reduce = block.slice(block.indexOf('@media (prefers-reduced-motion: reduce)'));
    expect(reduce).toMatch(/\.nowo-cookie-consent__illustration-frame \{\s*animation: none;\s*transition: none;/);
    expect(reduce).toMatch(/\.nowo-cookie-consent__illustration-frame > \[data-nowo-cc-illustration-part='ornament'\] \{\s*display: none;/);
    expect(block).toContain("[data-motion='reduce'] .nowo-cookie-consent__illustration-frame > [data-nowo-cc-illustration-part='ornament'] {");
  });

  it('turns the illustration motion off at runtime with html[data-nowo-cc-motion="none"] (2.3.0, pure CSS)', () => {
    // The pop, the hover lift and the transition never apply under the switch.
    const motion = block.slice(block.indexOf('@media (prefers-reduced-motion: no-preference)'), block.indexOf('/* Terminal state after the pop'));
    const motionSelectors = [...motion.matchAll(/^\s*(html[^{]+)\{/gm)].map((match) => match[1]);
    expect(motionSelectors).toHaveLength(3);
    for (const selector of motionSelectors) {
      expect(selector).toContain("html:not([data-motion='reduce'], [data-nowo-cc-motion='none'])");
    }

    // Safety net: no animation, transition or lift on the frame, and the ornament hidden (lazy, so not fetched).
    const frame = ruleBody("html[data-nowo-cc-motion='none'] .nowo-cookie-consent__illustration-frame {");
    expect(frame).toContain('animation: none;');
    expect(frame).toContain('transition: none;');
    expect(frame).toContain('translate: none;');
    expect(ruleBody("html[data-nowo-cc-motion='none'] .nowo-cookie-consent__illustration-frame > [data-nowo-cc-illustration-part='ornament'] {")).toContain('display: none;');
  });

  it('supports the --nowo-cc-motion: none token through a style query, without dropping motion where unsupported', () => {
    const query = block.slice(block.indexOf('@container style(--nowo-cc-motion: none) {'));
    expect(query).toMatch(/^@container style\(--nowo-cc-motion: none\) \{\s*\.nowo-cookie-consent__illustration-frame \{\s*animation: none !important;\s*transition: none !important;\s*translate: none !important;/);
    expect(query).toMatch(/\.nowo-cookie-consent__illustration-frame > \[data-nowo-cc-illustration-part='ornament'\] \{\s*display: none !important;/);
    // The motion rules are never wrapped in a style query (a browser without style queries keeps the 2.2 motion).
    expect(css).not.toContain('@container not style(');
    expect(css.indexOf('@container style(')).toBeGreaterThan(css.indexOf('@media (prefers-reduced-motion: no-preference)'));
    // The token is a host value: queried only, never declared or read with var() by the kit.
    for (const name of QUERIED_PROPERTIES) {
      expect(declaredProperties().has(name)).toBe(false);
      expect(css).not.toMatch(new RegExp(`var\\(\\s*${name}\\s*[,)]`));
    }
  });

  it('keeps reduced motion as it was in 2.2 (media query and data-motion switch untouched)', () => {
    expect(block).toMatch(/@media \(prefers-reduced-motion: reduce\) \{\s*\.nowo-cookie-consent__illustration-frame \{\s*animation: none;\s*transition: none;\s*\}\s*\.nowo-cookie-consent__illustration-frame > \[data-nowo-cc-illustration-part='ornament'\] \{\s*display: none;\s*\}\s*\}/);
    expect(ruleBody("[data-motion='reduce'] .nowo-cookie-consent__illustration-frame {")).toMatch(/^\s*animation: none;\s*transition: none;\s*$/);
  });

  it('never hides or shrinks the bubble button itself (withdrawal stays as easy as consent)', () => {
    expect(block).not.toMatch(/\.nowo-cookie-consent__preferences-bubble(\.nowo-cookie-consent__preferences-bubble)?\s*\{/);
  });
});
