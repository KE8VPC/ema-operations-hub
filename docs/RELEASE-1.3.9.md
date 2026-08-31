# EMA Operations Hub 1.3.9 ready for testing

Version 1.3.9 adds an optional agency-specific identifier to each user membership. A person who belongs to CERT and another organization can therefore retain a different member, unit, badge, or call-sign identifier for each agency.

## Upgrade

1. Back up the database and application files.
2. Upload the 1.3.9 files with paths preserved. Do not replace configuration, storage, uploads, recordings, or external audio.
3. Immediately open **System > System updates** and apply `019_user_organization_unit_identifiers.sql`.
4. Confirm Core reports version 1.3.9, zero pending Core migrations, and **Agency membership identifiers: Per-agency identifiers ready**.
5. Open **Users**, edit a test account, and enter an identifier for one of its organization memberships.

The retry-safe migration adds one nullable membership column and a unique organization/identifier index. Existing users, memberships, permissions, incidents, narratives, organizations, FDIDs, NERIS identities, and operational records are preserved.

## Behavior

- The identifier belongs to a user-organization membership, not the global user record.
- The same user may have a different identifier in every organization.
- Non-empty identifiers must be unique inside an organization; the same text may be used by a different organization.
- Global administrators can edit an identifier on every selected membership. Delegated user administrators can edit it for the single organization they manage.
- A new narrative suggests the signed-in user's identifier for its selected reporting agency. The user may replace it with an apparatus or responding-unit value.
- The server supplies the same default if a new narrative is submitted with the unit field blank. Existing narratives are never silently rewritten.
- Identifiers do not grant agency access, roles, permissions, or restricted-record access.

## Acceptance test

Use fictional identifiers and remove them afterward.

1. Give one test user `CERT-0142` in a CERT organization and a different identifier in another organization; save and reopen the account.
2. Confirm both values persist on their respective memberships.
3. Attempt to give `CERT-0142` to a second user in the same CERT organization and confirm the duplicate is rejected.
4. Confirm another organization may use the same text without conflict.
5. Create a narrative under the CERT organization and confirm `CERT-0142` is suggested.
6. Change the reporting agency and confirm its matching identifier is suggested while the field remains automatic.
7. Manually enter an apparatus or unit, change the reporting agency, and confirm the manual value is preserved.
8. Submit a new narrative with the unit field blank and confirm the server stores the selected membership identifier.
9. Confirm identifier changes do not alter memberships, roles, access flags, or incident visibility.
10. Review System Health and the user-save audit event; the identifier value itself must not appear in audit metadata.

Hosted PHP/MySQL and browser acceptance must pass before changing the changelog status from ready for testing.
