# EMA Operations Hub 1.3.30

This milestone adds structured EOC resource status and request coordination. Requests may apply to an entire activation or one operational period and carry a sequential activation-local request number, requesting and supplying organizations, quantity and unit, priority, lifecycle status, requester, assigned resource, needed time, fulfillment time, sensitivity, and coordination notes.

Applicable requests appear as live, read-only context in linked SITREPs. They are not copied into a report or printable snapshot automatically. This is a local coordination record and does not dispatch, order, obligate, or authorize resources through a state, federal, mutual-aid, financial, or third-party system.

## Upgrade

1. Back up the application and database.
2. Upload the incremental package over the application root.
3. Apply Core migration `043_eoc_resource_requests.sql`.
4. Open an EOC activation and test the Resource Status and Requests section.

## Hosted acceptance

Primary hosted acceptance completed on 2026-09-06. The migration and health check passed; a request was created and moved through Requested, Approved, Assigned, En route, On scene, Fulfilled, and Released; organizations, assignment, and fulfillment time were retained; live SITREP context and printable-output separation behaved correctly; and audit events were recorded.

The operational-period, restricted-visibility, non-manager authorization, invalid organization/period, cancelled/denied filtering, additional sequential-number, and needed-by checks are intentionally deferred until final project acceptance.

1. Confirm Core 1.3.30, no pending migrations, and the resource health check passes.
2. Add activation-wide and operational-period requests; confirm numbering is sequential within the activation.
3. Move a request through Requested, Approved, Assigned, En route, On scene, Fulfilled, and Released while retaining organizations, quantity, unit, requester, assignment, and needed time.
4. Confirm Fulfilled records receive and retain a fulfillment timestamp through Released.
5. Confirm a restricted request is hidden from an account without restricted-record access.
6. Confirm inactive or nonexistent organizations and periods belonging to another activation are rejected.
7. Link the activation and operational period to a SITREP and confirm only applicable, non-cancelled, non-denied requests appear in the live briefing.
8. Confirm requests are not automatically copied into saved or printable SITREP content.
9. Confirm an account without EOC management permission cannot add or edit a request.
10. Confirm creation and update audit events are recorded.
