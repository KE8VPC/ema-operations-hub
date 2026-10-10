# Combined Core Refresh module recovery

## NERIS

Activate NERIS Reporting, then open the incident's agency response. Site Administrators can reach responses for inactive agencies, including existing response owners linked to that incident. Agency-user boundaries remain unchanged.

Correct the agency facts through the existing pages and save. Changes return the draft to Draft and clear prior validation and approval timestamps. Historical snapshots and local-review history remain; earlier preparation/review state cannot represent the corrected draft as current. Run completeness validation and local review again when ready. No external NERIS submission is added by this update.

NERIS context, creation and invalidation routines reject use while the module is disabled.

## Agency maps

Activate Operational Mapping. Open Agency maps, choose a map, then use Edit or Review deletion. Site Administrators can edit maps owned by inactive agencies; the owner cannot be changed through ordinary editing.

Review deletion shows the owner and counts of map features, reference links, shares, import records/rows and local activity history. Enter a reason and type DELETE. A changed map requires another review. Unknown dependencies and imports in another map that point at these features block deletion.

Deletion permanently removes the map's own features, imports, sharing, reference links and map activity. The separate system audit records the reason. Incidents, original referenced map features, GIS snapshots, other maps and external content remain. Saved links stop working. Database failure rolls back all changes.

## Damage assessments

Existing delete and restore controls remain the supported recovery path. Site Administrators can use lifecycle access for an incident owned by an inactive agency. Deleted assessments are hidden from the ordinary list and available through the existing deleted-record view. This update does not physically purge photos, assessments or external Google Sheets copies.

## Weather settings

Existing settings allow the administrator to correct monitored areas and publication choices. The controller rejects use while Weather and Alerts is disabled. This update does not reset alert history or make a provider request during testing.

## Installation and acceptance

Extract the cumulative update ZIP into the site root. No new migration is required. Existing module schemas remain required. Thirty-five local database/scope/module checks and ten existing static map checks passed. Hosted multi-account/mobile acceptance remains pending.
