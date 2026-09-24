# Reports and Analytics 0.1.2-alpha

This corrective update makes the report summary use each incident status's configured open/closed classification. The incident table and the totals therefore use the same source of truth, including for automatically closed incidents whose legacy `closed_at` timestamp may be absent.

Closure timestamps remain unchanged and continue to be used only where a real timestamp is required for duration calculations. This update requires no database migration and does not create a milestone changelog entry.

## Acceptance

1. Confirm Reports and Analytics shows version `0.1.2-alpha`, zero pending migrations, and healthy status.
2. Run a report containing both open and closed statuses.
3. Confirm the Open and Closed totals match the status groups and visible incident rows.
4. Confirm printable output shows the same totals.
5. Confirm response-time and total-duration calculations still exclude records without the required timestamps.
