# OHGO traffic map layers — Operational Mapping 1.15.1-alpha

This update presents successfully synchronized OHGO cache records on Public Conditions Preview, Incident & Damage and the transitional Combined map. Search & Rescue does not load the provider layer.

## Upload

1. Back up the application and database.
2. Deactivate Operational Mapping.
3. Upload the extracted FTP update over the application root with paths preserved.
4. Apply module migration `017_ohgo_map_layers.sql` and reactivate Operational Mapping.
5. Confirm version `1.15.1-alpha`, zero pending migrations and healthy status.

## Acceptance

1. Confirm OHGO has a successful synchronization and cached active records.
2. Open Maps → Public Conditions Preview. Confirm the OHGO selector and last-success time appear.
3. Select all, incidents/closures, construction and hidden states. Confirm point and route visibility follows the selection.
4. Select an OHGO sidebar record. Confirm the map frames it and its popup shows escaped title, route, direction, status, description, dates and attribution.
5. Confirm stale state appears when applicable and map viewing causes no outbound OHGO request.
6. Open Incident & Damage and confirm the same provider controls. Open Search & Rescue and confirm no OHGO controls or records appear.
7. Confirm OHGO records do not create local incidents, EOC activations, local closures or public notices.

The Public Conditions page remains an authenticated preview. This update does not make the map or any locally authored closure public.

## Hosted acceptance

Accepted on 2026-09-19. The operator confirmed synchronized OHGO records displayed on the map and that incident/construction filtering, record selection, attribution, Incident & Damage availability and Search & Rescue exclusion passed. Mapping 1.15.2 subsequently added the requested weather visibility control. Mapping 1.16.0/1.16.1 added and then embedded the dedicated public-safe map; the operator confirmed the embedded public map worked and deferred further public-home design.
