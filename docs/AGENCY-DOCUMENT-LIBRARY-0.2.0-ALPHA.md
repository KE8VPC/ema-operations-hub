# Agency Document Library 0.2.0-alpha

This candidate expands the accepted Procedures module into a hierarchical, organization-scoped controlled-document library while preserving existing procedure IDs, text, revisions, routes and permissions.

## Included

- Policies, Procedures/SOPs, MOUs/Agreements, Forms/Templates, Emergency Plans, Checklists, Resource Listings, Codes/References, Training, After-Action/Improvement, and Custom types.
- Organization sections and subsections with sequential or alphanumeric hierarchy styles.
- Optional parent-child document relationships and document codes such as `1.2.1` or `A.1.a`.
- Draft, Under review, legacy Published, Approved, Superseded and Archived states.
- Separate approval permission for publishing, approving or superseding controlled documents.
- Organization-member or restricted-permission visibility.
- Summary, tags, approval authority, effective date and review date.
- Immutable revision snapshots and change notes.
- Protected PDF, Office, spreadsheet, CSV and image attachments outside public paths.
- Type, section and full-text catalog filtering.
- Detail and branded printable views using the agency logo and report header.
- Compatibility `/procedures` routes retained while navigation is labeled Document Library.

## Hosted acceptance

1. Back up the application, database and storage.
2. Deactivate Procedures / Agency Document Library, upload the package, apply module migration `004_document_library_foundation.sql`, and reactivate it.
3. Confirm version `0.2.0-alpha`, zero pending migrations and healthy status.
4. Confirm every existing procedure remains readable with its original organization, title, text, status and revision.
5. Review role permissions. Grant `procedures.approve` and `procedures.restricted` only where appropriate.
6. Create a top-level sequential section and subsection, then create an approved Policy using a code such as `1.1`.
7. Create an alphanumeric MOU or Plan hierarchy using a code such as `A.1.a`.
8. Confirm a manager without approval permission can save drafts/under-review records but cannot publish, approve or supersede one.
9. Confirm an ordinary member sees only Published/Approved documents for their organizations and cannot see a restricted document without `procedures.restricted`.
10. Edit a document with a change note and confirm its revision number and immutable revision history increase.
11. Upload and download a fictional PDF or image attachment; confirm direct storage paths are not public.
12. Confirm search, type filtering, section filtering, single-document printing and filtered-result printing.
13. Confirm printed output includes agency branding and document-control metadata.

Do not upload sensitive production policies or agreements until organization roles, restricted-document permissions, backup coverage, retention and records-management requirements have been formally approved.
