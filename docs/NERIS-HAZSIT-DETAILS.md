# Hazardous-situation details

Save a HAZSIT reporting type on the incident agency response, then open Hazardous-situation details. These are agency-level facts; each unit work remains on its own page.

Record an evacuation count and incident outcome. Enter zero if none were evacuated. Leave unknown draft information blank. Local completeness requires both fields and agency review.

Optional materials can be added individually, up to 25. Each entered material needs its name, DOT hazard class and a confirmed release decision for local completeness. Leave the list empty when no materials were recorded. Remove material removes the row when saved.

When a release occurred, optionally record estimated quantity, quantity unit, physical state, environment affected and cause. Unknown optional facts remain blank. Switching to No or an unknown release decision retains entered release facts in the draft while excluding them from active snapshot data. The current official released_into field is a single enum, despite its source UI hint saying Select all; the Hub follows the actual schema type.

Save after reviewing the agency facts. Saving resets local validation. A stale edit requires reopening the page. The draft is scoped to the incident and reporting agency. Removing all HAZSIT types retains its saved draft while making its active snapshot inactive. Unit entries and older snapshots remain unchanged.

This implements the current IncidentPayload hazsit_detail reference to HazsitPayload, including ChemicalPayload and ReleasePayload. It is local draft preparation and does not establish NERIS compliance or submit reports. Full official mapping, validation and hosted verification remain pending.

Source: official NERIS OpenAPI 1.5.1, retrieved October 7, 2026: https://api.neris.fsri.org/v1/openapi.json.
