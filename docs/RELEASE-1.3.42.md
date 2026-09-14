# Core 1.3.42 / Pager Audio 1.4.1-beta - Missing entry cleanup

User confirmed the missing-entry cleanup worked on 2026-09-14. This is user-reported
feature acceptance, not independent verification of every checklist item. Filename
decoder acceptance remains separate. Existing migration and FTP ZIP are unchanged.

A missing recording now offers Delete missing entry to
System Administrators with pager_audio.manage. Expanding it shows the filename,
explains what will change, and requires a confirmation checkbox before submitting.
The POST independently requires confirmation and CSRF, locks/rechecks the record,
and permits removal only for missing, source-deleted, unlinked entries.

This is recoverable list removal, not physical file or database-record deletion.
Current-list counts and pagination exclude removed entries for all users. System
Administrators can open Removed entries and confirm Restore entry. Import records,
fingerprints, hashes, candidates and audit history remain; rescans of the unchanged
source fingerprint do not re-add the entry. Re-uploaded files with changed metadata
may be detected again under existing scanner rules. Incident activity pinning,
audio playback access and incident records are unchanged.

If FTP cleanup has not yet been detected, run the missing-file reconciliation
from importer settings first. Removal does not unlink an incident: reconciliation
must mark missing and unlink it before removal becomes available. This prevents
removing a live linked recording by a forged or stale form submission.

## FTP installation

1. Back up site and database; pause automatic scanning and deactivate Pager Audio.
2. Extract the cumulative ZIP into the active app root (/EOCHUB/), preserving paths.
3. Apply pending Core migrations through 055 in System updates.
4. Under Modules apply Pager Audio migration 005_removed_missing_entries.sql.
5. Reactivate Pager Audio; confirm Core 1.3.42, plugin 1.4.1-beta, healthy and zero
   pending migrations. No configuration or source audio is included in the ZIP.

Includes 1.3.41 filename profiles. Existing saved decoder profiles are preserved.
No clean-install ZIP is generated and no existing hosted entries are removed by
the upgrade itself. Changelog 1.3.42 starts Ready for Testing / Private.

## Hosted acceptance

- On an already missing, unlinked test recording, expand Delete missing entry;
  close it without submitting and confirm nothing changed.
- Confirm deletion, verify it leaves the normal list and count, then find it in
  Removed entries. Restore it and confirm the missing entry returns, not the MP3.
- Verify live and linked recordings have no removal option; ordinary agency
  accounts cannot access Removed entries or use the removal/restore POST routes.
- Verify pagination keeps the selected current/removed view. Audit actions are
  pager_audio.missing_entry_removed and pager_audio.entry_restored.

Restore test entries as appropriate. Filename-decoder acceptance remains separate.
