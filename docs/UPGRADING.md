# Upgrading an installed EMA Operations Hub site

The optional signed Application Updates workflow, initial bootstrap migration 115, local `/updates/release.zip` inspection and recovery procedures are documented in [APPLICATION-UPDATES.md](APPLICATION-UPDATES.md). This is separate from manual file-upload updates below; ordinary historical ZIPs are not signed updater releases.

## Version 1.3.20 upgrade

Version 1.3.20 adds the local NIMS-aligned Situation Report workflow and the accepted pre-snapshot interface consolidation. Back up the database, configuration, private storage, and external Pager Audio directory; upload the complete update with paths preserved; and apply Core migration `034_nims_sitrep_foundation.sql`. No additional Core migration is required for the readable incident labels, consolidated Weather navigation, corrected Situational Awareness freshness calculation, Operational Mapping facility-type filter, Damage Assessment incident-area filter, or incident print-photo layout correction. Apply any pending module migrations shown under **System > Modules**, then confirm Core 1.3.20 and zero pending Core/module migrations. Review `docs/NIMS-SITREP-1.3.20.md` and `docs/INTERFACE-CONSOLIDATION-1.3.20.md` for acceptance boundaries.

Fresh installations should use the 1.3.20 clean-install snapshot and a new, empty database. Do not install a clean snapshot over an existing site.

## Version 1.3.13 upgrade

Version 1.3.13 releases Damage Assessment 2.0.0 and Operational Mapping 1.2.0 after hosted acceptance. Back up files and database, preserve configuration and private storage, upload the complete package, apply Core migrations `023_release_1_3_13.sql` and `024_finalize_1_3_13.sql`, then deactivate Damage Assessment, apply module migration `006_photo_lifecycle_and_duplicates.sql`, and reactivate it. Review the new photo lifecycle permissions, which are granted only to System Administrator by default. Follow `docs/RELEASE-1.3.13.md` and confirm zero pending Core and module migrations.

1. Back up the MySQL database, `config/app.php`, and `storage/uploads/`.
2. Extract the release locally and upload its contents over the existing application directory. Never delete the live directory first.
3. Confirm the generated `config/app.php` remains present; release ZIP files intentionally omit it.
4. Sign in as an active System Administrator and open **Updates**.
5. Review the pending migration list and choose **Apply database updates** once.
6. Open **System** and confirm the application version, zero pending updates, database connectivity, base path, and storage checks pass.

Schema migrations are recorded in the `migrations` table and run only once. MySQL DDL statements are intentionally not wrapped in a transaction because MySQL implicitly commits many schema changes. Migration SQL must therefore be idempotent and safe to retry before its ledger entry is written.

## Version 1.3.12 upgrade

Version 1.3.12 adds a provider-neutral external-recorder profile to Pager Audio, preconfigured for TwoToneDetect. Back up files and the database, temporarily disable scheduled and pseudo-cron Pager Audio scans, upload the complete 1.3.12 update, apply Core migration `022_release_1_3_12.sql`, then apply Pager Audio migration `003_recorder_source_profile.sql` under **Modules** before running the scanner. Open **Pager Audio → Importer settings**, confirm the source name, stable identifier, recorder location, coverage, timezone, and optional no-recording threshold, save, and re-enable scanning. Existing audio records remain intact; newly imported records snapshot the stable source identifier.

## Version 1.3.11 upgrade

Version 1.3.11 finalizes the hosted acceptance of Core 1.3.8 through 1.3.10 and Operational Mapping 1.1.0-beta. It corrects module migration 003 for MySQL versions that reserve `ROW_NUMBER`, replaces repeated password entry on authorized Core/module lifecycle controls with explicit confirmation prompts, and records the accepted releases in the changelog. Back up files and the database, upload the 1.3.11 package with paths preserved, apply `021_release_1_3_11.sql` through **System updates**, and confirm Core 1.3.11 with zero pending Core or module migrations. Installations where the original module migration 003 failed may safely upload the corrected module files and retry it because the migration ledger was not written and its table creation is idempotent.

## Version 1.3.10 upgrade

Version 1.3.10 makes pending Core and module database updates visible to System Administrators on every authenticated application page. Back up files and the database, upload the upgrade, and refresh any authenticated page. The persistent banner must report migration `020_persistent_update_notifications.sql` plus any earlier unapplied Core or module migrations. Apply Core updates through **System updates** and module migrations through **Modules**, then follow `docs/RELEASE-1.3.10.md`.

## Version 1.3.9 upgrade

Version 1.3.9 adds an optional unit, member, badge, or call-sign identifier to each user organization membership and uses it as the initial unit/apparatus value for new narratives filed under that agency. Back up files and the database, upload the upgrade, and immediately apply `019_user_organization_unit_identifiers.sql` through **System updates** before opening user administration or the narrative form. Confirm **Agency membership identifiers: Per-agency identifiers ready**, then follow `docs/RELEASE-1.3.9.md`.

## Version 1.3.8 upgrade

