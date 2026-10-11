# NERIS reporting locations

Built October 7, 2026 against the official OpenAPI 1.5.1 LocationPayload and CrossStreetPayload reference. The pinned excerpt records its source and checksum in modules/neris-reporting/data/location-reference-1.5.1.json.

Open an incident, choose NERIS report readiness, then Edit reporting location. Each reporting agency keeps its own reviewed location facts. The existing shared incident address is displayed for reference and remains independently editable on Edit incident.

Enter the street number as written, street name, road type, municipality, postal community, county, state, country and ZIP/postal code. Leading zeros and number suffixes are preserved. Township is saved as a separate Hub jurisdiction field; it is not silently substituted into an official NERIS municipality field. Additional building, room, rural marker and cross-street details can be expanded when needed. Blank means unknown. Coordinates must be entered as a pair; the Use existing incident coordinates button copies them only when requested.

Confirm the incident location after review. For dispatch, explicitly choose Not yet confirmed, Same as confirmed incident location, or Dispatch used a different location. A different dispatch location has its own fields and confirmation. Its draft values remain saved when switching choices. No address is automatically split, geocoded or inferred from provider text. No provider requests occur.

Saving resets local validation and protects against overwriting a location changed by another user. Older snapshots remain untouched. New local completeness checks require reviewed incident/dispatch location facts with a street, site, distance marker or coordinate pair. These are local usability checks, not full official address/schema validation. Aliases, full address refinements, structured geometry and external payload mapping remain future work.

Upload the package directly to the site root and apply Core 088_neris_location_details.sql in System Updates. Its statements follow the existing migration runner's one-command-per-line convention and check column existence before adding it. No historical location is automatically backfilled. Full hosted NERIS verification remains deferred until the reporting implementation is complete, as requested by the operator.
