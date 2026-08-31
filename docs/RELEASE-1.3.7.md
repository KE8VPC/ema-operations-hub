# EMA Operations Hub 1.3.7 released

Version 1.3.7 completes the organization directory and structured incident-participation workflow over the accepted 1.3.6 baseline.

Release date: 2026-08-30

## Hosted acceptance evidence

The provider-hosted upgrade and corrected retry-safe migration were accepted on PHP 8.5.5 with the application installed at `/emaops`.

- System Updates reported that the database was current with zero pending core migrations.
- System Health reported application 1.3.7 and **Organization directory and participation: Schema ready**.
- A fictional participant-only mutual-aid organization was excluded from incident-owner and user-account selectors while remaining available for incident participation.
- Mutual-aid participation, response timestamps, operational role, and Collaborate access persisted on a test incident.
- Re-saving the same organization updated one participant row rather than creating a duplicate.
- The printable incident report displayed the structured participation values.
- A separate fictional Notified-only organization produced a participant record but no active incident share even when access was requested; the audit record reported `access_granted: false`.
- Organization, share, participant, and migration audit events were present.
- Both fictional acceptance organizations were deactivated after testing; historical incident and audit evidence was retained.

This evidence validates the hosted workflow exercised above. It does not replace future multi-account authorization tests, forged-request regression automation, or authoritative FEMA, NIMS, NERIS, and local/state reporting review.

## Upgrade

1. Back up the application files and database.
2. Upload the 1.3.7 upgrade with paths preserved. Do not replace configuration, storage, uploads, recordings, or external audio.
3. Sign in as a System Administrator and immediately open **System > System updates**.
4. Apply `017_organization_directory_participation.sql` once.
5. Confirm Core reports 1.3.7, zero pending migrations, and **Organization directory and participation: Schema ready**.

The migration is retry-safe at the column, index, and foreign-key level. Existing organization IDs, capability assignments, facilities, memberships, Pager Audio mappings, NERIS crosswalks, incident ownership, participants, and incident shares are preserved.

## Acceptance test

Use fictional test data and deactivate or retain it as clearly classified Test data afterward.

1. Edit a local Fire organization and confirm its existing capabilities, facilities, memberships, NERIS values, and Pager Audio rule remain unchanged.
2. Save contact details, jurisdiction class, owner/participant/user eligibility, and default visibility; reopen the record and confirm persistence.
3. Add or edit a facility with a station number and county; confirm coordinates, map visibility, and NERIS Station ID remain intact.
4. Create a fictional external towing or utility organization that may participate but may not own incidents or have user accounts.
5. Confirm that organization is absent from incident-owner and user-membership selectors but present in the incident participant selector.
6. Add it as Supporting or Mutual aid with dispatched, arrived, and released timestamps; confirm the incident displays the structured values.
7. Select the same organization again and update its status; confirm one participant row is updated rather than duplicated.
8. Add a fictional organization as Notified only while checking Grant incident access; confirm no incident share is created.
9. Add a normal participant with an authorized share and confirm its authorized members can access the incident at the selected level.
10. Confirm an organization with **May participate** disabled is rejected by a forged participant request.
11. Confirm an organization with **May own incidents** disabled is rejected by a forged incident create request.
12. Confirm an organization with **May have user accounts** disabled is rejected by a forged user-membership request.
13. Review Audit Log entries for organization, facility, and participant changes.
14. Recheck Pager Audio, NERIS readiness, Damage Assessment, existing incidents, and System Health.

## Security boundary

Eligibility fields constrain new selections but do not rewrite historical records or grant access. Memberships, incident shares, relationship rules, record classification, and restricted-access permission remain authoritative. Notified-only participation forcibly suppresses access grants on the server.
