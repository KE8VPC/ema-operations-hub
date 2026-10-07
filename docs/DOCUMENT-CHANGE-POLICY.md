# Approved document changes

Approved documents are locked. Agencies cannot directly revise, replace attachments, change agreement details or related-document links, supersede, or delete an approved document.

## Agency workflow

1. Open Document Library → Manage and review and select the document.
2. Choose Revise this document or Delete from the current library.
3. Explain why the change is needed and choose a different reviewing agency or Site Administrator.
4. Queue the request. Follow it through Change requests. A pending request can be cancelled by its owning agency.
5. For a revision, approval of the request opens a replacement draft. Edit it, upload its attachments, then submit it for review.
6. The assigned external agency reviewer or a Site Administrator approves the finished replacement. Until then, readers continue to see the last approved text, metadata, relationships and attachments.

An agency cannot approve its own request or replacement revision. A person who is an active member of the owning agency cannot approve through membership in the other agency. Site Administrators can review any agency request. The first approval of a document that has never been approved keeps the existing agency approval workflow.

## Reviewer workflow

Open Document Library → Change requests. Inspect the document and revision history, read the reason, then authorize the replacement draft, approve deletion, or reject with a reason. Revision authorization is followed by a separate final approval after the owning agency submits its edits. Enter the required Approval authority during final approval.

Agency reviewers need View procedures and Approve controlled documents permission. Migration 011 grants approval permission to the Agency Administrator role; custom roles must be granted it separately. Restricted documents also require View restricted documents permission. Review assignments grant access only to that document while review is pending or a replacement is authorized; they do not grant general access to the other agency's library.

## Deletion and history

Approved deletion removes the document from the current reader library and reader download/preview access. It retains protected files, revisions, approval history and change requests for authorized management. It does not erase those records from storage. Rejection and cancellation leave the approved copy available. Only one pending or authorized change request may exist per document.

## Installation

Upload the package contents directly into the site root. As Site Administrator, open Administration → Modules and plugins and apply the Document Library module migrations. The new migration is `011_external_document_change_review.sql`. Refresh the page; sign out and in if a reviewer permission is not immediately available.

Existing replacement drafts are queued for Site Administrator authorization. They stay locked until that request is approved. Existing approved files and document records are retained.

## Validation

Local executable checks cover ownership, assigned review access, dual-membership denial, revision authorization and final approval, retained approved copies during draft and review, relationship versioning, rejected/cancelled requests, retained deletion history, restricted access, missing-snapshot rollback and queue controls. Desktop and mobile queue and approval screens are checked in isolated Chrome. PDF preview regressions and PHP syntax checks pass.

The local MySQL fixture server was unavailable when the migration test was attempted. Hosted migration application and a two-agency review cycle remain acceptance checks. This package does not add email notices for document change requests.
