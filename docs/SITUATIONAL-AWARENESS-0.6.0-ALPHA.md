# Situational Awareness 0.6.0-alpha

This update makes the existing multi-profile dashboard support visible and adds controlled tile deletion.

## Included behavior

- A **New dashboard** action opens an empty profile form instead of editing the selected profile.
- The profile list explains that each dashboard retains its own tiles and sources.
- The Default option controls which enabled profile opens when no profile slug is supplied.
- The dashboard viewer presents a profile selector when two or more enabled profiles exist. Opening a wallboard from that view retains the selected profile.
- A layout manager may permanently delete a tile after a confirmation that identifies the affected source-configuration count.
- Deleting a tile also deletes its child dashboard-source configuration rows through the existing database relationship. It does not delete incidents, weather alerts, EOC records, or other operational data represented by an internal tile.
- The audit log records the deleted tile title, type, position, dashboard, and number of removed source configurations.

## Hosted acceptance

1. Upload the package with paths preserved and apply module migration `005_multiple_profiles_and_tile_deletion.sql`.
2. Confirm Situational Awareness reports version `0.6.0-alpha`, zero pending migrations, and healthy status.
3. In Situation Dashboard Settings, select **New dashboard**, create a temporary second profile, and leave the existing profile unchanged.
4. Confirm the viewer shows a profile selector and that each selection opens the correct tiles. Open the selected profile as a wallboard.
5. Mark the temporary profile as Default and confirm the unqualified Situation Dashboard route opens it. Restore the intended default afterward.
6. Add a temporary tile and optional harmless test source. Delete the tile, accept the explicit confirmation, and confirm it disappears from both dashboard and wallboard.
7. Confirm incidents, weather alerts, and other operational records remain unchanged. Review the `situational_tile.deleted` audit entry.
8. Remove or deactivate the temporary dashboard profile after testing.
