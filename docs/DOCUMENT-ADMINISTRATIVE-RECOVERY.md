# Correct or remove a controlled document

Activate Document Library, open Manage Document Library, select a document and choose **Site Administrator recovery**. Only Site Administrators can use this shortcut. It is unavailable while the module is disabled.

The preview shows the document, agency, current revision, retained record counts and pending/authorized change requests. Take a site backup and stop editing the document during recovery. Existing requests for that document will be cancelled and replaced by the Site Administrator decision; prior reviewer names, notes and times remain.

## Start a correction draft

Enter a reason and type CORRECT. The action copies the current working revision into a new draft with a new revision number and copies its outgoing relationships. It creates a Site Administrator revision authorization using the normal change policy. It does not alter the prior approved snapshot or its approved pointer.

Readers continue to see the previous approved copy while the replacement is edited. Save the corrections, submit the replacement for review and approve it through the ordinary workflow. The owning agency may edit the authorized draft but cannot approve its own replacement. Site Administrator or properly assigned external approval is still required. The shortcut does not publish changes immediately.

This action applies to approved/published documents and existing replacement drafts or reviews with an approved revision. Initial drafts already have the normal edit workflow. Archived, superseded or removed documents are not automatically republished by recovery.

## Remove from the live library

Enter a reason and type REMOVE. The document immediately becomes Removed and is excluded from the reader catalog, direct reader access and the default management list. To inspect retained history, use the management status filter for removed documents or open its management record directly.

Removal keeps revision snapshots, original files, approvals, acknowledgments, agreements and relationships. It is not a permanent file purge. Dependent documents are not edited automatically; review their hierarchy or references separately when they point to the removed document. Exports, downloaded copies and queued/sent messages remain unchanged. A Site Administrator can perform this removal without waiting for an agency to create a request. Agency administrators still follow the external revision/deletion request process.

Site Administrators can manage documents belonging to inactive agencies; those agencies are marked inactive in selection lists. This does not grant agency users access to inactive organizations or records they do not own.

The correction or removal runs in one database transaction. Changes to the document, revision snapshots, requests or linked counts invalidate the reviewed preview. It expires after ten minutes. Failed operations roll back request changes, revision copies and workflow transitions together. Reasons and actions are recorded in workflow and audit history.

No new database migration is required; this uses existing Document Library migration 011. Local acceptance uses fictional documents in a disposable MySQL database and sends no email or provider requests. Hosted editing, submission, approval and removal acceptance remain pending.
