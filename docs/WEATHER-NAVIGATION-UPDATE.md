# Weather navigation and CoCoRaHS placeholder

Extract the package into the site root. No new database migration is required. Existing River Gauges foundation tables must be installed for river features.

Weather and Alerts is now named Weather. The Weather navigation groups Alerts, River Gauges and CoCoRaHS, showing only links the user can access. Each page has section links that wrap on smaller screens. CoCoRaHS is a planned-information page only: no provider calls, credentials or report submission.

River Gauges is retained as an optional Weather component to preserve station records, permissions, URLs and migration history. Its manifest now requires Weather. Enable Weather before activating River Gauges. To deactivate Weather through Modules, disable River Gauges first, as required by the existing dependency controls. With Weather unavailable, river routes, provider polling and manual administration cannot run. River data remains intact.

This package includes the recent saved-history graph and USGS historical import files so it can be installed over the first river foundation update. It does not remove or rename database tables or existing provider settings.

After upload: refresh, open Weather, check Alerts / River Gauges / CoCoRaHS, confirm existing gauges and graphs, then test permission-limited and disabled-module behavior. Hosted acceptance remains required.
