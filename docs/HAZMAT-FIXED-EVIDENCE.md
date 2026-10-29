# Fixed HazMat references in operational records

Built October 29, 2026. This extends the local EPA List of Lists catalog with explicit record attachments. It copies the selected reviewed catalog row on the server; users cannot submit substitute chemical values, source URLs or hashes. No live EPA, PubChem or CAMEO request occurs during capture or reporting.

## Install on an existing site

Upload the combined update while preserving configuration, storage, databases, `.htaccess` and server-only files. Upload new core classes before dependent report views when transferring individually. The ZIP includes the earlier local catalog and CSP files; upload `app/Core/SecurityHeaders.php` before `app/bootstrap.php` if uploading those separately.

Apply **HazMat module migration `002_fixed_reference_evidence.sql`** under **System → Modules → HazMat → Apply module migrations**. It creates one InnoDB table and the `hazmat.link` permission, initially granted to System Administrator and Agency Administrator roles. It does not alter or reset existing operational tables or records. There is no new core migration. Preserve the bytes/checksum of this migration after it is applied. Back up the existing site and database before applying it.

The new attach controls remain unavailable until that table exists. Existing lookup, other evidence and reports continue to work before the migration. The Windows file-only SSH workflow excludes SQL; SQL must be uploaded and applied separately through the application's reviewed migration mechanism. No automatic migration or deployment is introduced.

## Workflow

1. Open an incident, SITREP or EOC activation.
2. Choose **Attach local HazMat reference**, search locally and select a chemical row.
3. Review the source values, edition and full source notes. Add optional operational context, then save the fixed copy.
4. View saved values and notes from the record's Fixed HazMat references section. Dedicated reports include the frozen values and source notes.

Attaching/removing requires `hazmat.view`, `hazmat.link`, the destination's existing write permission, destination module availability, agency access, and restricted-record access where applicable. Incidents also require contribution/collaboration access. SITREPs must be in Draft; approved/review copies cannot be changed through these endpoints. The destination is derived from the record, with no agency selector or cross-install exchange.

Each record supports up to 20 active references. Repeated submission of the same source row returns the existing copy without changing its context or capture attribution. Remove and reattach to make a new copy/context; the former copy remains retained. The limit and duplicate check run while the destination row is locked on MySQL. The destination and workflow are reauthorized after locking.

## Fixed copies and revisions

`hazmat_reference_copies` stores an immutable JSON payload with the destination type/ID and agency, source row, native values, column labels, complete main-table code notes, original source metadata/workbook SHA-256, capture time in UTC, actor ID/name and optional context. A SHA-256 covers the stored envelope and destination binding, and the original catalog-reference hash is checked separately. These detect mismatched/altered content; they are not digital signatures or a regulatory certification.

Incident/EOC reads use their active saved rows. SITREP details contain complete independent copies, and attaching/removing creates a prior revision snapshot and increments the report revision. Normal SITREP edits preserve the server-saved copies rather than accepting replacement evidence from form input. Agency changes and restricted-distribution downgrades are blocked while incompatible evidence remains.

Removal marks the stored attachment removed; it never deletes its source JSON. Prior SITREP revisions retain their copied evidence. Current reports omit removed attachments. Catalog replacement, loss of a catalog file, or disabling HazMat does not rewrite saved copies. Existing record readers can see frozen evidence through their destination permissions even if they lack catalog lookup/link permissions. Mutation still requires the active HazMat module. No separate agency or source-library listing is exposed.

Source values are shown together in a compact table. Full code notes are appended once for each distinct saved source/notes set in the report. All user context and publisher text are escaped. A blank source value stays explicitly blank. Other workbook sheets, PDF introductions/appendices, exposure guidance and plume calculations remain outside this catalog.

## Backup and compatibility

The table carries an `organization_id` and organization foreign key, so the existing site backup inventory and agency ownership predicates include it. Configuration-only backups explicitly treat it as operational data. Full SQL/site recovery still needs the matching schema and application; no restore operation has been performed by this build.

Existing applied migrations are unchanged. The new MySQL DDL follows the existing InnoDB/utf8mb4 conventions and avoids cross-table text-collation comparisons. Local functional tests use SQLite with equivalent DDL to exercise the exact application statements; this does not verify MySQL `FOR UPDATE`, a hosted migration, full backup restoration or production acceptance. Those checks are deferred by request. Docker/MySQL was unavailable locally during this pass.

## Local validation

Run `php -d extension=mbstring -d extension=pdo_sqlite tools/dev/test-hazmat-evidence.php`. It uses a disposable in-memory database and synthetic users/records: attachment/removal, fixed hashes, duplicate submissions, denied permissions, agency/restricted/module boundaries, CSRF, SITREP Draft/revision preservation, distribution downgrade denial, attachment limits and transaction rollback. It also generates escaped picker/report fixtures for local browser and print checks. No hosted records or credentials are used.

Run `node tools/dev/test-hazmat-evidence-ui.cjs` after those fixtures. Local Chrome checks cover 390/768/1440-pixel picker, record controls and actual incident/EOC/SITREP report templates, including opened saved-reference details. Letter and A4 reports retain complete source notes once per distinct source set; a 20-reference incident case exercises the attachment limit and pagination. The representative two-reference section prints on three pages including its shared code-note appendix. Actual full-report page counts vary with other record content.
