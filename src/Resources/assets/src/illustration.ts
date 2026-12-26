/**
 * Bubble illustration motion (2.2, `illustration.motion: subtle`).
 *
 * After each consent choice in the current page view, the bubble illustration frame gets `is-revealed`; the bundle
 * stylesheet plays one short pop for it (only under `prefers-reduced-motion: no-preference`). When the pop ends
 * (`animationend`), `is-revealed` is swapped for the terminal `is-settled` class, which has no animation: a bubble
 * hidden while the modal is open (`--nowo-cc-bubble-display-while-open: none`) and shown again does not replay the
 * pop. Nothing is added on page load. With `motion: none` the frame has no `--motion-subtle` modifier and nothing is
 * touched.
 *
 * When the stylesheet gives the revealed frame no animation at all (reduced motion, `html[data-motion='reduce']`, or the
 * 2.3.0 runtime switch `html[data-nowo-cc-motion='none']` / `--nowo-cc-motion: none`), no `animationend` will ever come:
 * the frame settles at once, so turning motion back on later never plays a stale pop.
 */

export const REVEALED_CLASS = 'is-revealed';
export const SETTLED_CLASS = 'is-settled';

const SUBTLE_BUBBLE_FRAME =
  '[data-nowo-cc-illustration="bubble"].nowo-cookie-consent__illustration-frame--motion-subtle';

function settle(event: Event): void {
  const frame = event.currentTarget as HTMLElement;
  // Ignore animations of descendants (an ornament SVG): only the frame's own pop settles it.
  if (event.target !== frame) {
    return;
  }

  frame.removeEventListener('animationend', settle);
  frame.classList.remove(REVEALED_CLASS);
  frame.classList.add(SETTLED_CLASS);
}

/**
 * Starts one pop of the bubble illustration frame(s) after a consent choice.
 *
 * A frame whose pop has not ended yet is left alone (no restart); a settled frame pops again for the new choice.
 *
 * @returns the number of frames that start a pop
 */
export function revealBubbleIllustration(root: ParentNode = document): number {
  let revealed = 0;
  root.querySelectorAll<HTMLElement>(SUBTLE_BUBBLE_FRAME).forEach((frame) => {
    if (frame.classList.contains(REVEALED_CLASS)) {
      return;
    }

    frame.classList.remove(SETTLED_CLASS);
    frame.classList.add(REVEALED_CLASS);
    if (getComputedStyle(frame).animationName === 'none') {
      frame.classList.replace(REVEALED_CLASS, SETTLED_CLASS);
      return;
    }

    frame.addEventListener('animationend', settle);
    revealed += 1;
  });

  return revealed;
}
