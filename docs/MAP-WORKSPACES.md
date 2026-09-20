# Purpose-based map workspaces — Mapping 1.14.0-beta

The Map navigation now opens a workspace hub instead of loading every operational layer at once. All workspaces continue to use Operational Mapping's shared basemap settings, server-side authorization, organization scope, incident rules, data services, and import/export foundation.

## Available workspaces

**Facilities & Infrastructure** contains authorized organization facilities and hydrants. Its server response does not load incidents, damage assessments, weather alerts, road closures, or county GIS snapshots. Facility type and hydrant organization selectors remain available, together with authorized sidebar search, popups, facility editing links, and hydrant editing.

**Incident & Damage** contains authorized incidents, damage assessments, incident-linked road closures, and locally stored current weather-alert polygons. Its server response does not load facilities, hydrants, or county GIS snapshots. Incident organization, assessment incident, closure organization, and weather-severity/type filters remain available. Incident-detail mini-maps link into this focused workspace.

**County GIS Reference** is a full-width map for approved indexed county snapshots. It retains the host-local layer selector, reload, zoom-to-overlay, viewport loading, source record inspection, snapshot ID, approval timestamps, and attribution. Selecting a layer initially frames the full approved snapshot; later viewport reloads preserve the operator's view. Before selection, the shared administrator-configured default map center and zoom are used. Its workspace response does not query facilities, operational features, incidents, assessments, or weather records. Import, approval, rollback, index building, cleanup, and synchronization remain in the separately permissioned GIS administration page.

**Search & Rescue** contains authorized search areas, tracks, resources, clues, staging or command records, and field hazards. Points, lines, and polygons use their configured category colors and retain organization, incident, collection, and restricted-record visibility checks. Weather alerts do not load automatically in this focused workspace; they remain available on Incident and Damage and Public Conditions Preview.

**Public Conditions Preview** contains authorized road closures and locally stored current weather-alert polygons. It is an authenticated operational preview, not a public endpoint. A record must pass a separate explicit publication workflow before it can appear on the public home page.

Focused workspaces request only the feature categories they use. This reduces database transfer and geometry decoding while preserving the same server-side access decisions.

## Transitional combined map

The existing all-purpose map remains at `operational-map/combined` so accepted behavior is not removed during the transition. It is linked from the hub for System Administrators. Direct access continues to require `mapping.view`.

## Acceptance

1. Confirm Maps navigation opens the hub.
2. Open Facilities & Infrastructure and confirm only station and hydrant controls and records appear.
3. Confirm restricted or organization-only facilities and hydrants remain scoped correctly with a separate account.
4. Confirm facility and hydrant editing return to the focused workspace.
5. Open Incident & Damage and confirm facilities, hydrants, and county GIS controls are absent.
6. Confirm incidents, assessments, linked closures, and weather filters retain their existing scope and behavior.
7. Open County GIS Reference and confirm it contains only the approved GIS selector and full-width map.
8. Confirm GIS viewport loading, feature inspection, reload, and zoom-to-overlay still work.
9. As System Administrator, open Combined Operations Map and rerun the existing full-layer checks.
10. Open Search & Rescue and confirm point, line, and polygon records render while unrelated facilities, incidents, assessments, and county GIS data remain absent.
11. Open Public Conditions Preview and confirm it remains authenticated, shows only authorized closures and weather, and does not create a public publication route.
