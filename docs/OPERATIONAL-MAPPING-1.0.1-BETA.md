# Operational Mapping 1.0.1-beta

This optional module introduces a permission-aware organization and facility map without changing incident ownership, organization memberships, facility records, or external integrations.

## Security and privacy boundary

- `mapping.view` is required to open the map. Module activation grants it only to System Administrator until an administrator deliberately assigns it to another role.
- Hidden facilities are never selected. Organization-only facilities are shown only to System Administrators or active members of that organization. Authorized and public facility markers are available only inside the authenticated map to roles that have `mapping.view`.
- Marker data is embedded in the authorized HTML response; there is no unauthenticated map-data endpoint.
- OpenFreeMap receives ordinary browser requests for the style, fonts, sprites, and vector tiles needed for the viewed area. Operational marker names, incident details, addresses, user identities, and database values are not appended to those provider URLs.
- This release does not geocode addresses, query a routing service, bulk-download or prefetch tiles, store provider tiles offline, or contact Active911/CAD systems.

## Basemap provider

OpenFreeMap is the sole basemap source in this beta. The server derives the style URL from a fixed allowlist: Liberty, Positron, Bright, Dark, or Fiord. Administrators cannot enter an arbitrary provider or script URL.

MapLibre GL JS 5.12.0 renders OpenFreeMap vector styles. OpenFreeMap uses OpenStreetMap data and the renderer displays the provider-supplied attribution. The public service is free and keyless but has no availability SLA. Its terms prohibit automated collection without permission. This module implements normal interactive viewing only.

The explicit **Use the OpenFreeMap basemap** switch controls continuity mode. When disabled, a local provider-neutral grid is used while authorized markers, filtering, popups, and facility records remain available. A provider or rendering failure leaves the protected facility list usable and displays an error message.

## Installation and update

1. Back up files and the database.
2. Upload the complete `modules/operational-map` folder and updated `public/assets/app.css`, `README.md`, and documentation files with paths preserved.
3. Existing 1.0.0-beta installation: open **System > Modules** and apply `002_openfreemap_provider.sql`.
4. New installation: apply both module migrations in order, then activate the module.
5. Confirm module health reports no pending migrations.
6. Keep `mapping.view` and `mapping.manage` limited to System Administrator during acceptance.
7. Open **Map > Map settings**, choose an OpenFreeMap style, and save.
8. Add coordinates to a fictional or non-sensitive facility and exercise each visibility level with appropriate test accounts.

## Acceptance

Verify module health, zero pending migrations, subfolder-safe URLs, OpenFreeMap attribution, all five styles, marker auto-fit, list filtering, marker popups, mobile layout, no-coordinate handling, continuity mode, provider failure handling, hidden-facility exclusion, organization-only membership restriction, and denial to a role without `mapping.view`. Confirm no tile-prefetch or offline-download feature exists and review the Audit Log after changing settings.

Incident, EOC, damage-assessment, shelter, staging, hazard, regional-resource, heat-map, CalTopo/SARTopo, and offline/self-hosted layers remain later milestones. Each requires its own server-side authorization and retention design before being added.

## Hosted acceptance record

Accepted on the isolated `/opshub` installation on 2026-08-31. Core 1.3.7 and all 17 Core migrations were current; Operational Mapping migrations `001` and `002` applied together on the clean database with no checksum warning. The module reported version 1.0.1-beta, enabled, compatible, zero pending migrations, zero failures, and healthy status.

Chrome acceptance verified complete OpenFreeMap/OpenMapTiles/OpenStreetMap attribution, Liberty and Positron rendering, style persistence after reload, explicit continuity-mode persistence with provider attribution removed, restoration to Liberty, an authorized fictional facility marker, popup, list filtering, and server-side hidden-facility exclusion. The fictional facility was deleted and its fictional organization deactivated. System Administrator alone received `mapping.view` and `mapping.manage`; Agency Administrator, Operator, and Viewer remained unassigned. Sanitized `mapping.settings_saved` audit records were present. Direct requests to configuration, database SQL, and storage paths returned 403. Pager Audio importing and pseudo-cron remained disabled, and no Active911, Google, CalTopo/SARTopo, webhook, geocoding, routing, or offline-tile action occurred.

Physical-phone layout, an actual denied request from a second non-mapping account, cross-organization organization-only visibility, and simulated provider outage remain deferred acceptance boundaries. The authorized facility list and continuity mode were verified as the provider-failure design, but an artificial network outage was not introduced into the live session.
