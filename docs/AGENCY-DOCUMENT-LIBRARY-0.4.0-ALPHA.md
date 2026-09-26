# Agency Document Library 0.4.0-alpha

This milestone separates document editing from controlled review and approval.

## Included

- Draft, under-review, approved, superseded, and legacy status handling.
- Organization-scoped workflow authorization using `procedures.manage` and `procedures.approve`.
- Locked review and approved revisions; normal edits are accepted only while a document is a draft.
- Required reasons when a reviewer returns a document, an editor begins a replacement revision, or an approver supersedes a document.
- Immutable revision snapshots plus an append-only workflow-event history.
- A current-approved-revision pointer. Readers continue to receive the last approved title, body, metadata, and revision while a newer draft is being prepared.
- Revision-aware protected attachments so files added to a newer draft are not exposed with the earlier approved copy.
- Effective/review date validation and an approval-authority requirement before approval.
- A management interface showing workflow actions, the current approved revision, revision history, and approval history.

## Installation

1. Back up the application files and database.
2. Deactivate Agency Document Library if desired for a quiet maintenance window.
3. Extract the FTP package over the application root with paths preserved.
4. Open **System → Modules** and apply `007_document_approval_workflow.sql` for Agency Document Library.
5. Confirm version `0.4.0-alpha`, zero pending migrations, and a healthy module state.
6. Reactivate the module if it was deactivated.

## Hosted acceptance

Hosted acceptance completed on September 26, 2026. Steps 1 through 10 passed on the hosted test installation using a fictional organization, controlled documents, replacement revision, CSV attachment, System Administrator session, and a temporary non-approver role. The approved-snapshot boundary, revision-aware attachment visibility, acknowledgment target, supersession behavior, reader-catalog removal, direct-reader denial, printable controlled-copy rendering, and retained management history were confirmed.

The same-organization non-approver created, edited, and submitted a draft but received no approval, return, or supersession controls. After its temporary organization membership was removed, the account's reader catalog disclosed no documents from that organization and direct management, reader, print, and attachment requests returned `403`. The test account's original role and memberships were restored. The unused temporary custom role remains because this application version does not provide custom-role deletion.

Use a fictional organization and document. Do not use a current operational policy for the first test.

1. Create a draft with an approval authority, effective date, review date, and revision note.
2. Submit it for review and confirm ordinary editing is locked.
3. Return it to draft with a required reason and confirm the event appears in Approval history.
4. Submit it again, approve it, and confirm the reader and printable copy show the approved revision.
5. Begin a new revision with a reason, edit and save the draft, and confirm the reader still shows the prior approved revision.
6. Add a fictional attachment to the new draft and confirm it is not available through the approved reader copy.
7. Submit and approve the replacement revision; confirm the reader, attachment list, revision indicator, and acknowledgment target move to the new approved revision.
8. Supersede the fictional document with a required reason and confirm it leaves the reader catalog while remaining visible in management and workflow history.
9. With a same-organization manager lacking `procedures.approve`, confirm draft editing and submission work but approval, return, and supersession controls are unavailable.
10. With an account outside the organization, confirm management, reader, print, attachment, and direct-ID access remain denied.

This is a controlled local workflow, not a records-retention certification or legal approval-policy substitute.
