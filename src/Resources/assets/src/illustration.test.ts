import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { REVEALED_CLASS, SETTLED_CLASS, revealBubbleIllustration } from './illustration';

const subtleBubble =
  '<button data-nowo-open-consent><span class="nowo-cookie-consent__preferences-bubble-icon">'
  + '<span class="nowo-cookie-consent__illustration-frame nowo-cookie-consent__illustration-frame--bubble nowo-cookie-consent__illustration-frame--motion-subtle" data-nowo-cc-illustration="bubble">'
  + '<img data-nowo-cc-illustration-part="image" src="/b.webp" alt=""></span></span></button>';

describe('revealBubbleIllustration', () => {
  beforeEach(() => {
    document.body.innerHTML = '';
  });

  afterEach(() => {
    vi.restoreAllMocks();
    document.documentElement.removeAttribute('data-nowo-cc-motion');
  });

  it('adds is-revealed once to the subtle bubble frame while its pop runs', () => {
    document.body.innerHTML = subtleBubble;

    expect(revealBubbleIllustration()).toBe(1);
    expect(revealBubbleIllustration()).toBe(0);

    const frame = document.querySelector('[data-nowo-cc-illustration="bubble"]');
    expect(frame?.classList.contains(REVEALED_CLASS)).toBe(true);
    expect(frame?.className.split(' ').filter((name) => name === REVEALED_CLASS)).toHaveLength(1);
  });

  it('swaps is-revealed for the terminal is-settled class when the pop ends, so showing the bubble again replays nothing', () => {
    document.body.innerHTML = subtleBubble;
    const frame = document.querySelector<HTMLElement>('[data-nowo-cc-illustration="bubble"]')!;

    expect(revealBubbleIllustration()).toBe(1);
    frame.dispatchEvent(new Event('animationend', { bubbles: true }));

    expect(frame.classList.contains(REVEALED_CLASS)).toBe(false);
    expect(frame.classList.contains(SETTLED_CLASS)).toBe(true);

    // A later animationend (e.g. the bubble shown again) changes nothing.
    frame.dispatchEvent(new Event('animationend', { bubbles: true }));
    expect(frame.classList.contains(REVEALED_CLASS)).toBe(false);
  });

  it('ignores the animationend of a descendant (an ornament)', () => {
    document.body.innerHTML = subtleBubble;
    const frame = document.querySelector<HTMLElement>('[data-nowo-cc-illustration="bubble"]')!;

    revealBubbleIllustration();
    frame.querySelector('img')!.dispatchEvent(new Event('animationend', { bubbles: true }));

    expect(frame.classList.contains(REVEALED_CLASS)).toBe(true);
    expect(frame.classList.contains(SETTLED_CLASS)).toBe(false);
  });

  it('pops once per consent choice: a settled frame pops again for the next choice', () => {
    document.body.innerHTML = subtleBubble;
    const frame = document.querySelector<HTMLElement>('[data-nowo-cc-illustration="bubble"]')!;

    revealBubbleIllustration();
    frame.dispatchEvent(new Event('animationend'));
    expect(revealBubbleIllustration()).toBe(1);

    expect(frame.classList.contains(REVEALED_CLASS)).toBe(true);
    expect(frame.classList.contains(SETTLED_CLASS)).toBe(false);
  });

  it('touches nothing with motion none (no --motion-subtle modifier)', () => {
    document.body.innerHTML = subtleBubble.replace(' nowo-cookie-consent__illustration-frame--motion-subtle', '');

    expect(revealBubbleIllustration()).toBe(0);
    expect(document.querySelector(`.${REVEALED_CLASS}`)).toBeNull();
  });

  it('never marks the modal frame', () => {
    document.body.innerHTML =
      '<span class="nowo-cookie-consent__illustration-frame nowo-cookie-consent__illustration-frame--motion-subtle" data-nowo-cc-illustration="modal"></span>';

    expect(revealBubbleIllustration(document.body)).toBe(0);
  });

  it('settles at once when the stylesheet gives the revealed frame no animation (motion none, reduced motion)', () => {
    document.body.innerHTML = subtleBubble;
    document.documentElement.setAttribute('data-nowo-cc-motion', 'none');
    const frame = document.querySelector<HTMLElement>('[data-nowo-cc-illustration="bubble"]')!;
    const computed = vi.spyOn(window, 'getComputedStyle').mockReturnValue({ animationName: 'none' } as CSSStyleDeclaration);

    expect(revealBubbleIllustration()).toBe(0);
    expect(computed).toHaveBeenCalledWith(frame);
    expect(frame.classList.contains(REVEALED_CLASS)).toBe(false);
    expect(frame.classList.contains(SETTLED_CLASS)).toBe(true);

    // Motion back on: the next choice pops normally, nothing stale was left behind.
    document.documentElement.removeAttribute('data-nowo-cc-motion');
    computed.mockReturnValue({ animationName: 'nowo-cc-illustration-pop' } as CSSStyleDeclaration);
    expect(revealBubbleIllustration()).toBe(1);
    expect(frame.classList.contains(REVEALED_CLASS)).toBe(true);
  });
});
