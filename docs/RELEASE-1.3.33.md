# EMA Operations Hub 1.3.33

This milestone begins the EOC operational-period handoff workflow. It records the outgoing supervisor, optional incoming supervisor, handoff time, operational-period scope, current situation, priorities, safety concerns, unmet needs, outstanding resources, staffing changes, facility/equipment issues, follow-up actions, follow-up owner and due date, sensitivity, and acknowledgement state. Authorized managers can supersede a record while preserving its history.

The handoff is a local coordination record. It is not an official FEMA form or certification. Drafts can be acknowledged or superseded by authorized EOC managers; acknowledgement records who accepted the handoff and when. Restricted handoffs remain subject to the existing restricted-record policy.

## Database foundation

Apply Core migration `046_eoc_operational_handoffs.sql` only after backing up the database. The migration creates the handoff record foundation and does not alter existing activations, periods, staffing assignments, resources, objectives, activity logs, incidents, or SITREPs.

## Acceptance will cover

- Activation-wide and operational-period scope.
- Draft creation and server-side field validation.
- Handoff context for current situation, priorities, safety, needs, resources, staffing, facilities, and follow-up.
- Acknowledgement by an authorized incoming supervisor.
- Restricted-record filtering and non-manager write denial.
- Immutable status/history behavior, printable output, SITREP live-context separation, and audit events.
