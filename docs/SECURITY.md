# Security

## Table of contents

- [Scope](#scope)
- [Attack surface](#attack-surface)
- [Threat model](#threat-model)
- [Mitigations](#mitigations)
- [Consent prominence (no deceptive design)](#consent-prominence-no-deceptive-design)
- [Illustrations and CSP (2.2)](#illustrations-and-csp-22)
- [Secrets and cryptography](#secrets-and-cryptography)
- [Logging](#logging)
- [Dependencies and updates](#dependencies-and-updates)
- [Permissions and exposure](#permissions-and-exposure)
- [Reporting a vulnerability](#reporting-a-vulnerability)
- [Motion batch audit](#motion-batch-audit)
- [Release security checklist (12.4.1)](#release-security-checklist-1241)

## Scope

This document covers security considerations for **nowo-tech/cookie-consent-bundle** — a Symfony bundle that renders a GDPR cookie consent modal, stores optional consent logs, and may expose admin CRUD and a read-only config API.

**In scope:** HTTP endpoints shipped by the bundle, consent cookies, optional Doctrine entities, Twig templates, TypeScript frontend, and Flex recipe defaults.

**Out of scope:** Security of the host application (authentication, firewall rules, WAF, CDN), third-party analytics scripts the integrator loads after consent, and database server hardening.

## Attack surface

| Input / surface | Description |
| --- | --- |
| **HTTP POST (consent form)** | Category toggles, optional per-cookie choices, CSRF token when enabled |
| **HTTP GET (modal render)** | Routes `nowo_cookie_consent.show`, `nowo_cookie_consent.show_if_not_set` |
| **HTTP GET (config API)** | JSON at `/cookie-consent/config` when `fetch_config_via_api: true` |
| **HTTP (admin CRUD)** | `CookieDefinitionAdminController`, `CookieConsentConfigSettingsAdminController` when imported by the consuming app |
| **Configuration** | YAML under `nowo_cookie_consent`, env vars, Doctrine-backed profiles |
| **Cookies** | Consent preference cookies written by `CookieHandler` |
| **Database** | Optional tables for logs, config, translations, cookie definitions |
| **Twig / translations** | Bundle templates and translation keys rendered in the browser |
| **Illustrations** *(2.2)* | Picture URLs from configuration or from the host `CookieConsentIllustrationProviderInterface`, rendered as `<img src>` |

The bundle does **not** expose a CLI that mutates production data, outbound HTTP integrations, or file uploads.

## Threat model

| Category | Risk | Applicability |
| --- | --- | --- |
| **Injection (SQL/XSS)** | Malicious input in admin forms or config stored in DB rendered without escaping | Admin CRUD and DB-backed copy when enabled |
| **CSRF** | Forged consent or admin actions | Consent POST and admin delete/edit when CSRF is enabled |
| **Session / cookie tampering** | Forged consent cookie to bypass restrictions | Consent cookie JSON read by `CookieChecker` |
| **Information disclosure** | Config API or logs expose PII | Consent logs (anonymized IP), config JSON |
| **Authz / privilege escalation** | Unauthenticated access to admin CRUD | Admin routes must be protected by the host app |
| **DoS** | High-volume POST to consent endpoint | Lightweight handler; rate limiting is the app's responsibility |
| **Deserialization / path traversal** | Untrusted serialized data or template paths | Not used; Twig logical names only |
| **SSRF** | Outgoing requests triggered by bundle | Not applicable |

## Mitigations

| Threat | Control |
| --- | --- |
| **XSS in modal copy** | Twig auto-escaping; Symfony Form component for consent fields; integrators must escape custom admin fields in their layouts |
| **CSRF on consent form** | `csrf_protection: true` by default on `CookieConsentType`. The bundled `nowo-consent-modal.js` prepares Symfony SameOrigin double-submit (cookie + `csrf-token` header) before XHR because native `submit` never fires. Do not disable CSRF in production. |
| **CSRF on admin delete** | `isCsrfTokenValid()` on delete action in `CookieDefinitionAdminController` (token posted as `delete_cookie_definition[_token]` by `DeleteCookieDefinitionType`) |
| **Cookie flags** | `Secure` and configurable `HttpOnly` on consent cookies |
| **PII in logs** | IP addresses anonymized in `CookieConsentLog` (IPv4: last octet masked; IPv6: only the first 48 bits kept) |
| **Invalid config IDs** | Admin controllers return 404 when config or definition does not belong to the profile |
| **Admin authorization** | `CookieConsentAccessCheckerInterface` (default roles from `security.access_roles`) enforced by `CookieConsentAdminAccessSubscriber` on admin routes; keep `security.allow_unauthenticated: false` in production and lock the admin path (`web_ui.route_prefix`, default `/cookie-consent-config`, behind your import prefix) with host `access_control`. With `web_ui.enabled: false` the subscriber answers admin routes with 404 |
| **Old admin paths** *(2.3)* | With a `web_ui.route_prefix` other than the default, the old paths redirect (unless `route_prefix_redirects: false`) through `CookieConsentPrefixRedirectController`, which is an admin controller for the subscriber: the access checker runs **before** the redirect, so anonymous or unauthorized visitors get the same denial as on the old pages and learn nothing about the new path; with `web_ui.enabled: false` they answer 404. The target is generated by route name from the matched path variables only (no open redirect: no user input chooses the target), and the query string is appended to the same-site path. Lock both prefixes in `access_control` while redirects are on |
| **Custom bubble icon HTML** | `PreferencesBubbleIconSanitizer` allowlist: markup must be well-formed XML using only inline SVG elements (`svg`, `g`, `path`, `circle`, `rect`, gradients, …) or `span`/`i`/`b`/`strong`/`em`/`small`; it is re-serialized from the DOM (unknown attributes and comments dropped, text escaped). Event handlers, non-allowlisted elements, `href` other than `#id`, `javascript:`/`data:` values and external `url()` references are rejected. Applied when persisting, when loading YAML config, and again at render time |
| **Required cookies** | Category `required` cannot be disabled; granular toggles exclude required cookies |
| **Re-consent after material changes** *(1.25)* | An admin *Yes* to *Ask visitors to consent again?* stores `reconsent_required_at`; `CookieChecker` then treats a `Cookie_Consent` time before it (or an unreadable one) as no consent, so only `required` applies until the visitor answers, and the stale consent cookies are expired on private responses only (a late `kernel.response` listener, after `#[Cache]` is applied, skips responses that are `public` or carry `s-maxage`). The time is the visitor's own cookie: forging it only skips their own re-ask, like forging `Cookie_Consent` itself. Changing the label without answering is refused by the form; CSRF and admin access checks are unchanged |
| **Config API** | Read-only GET; returns display copy and GUI options, not secrets |
| **Illustration URLs** *(2.2)* | `CookieConsentIllustration` refuses anything but a same-origin relative path (`/x`, never `//host` or `/\host`, printable ASCII, no backslash and no `` " ' < > ` ``; https URLs too) or an `https://` URL without user info, at most 2048 characters, with a `.webp`/`.avif`/`.png`/`.svg` extension after dropping the query and decoding (`.svg` only for ornaments; encoded NUL or backslash refused); https URLs must be on the current request origin when rendered. Values are escaped by Twig. SVG is only used through `<img>` (no script runs, no external fetch), never inlined. A failing provider falls back and logs only the exception class and the slot (no URL, no message) |

Integrators should:

- Protect admin routes with Symfony Security (roles, firewall) **and** keep the bundle access checker enabled (`security.access_roles` / optional custom `access_checker`).
- Make `access_control` follow `web_ui.route_prefix` (2.3): for `route_prefix: /developer/interface/cookies`, add
  `{ path: ^/developer/interface/cookies, roles: ROLE_ADMIN }` and keep `{ path: ^/cookie-consent-config, roles: ROLE_ADMIN }`
  while the old-path redirects are on (prepend your import `prefix`, e.g. `^/admin/developer/interface/cookies`).
- Keep `csrf_protection: true` in production. Hosts that use Symfony SameOrigin CSRF (`framework.csrf_protection.stateless_token_ids` including the form token id, typically `submit`) rely on the bundle JS double-submit path for XHR consent posts.
- Serve the site over HTTPS so `Secure` cookies are effective.
- Review DB-backed modal copy before publishing (treat admins as trusted for HTML in descriptions if `|raw` is used in custom overrides).

## Consent prominence (no deceptive design)

Steering visitors towards *accept* through button size, colour or contrast is treated as a deceptive design pattern by
the EDPB cookie banner taskforce (2023) and the CNIL guidance. The bundle's rules:

- **Equal-weight buttons** (profile `consentModalEqualWeightButtons` / `preferencesModalEqualWeightButtons`): reject
  (`use_only_functional_cookies`) and accept (`use_all_cookies`) are drawn identically since 1.23 (owner decision
  JD-L3, "both filled the same"): the same filled primary tokens of the active theme, the same size, weight, border,
  shadow, contrast and hover, in the Bootstrap and the Tailwind template and in every colour theme. On phones both
  have the same size (one row in the one-step modal and the Tailwind template; stacked full width in the Bootstrap
  two-step banner). Matched by the role class `nowo-cookie-consent__btn--reject` (and the rendered name
  `cookie_consent[use_only_functional_cookies]`). Checked by Vitest `equal-prominence.test.ts` on the markup the form
  really renders (fixtures kept current by `ConsentButtonsMarkupTest`) and by the demo Playwright
  `equal-prominence.spec.ts` (Chromium and WebKit, 390px and 1280px, every colour theme, both templates, at rest and
  on hover).
- Customize / Save keep the secondary style; they do not record a choice for every category.
- Pre-checked categories and cookies: with a cookie inventory, each definition's `allowed_by_default` pre-ticks its
  toggle in the preferences step, and Save records what is ticked. Since 1.24 it defaults to `false` (owner decision
  JD-L6) in the entity, its column default, the YAML normaliser and the admin form, so nothing optional is pre-ticked
  unless a host sets `allowed_by_default: true` itself; required cookies stay on and disabled. Pre-ticked boxes are not
  valid consent under EU law (CJEU Planet49): hosts serving EU traffic should keep `false` on every non-necessary
  cookie, including definitions stored as `true` before 1.24 (those keep their value). Accept and reject are
  unaffected. The "Show more" intro toggle (1.23) is a plain `type="button"` and records nothing. To collect
  consent again from visitors who saved pre-ticked choices before 1.24, answer *Yes* to *Ask visitors to consent
  again?* in the profile settings (1.25). They are asked again starting from `allowed_by_default`, so nothing optional
  is pre-ticked unless a definition is still stored with `allowed_by_default: true`: set those to `false` before
  answering *Yes*. Pre-ticked boxes are only a UI default: since 1.25 the JS runtime activates optional scripts and
  iframe placeholders at page load only when the server reports a valid saved consent (`data-nowo-consent-saved`),
  and after an answer only what the answer allows (a reject never activates pre-ticked categories; audit JR-M1).
- Hosts that need equal prominence (recommended for EU traffic) enable equal-weight buttons and must not restyle one
  choice alone (`--nowo-cc-btn-primary-*` apply to both).

## Illustrations and CSP (2.2)

- **CSP.** Same-origin pictures need only `img-src 'self'`. An `https://` URL is accepted only on the current request
  origin, so no extra `img-src` host is ever needed (there is no allowed-origins list). The markup carries no inline
  `style` attribute (sizes, the dark switch and motion are in the bundle stylesheet) and no new script: the existing
  `nowo-consent-modal.js` only toggles the `is-revealed` / `is-settled` classes after the consent choice. Policies with
  `style-src-attr 'none'` keep working.
- **SVG through `<img>` only.** An SVG picture or ornament is rendered as an image document: browsers run no script and
  load no external resource inside it; its own SMIL or CSS animation is allowed. The bundle never inlines a host SVG
  (inline markup stays limited to `preferences_bubble_icon` through `PreferencesBubbleIconSanitizer`).
- **Behind a proxy.** The same-origin check compares with `Request::getSchemeAndHttpHost()`: configure Symfony trusted
  proxies so the origin is the public one, or use relative paths.
- **Host obligations** (documented, not enforceable by the bundle): pictures at most 48 KB (bubble) / 96 KB (modal),
  ornaments at most 16 KB with no external references, motion ending within 5 s and honouring reduced motion. The
  bundle hides ornaments under `prefers-reduced-motion: reduce` as a safety net.
- **Withdrawal stays easy.** A picture never replaces the bubble `<button>`, its `aria-label` or its focus ring.

## Secrets and cryptography

The bundle does **not** implement custom cryptography or store API keys.

- No secrets belong in `config/packages/nowo_cookie_consent.yaml` or the Flex recipe.
- Database DSN and mailer credentials stay in the host application `.env` (gitignored).
- Consent cookies hold category preferences, not authentication tokens.

## Logging

| Data | Behavior |
| --- | --- |
| **Consent log entity** | Optional; stores anonymized IP, category key, cookie name/value, timestamp |
| **Symfony logger** | Standard framework logging; bundle avoids logging full request bodies or raw consent payloads at debug level in production |
| **Secrets** | Must never appear in logs or consent cookies |

Disable `use_logger` if the application policy forbids storing even anonymized IPs.

## Dependencies and updates

- Run `composer audit` before each release and triage findings.
- Dependabot is configured for Composer, GitHub Actions, and npm (frontend build).
- Security fixes in Symfony, Doctrine, or Twig should be applied in consuming applications promptly.
- The published package excludes `/demo` and `/.cursor` via `archive.exclude`.

## Permissions and exposure

| Endpoint / feature | Exposure | Recommendation |
| --- | --- | --- |
| Consent modal routes | Public | Expected; idempotent GET |
| Consent form POST | Public | Enable CSRF; consider rate limiting at reverse proxy |
| Config API GET | Public when enabled | Returns non-secret UI copy only |
| Cookie definition admin | App-defined route import | Restrict to authenticated admins |
| Demo admin paths | Demo apps only | Do not deploy demo routes to production unchanged |

Document imported admin routes in your application runbook and assign least-privilege roles.

## Reporting a vulnerability

Report security issues **privately**:

1. Do **not** open a public GitHub issue for security-sensitive bugs.
2. Use [GitHub Security Advisories](https://github.com/nowo-tech/CookieConsentBundle/security/advisories) or email **hectorfranco@nowo.tech**.
3. Include steps to reproduce, affected versions, and impact.
4. We will acknowledge and coordinate disclosure after a fix is available.

See also [`.github/SECURITY.md`](../.github/SECURITY.md) for supported versions and reporting policy.

## Motion batch audit

Batch audit Appendix HW (2026-11-07), at `c1c4914`: Pass (good). Consent is saved before the fade starts. HW-L5 fixed at `60d398f`; delta audit: **Pass (good)**.

## Release security checklist (12.4.1)

Before each release, the maintainer confirms each item (note in the release PR or tag message is sufficient).

| Item | Check |
| --- | --- |
| `docs/SECURITY.md` and `.github/SECURITY.md` up to date | ☐ |
| `.env` / secrets in `.gitignore`; no credentials in repo | ☐ |
| Flex recipe / published config contains no secrets | ☐ |
| Input validation and output escaping on forms, Twig, and config API | ☐ |
| `composer audit` run; known issues reviewed | ☐ |
| Logs do not write raw consent payloads or secrets at debug level in production | ☐ |
| Cryptography N/A (no custom crypto in bundle) | ☐ |
| Routes and admin demo paths documented; least privilege in consumer apps | ☐ |
| Rate limits / DoS: consent endpoints are lightweight; consumer apps should apply standard HTTP limits | ☐ |
| AI security audit (REQ-SEC-004): latest grade still current for this release (re-audit when consent handling, admin UI or the config API change) | ☐ |
