# 1.3.4c Grouped Role Permission Editor

The migration-free administration update groups permissions into Core functional areas and extension-owned groups declared by module/plugin manifests. It adds collapsible groups, live search, selected/visible counts, per-group selection controls, extension type/version/state labels, technical slugs, descriptions, and an unsaved-change count.

Grouping is presentation-only. It does not rename permissions, change IDs, remove assignments, grant extension permissions automatically, or alter organization/incident access. Disabled extensions remain visible with assignments retained. The System Administrator role remains protected and the server continues to assign every registered permission regardless of disabled form controls.

## Acceptance

1. Record the permission count for a non-system test role before uploading.
2. Upload the two application files (the included document is optional on the server) and reopen that role without saving.
3. Confirm the count and every existing checked permission are unchanged.
4. Confirm Core, Pager Audio, Damage Assessment, and NERIS groups appear as applicable.
5. Search by a permission name and by its slug.
6. Select and clear visible permissions within a test group, then cancel; confirm no database change.
7. Repeat, save, reopen, and confirm only intended assignments changed.
8. Disable an optional test extension and confirm its permission group is labelled disabled while assignments remain.
9. Open System Administrator and confirm every permission is checked and protected.
10. Save System Administrator and confirm it retains every permission.

## Hosted acceptance result

Accepted on the hosted production environment on 2026-08-30.

- The unused Operator role retained its original 15 assignments after the grouped editor was opened without saving.
- Core, Pager Audio, Damage Assessment, and NERIS groups rendered with the expected names, types, versions, counts, slugs, and descriptions.
- Permission search matched both a display name and an exact technical slug.
- Per-group select and clear controls updated only the visible group, and cancel left the database unchanged.
- A controlled `pager_audio.manage` save/reopen test changed only the intended assignment; the Operator role was then restored to its original 15 assignments.
- The optional Developer Example module registered `developer-example.view`, retained the Operator assignment while disabled, and displayed `Disabled · assignments retained`; the temporary Operator assignment was then removed while the module remained disabled.
- System Administrator retained every registered permission after save/reopen. The final count is 50 because activating Developer Example registered its permission as designed; all 50 are checked and protected.
