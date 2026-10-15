# Document Library sections - October 15, 2026

Added named, permission-controlled pages for Forms and templates (`/procedures/forms`), Plans (`/procedures/plans`), Policies and procedures (`/procedures/policies-procedures`) and Checklists (`/procedures/checklists`). MOUs and agreements retain their existing lifecycle page. Navigation and the All documents landing page link to these sections.

Each page shows existing records according to their document type, supports title/body/code search, and paginates 20 results per page. Empty states explain how to add or classify documents. Policies and procedures are combined for navigation and display; the existing `policy` and `procedure` data values are preserved. The procedure type's display label is now Procedure, without SOP.

Agency scope and `procedures.view` apply. Readers match approved snapshot fields before filtering and pagination; drafts without approval are excluded. Managers can see current drafts and review-stage entries and open them in existing management. Restricted visibility is enforced against both working and approved visibility where relevant. Deleted, archived and superseded documents are not displayed in these section lists. Existing approval and document-detail authorization remain unchanged.

No schema migration, reclassification or operational data change is required. Upload the update into the site root, refresh and open the Document Library menu. Confirm known documents are assigned the intended types if they do not appear in the expected section.

Validation: 54 SQLite and 55 disposable MySQL checks passed, including existing documents, combined types, approved snapshots, other-agency exclusion, restricted visibility, manager drafts, pagination beyond 250 records, empty states and section permissions. Existing 20 document approval checks also passed. Hosted acceptance remains pending.
