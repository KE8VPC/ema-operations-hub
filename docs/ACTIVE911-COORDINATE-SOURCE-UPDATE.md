# Active911 map location source

Extract this cumulative routing patch into the existing site root and apply module migration **016_coordinate_source_preference.sql** through System Updates. Apply it before running Active911 imports or saved-call rechecks. Migration 015 is included for installations that missed the earlier routing patch.

Existing connections default to structured Active911 coordinates. Open the connection's **Map location** section and select **LATITUDE / LONGITUDE written in dispatch details** if that is the reliable source for your feed. Saving does not modify credentials, routing rules or existing incidents. The selected preference is included in configuration backups.

Both sources are retained in the saved normalized call. A preferred valid pair is selected; the other source is used when the preferred pair is missing or invalid. Repeated identical detail values are accepted. Multiple differing detail values are ambiguous and are not used as a single location. A separation of at least 500 metres produces a review warning, not automatic rejection: an out-of-jurisdiction mutual-aid location can be legitimate.

For an existing call, use **Recheck routing** after saving the preference. The recheck refreshes the call's selected coordinates without contacting Active911. The call review displays both sources. An incident manager with incident-update and CAD-review permissions can then use **Apply reviewed map location** on a linked incident. The change is recorded and does not alter its address, reports, or other incident fields. Viewer access does not allow location changes.

The supplied intersection example contains structured coordinates 40.19845200, -84.28584680 and details coordinates 40.49520825, -84.3772546. Local tests verify selection and preservation of both sources; they do not independently establish the true physical location.

Validation: 15 coordinate selection/conflict/ambiguity checks, 8 reviewed-application/access checks against disposable MySQL temporary tables, prior routing/settings checks, PHP syntax, and package hashes. Hosted acceptance is pending.

Agency-specific NERIS drafts already exist on shared incidents. This update does not change agency report creation. Remaining Active911 work includes clear agency participation/report ownership, unit-to-agency ranges and exact mappings, outside-agency documentation, and explicit structured unit-time prefilling. Shorthand ACK/ONS extraction remains excluded.
