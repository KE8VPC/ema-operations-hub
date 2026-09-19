# Incident Summary tile - Situational Awareness 0.5.0-alpha

Upload this overlay to the current Core 1.3.42 application root, preserving paths. Back up overwritten files. No database migration is required: the existing tile_type VARCHAR column stores the four validated summary variants. If the module is already active, refresh Modules to check version 0.5.0-alpha; do not rerun old migrations.

In Administration > Situation Dashboard Settings, select a profile. Add a tile with a title such as Incident Summary, choose Incident Summary - Today (or This month, This year, All time), set a position and refresh interval, then Add tile. No external source URL is needed. Rotation and fit are ignored for internal incident tiles. The tile appears in the ordinary dashboard and full-screen wallboard. Existing tiles can switch types using Save; attached external sources are retained but not displayed.

Active means the configured incident status has is_closed=0 and includes every opening date. Total uses opened_at within the selected calendar period, using the database session clock configured by the application. Voided incidents are excluded. Agency memberships/shares and restricted-record access follow the existing incident rules; counts are not limited to the incident directory's 250-row display limit. The link opens the general authorized incident list, not a date-filtered result.

Each refresh rechecks access on the server. Network failures, expired sessions or unavailable data clear displayed values to dashes. The initial and refreshed counts do not publish operational data on the public home page. On shared wallboard displays, use an appropriately scoped viewing account.

Local evidence: 11 isolated service tests with database doubles and PHP syntax validation. Hosted SQL execution, timezone boundaries, real multi-agency/restricted permissions, refresh/expiry and responsive appearance require acceptance after upload. Compare Today totals and active counts with known sample incidents, test all four periods, a viewer lacking incident access, and a restricted agency viewer. Confirm external/weather tiles and wallboard enlargement still work.

Release state: ready for hosted testing, not accepted. No changelog database entry seeded in this overlay. Browser-updater prototypes and audio changes are excluded.
