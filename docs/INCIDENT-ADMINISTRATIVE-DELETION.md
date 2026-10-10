# Remove an incorrect incident

Site Administrators open an incident and choose **Administrative delete**. Ordinary agency users retain their existing Void and Restore workflow. Permanent deletion is a separate site recovery action, including for closed, restricted or already voided incidents.

1. Create and download a site backup. Stop human editing of the incident during cleanup.
2. Review the incident number, name, owning agency and all linked-item counts. Each item says Permanently removed, Kept with incident link cleared, or Needs correction before deletion.
3. Resolve blocking custom dependencies and wait for running intake jobs. Optional modules do not need to be enabled for the preview or deletion.
4. Enter a reason and type DELETE. The preview expires after ten minutes. Changes to the incident or linked counts require another preview.

Deletion removes the incident and its owned notes, assignments, participation, sharing and source-link rows. Linked NERIS drafts, unit entries, snapshots, reviews and local prepared packages are removed. Linked damage assessments, photo metadata, review history and street-sheet details are removed. Independent maps, SITREPs, EOC records, attachment records and source recordings are retained with their incident references cleared. EOC activation records remain; only the association is removed.

Original uploaded files and pager audio are not physically erased. Removed photo metadata may leave protected files available only through backup or later administrative storage cleanup. Google Sheets, other exported copies, queued or delivered emails and audit history are not withdrawn or rewritten. Review the email queue if a mistaken incident generated notifications. There is no automatic restore button for permanent deletion; use the saved site backup through the isolated recovery process if required.

Linked pager records become Ignored with a site correction reason. Normal scanning retains their source fingerprint, and candidate reprocessing skips these administratively ignored recordings. A CAD source with no other active linked incident becomes Dismissed. Incoming changes to that same source identity keep this administrative dismissal. A CAD source still linked to another incident retains its existing review state. Deliberate manual source review or new provider identities can still produce another incident; this is not a provider-side deletion.

The database change runs in one transaction. A failed dependency operation rolls back deletion and source-state changes. Foreign keys are inspected across installed tables, including disabled modules. Known restrictive NERIS and damage-assessment ownership links are handled in dependency order. Unrecognized restrictive relationships, unconstrained incident-ID fields and composite custom references block removal for review. NERIS preparation packages have an explicit ownership rule because their table intentionally lacks a foreign key.

Deletion does not move incident ownership or transfer module records between agencies. Use the separate Correct owning agency action for reviewed incident ownership changes; Edit incident handles ordinary fields. Module-specific record ownership correction and EOC, approved-document and GIS recovery remain separate Core Refresh work. See INCIDENT-OWNING-AGENCY-CORRECTION.md.

No schema migration is required. Local tests use a disposable MySQL database and fictional source payloads; they contact no provider and send no email. Hosted acceptance remains pending.
