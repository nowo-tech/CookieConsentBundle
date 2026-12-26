import { beforeEach, describe, expect, it } from 'vitest';
import { REVEALED_CLASS, revealBubbleIllustration } from './illustration';

const subtleBubble =
  '<button data-nowo-open-consent><span class="nowo-cookie-consent__preferences-bubble-icon">'
  + '<span class="nowo-cookie-consent__illustration-frame nowo-cookie-consent__illustration-frame--bubble nowo-cookie-consent__illustration-frame--motion-subtle" data-nowo-cc-illustration="bubble">'
  + '<img data-nowo-cc-illustration-part="image" src="/b.webp" alt=""></span></span></button>';

describe('revealBubbleIllustration', () => {
  beforeEach(() => {
    document.body.innerHTML = '';
  });

  it('adds is-revealed once to the subtle bubble frame', () => {
    document.body.innerHTML = subtleBubble;

    expect(revealBubbleIllustration()).toBe(1);
    expect(revealBubbleIllustration()).toBe(0);

    const frame = document.querySelector('[data-nowo-cc-illustration="bubble"]');
    expect(frame?.classList.contains(REVEALED_CLASS)).toBe(true);
    expect(frame?.className.split(' ').filter((name) => name === REVEALED_CLASS)).toHaveLength(1);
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
});
