# OHGO provider foundation — Operational Mapping 1.15.0-alpha

This update implements the protected provider foundation described in `docs/OHGO-INTEGRATION-PLAN.md`. It does not yet display OHGO records on a map and does not create or publish local incidents or closures.

## Upload and migration

1. Back up the application and database.
2. Deactivate Operational Mapping.
3. Extract the FTP update and upload its contents over the application root with paths preserved.
4. Open **System → Modules**, apply `016_ohgo_provider_foundation.sql`, and reactivate Operational Mapping.
5. Confirm Operational Mapping `1.15.0-alpha`, zero pending module migrations, and healthy status.
6. Open **System → OHGO traffic provider**. Paste the API key there; do not place it in a URL, configuration file, support message or source-control commit.
7. Save the default disabled configuration, then use **Test connection**.
8. After a successful connection test, enable synchronization and optionally pseudo-cron. Use **Run synchronization now** for the first controlled import.

The initial boundary is an approximate regional box around Auglaize County and must be reviewed by the administrator. It can be widened later for regional mutual-aid awareness.

## Acceptance checklist

1. Before entering a key, confirm the page reports `not configured`, Test is disabled, and synchronization remains disabled.
2. Save the key while synchronization remains off. Reload and confirm the key is reported only as stored/protected and is not displayed in the page source.
3. Run the connection test and confirm a controlled success or failure message appears without exposing the key or producing a visible 500.
4. Enable synchronization with a 300-second interval. Run it manually and confirm incident/construction cache counts appear.
5. Run it again without waiting for provider changes and confirm records are counted as unchanged rather than duplicated.
6. Review Scheduled Jobs and confirm the OHGO job, last result and next run are present.
7. Temporarily disable synchronization and confirm manual Run is disabled and pseudo-cron no longer executes it.
8. Search protected application and web-server logs for a distinctive fragment of the API key. It must not appear.
9. Confirm existing Facilities, Incident and Damage, Search and Rescue, Public Conditions and County GIS maps continue to load unchanged. OHGO markers are intentionally not shown in this foundation release.

Hosted API connectivity, current response structure, rate behavior and provider data accuracy require this acceptance. Local structural checks cannot establish those external conditions.
