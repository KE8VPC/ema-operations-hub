# EMA Operations Hub 1.3.8 ready for testing

Version 1.3.8 adds a dedicated Fire Department Identification Number to organization records. It is intended for Ohio fire-service organizations initially, while retaining the state code so identifiers remain unambiguous if the project expands.

Ohio describes FDID as the five-digit number used to identify a department on state fire incident reports. Preserve leading zeros. The state-issued FDID remains separate from the national ten-character NERIS Entity ID. See the [Ohio State Fire Marshal portal](https://sfmengage.com.ohio.gov/) and the [USFA NERIS identity FAQ](https://www.usfa.fema.gov/nfirs/neris/faq/data/).

## Upgrade

1. Back up the database and application files.
2. Upload the 1.3.8 files with paths preserved. Do not replace configuration, storage, uploads, recordings, or external audio.
3. Immediately open **System > System updates** and apply `018_fire_department_identification.sql`.
4. Confirm Core reports version 1.3.8, zero pending Core migrations, and **Fire department identification: State and FDID fields ready**.
5. Open **Organizations**, edit a fire department, and confirm the Fire department identification section appears.

The migration is retry-safe. It adds nullable state and five-digit FDID fields plus a unique state/FDID index. Existing organizations, capabilities, facilities, memberships, reporting crosswalks, incidents, Pager Audio rules, and operational records are preserved.

## Behavior

- The section appears when the primary classification is **Fire Department** or **Combined Fire and EMS**, or when the **Fire Suppression** capability is selected.
- FDID is optional, but when entered it requires a two-letter state code and exactly five digits.
- The same state and FDID cannot be assigned to more than one organization.
- A forged request cannot assign an FDID to an organization without a fire-service classification or Fire Suppression capability.
- Removing the fire-service classification while an FDID remains shows a warning and the server refuses the inconsistent save until the FDID is cleared or fire capability is restored.
- Organization classification, capabilities, and FDID do not grant application or incident access.

## Acceptance test

Use fictional values and remove them afterward.

1. Edit a fire department and enter `OH` with a five-digit fictional FDID that includes a leading zero.
2. Save and reopen the organization; confirm both values persist and the directory displays `OH-#####`.
3. Confirm a four-digit, six-digit, or nonnumeric FDID is rejected.
4. Attempt the same fictional state/FDID on a second fire organization and confirm the duplicate is rejected without changing either record.
5. Attempt a forged request assigning an FDID to a non-fire organization and confirm it is rejected.
6. Confirm the existing NERIS Entity ID, facilities, capabilities, Pager Audio mapping, memberships, and incidents are unchanged.
7. Review the organization-save audit record and System Health.

Hosted PHP/MySQL and browser acceptance must pass before changing the changelog status from ready for testing.
