# Utility Power Outages preview

This optional OPSHUB module gives each agency a saved outage map and county
readings from AES Ohio, Midwest Electric and Pioneer Electric. Providers use
public map feeds, not a contracted or guaranteed API. Upstream changes can
interrupt checks. The module retains the previous response and labels it
appropriately when a check fails.

## Setup

1. Upload the update ZIP into the site root.
2. Open System Updates and apply the Utility Power Outages module migration.
3. Enable Utility Power Outages at site level and for agencies using it.
4. Open Module administration, Utility outages. Site Administrators choose
   an agency; agency administrators work in their current agency workspace.
5. Check a provider to discover counties. Select the counties to monitor and
   save. There are no location defaults.
6. Use Check selected providers now to retrieve readings. For automatic
   checks, enable agency monitoring and the Utility outage feed checks
   scheduled job. Its default interval is 15 minutes. Hosting cron or
   visitor-triggered scheduling must be configured separately.
7. Add a Utility power outages dashboard tile and select the agency.

View and management permissions are separate. Existing system administrator
and agency administrator role templates receive these permissions when the
module migration runs. Grant view permission to other agency roles as needed.
The module works independently of Incidents and Weather.

## Meaning of the data

Totals are **partial coverage**, never a county-wide completeness claim.
Only current selected provider/county readings contribute to the total.
Missing, stale, failed and future-dated readings are unknown, rather than zero.
Source times are converted to the configured site timezone for display.
Shared provider caches are stored in UTC.

AES points are approximate locations and require the feed to identify a
selected county explicitly. Midwest and Pioneer county totals have official
map links; unverified utility-wide locations are not placed on the OPSHUB map.
MapLibre displays OpenStreetMap tiles and its required attribution.

Manual observations are agency-owned, have an expiry and can be marked
resolved. Managers can delete an invalid observation by typing DELETE. They are displayed separately and are not added to provider totals.
Manual records require coordinates, an information source and an observation
time. Records from another agency cannot be resolved by changing a form ID.

Saved county history is recorded by scheduled checks. Repeated identical
readings do not create duplicates. It is public provider data shared across
agency selections. Current provider readings can be downloaded as JSON.
Fixed snapshots can now be attached to incidents, draft SITREPs and EOC activations.
Automatic incident creation, notifications, public publication and historical
charts remain future work.

## Sources and notices

- AES Ohio: https://myprofile.aes-ohio.com/Outages/Outages.html
- Midwest Electric: https://midwestrec.outagemap.coop/
- Pioneer Electric: https://pioneerec.outagemap.coop/
- MapLibre: existing OPSHUB library and license notices apply.
- OpenStreetMap: https://www.openstreetmap.org/copyright

Provider feeds remain third-party data. Their accessibility does not establish
an API service agreement or permission for unrestricted redistribution.
Use the official maps for provider-specific information.

## Validation for this update

- 36 local fixture/MySQL checks passed for parsing, county matching, stale and missing readings, history deduplication, agency scope, manual records and view rendering.
- Clean core and full-module schema checks passed (20 checks; 17 extensions including this module). No fresh accounts or incident data were created.
- Optional Incidents checks passed (20 checks). Unified Weather regression checks passed (65) in a temporary copy with matching bytes for existing copied migration files; the current checkout has an unrelated LF/CRLF checksum mismatch. Old SQL files are not included in this patch.
- Direct read-only PHP requests returned county datasets for all three providers. No active outage, hosted cron or agency acceptance is implied.
- Desktop (1366 pixels) and phone (390 pixels) views rendered in headless Chrome without page errors or horizontal overflow.

Hosted acceptance remains: upload, apply the module migration, configure an agency, test its provider selection and manual reports, and verify scheduled checks and dashboard visibility with actual role accounts.

## Fixed reporting snapshots update

Apply `002_utility_reporting_snapshots.sql` through System Updates. On the outage map, open Saved report snapshots and save a titled copy of the currently stored readings. Include the optional provider count chart; manual reports remain separate. Snapshots never request fresh provider data. Check providers first if current data is needed.

Attach a snapshot to an authorized incident, draft SITREP or EOC activation owned by the same agency. SITREPs embed the data in their revision history and put it at the end of printable evidence. Returning a report to Draft is required to change attachments. Restricted evidence requires a restricted destination. The library provides a branded printable view and deletion with typed DELETE confirmation. Deleting the library copy preserves embedded SITREP copies; detach incident/EOC links first.

The Utility module is independent of Weather. Saved evidence already attached to a record remains displayable when the Utility module is disabled. No automatic incidents or email messages are generated by saving or attaching a snapshot.

Local validation: 58 fixture/MySQL checks cover the original module plus immutable copies, agency boundaries, restricted evidence, revisions, deletion protection, chart rendering and escaped manual notes. Hosted print and role acceptance remain after upload.
