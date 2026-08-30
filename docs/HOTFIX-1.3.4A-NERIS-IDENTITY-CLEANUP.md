# 1.3.4a NERIS identity cleanup hotfix

## Symptom

Removing all NERIS settings from an organization could produce HTTP 500 when a NERIS report referenced that organization's reporting identity.

## Cause

The organization editor attempted to delete the reporting identity row. The database correctly refused because `neris_reports.reporting_entity_id` uses a restrictive foreign key to protect reporting history.

## Correction

The editor now clears the external Entity ID, classification, enrollment, readiness, FIPS, and state identifier while preserving the internal reporting-identity row. Existing reports and immutable snapshots remain attributable and are not rewritten. The organization list returns to `Not configured` because the official Entity ID is blank.

## Deployment

Upload `app/Controllers/AccessController.php` over the existing 1.3.4 file. No migration is required. Reopen the organization, clear the fictional ID and related NERIS settings, save, and confirm the organization list shows `Not configured` without an HTTP 500.
