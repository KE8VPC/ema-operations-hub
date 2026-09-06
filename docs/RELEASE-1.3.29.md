# EMA Operations Hub 1.3.29

This milestone adds structured EOC operational objectives. Objectives may apply to an entire activation or one operational period and include an automatically assigned activation-local number, priority, status, owner, target time, completion evidence, sensitivity, and supporting description.

Applicable objectives appear as live, read-only context in linked SITREPs. They are not copied into a report or its printable snapshot automatically. This supports local NIMS-aligned planning and coordination but is not an official ICS form or FEMA certification.

## Upgrade

1. Back up the application and database.
2. Upload the incremental package over the application root.
3. Apply Core migration `042_eoc_operational_objectives.sql`.
4. Open an EOC activation and test the Operational Objectives section.

## Hosted acceptance

1. Confirm Core 1.3.29, no pending migrations, and the objective health check passes.
2. Add activation-wide and operational-period objectives; confirm numbering is sequential within the activation.
3. Edit an objective through Planned, In progress, and Completed; confirm owner, target time, and completion evidence remain visible.
4. Confirm a restricted objective is hidden from an account without restricted-record access.
5. Link the activation and operational period to a SITREP and confirm only applicable, non-cancelled objectives appear in the live briefing.
6. Confirm objectives are not automatically copied into saved or printable SITREP content.
7. Confirm an account without EOC management permission cannot add or edit an objective.
8. Confirm creation and update audit events are recorded.

## Acceptance record

Hosted acceptance completed on 2026-09-06. Core 1.3.29 and migration 042 reported healthy with no pending Core migrations. Sequential numbering, activation-wide and operational-period scope, owner and target-time retention, Planned / In progress / Completed behavior, completion evidence, restricted-record filtering, non-manager write denial, applicable SITREP live context, printable-output separation, and `eoc.objective_created` / `eoc.objective_updated` audit events were confirmed.