Version 1.3.8 adds a dedicated state-issued five-digit FDID to fire-service organization records without reusing the separate NERIS Entity ID. Back up files and the database, upload the upgrade, and immediately apply `018_fire_department_identification.sql` through **System updates** before opening Organizations. Confirm **Fire department identification: State and FDID fields ready**, then follow `docs/RELEASE-1.3.8.md`.

## Version 1.3.7 upgrade

Version 1.3.7 completes the organization directory and incident-participation model without replacing the multi-capability and facility foundation. Back up files and the database, upload the upgrade without replacing `config/app.php`, `storage/`, uploads, recordings, or external audio, then immediately apply `017_organization_directory_participation.sql` through **System updates**. Review each organization's incident-owner, participant, and user-account eligibility before operational use. Existing IDs, memberships, Pager Audio mappings, NERIS identities, incidents, participants, and shares are preserved. Complete `docs/RELEASE-1.3.7.md` before marking the release accepted.

## Version 1.3.6 upgrade

Version 1.3.6 adds explicitly scoped organization user administration. Upload without replacing configuration or storage, apply `016_delegated_user_administration.sql` through **System updates**, and complete `docs/RELEASE-1.3.6.md`. The migration enables delegation only for active primary memberships of built-in Agency Administrators. Review every **Manage users** membership checkbox as a System Administrator before operational use.

## Version 1.3.1 upgrade

Version 1.3.1 adds multiple agency memberships, cross-agency incident sharing and related incidents, automatic participating-agency access, Pager Audio agency discovery and reprocessing, printable EOC activations, and an optional pseudo-cron scheduler. Before uploading, temporarily disable the existing server Pager Audio cron job so it cannot start while files and migrations are changing. Upload over the existing application without deleting `config/app.php` or `storage/`, then apply Core migrations `009_multi_agency_sharing.sql`, `010_background_scheduler.sql`, and `011_release_1_3_1.sql` through **Updates**. Open **Modules** and apply Pager Audio migration `002_agency_candidates.sql`. Review user agency memberships, agency relationships, Pager Audio pending agencies, and scheduled-job settings before resuming the server cron job.

Pseudo-cron is disabled by default. A real server cron job remains the preferred reliable trigger; pseudo-cron is an optional fallback for installations without cron access. Do not run both at aggressive intervals until the Pager Audio job history confirms shared locking prevents overlap. Complete the staging and acceptance steps in `docs/RELEASE-1.3.1.md` before treating the upgrade as production-ready.

## Version 1.3.0 upgrade

Version 1.3.0 adds the disabled-by-default Pager Audio integration plugin and changes Audit Log pagination to 25 records per page. Apply `008_pager_audio_release.sql` through **Updates**, then use **Modules** to apply the plugin-owned migration before activation. Do not configure a cron job until the absolute recorder folder, deny-all web protection, service user, agency rules, recurring test schedules, manual SSH scan, duplicate behavior, incident matching, and authenticated playback have passed `docs/PAGER-AUDIO-1.3.0.md`.

## Version 1.2.5 upgrade

Version 1.2.5 adds the public **What’s New** page, administrator-managed changelog entries, explicit Planned/In Development/Ready for Testing/Released states, public-visibility safeguards, pinned releases, seeded historical summaries, and server-side Audit Log pagination. Apply `007_changelog.sql` through **Updates**. Review the seeded history under **Changelog**, add release dates if desired, and keep the 1.2.5 entry private until the release has been uploaded and accepted on the target host. Public release notes are available at `/changelog` under the configured base path.

## Version 1.2.4 upgrade

Version 1.2.4 adds the modular-monolith foundation: validated manifests, compatibility and dependency checks, enabled state, module-owned routes/navigation/permissions/views/migrations, checksum enforcement, isolated failure logs, health reporting, administrator controls, an SSH emergency-disable utility, and a protected theme boundary. Apply `006_module_foundation.sql` through **Updates**, then complete `docs/MODULES-1.2.4.md`.

Existing Incidents and EOC code remains in its working legacy locations for this release. No operational table is renamed, no existing feature is disabled, and login, 2FA, users, incidents, EOC records, uploads, and `config/app.php` remain in place.

## Version 1.2.3 upgrade

Version 1.2.3 adds authenticator-app TOTP, encrypted enrollment secrets, hashed single-use recovery codes, replay protection, challenge throttling, role-based enforcement, administrative reset controls, and emergency SSH recovery. Apply `005_two_factor_authentication.sql` through **Updates**. Before enrolling the first administrator, verify Sodium, the application encryption key, HTTPS, and server time on **System Health**, then follow `docs/TWO-FACTOR-1.2.3.md`.

Keep a hosting SSH session available during the first administrator enrollment. The release retains administrator-controlled account creation; it does not enable public registration, email codes, or SMS codes.

## Version 1.2.2 upgrade

Version 1.2.2 adds operational record classifications, unit narratives and revision history, activity corrections, assignment completion, printable reports, editable footer settings, recoverable incident/EOC voiding, and the durable event outbox. Apply `004_operational_records.sql` through **Updates**. Review `docs/OPERATIONS-1.2.2.md` and complete its acceptance check before using the release operationally. Google Chat delivery, RSS output, Active911 intake, and audio-folder scanning are not enabled by this release; the outbox is their shared foundation.

