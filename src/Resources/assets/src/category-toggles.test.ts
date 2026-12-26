import { bindCategoryToggles } from './category-toggles';

describe('bindCategoryToggles', () => {
  it('stops click propagation on category toggle wrappers', () => {
    document.body.innerHTML = `
      <div id="cookieconsent">
        <details open>
          <summary>
            <span data-nowo-toggle><input type="checkbox" /></span>
          </summary>
        </details>
      </div>
    `;

    const modal = document.getElementById('cookieconsent')!;
    const summary = modal.querySelector('summary')!;
    const toggle = modal.querySelector('[data-nowo-toggle]')!;
    let summaryClicked = false;

    summary.addEventListener('click', () => {
      summaryClicked = true;
    });

    bindCategoryToggles(modal);

    toggle.dispatchEvent(new MouseEvent('click', { bubbles: true }));

    expect(summaryClicked).toBe(false);
  });

  it('keeps the details closed when the toggle sits before it (2.2.1 markup)', () => {
    document.body.innerHTML = `
      <div id="cookieconsent">
        <div class="nowo-cookie-consent__category" data-nowo-category="analytics">
          <span data-nowo-toggle data-nowo-category-toggle>
            <input type="checkbox" id="cookie_consent_analytics" aria-labelledby="nowo-cc-title-cookie_consent_analytics" />
          </span>
          <details>
            <summary><span id="nowo-cc-title-cookie_consent_analytics">Analytics</span></summary>
            <p>Description</p>
          </details>
        </div>
      </div>
    `;

    const modal = document.getElementById('cookieconsent')!;
    const details = modal.querySelector('details')!;
    const input = modal.querySelector<HTMLInputElement>('#cookie_consent_analytics')!;

    bindCategoryToggles(modal);

    input.click();

    expect(input.checked).toBe(true);
    expect(details.open).toBe(false);
  });
});
