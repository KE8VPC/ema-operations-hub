# Active911 API field inspector

Open Site Administration → Active911 / CAD settings → API field inspector. The tool requires a Site Administrator account plus Active911 manage and raw-data permissions. Agency admins cannot open it.

Read API sample uses an enabled, configured saved connection and its valid cached access token. It reads the authorized agency, the last 24 hours of alert summaries, and one or three distinct call details, for up to three or five GET requests. Each live response is limited to 2 MiB. It never exchanges or renews tokens, imports calls, creates incidents, changes routing, or changes connection status. A missing or expired cache requires the normal Save setup and Test connection workflow first. Provider errors and insufficient scopes are reported on the page.

Fields received shows JSON paths, observed value types, nonempty counts, representative values, current mappings and possible future fields. The current importer projection is shown separately from original provider data. Some fields may be absent, null or account-specific; sample availability does not establish report completeness. The inspection covers existing agency and alert endpoints, not new device or response endpoints. Additional scopes and implementation remain necessary for unit response times.

Inspect stored call reads existing normalized CAD payloads without an API request. Those payloads have already dropped fields the importer does not preserve; they are explicitly identified as normalized, not original provider responses.

Download inspection JSON saves a report containing credential-redacted responses, field observations and the normalized projection for development reference. Samples can contain personal call information. The report stays in the page until downloaded; there is no additional server-side response archive. Token, password, secret, credential, authorization, API-key and cookie fields are redacted. Credential query parameters are redacted from string URLs. Request authorization headers are never included.

Upload package contents directly into the site root and refresh Active911 settings. The inspector adds no database table or migration. Apply any earlier pending Active911 module migrations shown in Modules and plugins.
