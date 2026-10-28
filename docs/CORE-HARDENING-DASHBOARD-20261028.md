# Core view hardening and dashboard clarity — October 28, 2026

## Changes

- Core views, core layouts and module layouts resolve canonical PHP files inside their designated view directory. Invalid names, absolute paths, traversal and stream wrappers are rejected before rendering. Canonical file containment also prevents resolving a symlink outside that directory. Module enabled-state checks remain required.
- Incident configuration reference lookup allows only the four existing definition tables before constructing SQL. Request authorization, CSRF, reference IDs and write behavior are unchanged.
- Both authenticated and appearance-preview layouts version appearance.js with the Core app version instead of the fixed v=4 key. Local Bootstrap and existing pinned integrity hashes are preserved.
- Home calls its metric Active operational incidents and explains that non-closed Operational records, including drafts, count; Test, Training and Exercise records do not. The activity heading/empty state and Help use the same wording. The SQL counting policy, permissions and operational records are unchanged. The heading controls wrap at narrow widths.
- The condensed roadmap distinguishes implemented and hosted-confirmed work from independent-user, provider, restore, offline and printing acceptance still pending. The October 28 browser check confirmed the incident-edit GPS button is already uploaded; it did not request location or save a record.

No schema migration, account change, provider refresh, historical migration/checksum edit, operational data conversion or production deployment is part of this increment. This is a focused follow-up, not another full security audit or a finalized release.

## Local evidence

- 34 core view/layout checks: valid nested templates, escaped output, protected local file variables, missing templates and early rejection of unsafe view/layout paths.
- 12 existing module view boundary checks.
- 9 incident configuration lookup checks with disposable SQLite: four permitted tables and rejection before database access for unrelated/injected table names.
- 466 isolated Chrome checks at 1366, 768 and 390 CSS pixels, root and /hub paths: all eight local-Bootstrap layouts, dropdowns/collapse/dialogs, versioned appearance JavaScript, dashboard label/explanation/no overflow, optional forecast UI/rendering, simulated GPS behavior on create/edit. No real device positioning, provider request or incident POST is used. Optional MapLibre engine is excluded from these layout fixtures.
- 36 incident controller guard checks; 38 controller permission checks; 67 single-agency/manual participation/link-preparation checks with SQLite dialect adaptation.
- 12 activity-origin cases and the dashboard UNION SQL fixture pass. Changed/new PHP syntax checks, template filename compatibility inventory and Git whitespace checks pass.

The standalone legacy Help integration test cannot complete because its fixture omits the AgencyModules class now required by ModuleRegistry. That broader fixture is not claimed as passing. Help text is syntactically valid; live Help acceptance remains after upload. The older disposable-MySQL core-refresh test expectation was updated for the renamed label but was not executed without its dedicated MySQL fixture.

## Delivery and remaining checks

Back up the existing site and database, then upload the file-only update preserving paths. No SQL, config/app.php, storage, runtime data or .htaccess is included. After upload, check authenticated Home, Help, appearance preview, a normal core/module view, and a printable report. No server security rules are changed by this package.

HSTS and CSP are separate remaining maintenance items. Enforced HTTPS and a valid certificate do not themselves establish an HSTS policy. Applying HSTS requires confirming the host's exact hostname/subdomain policy; avoid preload/includeSubDomains assumptions. A restrictive CSP needs an inventory of inline scripts/styles and allowed map, media, embed, font and provider endpoints before enforcement. Existing server headers are preserved. Broad reformatting, line-ending normalization and historical migration-copy removal remain deliberate separate work so they cannot silently change migration checksums.

## Hosted administrator verification — October 28, 2026

Authenticated Chrome checks after the operator upload confirmed:

- Home renders Active operational incidents 0, the non-closed/draft and classification explanation, and the matching operational activity heading/empty state. Desktop rendering was visually inspected.
- Home's contextual Help link opens the revised guide with the classification explanation.
- The authenticated layout and directly opened appearance preview reference appearance.js?v=1.3.57 and local Bootstrap. The preview renders sample content; no appearance setting was saved. The browser tool could not inspect the embedded preview body reliably, so direct preview rendering is the verified result.
- Existing test incident editing loads with Use my location. No device position was requested or incident saved.
- Incident configuration renders its four reference categories; no configuration writes were submitted.
- Wind and conditions renders with the forecast snapshot option, and the test incident printable report renders its manual mutual-aid participant.

No unexpected application-error page appeared in these checks. The browser was left on Home. This is administrator smoke acceptance of normal rendering and the uploaded wording/assets, not hosted injection testing, independent-role acceptance, physical printing, long-report pagination or a full security certification. No new update package or migration is required for this documentation-only verification record.
