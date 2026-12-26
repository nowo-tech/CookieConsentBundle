/**
 * Cookie consent modal entrypoint.
 * Opens the Bootstrap modal (or a CSS fallback), submits consent via AJAX, and hides on success.
 */

import { applyRemoteConfig, fetchRemoteConfig } from './apply-config';
import { closeWithEffect, finishClosing } from './motion';
import { applyThemeOptionsFromElement } from './apply-theme';
import { applyVisualConfigFromElement, setPageInteractionBlocked } from './apply-visual-config';
import { collectClientDiagnostics, isDiagnosticsDebug, publishClientDiagnostics } from './diagnostics';
import { installCustomEventPolyfill } from './custom-event-polyfill';
import { injectCookieConsentStyles } from './inject-styles';
import { prepareCsrfForRequest } from './csrf';
import { applyPreferencesBubbleAccents } from './preferences-bubble';
import { revealBubbleIllustration } from './illustration';
import { serializeForm } from './form-serializer';
import { activateIframesForConsent, readAllowedCategoriesFromModal, readAnsweredCategoriesFromModal } from './iframe-manager';
import { createBundleLogger, setBundleLogger } from './logger';
import { bindCategoryToggles } from './category-toggles';
import { bindGranularCookieToggles } from './granular-cookie-toggles';
import { bindIntroToggle, refreshIntroToggle } from './intro-more';
import { bindStepNavigation, openPreferencesStep, shouldBlockPageInteraction } from './step-manager';

declare const __COOKIE_CONSENT_BUILD_TIME__: string;

const log = createBundleLogger('cookie-consent', {
  buildTime:
    typeof __COOKIE_CONSENT_BUILD_TIME__ !== 'undefined' ? __COOKIE_CONSENT_BUILD_TIME__ : undefined,
});
log.scriptLoaded();
setBundleLogger(log);

interface BootstrapModal {
  show(): void;
  hide(): void;
}

interface BootstrapNamespace {
  Modal: new (
    element: HTMLElement,
    options: {
      backdrop: boolean;
      keyboard: boolean;
      focus: boolean;
    },
  ) => BootstrapModal;
}

declare global {
  interface Window {
    bootstrap?: BootstrapNamespace;
  }
}

const SUCCESS_EVENT = 'nowo-cookie-consent-form-submit-successful';

/**
 * Initializes the cookie consent modal and AJAX form handlers.
 */
