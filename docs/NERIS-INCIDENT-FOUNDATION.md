# NERIS incident foundation

Built October 7, 2026. Hosted migration and acceptance pending. This is a local reporting foundation, not complete NERIS compliance or an API submission integration.

## Included

- Pinned API 1.5.1 incident catalog: 140 recorded identifiers, 139 selectable current types. Rechecked against the production OpenAPI on October 7, 2026; enum equality confirmed. Runtime catalog is shipped in modules/neris-reporting/data and does not require an external request.
- Searchable plain-English selectors for up to three different reporting types and exactly one primary when selections are present. Empty classifications are allowed in drafts. UNDETERMINED is not offered as a final type; unknown outcome can remain an unclassified draft.
- Official identifier, display-label provenance and catalog version retained. Deprecated values cannot be selected for new reporting records. Older free-text values remain readable and require review before local validation.
- Local incident type and original linked dispatch/audio information remain separate. No routing, keyword, provider polling or incident-title changes. Local draft snapshots include selected reporting types, catalog version and the local operational type; snapshots remain schema-unverified and non-submittable.
- Agency Administrators can maintain their own state FDID and NERIS Entity ID through a separate scoped form. Existing Site Administrator organization settings use the same records. Ownership comes from the authorized agency account, never a submitted organization ID. FDID leading zeros and duplicate safeguards are retained. A changed Entity ID resets local enrollment/enablement; unchanged IDs preserve existing status. This form cannot enable reporting or confirm enrollment.
- Contextual plain-English help and refreshed About page.

## Install

Upload all package contents directly into the site root. Apply Core migration **083_neris_incident_types.sql** through System Updates. It adds two nullable columns to neris_reports, is safe to retry before the migration ledger is recorded, and leaves old classifications and snapshots unchanged. Opening the new reporting form before the migration gives a clear update message rather than an unexpected database error. No module migration is involved.

## Hosted checks

1. Open Agency administration. Confirm the reporting identifiers belong to that agency. Save a valid authorized identifier, preserving FDID zeros. Do not invent a production identifier for testing; use a test installation or existing assigned value. Site Administrators can review the same values under Organizations.
2. Open a fictional incident and choose NERIS report readiness. Search lift assist or breathing, select up to three different types and one primary, then save and reopen.
3. Confirm the existing incident local type, linked CAD/pager information and ownership remain unchanged. Try the same report as a user without edit permission and from another unassociated agency; it must not grant new access.
4. On a properly configured test reporting entity, create a local snapshot and inspect catalog/type provenance. This artifact is not a NERIS payload ready for submission.

## Validation and limits

Local tests exercise actual save, reload/render, validation and snapshot controller paths using a SQLite adaptation of MySQL writes. They cover multiple types, primary choice, unknown/retired/duplicate rejection, entity scope, incident access, CSRF, permissions, old-snapshot preservation, FDID formatting/duplicates, agency membership, ignored submitted ownership and enrollment reset. Real Chrome checks cover search, retained selections, unavailable retired choices and mobile width. These do not establish hosted MySQL migration acceptance or full NERIS conformance.

Further work: local-to-NERIS suggestion mappings, complete conditional incident fields, authoritative payload validation, agency approval, enrollment/credentials, sandbox lifecycle testing and authorized production acceptance. Existing report dates/actions/aid fields remain a working local readiness representation, not a complete official schema.

Follow-up: agency-owned reviewed type suggestions are built. The cumulative follow-up package adds migration 084 and preserves this foundation. See NERIS-TYPE-SUGGESTIONS.md for setup, scope and acceptance.

Hosted follow-up October 7: Site Administrator and EMA Agency Administrator draft save/reopen passed. Site Admin retained three final types and a third-slot primary; EMA retained its own draft and did not inherit the Site Admin mapping. Cross-agency access to the unshared Site Admin report was denied with 404. The local incident type remained unchanged. System Updates reported current and the new help guides loaded. See NERIS-TYPE-SUGGESTIONS.md for fixture IDs and remaining enrolled-entity/identifier acceptance boundaries.
