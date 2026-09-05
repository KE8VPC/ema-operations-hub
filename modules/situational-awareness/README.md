# Situational Awareness Dashboard

Version 0.4.1-alpha builds on the MySQL-backed dashboard profiles, tiles, ordered HTTPS sources, independently configured refresh and rotation intervals, audited administration, activation controls, safe source-type rendering, and authenticated portal and wallboard routes. Authorized administrators can permanently delete an individual source after an explicit confirmation; the deletion retains its identifying metadata in the audit log and does not remove the parent tile or dashboard. Source freshness is calculated inside MySQL so PHP and database timezone differences cannot make a freshly tested source appear stale.

Source reliability controls add an optional exact/wildcard approved-domain policy, a configurable stale threshold, administrator-initiated server-side tests, persisted check status and response metadata, and visible wallboard fallback links. Server-side tests pin the validated public IPv4 destination for the request, reject local/private/reserved destinations, do not follow redirects, enforce TLS certificate verification, and never send application credentials. Browser load failures also expose a visible unavailable state instead of leaving a silent broken tile.

Wallboard tiles can be enlarged without navigating or reloading. Image and non-interactive tile space responds to click or tap; every tile also has an explicit button for video and iframe compatibility. A second click, the Return to wallboard button, or Escape restores the grid. Source rotation pauses for the enlarged tile and resumes after return.

Supported source types in this milestone are public HTTPS images, videos, sandboxed embedded pages, and external links. Provider embedding policies still apply. Credentials, private tokens, sensitive parameters, and unapproved sources must not be entered. The first active source is displayed initially; additional active sources rotate in configured order.

Version 0.4.0-alpha also supports a profile-selectable Internal Weather & Alerts tile. It reads stored NWS data through the active Weather and Alerts module, requires the viewer to hold `weather_alerts.view`, and displays explicit active, normal, stale, unavailable, or restricted states. It does not use an external source URL or trigger any operational or outbound-notification action. External sources attached to a tile are retained but hidden while that tile uses the internal weather type.

The planned rendering behavior is informed by the separately reviewed MIT-licensed HamDashboard project and the existing standalone operational dashboard. No HamDashboard source code is included in this foundation milestone. Any later adapted code must retain the applicable upstream license and copyright notices.

The standalone `/dashboard/v3/` installation remains independent and must not be replaced or redirected until the native module completes hosted acceptance. This milestone does not import or modify its configuration.
