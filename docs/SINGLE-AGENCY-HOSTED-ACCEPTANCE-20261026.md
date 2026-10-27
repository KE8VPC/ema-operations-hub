# Single-agency hosted verification - October 26, 2026

Scope: authenticated Chrome verification after uploading the combined build and successfully applying corrected Core migration 113. The available session is Site Administrator. This is a bounded workflow check, not a new security audit or full acceptance of every optional provider and recovery feature.

## Confirmed on the host

- System updates reports the database current.
- Administrator navigation has no workspace switch or agency impersonation entry. Agency profile and application controls are available from the same session.
- The manual participating-agency directory saves a fictional contact and reports that no account or access grant is created.
- A new incident classified Test is saved to the configured agency. Manual mutual-aid participation saves and appears in the printable report with the recorded name and role. The report renders normally and branding is bounded.
- Search finds that incident without an owning-agency chooser.
- Weather has one administration entry and four configuration pages. Alerts, River gauges, CoCoRaHS and Wind settings load without agency selectors. Ohio alert choices load 88 counties and preserve the saved selection.
- Weather overview, alerts, gauges, wind, CoCoRaHS and saved snapshots load with configured-agency data.
- Dashboard, Utility outages, Active911, GIS, OHGO and Map settings load without tenant selectors. Active911 is not configured with provider credentials; no connection was created or tested.
- EOC resource entry uses the configured requesting agency and manual outside-supplier text, without tenant selectors. No existing EOC data was changed.
- Document change requests display the local-approver rule and administrator override. There are no hosted controlled documents or a second test reviewer session in this run, so independent-user revision/approval acceptance remains pending; local policy/controller regressions cover that rule.
- Scheduled Jobs has settings links for enabled-module jobs, including paused Active911. Pager jobs are absent while that plugin is disabled. The page reports recent successful configured monitoring runs; tests did not force provider runs or change schedules.
- The optional Agency API sharing preparation module is disabled, with one expected optional migration pending. It was not activated or migrated. Core status is current independently.

## Findings corrected and rechecked after upload

Agency administration retained the shared-dispatch opt-in and dashboard-sharing wording. The follow-up removes the control, rejects stale enabling submissions, preserves the stored historical flag during ordinary contact saves, links administrators directly to canonical dashboard settings and agency identity editing, and updates help/metadata. New cross-agency ranking tiles are retired; existing tiles are retained for compatibility instead of deleting their saved definitions.

The operator uploaded follow-up commit `1d5363c`. Authenticated Chrome rechecks confirmed the shared-dispatch control is absent; the dashboard card links to `/admin/situational-awareness`; the identity link targets the configured agency; no dashboard-sharing form or owning-agency selector is present; and none of the four displayed tile-type selectors offers the retired ranking type. Module descriptions show local approval and single-install intake wording, and Help shows the new Active911 guide without the retired shared-dispatch guide. Core remains current and optional sharing remains disabled. No hosted forms were submitted or records changed during this follow-up check. No further upload or schema migration is required for these fixes. Local rendered templates previously covered desktop, tablet and phone layouts.

## Test data retained

The run added only clearly fictional records: incident INC-2026-00002, `TEST ONLY - Single-agency acceptance 2026-10-26`, and a manual directory entry `TEST ONLY - Single-agency acceptance partner` linked as mutual aid. Both remain available for inspection. No existing operational record was edited or deleted. No new account, permission assignment, API credential or sharing relationship was created.

## Remaining acceptance

- Use a separate local approver login to verify requester/submitting-user separation, final revision approval and restricted-document denial on the host.
- Optional link-module activation/migration, encrypted export/restore, offline-device operation, full print pagination and independent least-privilege sessions remain separate acceptance items; they are not certified by this administrator smoke test.
