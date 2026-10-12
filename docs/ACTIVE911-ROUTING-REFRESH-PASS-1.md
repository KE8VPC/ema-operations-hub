# Active911 routing refresh: first pass

Extract this patch into the existing site root. Apply Active911 module migration **015_description_routing_choices.sql** in System Updates before saving the new match types. Existing rules remain in place.

Agency and Site Administrators can choose the provider agency, WS value, a standalone bracketed dispatch label, an individual dispatched unit, or a phrase in the description. Unit matching examines each comma-separated identifier; it does not infer ownership by a number range. A bracketed label matches a standalone heading such as [TEAM_A], not a timestamp or a label embedded in a sentence. Phrase matches are case-insensitive text matches, not call-type classification rules.

Specific rules run in ascending order; the first match wins. Known-label defaults follow. An explicit All other calls rule now precedes the connection owner default. Review existing fallback rules because they will now take effect on agency-owned connections too.

Distinct provider alert IDs no longer merge merely because they share a CAD/run number. Repeated imports of the same alert still update its record. This prevents future merges; it does not reconstruct old merged records or create separate reporting drafts for each agency.

Shorthand ACK/ONS extraction is excluded. Separate agency reporting, visual reordering, editable known-label entries, unit ranges, outside-agency records, structured unit response times, and coordinate-source handling remain pending.

Local evidence: 19 identity checks, 18 routing checks, PHP syntax checks, and a repeat/preservation test of migration 015 using a temporary MySQL table. Hosted acceptance remains pending. Check a saved WS call, a bracketed label, a unit list, and an unmatched call after upload; review the recorded routing explanation. No provider token logic changed.