export function initCookieConsent(): void {
  installCustomEventPolyfill();

  const modalElement = document.getElementById('cookieconsent');
  // REQ-ASSETS-005 rule 5: the init / config / consent lines print only with the debug flag
  // (`data-nowo-debug="true"` on the modal or `<html data-nowo-console="debug">`), never in quiet mode.
  log.setDebug(isDiagnosticsDebug(modalElement));
  injectCookieConsentStyles(modalElement);
  applyPreferencesBubbleAccents();

  if (!modalElement) {
    log.debug('Modal element not found, skipping Cookie Consent init', collectClientDiagnostics(null));
    publishClientDiagnostics(null);
    return;
  }

  const cookieConsentForm = modalElement.querySelector<HTMLFormElement>('.nowo-cookie-consent__form');
  const cookieConsentButtons = modalElement.querySelectorAll<HTMLButtonElement>(
    '.nowo-cookie-consent__btn[name]',
  );
  let bootstrapModal: BootstrapModal | null = null;

  applyVisualConfigFromElement(modalElement);
  applyThemeOptionsFromElement(modalElement);
  bindStepNavigation(modalElement);
  bindCategoryToggles(modalElement);
  bindGranularCookieToggles(modalElement);
  bindIntroToggle(modalElement);

  // 1.25 (audit JR-M1): at page load only a valid saved consent activates optional placeholders. Without one (new
  // visitor, or a consent outdated by a re-consent request) pre-ticked boxes are a UI default, not consent: only
  // `required` is activated until the visitor answers (the post-submit path below activates the answer).
  if (modalElement.dataset.nowoManageIframePlaceholders === 'true') {
    activateIframesForConsent(
      modalElement.dataset.nowoConsentSaved === 'true' ? readAllowedCategoriesFromModal(modalElement) : ['required'],
    );
  }

  const hasBootstrap = typeof window.bootstrap !== 'undefined' && window.bootstrap.Modal !== undefined;

  log.info('Cookie Consent init', {
    open_by_default: modalElement.dataset.nowoOpen === 'true',
    bootstrap: hasBootstrap,
    button_count: cookieConsentButtons.length,
    config_api: Boolean(modalElement.dataset.nowoConfigUrl),
  });

  if (hasBootstrap) {
    bootstrapModal = new window.bootstrap!.Modal(modalElement, {
      backdrop: false,
      keyboard: false,
      focus: true,
    });
  } else {
    log.debug('Bootstrap Modal unavailable, using CSS fallback');
  }

  // 1.22: the open state lives in classes only (no inline `display`): `.show` on the modal and
  // `nowo-cookie-consent-open` on <html>, which hosts and the bubble token read.
  const setOpenState = (open: boolean): void => {
    document.documentElement.classList.toggle('nowo-cookie-consent-open', open);
  };

  const showModal = (): void => {
    const blockInteraction = shouldBlockPageInteraction(modalElement);
    finishClosing(modalElement);

    if (bootstrapModal) {
      bootstrapModal.show();
      setPageInteractionBlocked(modalElement, blockInteraction);
      setOpenState(true);
      refreshIntroToggle(modalElement);
      return;
    }

    modalElement.classList.add('show');
    modalElement.classList.remove('hidden');
    modalElement.style.removeProperty('display');
    modalElement.removeAttribute('aria-hidden');
    setPageInteractionBlocked(modalElement, blockInteraction);
    setOpenState(true);
    refreshIntroToggle(modalElement);
  };

  const hideModal = (): void => {
    closeWithEffect(modalElement, () => {
      if (bootstrapModal) {
        bootstrapModal.hide();
        setPageInteractionBlocked(modalElement, false);
        setOpenState(false);
        return;
      }

      modalElement.classList.remove('show');
      modalElement.classList.add('hidden');
      modalElement.style.removeProperty('display');
      modalElement.setAttribute('aria-hidden', 'true');
      setPageInteractionBlocked(modalElement, false);
      setOpenState(false);
    });
  };

  // Bootstrap shows the modal after its transition: measure the intro clamp again once it is laid out.
  modalElement.addEventListener('shown.bs.modal', () => refreshIntroToggle(modalElement));

  modalElement.addEventListener('hidden.bs.modal', () => {
    setPageInteractionBlocked(modalElement, false);
    setOpenState(false);
  });

  if (modalElement.dataset.nowoOpen === 'true') {
    showModal();
  }

  document.addEventListener('click', (event) => {
    const target = (event.target as Element | null)?.closest('[data-nowo-open-consent]');

    if (!target) {
      return;
    }

    event.preventDefault();
    openPreferencesStep(modalElement);
    showModal();
  });

  if (!cookieConsentForm) {
    log.warn('Cookie consent form not found');
    return;
  }

  cookieConsentButtons.forEach((button) => {
    button.addEventListener('click', (event) => {
      event.preventDefault();

      const formAction = cookieConsentForm.action || location.href;
      const xhr = new XMLHttpRequest();

      xhr.onload = () => {
        if (xhr.status >= 200 && xhr.status < 300) {
          log.debug('Consent saved successfully');
          if (modalElement.dataset.nowoManageIframePlaceholders === 'true') {
            activateIframesForConsent(readAnsweredCategoriesFromModal(modalElement, button.getAttribute('name') ?? ''));
          }
          document.dispatchEvent(
            new CustomEvent(SUCCESS_EVENT, {
              detail: event.target,
            }),
          );
          hideModal();
          // 2.2 (`illustration.motion: subtle`): one pop of the bubble picture after the choice, never on page load.
          revealBubbleIllustration();
        }
      };

      xhr.open('POST', formAction);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

      // XHR never fires native submit, so Symfony's csrf-protection Stimulus never runs.
      const csrfToken = prepareCsrfForRequest(cookieConsentForm);
      if (csrfToken) {
        xhr.setRequestHeader('csrf-token', csrfToken);
      }

      xhr.send(serializeForm(cookieConsentForm, button));

      document.body.style.marginBottom = '';
      document.body.style.marginTop = '';
    });
  });

  log.info('Cookie Consent ready');
  publishClientDiagnostics(modalElement);
}

async function loadRemoteConfig(modalElement: HTMLElement): Promise<void> {
  const configUrl = modalElement.dataset.nowoConfigUrl;

  if (!configUrl) {
    return;
  }

  const locale = document.documentElement.lang || 'en';

  try {
    log.info('Fetching cookie consent config', { url: configUrl, locale });
    const data = await fetchRemoteConfig(configUrl);

    if (data) {
      applyRemoteConfig(modalElement, data, locale);
      refreshIntroToggle(modalElement);
      log.debug('Cookie consent config applied');
    }
  } catch (error) {
    log.warn('Failed to fetch cookie consent config', error);
  }
}

function bootstrapCookieConsent(): void {
  const modalElement = document.getElementById('cookieconsent');

  if (modalElement?.dataset.nowoConfigUrl) {
    void loadRemoteConfig(modalElement).finally(() => initCookieConsent());
    return;
  }

  initCookieConsent();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', bootstrapCookieConsent);
} else {
  bootstrapCookieConsent();
}
