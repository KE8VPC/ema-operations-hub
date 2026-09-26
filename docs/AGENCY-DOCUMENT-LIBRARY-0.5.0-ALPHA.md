# Agency Document Library 0.5.0-alpha

This development milestone adds revision-aware MOU and agreement lifecycle metadata without changing the accepted controlled-document approval boundary.

## Included

- A focused Agreements page within Agency Document Library.
- Organization-scoped agreement lists using the existing document permissions and memberships.
- Parties, execution/effective/expiration dates, renewal-notice date, automatic-renewal indicator, termination date, signatories, external reference, notes, and locally managed lifecycle status.
- Metadata stored by document revision. Readers continue to see metadata associated with the approved revision while a replacement draft is prepared.
- Draft-only editing, CSRF validation, server-side organization authorization, length/date validation, and audit logging.
- Health-check coverage for the agreement metadata table.

Agreement status is locally managed information. It is not a legal determination, electronic signature, contract-management certification, or substitute for reviewing the signed controlled attachment.

## Hosted acceptance

Hosted acceptance was operator-confirmed on September 26, 2026. Chrome verification confirmed the enabled `0.5.0-alpha` module, compatibility, zero pending migrations, zero failures, healthy agreement-lifecycle diagnostics, Agreements navigation, and the accessible empty-state presentation after fictional test data was cleared.

1. Back up files and database.
2. Upload the package and apply Agency Document Library migration `009_agreement_management.sql`.
3. Confirm module version `0.5.0-alpha`, zero pending migrations, and healthy status.
4. Create a fictional draft with document type **MOU / Agreement**.
5. Open **Agreements**, select it, and save fictional parties, dates, renewal data, signatories, reference, and notes.
6. Confirm an invalid date order is rejected without a 500 error.
7. Submit and approve the document; confirm agreement editing locks and the controlled reader remains available.
8. Begin a replacement revision and change its agreement metadata; confirm the ordinary reader still exposes only the prior approved revision.
9. Approve the replacement and confirm the Agreements page moves to the new revision metadata.
10. Confirm an account outside the owning organization cannot list or directly open the agreement.

Use fictional data for future regression acceptance. Migration `010_agreement_management_milestone.sql` publishes the completed milestone changelog without changing agreement records or permissions.
