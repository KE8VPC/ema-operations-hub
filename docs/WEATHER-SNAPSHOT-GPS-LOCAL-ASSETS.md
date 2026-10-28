# Optional forecasts, incident GPS and local Bootstrap

## Weather snapshot forecast selection

New Wind and conditions snapshots exclude forecasts by default. Under Save wind evidence for reports, choose **Include forecast** to include the saved NWS hourly forecast in a distinct, labeled section. The copy preserves source, issue/retrieval timestamps, location and each forecast valid time; forecasts older than six hours at capture carry a warning. Capturing a snapshot does not request new provider data. If inclusion is selected without a saved forecast, saving fails clearly instead of silently omitting it. A forecast-only snapshot requires explicit inclusion.

Observation rows and station graphs remain separate. The selection and data are frozen in snapshot JSON and used by the library view, printable views and incident/SITREP/EOC evidence rendering. Existing snapshots and their hashes are never rewritten; older mixed-row snapshots retain their original rendering. No database migration is required.

## Incident creation and editing: Use my location

The creation and edit forms offer **Use my location** beside editable latitude/longitude inputs. It requests browser geolocation only when clicked, over HTTPS. It asks for a fresh high-accuracy fix with a 12-second positioning timeout; actual device accuracy and permission behavior depend on the browser/device. It never starts background tracking or geocoding.

For empty unchanged coordinate fields, the result fills editable coordinates and reports accuracy. Existing entries, or entries changed while location is pending, are retained until the user explicitly chooses **Use these coordinates**. **Keep entered coordinates** discards the offered device result. Permission denial, timeout, unavailable positioning, insecure context and invalid results retain manual entry. No coordinates are submitted until the normal incident save. Accuracy is displayed for review; this pass does not add persisted GPS provenance fields. A device location may differ from the incident location. Existing incident coordinates remain protected by the same explicit replacement confirmation when editing.

## Bootstrap continuity

All eight layouts use local Bootstrap 5.3.8 assets: authenticated, guest, public, installer, print, embed, appearance preview and wallboard. JavaScript is bundled with Popper for existing dropdowns, collapses and dialogs. The first-run installer uses its detected folder path before installed configuration exists. The version is unchanged and existing pinned CSS/JS hashes were verified against the official npm package. License, source maps and build hashes accompany the local files. See THIRD-PARTY-NOTICES.md and tools/dev/vendor-bootstrap.py.

Bootstrap now works when public CDNs are unavailable; external maps, weather APIs, streams and other integrations still have their own connectivity requirements. Update and clean-install builders include only the explicitly allowed pinned Bootstrap distribution under their vendor rules.

## Upgrade and acceptance

Upload the combined file update into the existing application root after a backup. Preserve config/app.php, storage and server-only files. This build adds no schema migration or automatic polling, and does not change permissions or enable optional modules.

Local acceptance uses real PHP layout/form/report rendering, real snapshot storage/serialization/rendering with a SQLite SQL adapter, and isolated Chrome fixtures with external network requests blocked. GPS fixes/failures are simulated. Hosted upload acceptance, a real mobile GPS check, independent permission sessions and physical/long-report print acceptance remain separate. Do not infer real device accuracy or provider availability from the local fixtures.

## Hosted upload checks — October 26, 2026

Chrome confirmed the uploaded Bootstrap CSS and bundle load from the installation itself, and the Weather navigation expands. The incident creation form displayed a completed device-position result and accuracy status already in progress when verification began; no incident was saved and the agent did not initiate another location request. This does not establish phone GPS accuracy.

Two clearly labeled TEST ONLY snapshots were created: ID 6 excludes forecasts by default and retains all seven station charts; ID 7 explicitly includes the saved forecast in its own section with source, issue/retrieval times, valid times and the older-than-six-hours warning. Its printable view loads with local Bootstrap. No provider refresh was requested for either snapshot. These test snapshots remain in the library.

October 28 Chrome verification confirmed the edit-form GPS follow-up is uploaded: the existing test incident edit page shows Use my location and its instructions. No location was requested and no record was saved during that check. Independent permission sessions, phone GPS accuracy and physical/long-report print acceptance remain separate.
