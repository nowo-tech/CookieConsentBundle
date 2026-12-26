/**
 * Prevents category toggle clicks from collapsing the preference details panel.
 *
 * Since 2.2.1 the bundle form theme renders the toggle just before `<details>`, not inside `<summary>`, so a click no longer
 * reaches the summary. Kept for host form themes that still place the toggle inside `<summary>`.
 */
export function bindCategoryToggles(modalElement: HTMLElement): void {
  modalElement.querySelectorAll<HTMLElement>('[data-nowo-toggle]').forEach((wrapper) => {
    wrapper.addEventListener('click', (event) => {
      event.stopPropagation();
    });
  });
}
