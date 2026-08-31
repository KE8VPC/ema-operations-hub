# Safety References and NIOSH NMAM 1.0.0-beta

This optional module provides a curated Safety References framework with an initial catalog for the CDC/NIOSH Manual of Analytical Methods (NMAM). It does not scrape the CDC website, preload method claims, select sampling protocols, download files, or claim that locally entered records are current.

## Installation by FTP/SFTP

1. Back up the application files and database.
2. Upload the complete `modules/safety-references` folder. Do not delete configuration, storage, uploads, recordings, or another module.
3. Sign in as a System Administrator and open **Administration > Modules**.
4. For **Safety References and NIOSH NMAM**, apply `001_safety_references.sql` using the administrator's current password.
5. Activate the module after the migration count reaches zero.
6. Open **System Health** and confirm the module reports `Healthy` with no failures.
7. Review the five new permissions before granting them to non-system-administrator roles.

Deactivation preserves catalogs, reference records, verification history, incident links, and audit records.

## Safe first-use workflow

1. Open **Safety Reference Catalog** and add one clearly identified test record.
2. Use a stable key such as `nmam-7400`; duplicate keys within the same catalog are rejected.
3. Enter the specific authoritative HTTPS CDC/NIOSH page or PDF URL. New records begin as **Verification needed**.
4. Open the record in Safety References, follow **Open official source**, compare the stored metadata, and use **Record verification** to preserve status, URL, reviewer, timestamp, and notes.
5. Confirm search by title, method number, CAS number, analyte, technique, and sampling medium.
6. Link the verified test record to an accessible Test-classified incident, confirm it appears, and unlink it.
7. Export CSV and confirm formula-like spreadsheet values do not exist in the test data. Treat exported URLs and text as untrusted when opening them outside the application.
8. Deactivate and reactivate the record; confirm history and prior links are preserved.

## Roles and safety boundary

- `safety_references.view`: search and view enabled records.
- `safety_references.link`: link non-withdrawn, non-superseded references to accessible incidents.
- `safety_references.manage`: create, edit, activate, and deactivate catalog records.
- `safety_references.verify`: record an authoritative-source verification decision.
- `safety_references.export`: export catalog metadata.

The interface states that an appropriately qualified industrial hygienist or other specialist should select and validate sampling protocols. A catalog link is operational context, not evidence that a method applies to an incident. Official sources must be reviewed at the time of use.

## Deliberately deferred

- Automated CDC synchronization or HTML scraping.
- Bulk-imported NMAM method data without a reviewed, stable source format.
- Local/offline PDF storage and checksum-controlled document replacement.
- NIOSH Pocket Guide catalog data.
- Facility, inspection, pre-plan, and damage-assessment links.
- Automatic chemical-to-method recommendations.

Official starting points:

- NMAM: <https://www.cdc.gov/niosh/nmam/>
- NIOSH Pocket Guide: <https://www.cdc.gov/niosh/npg/>
