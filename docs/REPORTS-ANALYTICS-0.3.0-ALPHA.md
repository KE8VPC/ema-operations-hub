# Reports and Analytics 0.3.0-alpha — accepted 2026-09-23

This update adds an Agency and Unit Activity report based on submitted unit narratives. It groups activity by reporting organization and the entered unit/member/apparatus identifier, keeps distinct incident count separate from submitted-record count, and reports independently sampled en-route, arrival, and on-scene averages.

The report enforces incident access, restricted-incident access, narrative visibility, and restricted-narrative agency scope on the server. Draft narratives are excluded. Results may be filtered by reporting organization and exported as a formula-safe CSV. No database migration or milestone changelog entry is required.

## Acceptance

1. Confirm Reports and Analytics shows version `0.3.0-alpha`, zero pending migrations, and healthy status.
2. Open Reports and confirm Agency and unit activity appears only for an account with both report and narrative-view permission.
3. Run the report and confirm distinct incidents, submitted records, and unit totals match known submitted narratives.
4. Confirm missing timestamps display an em dash and do not reduce or inflate another metric's sample.
5. Filter by one reporting organization and confirm other organizations disappear.
6. Export CSV and confirm its rows and sample sizes match the screen.
7. If practical, use a restricted test record to confirm an unauthorized agency cannot infer its unit activity.

Hosted acceptance confirmed the module update and Agency and Unit Activity workflow.
