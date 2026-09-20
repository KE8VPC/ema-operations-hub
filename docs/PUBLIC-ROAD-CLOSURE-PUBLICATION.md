# Public road-closure publication — Operational Mapping 1.19.1-alpha

This phase adds an explicit public-publication record on top of an existing locally managed road closure. Creating, importing, converting, or editing an operational closure never publishes it automatically.

## Deployment

1. Back up the application and database.
2. Upload the package with paths preserved.
3. Open System → Modules and apply Operational Mapping migration `031_public_road_closure_publication.sql`.
4. Reactivate Operational Mapping if the update workflow requires it.
5. Confirm version `1.19.1-alpha`, zero pending module migrations, and healthy status.

Version 1.19.1 corrects the publication insert parameter mapping discovered during the first hosted publish attempt. Migration 031 remains unchanged and must not be reapplied or edited.

The migration creates the public-notice table and `mapping.public_closures.manage` permission. Only the System Administrator role receives the permission automatically. Other roles require deliberate assignment.

## Hosted acceptance

1. Create or choose an active manual road closure. Confirm it remains internal and is absent from the no-login map.
2. From Maps → Manage road closures, open **Publish review**. Confirm internal notes and incident information are not copied into public fields.
3. Enter public-safe text, verification time, optional expiration and detour, then publish after reviewing the confirmation prompt.
4. In a signed-out window, confirm the public conditions map shows the approved point or line and only the approved fields.
5. Use the Local road closures selector to hide and restore the layer.
6. Update the public notice. Confirm the public popup changes but editing the internal closure alone does not silently change the published snapshot.
7. Withdraw the notice. Confirm it immediately disappears publicly while the internal closure remains.
8. Republish it, then clear/deactivate the internal closure. Confirm the public notice is automatically withdrawn and the audit log records both actions.
9. Publish a notice with an expiration a few minutes ahead. After expiration, confirm it no longer appears publicly while its history remains stored.
10. Confirm a user without `mapping.public_closures.manage` cannot open the publication route or see publication actions.

## Disclosure boundary

Public output is read only from the publication table. It includes the reviewed title, description, road, limits, direction, reason category, detour, times, verification state, and snapshotted point or line geometry. It does not expose organization ownership, incident links, incident narratives, operational notes, responder locations, contacts, internal feature identifiers, or imported source metadata.

Notices older than 24 hours display a stale warning. Expired and withdrawn notices are omitted. Clearing the operational closure withdraws a currently published notice; deleting the source feature removes its publication through the database relationship.
