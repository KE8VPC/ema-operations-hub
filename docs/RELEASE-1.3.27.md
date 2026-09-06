# EMA Operations Hub 1.3.27

Hosted acceptance completed on 2026-09-06. Core migration 040, formal status management, publication modes, linked operational displays, history, permissions, and the corrected EOC status view passed testing.

This milestone adds a formal, per-organization EOC operational-status model. It stores the displayed level separately from a canonical severity rank and keeps internal status separate from public publication.

Two profiles are included: a protected standard three-level presentation and an editable local four-level profile. System Administrators may edit local titles, descriptions, activities, colors, severity crosswalks, and synchronized public mappings. Standard profile rows remain protected.

Public publication has three explicit modes: Hidden, Manual public status, or Synchronized from the selected internal level. Once an organization has a formal status record, that mode takes precedence over the legacy public-home fallback. A due review time produces a visible public verification warning rather than silently changing the status.

External data cannot change this status. Weather, incidents, Pager Audio, damage assessments, and external feeds remain unable to declare an EOC activation or publish a higher public posture.

## Upgrade

1. Back up the application and database.
2. Upload the incremental FTP update over the application root with paths preserved.
3. Apply Core migration `040_eoc_status_model.sql`.
4. Review the new `eoc_status.view` and `eoc_status.manage` role permissions.
5. Open **EOC → Operational status**, choose an organization, and save an authorized test status.

## Hosted acceptance

1. Confirm Core 1.3.27 and a current migration ledger.
2. Confirm both profiles and all seven seeded levels appear.
3. Confirm standard levels cannot be edited and local levels can be edited by a System Administrator.
4. Save Hidden mode and confirm no EOC status is disclosed on the public page, even if the legacy fallback was enabled.
5. Save Manual mode and confirm only the manual public label, summary, and color appear.
6. Save Synchronized mode and confirm the selected level's approved public mapping appears; disable that level's public mapping and confirm it is suppressed.
7. Confirm effective time, review/expiration time, reason, authorizing official, history, and audit event.
8. Confirm the internal status appears on the core dashboard, its EOC activation, the SITREP linked briefing, and Situational Awareness 0.4.2-alpha (including wallboard).
9. Confirm an organization-scoped administrator cannot change another organization's status and a view-only account cannot manage status.
10. Confirm weather, Pager Audio, incidents, and assessments do not change the saved status.
