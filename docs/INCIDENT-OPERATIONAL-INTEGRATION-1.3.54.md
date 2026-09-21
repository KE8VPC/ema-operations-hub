# Incident operational integration — Core 1.3.54

Core 1.3.54 and Operational Mapping 1.20.0-alpha complete the first incident-detail integration milestone without adding a database migration. The incident page reuses the existing permission-filtered mapping endpoint and displays the recorded incident location or a clearly labeled owning-agency primary-facility fallback, incident-linked operational features, authorized damage assessments, and active NWS alert polygons that contain the displayed location.

The same cumulative candidate also adds a provider-neutral unified CLI dispatcher for enabled and due background jobs. See `docs/UNIFIED-SCHEDULED-JOBS.md`. It does not install software releases or apply database migrations.

## Security and behavior boundaries

- The panel requires both incident-view and mapping-view access. Its endpoint independently rechecks current incident access and restricted-record scope.
- Incident-linked features retain their collection, organization, visibility, and incident access checks. Damage assessments retain their module and incident permissions.
- Weather appears only when Weather and Alerts is enabled, the viewer has weather-alert access, valid unexpired polygon data exists, and the displayed incident point falls within the polygon. Delayed synchronization is disclosed and does not create or change an incident.
- An owning-agency primary facility is an approximate continuity marker only. It is labeled approximate on screen and in print and never becomes the incident's stored coordinates.
- The printable report contains a map-context summary, not a remote map image. This avoids hiding operational context when basemap tiles or browser printing are unavailable.
- No map, weather, assessment, facility, or road-closure visibility grants incident access. The integration does not modify incident ownership, sharing, classification, status, narrative, or location.

## Hosted acceptance

1. Upload the cumulative package. No Core or module migration is expected.
2. Confirm Core 1.3.54 and Operational Mapping 1.20.0-alpha.
3. Open an incident with coordinates and confirm its marker, recorded-location label, full-map link, and printable coordinate/context summary.
4. Open an incident without coordinates whose owning organization has a visible mapped primary facility. Confirm the marker and print summary explicitly say approximate and do not write coordinates into the incident.
5. Link an authorized road closure or other operational feature and a located damage assessment to a test incident. Confirm both appear and unrelated incident records do not.
6. With an active polygon weather alert containing the incident point, confirm the polygon and alert summary appear. Confirm a non-containing or expired alert does not appear.
7. Test an account without mapping permission, a shared incident with view access, and a restricted incident account without restricted access. Confirm the panel follows the existing authorization boundary and direct panel requests cannot expose hidden coordinates or features.
8. Disable Operational Mapping and confirm the incident page and printable report continue without a map error.

## Release status

Released September 21, 2026 after hosted acceptance of the incident-detail mapping, printable context, permission boundaries, module-disabled fallback, and unified scheduled-job dispatcher. Migration `069_incident_operational_integration_milestone.sql` publishes the accepted milestone without changing operational tables or settings.