## Version 1.2.1 upgrade

Version 1.2.1 adds administrator-managed Pager MP3 filename rules and recurring pager-test schedules. Apply `003_pager_mp3_rules.sql` through **Updates**, then open **Incident Setup → Pager Rules**. The rules are configuration for the planned 1.3.0 folder importer; this release does not scan `/audio/` yet.

## Version 1.2.0 upgrade

Version 1.2.0 adds incidents, classifications, agency participation, assignments, timeline entries, protected attachments, EOC activations, operational periods, and the operational dashboard. After uploading, apply `002_incidents_eoc.sql` through **Updates** before using the new navigation. No existing 1.1.0 records are replaced.

See `docs/INCIDENTS-EOC.md` for the permission model and acceptance test.

## Version 1.1.0 upgrade

This release adds administrator lockout protection, password confirmation and forced-change support, tracked/revocable sessions, organization management, role permission management, an update ledger, and CLI recovery.

After uploading, visit `/ema/admin/updates` (adjusting `/ema` to the configured path) and apply `001_core_safety.sql` before editing users, organizations, or roles.

## Emergency administrator recovery

From hosting SSH, change into the application directory and run:

```text
php tools/admin-recovery.php
```

The utility refuses web execution. It lists System Administrators, reactivates the selected email, clears login lockouts, restores the System Administrator role, revokes old sessions, optionally resets the password, and records an audit event.
# Upgrade to 1.3.2

Version 1.3.2 consolidates the responsive navigation release, makes Pager Audio response categories administrator-configurable, opens printable incident and EOC reports in a new tab, converts scanner status times to the configured application timezone, clarifies that the folder importer must be enabled for manual scans, and corrects secure session-ID rotation so the idle timeout remains activity-based.

Before uploading, back up the application files and database. Leave scheduled scans disabled during the update. Upload the 1.3.2 upgrade package without deleting `config/app.php`, `storage/`, or the external audio folder. Sign in, open **System → System updates**, and apply `012_release_1_3_2.sql`. Then confirm **Administration → Incident configuration** shows Types, Statuses, Priorities, and Response categories. Reopen Pager Audio rules, save one rule, open both printable report links, and keep an active session open beyond 30 minutes to verify that ordinary page activity preserves it.

The migration is forward-only and does not erase incidents, Pager Audio records, organizations, users, configuration, or recordings. A classification or response category that is referenced by an incident or Pager Audio rule cannot be deleted; make it inactive instead.
# Upgrade to 1.3.3

Version 1.3.3 adds multiple operational capabilities per organization, response scope, outside-area identification, multiple stations and facilities, map-ready coordinates and visibility, semantic changelog ordering, and the first NERIS-readiness data layer. It stores optional NERIS entity and station crosswalks, enrollment state, and synchronization state without transmitting data or claiming production compatibility.

Back up files and the database, keep scheduled imports disabled during upload, and upload the 1.3.3 upgrade package without deleting `config/app.php`, `storage/`, or external Pager Audio files. Open **System → System updates** and apply `013_organization_facility_foundation.sql` before opening the Organizations page. The retry-safe migration preserves all organization IDs and relationships, seeds editable capabilities, and maps each existing primary classification to an initial capability.

After migration, open **Organizations → Capabilities**, review the seeded list, and then edit each organization. Select all applicable capabilities, choose one primary capability, set its response scope, and add each headquarters, station, post, office, warehouse, or partner facility separately. Enter a NERIS Entity ID or Station ID only when it was issued through an official enrollment process. Facility geography, reporting identity, and capabilities do not grant incident access. See `docs/NERIS-COMPATIBILITY.md` for the boundary and staged roadmap.

# Upgrade to 1.3.4

Version 1.3.4 adds a separate NERIS report-readiness record linked to an operational incident. It includes reportability, official reporting owner, external/source identifiers, version-labelled working codes, response times, local completeness checks, and immutable SHA-256 draft snapshots. Snapshots are explicitly schema-unverified and cannot be submitted.

Back up files and database, disable scheduled imports during upload, and upload the 1.3.4 upgrade package without deleting configuration, storage, or external audio. Open **System → System updates** and apply `014_neris_schema_ready_reporting.sql`. Review role permissions before testing. Open an owned incident and select **NERIS report readiness**. Do not enter invented codes into production data; use a clearly classified Test incident until authoritative controlled values are available.

# Upgrade to 1.3.5

Version 1.3.5 adds protected MP4 incident uploads/playback, printable incident photos, attachment captions, media/PHP limit diagnostics, and Damage Assessment 1.4.0-beta GPS/EXIF provenance. Back up files and database, preserve configuration and private storage, upload the complete package, apply Core migration `015_incident_media.sql`, then apply Damage Assessment module migration `005_offline_location_provenance.sql`. Reopen Field Assessment online to install cache `ema-field-v5`. Follow `docs/RELEASE-1.3.5.md` before using operational media.
