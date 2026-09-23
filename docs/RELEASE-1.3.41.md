# Core 1.3.41 / Pager Audio 1.4.0-beta - Receiver filename profiles

Local candidate; hosted acceptance pending. No prior release is marked accepted.

## Install

Back up site and database. Pause host cron/visitor-triggered scanning and deactivate
Pager Audio before uploading. Upload the cumulative FTP ZIP into the active app
root (/EOCHUB/), preserving paths. Apply pending Core migrations 051 through 054.
Reactivate Pager Audio and confirm version 1.4.0-beta and healthy status. No new
Pager Audio database migration is needed; profiles use existing app_settings.
Do not re-enable background scanning until preview and manual import tests pass.
No config, recordings, uploaded data or credentials are included.

## Configure

Open Pager Audio importer settings -> Filename Decoder. TwoToneDetect is enabled
by default. Tone Sentry is disabled until you enable it. Blank timezone inherits
the importer's recording timezone; each profile can specify a named timezone.
Enable the desired profiles, paste a sample filename and use Preview filename
before Save profiles. Preview tests unsaved form values without changing settings,
creating records or importing audio. The blank card adds another named profile.
Disable unused profiles. Up to 20 profiles; physical source files are never renamed.

Tone Sentry accepts agency_YYYY-MM-DD_HH-MM-SS.mp3, an optional recording-ID suffix,
or receiver + recording-ID suffixes. A single suffix is an ID, not a receiver.
Custom templates define exact separators and required tokens; optional fields mean
tokens you may omit from a template, not optional segments within one template.
Separate profiles can handle distinct shapes. Receiver labels are descriptive only.

Matching normalizes agency underscores to spaces and collapses whitespace. Multiple
active rules matching the same normalized name require review instead of choosing
one organization. Multiple enabled profile matches likewise require review. The
save validation rejects identical enabled profiles and ambiguous sample matches;
arbitrary template overlap is also checked per file at runtime, not proven absent
for every possible filename on save. Repeated fall-back DST times go to review.

Only new fingerprints are processed. Previously imported malformed recordings will
not automatically be retried; a safe reprocess workflow is deferred. Do not delete
recordings to force retries. Profile edits do not alter already linked incidents.
The existing source identifier, hashing, duplicate checks and access controls remain.
Receiver/recording ID are available in preview and retained in the original filename;
there are no separate persisted receiver/recording-ID database fields in this release.

## Hosted acceptance

1. Confirm Core 1.3.41, zero pending migrations, Pager Audio 1.4.0-beta healthy.
2. Verify an agency admin cannot open or POST to the decoder URL; System Admin can.
3. Preview legacy filenames and the Example_FD_EMS_2026-09-11_22-37-53_Receiver1_980c0f.mp3
   example with Tone Sentry enabled in the form. Verify agency, time, receiver and ID.
4. Save, reload, confirm persistence and timezone inheritance/override.
5. Test a custom template, receiver filter, invalid date and overlapping profiles.
6. Manually scan fresh fictional files for legacy and Tone Sentry. Verify unique
   mapping, unknown agency review, duplicate protection, schedule exclusions,
   incident linking/playback, and agency access restrictions.
7. Verify two active rules differing only in spaces/underscores cause review,
   not an automatic incident. Restore fixtures/settings afterward.

Resume background scanning only when satisfied. Browser software updating and a
new clean-install archive are not included. Commit/push requires a separate checkpoint.
