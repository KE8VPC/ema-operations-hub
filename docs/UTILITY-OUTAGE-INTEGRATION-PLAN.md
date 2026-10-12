# Utility outages: future OPSHUB integration and SitRep tile

Earmarked October 12, 2026 at the user's request. **Planning only; OPSHUB implementation has not started.** Independent sample: `outputs/utilities-outage-demo/` (ignored local output, not a runtime dependency).

## Verified source registry

Public map feeds retrieved successfully without authentication during the October 12 sample. These are undocumented endpoints; accessibility does not establish supported API service or republication permission.

| Provider | Exact feed | Auglaize extraction |
| --- | --- | --- |
| AES Ohio | `https://myprofile.aes-ohio.com/DATA/DPLOMSDATA.xml` | XML `Counties`: `County=AUGLAIZE`, `TotOut`. Provider timestamp `Message/Outageat`, Eastern wall time. County served count absent. Filter `Markers` by explicit `COUNTY`; fields include incident ID, affected customers, coordinates, start time and restoration estimate. |
| Midwest Electric | `https://outagemap-data.cloud.coop/midwestrec/Hosted_Outage_Map/summary.json` | `regionDataSets`: dataset `id=County-web`, region `id=Auglaize`, fields `numberOut`, `numberServed`. `lastUpdate` is epoch milliseconds. |
| Pioneer Electric Cooperative, Ohio | `https://outagemap-data.cloud.coop/pioneerec/Hosted_Outage_Map/summary.json` | `regionDataSets`: dataset `id=oms-web`, region `id=Auglaize`, fields `numberOut`, `numberServed`. `lastUpdate` is epoch milliseconds. |

Official maps: [AES](https://myprofile.aes-ohio.com/Outages/Outages.html), [Midwest](https://midwestrec.outagemap.coop/), [Pioneer](https://pioneerec.outagemap.coop/). Cooperative configuration feeds use the same directory with `config.json` instead of `summary.json`.

County adapters and local live retrieval verified. Active-outage/long-running acceptance remains; cooperative populated incident schemas and geographic attribution remain unvalidated.

## Reserved for further investigation

- **AEP Ohio:** [map](https://outagemap.aepohio.com/). Verified discovery endpoint: `https://kubra.io/stormcenter/api/v1/stormcenters/9c0735d8-b721-4dce-b80b-558e98ce1083/views/9b2feb80-69f8-4035-925e-f2acbcf1728e/currentState`. Returns update time and changing generation/region references. County extraction still needs validation; never hardcode transient generation URLs.
- **Mid-Ohio Energy:** [official site](https://www.midohioenergy.com/) links to `https://www.ismymeteron.com/`. The map reads `/Home/UpdatePushpin` by POST; the read returned HTTP 200 with `<NewDataSet />`. Provider context, populated schema and county filtering need validation.
- **Municipal gaps:** Wapakoneta, St. Marys, Minster, New Bremen, New Knoxville and Waynesfield. No public structured outage feeds identified. Future approved adapters or utility-confirmed manual observations must identify source, observer, observation time and expiry separately from automatic readings.
- **Territory overlays:** [PUCO/ODOT ArcGIS](https://tims.dot.state.oh.us/ags/rest/services/Boundaries/PUCO_Electric_Service_Areas/MapServer/0), JSON/GeoJSON boundaries only; not live outages.
- **Optional aggregator:** [PowerOutage.us API](https://poweroutage.us/use-our-data); confirm licensing, pricing and Auglaize coverage. Free emergency-management dashboard access does not establish free API access.
- Resolve inconsistent third-party county listings for Darke Rural Electric and any Celina boundary service before adding them.

## Optional SitRep dashboard tile

Proposed **Utility outages** tile, suggested key `utility_outages` (design reservation only), using the existing internal operational-tile framework for Situational Awareness / SitRep dashboard profiles and wallboards. Initial county: **Auglaize, Ohio, FIPS 39011**. Other counties require validated identifiers and coverage.

User-selected default: **15-minute / 900-second collection**. Use scheduled server-side retrieval and stored readings. Tiles read the cache; opening or refreshing a dashboard must not trigger separate upstream requests per viewer. Administrator refresh may request a throttled batch with overlap protection.

Display:

- **Reported customers out — partial coverage**, summing fresh successful explicit county records only.
- Provider breakdown, fresh sources / enabled sources, source timestamps, retrieval time and next collection.
- Fresh, stale, cached, unavailable and unknown states; official map links and municipal coverage gaps.
- Optional saved-observation trend, with gaps when fresh-provider membership changes.

Start with a configurable **30-minute stale threshold**. Keep observation and retrieval timestamps distinct. Missing/duplicate county records, malformed data, failures, stale readings, disabled sources and implausible future timestamps never become zero. Retain labeled last-known values but exclude them from the fresh total. No fresh feeds means **Unknown**. Display the installation's configured timezone; resolve/document AES's ambiguous repeated fall-back hour before acceptance.

Customers are accounts/meters, not people. No complete county outage percentage without verified coverage and denominator. Do not assign cooperative utility-wide incidents to Auglaize using ZIPs or approximate markers. Future mapping needs validated geographic semantics and coordinate systems. Restoration times are estimates.

## Saved report boundary

The tile shows current situational context. It must not silently change saved SITREP text, reporting-period totals, revisions, approval or printed content. Future incorporation requires an explicit author action and a saved snapshot containing the selected reading, coverage statement, provider timestamps and provenance. Later live updates must not rewrite that snapshot.

## Implementation gates

- Optional module/profile enablement and view/manage permissions through existing internal-tile conventions; repeat access checks on endpoints. Do not activate collection automatically on existing installations.
- Reuse approved-domain, public-address/DNS checks, TLS verification, redirect blocking, bounded timeouts/response sizes, safe XML parsing, escaped text and credential-free provider requests. Log bounded failures server-side; hide raw exceptions from ordinary viewers.
- Normalize provider/county identifiers, nullable counts, observation/fetch/attempt times, status and adapter version. Keep collection history/cache separate from agency operational records and report revisions.
- Validate missing/duplicate records, stale/future observations, failures, independent-source success, scheduling, concurrent viewers, throttling, trend gaps, permissions, module-off behavior, subfolder URLs, mobile/wallboard layout and unchanged report snapshots.
- Complete live active-outage, hosted scheduler, long-running collection, schema stability and applicable reuse-permission acceptance. Seven synthetic sample checks and local live/browser success do not complete those gates.

No runtime feature, tile selector, migration, version bump, provider activation, deployment or milestone changelog is introduced by this planning record.
