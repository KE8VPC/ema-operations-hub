# OHGO traffic-data integration plan

## Purpose and current boundary

The Ohio Department of Transportation OHGO Public API is a suitable optional source for state-maintained traffic incidents, road closures, construction, work zones and detours. The first implementation will extend Operational Mapping without making OHGO a required service.

This document is a design and acceptance plan. No API account, API key, outbound request, scheduled job, database table, public endpoint or automatic incident action is created by this planning change.

Official references:

- Public API and version information: <https://publicapi.ohgo.com/>
- Authentication and resources: <https://publicapi.ohgo.com/docs/resources>
- Registration: <https://publicapi.ohgo.com/docs/registration>
- Incidents: <https://publicapi.ohgo.com/docs/v1/incidents>
- Construction: <https://publicapi.ohgo.com/docs/v1/construction>
- Terms and rate limits: <https://publicapi.ohgo.com/docs/terms-of-use>
- Error responses: <https://publicapi.ohgo.com/docs/error-messages>

## Phase 1: provider foundation

Add protected administrator settings for:

- enabled/disabled state, default disabled;
- encrypted API key with replace and remove actions, never a readable value;
- geographic scope and optional regional buffer;
- polling interval, constrained to a safe range;
- pseudo-cron participation, default disabled on installation;
- provider-record disappearance grace period; and
- internal preview layer visibility, independent from public publication.

The application sends the key only in the `Authorization: APIKEY ...` header to the fixed HTTPS host `publicapi.ohgo.com`. The key must be redacted from audit data, protected logs, exception messages, URLs and browser output. Requests use TLS verification, fixed-host validation, redirects disabled, bounded response size, connection and total timeouts, JSON type validation, and rate-limit-aware retry scheduling.

Store provider data separately from local operational records. The cache should retain the OHGO identifier, source type, normalized title and description, route/direction/status, event times, point and optional line geometry, payload hash, first/last seen times, provider update time, active/expired state and a bounded source payload or revision record when operationally justified. Never overwrite locally authored closures or incidents.

## Phase 2: map presentation

Add independent controls to Public Conditions Preview for:

- OHGO incidents and road closures;
- OHGO construction and work zones;
- locally entered authorized road closures; and
- current NWS weather alerts.

OHGO records may also be available on Incident and Damage when enabled, but remain off Search and Rescue by default. Every popup and list item identifies Ohio Department of Transportation / OHGO as the source and shows the provider time, local last-seen time and stale state. Map viewing reads only the local cache and never contacts OHGO.

The provider layer must use the existing configured default map extent when no records are visible. Geographic scope and authorization must be applied in SQL before records reach the page payload.

## Phase 3: reviewed operational linking

An authorized operator may later review an OHGO record and explicitly:

- link it to an existing incident;
- use selected public fields as a draft for a new local incident; or
- dismiss it from the review queue.

The action must preserve provider attribution and identity. It must not silently copy restricted geometry or grant incident access. OHGO records never trigger an incident, EOC activation, notification or public notice automatically.

## Public publication boundary

OHGO-sourced public display and locally authored closure publication are separate controls. Provider data may be eligible for public display only after an explicit administrator policy enables it. Locally authored closures still require the planned approval, public-safe text, verification, expiration and withdrawal workflow. Internal narratives, contacts, responder locations and restricted coordinates are never published through this integration.

Public presentation must state that provider coverage may not include every county, township or municipal road. Cached data shows a prominent stale warning after the configured threshold and an official-source link. A provider failure must preserve last-known data and return a controlled status rather than a visible application error.

## Later optional resources

After incident and construction acceptance, separately evaluate OHGO cameras, road-weather sensor sites, travel delays, dangerous slowdowns and digital signs. Each resource needs its own polling interval, storage limit, attribution, retention and public-display decision. Camera image rehosting is excluded until provider terms and operational need are explicitly reviewed.

## Acceptance gates

1. Register a non-production OHGO key and confirm current Swagger filters, pagination, geometry, timestamps, cache headers and rate-limit behavior.
2. Verify the key is encrypted at rest and absent from HTML, URLs, logs, audit metadata and exported diagnostics.
3. Exercise successful, empty, malformed, oversized, timeout, TLS, HTTP 401, 403, 429 and 5xx responses without a visible 500.
4. Confirm repeated payloads are unchanged, updated payloads produce one current record, and temporarily missing records respect the grace period.
5. Confirm map views make no direct OHGO requests and continue using cached data during an outage.
6. Test public/internal layer separation and restricted-location behavior with System Administrator, agency, operator and viewer accounts.
7. Confirm no provider record creates or publishes a local incident or closure without an explicit authorized action.

Hosted acceptance is required before describing the provider as operational. Local schema, fixtures or simulated responses do not prove OHGO connectivity or production rate-limit behavior.
