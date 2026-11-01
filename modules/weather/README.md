# Weather radar

Weather > Radar (`weather/radar`) is independent of Situation Dashboard tiles. It requires an active Weather module, configured-agency availability, and `weather.view` permission.

Configure sources under Module administration > Weather > Radar (`agency-admin/weather/radar`). The existing `agency_admin.manage` permission and configured-agency management access are required; saves verify CSRF and record an audit event. No source configuration appears on the common viewing page.

NWS Radar is the initial source. Administrators may configure up to ten public HTTPS sources from different providers, using a provider-supported embed URL, radar image, or website-only link. The first source is the default. Emptying all rows disables radar sources without disabling other Weather sections. Situation Dashboard sources are unchanged.

Settings use the existing `weather_agency_settings` table, section `radar`, scoped to the configured agency. No schema migration is needed. The existing Weather workspace migration must already be applied.

Radar is online only: the browser contacts the selected provider; OPSHUB does not fetch, cache, archive, or certify radar imagery. Provider timestamps and attribution remain in their view. Provider embedding restrictions, authentication, outages, and image updates remain under provider control. An Open provider link is always available. A blank embed is not evidence of clear weather. No credentials or private tokens belong in source URLs.

Reference: https://radar.weather.gov/ (NWS supports bookmarked views through its URL). Hosted acceptance should verify the selected providers, especially embedded playback, on the deployment hostname. Local layout tests use mocked provider content and do not establish provider acceptance.
