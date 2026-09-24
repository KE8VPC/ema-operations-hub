# Agency Document Library 0.3.0-alpha — accepted 2026-09-23

This incremental hosted-testing candidate adds controlled-document acknowledgments, relationships, and review reminders to the accepted 0.2.1-alpha library.

## Included

- Revision-specific acknowledgments for accessible approved or published documents.
- A new `procedures.acknowledge` permission, initially granted to roles that already have `procedures.view`.
- Same-organization `references`, `supports`, `implements`, `replaces`, and `related` links between documents.
- Reader-side relationship links that continue to enforce document visibility and organization access.
- Management reminders for approved or published documents that are overdue or due within 30 days.
- Audit events for acknowledgments and relationship additions/removals.

Acknowledging one revision does not acknowledge a later revision. Removing a relationship does not remove either document or its revision history.

## FTP update

1. Back up the application files and database.
2. Extract the update ZIP and upload its contents over the application root with paths preserved.
3. Open **System > Modules** and apply Agency Document Library migration `006_document_acknowledgments_relationships.sql`.
4. Confirm version `0.3.0-alpha`, zero pending migrations, and a healthy module status.
5. Review role permissions if any role that can read documents should not be allowed to acknowledge them.

## Hosted acceptance

1. Create two controlled documents in the same organization and relate one to the other.
2. Confirm self-links and cross-organization links are rejected.
3. Confirm an authorized reader can follow permitted relationships in either direction, while restricted or foreign documents are not disclosed.
4. Acknowledge an approved or published revision and confirm the acknowledgment time appears.
5. Repeat the acknowledgment and confirm no duplicate record or error is created.
6. Save a new revision and confirm it requires a new acknowledgment.
7. Set review dates in the past and within 30 days; confirm both appear in the management reminder.
8. Remove a relationship and confirm both documents and their revision histories remain.
9. Confirm the acknowledgment and relationship actions appear in the audit log.

Hosted Chrome acceptance confirmed version `0.3.0-alpha`, zero pending migrations, zero failures, revision-specific acknowledgment with a displayed application-local timestamp, same-organization relationship creation, relationship display in the reader, and separate non-nested relationship controls. The fictional Dev Test acknowledgment and relationship were retained as acceptance records. This intermediate improvement does not create a separate milestone changelog entry.
