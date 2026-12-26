/**
 * Bubble illustration motion (2.2, `illustration.motion: subtle`).
 *
 * After the visitor's consent choice in the current page view, the bubble illustration frame gets `is-revealed`
 * once; the bundle stylesheet plays one short pop for it (only under `prefers-reduced-motion: no-preference`).
 * It is never added on page load, and adding it again later replays nothing (the class stays). With
 * `motion: none` the frame has no `--motion-subtle` modifier and nothing is touched.
 */

export const REVEALED_CLASS = 'is-revealed';

const SUBTLE_BUBBLE_FRAME =
  '[data-nowo-cc-illustration="bubble"].nowo-cookie-consent__illustration-frame--motion-subtle';

/**
 * Marks the bubble illustration frame(s) as revealed after a consent choice.
 *
 * @returns the number of frames marked for the first time
 */
export function revealBubbleIllustration(root: ParentNode = document): number {
  let revealed = 0;
  root.querySelectorAll<HTMLElement>(SUBTLE_BUBBLE_FRAME).forEach((frame) => {
    if (!frame.classList.contains(REVEALED_CLASS)) {
      frame.classList.add(REVEALED_CLASS);
      revealed += 1;
    }
  });

  return revealed;
}
