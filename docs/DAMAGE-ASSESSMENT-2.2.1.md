# Damage Assessment 2.2.1-beta — read-only detail presentation

Core remains 1.3.33. No schema migration is required.

Accounts without both the create permission and incident manager access now see escaped plain-text assessment details rather than editable inputs, dropdowns, photo upload controls or a save form. Deleted assessments use the same presentation. Zero values, multiline notes, coordinates and workflow labels remain visible. Existing separately permissioned photo metadata, review, deletion and restoration controls are unchanged. Save-route permission, manager-access and CSRF checks remain unchanged.

Upload the two module files with paths preserved, then deactivate/reactivate Damage Assessment if needed to refresh the displayed version. No clean-install package is included.

Local validation: source checks and JSON validation only; no local PHP runtime is available. Operator reported hosted acceptance passed on 2026-09-09 for the following checklist:

1. Viewer opens an existing accessible assessment: text details, no editable assessment dropdowns, uploads or Save button; photos and review history remain readable.
2. Create permission plus incident manager access: existing form and save workflow remain functional.
3. Create permission without incident manager access: existing assessment stays read-only.
4. Reviewer-only account: plain-text assessment details plus its authorized review/photo controls.
5. Deleted assessment: text details and restoration only for authorized accounts.
6. Test multiline text, special characters, zero affected counts and narrow phone layout.

Pager Audio acceptance is recorded separately in docs/PAGER-AUDIO-1.3.1-ACCESS.md. Its accepted source checkpoint is 380ea32.
