# NIMS and Situation Report Foundation 1.3.20

## Scope

Core 1.3.20 adds a local, organization-scoped Situation Report (SITREP) workflow. It is designed to support local emergency-management coordination and to use concepts that align with FEMA NIMS/ICS practices. It is not a FEMA certification, an ICS 209 replacement, or an external submission interface.

The release provides:

- draft SITREPs owned by an authorized organization;
- optional links to an EOC activation, its operational period, and a visible primary incident;
- reporting-period dates and structured operational sections;
- Operational, Exercise, Training, and Test record classification;
- Internal and Restricted distribution controls;
- draft, review, and approval workflow;
- immutable pre-change revision snapshots with SHA-256 fingerprints;
- audit and event-bus records for creation, editing, submission, approval, and return to draft;
- printable reports using configured organization branding and report footer content; and
- health checks for the new schema and permissions.

## Deployment

1. Back up the application files and database.
2. Extract the FTP update and upload its contents over the application root with paths preserved.
3. Sign in as a System Administrator. The application should display one pending Core database update.
4. Open **System > System updates** and apply migration `034_nims_sitrep_foundation.sql`.
5. Confirm **System > System health** reports Core `1.3.20`, zero pending database updates, and **NIMS/SITREP foundation — Local workflow ready**.
6. Review the four new SITREP permissions for custom roles before operational use.

No module migration or module activation is required because this milestone is part of Core.

## Acceptance checklist

Use Test or Exercise records for acceptance. Do not enter live sensitive operational information.

1. Confirm the **SITREPs** navigation item is visible only to a user with `sitreps.view`.
2. Create a Test SITREP for an organization the user can manage.
3. Link an EOC activation, an operational period belonging to that activation, and an incident the user can view.
4. Confirm a mismatched operational period or unauthorized organization is rejected.
5. Save the draft and verify its structured sections and linked records on the detail page.
6. Edit it with a change reason and confirm the earlier revision appears with a SHA-256 fingerprint.
7. Submit the report for review. Confirm an operator cannot approve it unless explicitly granted `sitreps.approve`.
8. Approve it with an authorized role and confirm ordinary editing is blocked while approved.
9. Open the printable report in a new tab and confirm organization logo/header/footer, classification, distribution, reporting period, content, and approval state.
10. Return the approved report to draft with an approval-authorized user and a reason.
11. Confirm an account outside the organization cannot list or open the report, and confirm Restricted reports remain hidden without restricted-record access.
12. Review the audit log for the full workflow.

## Operational limits

- Users must review all content before distribution. The application does not silently generate or publish a SITREP.
- No FEMA, state, NERIS, or third-party submission occurs in this release.
- Local terminology, required fields, retention, approval authority, and distribution policy still require agency review.
- Printable output is a local operational product, not an official FEMA form.
- Weather, damage assessment, resource, mapping, notification, and export aggregation are planned follow-on integrations.

## Authoritative references

- FEMA ICS Forms: <https://training.fema.gov/emiweb/is/icsresource/icsforms/>
- FEMA NIMS EOC Toolkit: <https://preptoolkit.fema.gov/web/nims-toolkit/eoc>
- FEMA NIMS Doctrine and Guidance: <https://preptoolkit.fema.gov/web/nims-toolkit/doctrine-guidance>
