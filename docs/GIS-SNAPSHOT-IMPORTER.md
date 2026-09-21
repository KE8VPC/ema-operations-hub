# Progressive GIS snapshot importer and overlays — Mapping 1.5.1-alpha

## Scope

Core remains 1.3.42. This is an update overlay, not a clean installer. It stores and manages county reference geometry on your application host and offers one optional approved overlay on the operational map. It does not import county data as stations/incidents or provide device-offline maps or a cached basemap.

The initial fixed catalog contains Auglaize township boundaries, road centerlines, and parcels. Only source object IDs and geometry are retained; owner names, addresses, and other source attributes are not imported. Catalog URLs are not evidence of reuse permission. Obtain the publisher's permission or applicable terms and record the reference before enabling a source. Source attribution remains Auglaize County GIS.

## FTP installation

1. Back up the application and database. Confirm Core 1.3.42 and all earlier Mapping migrations are applied.
2. Deactivate Operational Mapping. Extract the update ZIP and upload its contents over the application root, preserving paths. Do not upload a containing folder instead of its contents.
3. Under System → Modules, apply pending migrations `004_progressive_gis_snapshots.sql` and `005_gis_overlay_changelog.sql`, then reactivate Operational Mapping. If 004 is already applied, only 005 is new. Existing migrations are unchanged. No Core migration is required.
4. Confirm Mapping 1.5.1-alpha, zero pending migrations, and a healthy module. PHP cURL and PDO MySQL are required. Private, ready-for-testing changelog entries are added without rewriting existing release entries.
5. Sign in as System Administrator and open **GIS imports and sync** in administrative navigation. Direct path relative to the application root: `admin/operational-map/gis`.

Configuration, credentials, recordings, uploads, and existing operational records are not included in this ZIP and are not replaced by this workflow.

## Import and refresh

Start with township boundaries after confirming reuse permission. Save its permission reference, select Manual only, and enable downloads. Click Start update and then Run one batch. Each click performs at most one outbound request. Repeated clicks inside one minute do not issue another request. Metadata, ID inventory, feature batches, and final verification are separate steps, so an initial step may import zero features.

For unattended progress, open **System → Scheduled jobs**, find **GIS snapshot importer (one throttled step)**, switch on **Enable job**, and save after confirming the change. Choose either:

- Host cron: run the hosting PHP CLI with the absolute application path to `tools/import-gis-snapshots.php` once per minute. For example, substitute your actual paths in `php /absolute/application/path/tools/import-gis-snapshots.php`. The script accepts no web requests.
- Pseudo-cron: also switch on **Allow visitor triggering**, then enable the page's global **Enable visitor-triggered background jobs** setting. Progress depends on visits; it is not a guaranteed exact-time scheduler.

The job and its pseudo-cron permission start disabled. The Scheduled Jobs **Run now** button becomes available after the job is enabled. The GIS page's **Run one batch** action works independently of that job setting, but only enabled sources are processed. No downloads occur just by viewing either page. A due scheduled source can start when the worker next runs.

Choose Quarterly or Semiannual for future refreshes. Saving a schedule sets its next due date three or six calendar months ahead, clamped at month end. Approval resets that interval from approval time. Use Start update for the first import or an early refresh. Refresh is a new full snapshot, not destructive in-place synchronization or a source-side delta feed.

When complete, review added/changed/removed counts and download the GeoJSON if needed. Explicit approval selects the local active snapshot. A new run never automatically replaces it. Restore previous snapshot swaps the current and previous pointers without deleting either dataset. Existing incidents, facilities, assessments, and county records are untouched.

## Bounds and recovery

### Approved map overlays

The operational map has a County GIS reference overlay dropdown, initially Off. Selecting a layer fetches its approved current snapshot from your host, never from the county. An unapproved source shows an unavailable message. Only one county overlay is loaded at a time. Use Reload approved snapshot after an approval or rollback; an open map does not silently replace its dataset. Zoom to overlay is optional and does not change saved map settings. Snapshot dates are displayed in the configured application time convention, without browser timezone conversion.

Approval makes minimal county reference geometry available to all authenticated users with mapping.view, independently of their operational agency scope. The public splash page has no access. Existing incident/facility/assessment scope is unchanged. Ensure the publisher permits that audience before approval. Pausing source downloads does not withdraw the already-approved snapshot.

For this first overlay version, snapshots above 5,000 features or 10 MiB are refused in full with a visible message, not silently truncated. Large parcel datasets may exceed this limit; scalable viewport/tiled rendering is follow-up. Their full protected administrative GeoJSON download remains available. Displaying local geometry does not make the external basemap or map library available without an internet connection.

### Import bounds

- One outbound request globally per minute; at most 50 features per batch.
- HTTPS, fixed catalog, public IPv4 DNS validation and pinning, no redirects, no proxy, TLS verification, 5-second connection and 12-second transfer limits. OS DNS resolution timing remains host-dependent.
- Maximum response 8 MiB, feature 2 MiB/100,000 vertices, inventory 50,000 IDs, snapshot 100 MiB, total feature payload 500 MiB, and 10 retained runs per source. Database indexes and metadata require additional space.
- Progress and feature batches commit atomically; concurrent workers and administrative mutations use a database advisory lock.
- Failed batches retain progress and back off. After five consecutive failures, inspect status/logs and use Resume retries. A changed inventory or source metadata requires cancellation and a new run. Disable a source to pause its downloads.
- No automatic deletion. Cancelled runs still count toward retention. Mapping 1.9.0-alpha adds an explicit **Delete obsolete snapshot** action for completed or cancelled runs. The active snapshot and the one-step rollback snapshot are protected, and unfinished imports must be cancelled first. The action removes only the selected locally stored county snapshot and its feature geometry; it does not modify incidents, facilities, assessments, or county source data. Deletion is permanent and audit logged.
- Rechecked IDs and available last-edit metadata help detect changes, but the county does not provide a guaranteed transactional snapshot here. An unchanged ID inventory does not prove all geometry remained unchanged during transfer. Review the dataset before operational reliance. Source IDs can change during republishing.

The implementation uses the ArcGIS [map-layer query interface](https://developers.arcgis.com/rest/services-reference/enterprise/query-map-service-layer/) with an ID inventory and bounded object-ID batches requesting WGS84 GeoJSON. It does not scrape the viewer or request access to protected services.

## Hosted acceptance required

Local PHP lint and disposable MySQL tests use simulated responses. They do not establish county permission, live collection compatibility, real geometry completeness, hosted scheduling, or browser acceptance. No bulk county download was performed during development.

Verify navigation/permissions, saving a disabled source, confirmation and CSRF behavior, one permitted small layer import, repeated-click throttling, pause/resume, download completeness, review/approval, unchanged current data during refresh, rollback after a second approved snapshot, and cron/pseudo-cron behavior. Confirm county service failure preserves the last approved dataset. Check displayed dates against the configured timezone. Keep this changelog entry ready for testing until those checks pass.

For overlays, verify Off by default, an approved small layer rendering, Zoom to overlay, Off clearing it, rapid selection changes not showing stale responses, absent/oversized snapshots showing a message, and the same current snapshot after reload/rollback. Confirm users without mapping.view cannot access the data endpoint. Check desktop/mobile rendering alongside existing operational markers. Local simulated checks are not browser or hosted acceptance.
