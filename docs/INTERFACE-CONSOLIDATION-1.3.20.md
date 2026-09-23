# Pre-Snapshot Interface Consolidation

This update completes a focused interface pass over the Core 1.3.20 testing baseline before a clean-install snapshot is generated.

## Changes

- Pager-created incidents use a readable display label such as `Audio Page - 9/5/2026 · Example Fire` instead of exposing the internal incident key.
- Ordinary incident labels use the incident name and a locally formatted date. Internal identifiers remain stored and searchable for auditing, imports, deduplication, exports, and future integrations.
- Common timestamps use the concise `M/D/YYYY h:mm AM/PM` presentation where this pass touched the interface.
- Weather administration is nested under the top-level **Weather & Alerts** menu.
- Situational Awareness freshness uses the database server's own timestamp comparison, avoiding false stale warnings caused by PHP/database timezone differences.
- Operational Mapping 1.3.0-beta adds an available facility-type selector that filters facility markers and matching sidebar entries.
- Damage Assessment 2.2.0-beta adds an accessible incident-area selector for narrowing the assessment list. Active and closed incidents are clearly labeled so historical assessments remain reviewable.

## Hosted acceptance

1. Open Incidents and confirm pager records display as `Audio Page - date · agency`, with no hash or technical incident number shown.
2. Open a pager incident, its printable report, an EOC with linked incidents, a SITREP with a primary incident, and the Damage Assessment pages. Confirm readable labels are used consistently.
3. Confirm searching by the original incident identifier still locates the record.
4. Open **Weather & Alerts** and confirm both **Current weather and alerts** and **Settings** are nested beneath it according to permissions.
5. Test a Situational Awareness source, immediately reload its portal/wallboard, and confirm it is not marked stale. Temporarily use a short stale threshold only if a later stale-state test is needed.
6. Open Operational Mapping, select several available station/facility types, and confirm both markers and facility sidebar items are filtered while incident, feature, and damage layers remain available.
7. Open Damage Assessments and select an incident area. Confirm only its assessments display, closed incidents are clearly labeled, and the CSV export selector remains limited to authorized incidents containing assessments.
8. Repeat the relevant checks with a non-System Administrator account to verify existing permission boundaries remain intact.

No database migration is required for this interface update. Update the hosted changelog manually after acceptance, as previously requested.
