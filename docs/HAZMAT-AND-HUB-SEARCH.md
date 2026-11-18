# HazMat tools and OPSHUB search

For the October 29, 2026 local EPA List of Lists addition, see [Local regulatory catalog](HAZMAT-LOCAL-REGULATORY-CATALOG.md) for its edition, coverage, offline reader, source provenance and fixed reference exports. The notes below describe the earlier tools.

Built October 15, 2026. Local verification completed; hosted acceptance and MARPLOT desktop file exchange remain pending. No hosted deployment was performed.

## Install and permissions

1. Back up the site files and database, then extract the update ZIP into the site root with paths preserved.
2. Open Module administration. Detect HazMat, apply its `001_hazmat_permissions.sql` migration, then activate HazMat. The migration adds one permission and grants it to the existing Site Administrator and Agency Administrator role templates. It adds no operational tables and is safe to retry. Custom roles require an explicit `hazmat.view` grant.
3. Agency Administrators choose whether HazMat is available under Agency module availability. HazMat appears only when the module and permission are available in the current workspace.
4. To use local lookup, enable the existing NIOSH / safety references and ERG modules, apply their existing migrations, and import/verify the catalogs as usual. Grant `safety_references.view` and/or `erg.view`. HazMat does not enable dependencies or import catalogs automatically.
5. MARPLOT file exchange requires Operational Mapping and the relevant `mapping.view`, `mapping.import` or `mapping.export` permissions. Existing agency scope, import review and approval still apply.
6. Search is a core page at `/search`, shown after Home when at least one searchable category is available. No new Search permission or core migration is needed; each source retains its own viewing permission and module availability.

## What is local and what is external

- **Navigation:** HazMat is a direct main-navigation entry for NIOSH, ERG, CAMEO and MARPLOT. Document Library remains an independent module/entry, with type shortcuts for MOUs/agreements, forms, plans, policies, procedures and checklists. HazMat search includes accessible approved library documents and a library search shortcut; it does not grant additional document permissions. Existing standalone NIOSH/ERG links remain available if HazMat is unavailable.
- **NIOSH Pocket Guide:** local imported reference index and authorized detail pages are reused. The official CDC Pocket Guide is also linked separately. Local completeness depends on the installed catalogs and their verification status.
- **ERG:** existing edition-pinned material lookup supports chemical names, UN/NA numbers and guide numbers. Reference pages retain edition/source status and existing incident-link permissions. No new guidance text or isolation-distance calculation is generated.
- **CAMEO Chemicals:** opens the official NOAA website. Its chemical search and reactivity tools run there, not inside OPSHUB. No incident payload or query is automatically sent.
- **MARPLOT:** a separate desktop application. Its export menu offers DBZ, Shapefile (`.shp`) and KMZ; it does not offer KML in the shown export workflow. OPSHUB accepts KMZ archives containing one KML document (or a single `doc.kml`) through the staged map-import workflow, alongside KML and GeoJSON, and exports authorized map KML. MARPLOT's `doc.kml` may use a bare `<Document>` root; the importer wraps that fragment in OGC KML 2.2 before applying the normal geometry and coordinate checks. Shapefile import, native DBZ databases, live synchronization and plume modeling are not implemented. A local parse of the supplied MARPLOT KMZ produced four valid features; hosted review/approval remains to be checked. Validate geometry, coordinate reference, attributes, layer selection and agency visibility before approval; styling, folders, metadata and all desktop object types are not guaranteed to round-trip.
- All external links are fixed official URLs, open only on selection, and suppress the referrer. No external requests, scheduled jobs or credentials are added by this update.

## Search coverage and access

Search requires login and uses the configured installation agency, permissions and enabled modules. Legacy agency parameters cannot widen this scope. The page no longer queries or displays an agency selector; reference catalogs remain available through their own module/view permissions.

| Source | Matched fields | Visibility |
| --- | --- | --- |
| Incidents | Name and incident number | Existing agency/share and restricted-record checks; voided records excluded |
| Documents, policies and plans | Approved title, body, summary, tags and code | Existing Document Library organization scope and restricted permission; draft-only, deleted, archived and superseded records excluded |
| EOC activations | Name | Existing EOC agency scope; voided activations excluded |
| ERG | Chemical name, UN/NA number, guide number | Enabled material and edition, with module/view permission |
| NIOSH / safety references | Title, CAS number, keywords, analytes | Enabled record and catalog, with module/view permission |

A document undergoing modification is matched against its approved revision, not its unpublished working copy. Missing approved snapshots do not appear. Matching occurs before the 51-row query limit, so older matches beyond the library's 250-row display cap can be found. The page displays 50 matches per category. Build 2026111710 adds category-specific Previous/Next links that retain the search text and use the configured installation path. An all-category search starts on page one; continuing selects that category. Each page fetches at most 51 rows to detect another page, without a total-count query. Ordering includes a record-ID tie breaker. Pages are bounded to 1–1000; narrow a query that exceeds this limit. Empty later pages retain a Previous link. Changing the query or category starts at page one. Matching is read-through rather than a frozen snapshot, so new records or permission changes between requests can shift result positions. Legacy direct internal agency filters only narrow authorized data and omit global catalogs.

This is read-through search with prepared queries, not a separate public search index. There is no OCR or attachment-content indexing. Uploaded PDF/Word files, private notes, clinical records and other unsupported sources are not searched. Large installations may need measured query/index optimization later. Responses use private/no-store caching; record detail controllers recheck access when a result is opened.

## Verification

- 27 access, query and rendering checks passed with SQLite fixtures, including SQL syntax treated literally, cross-agency denials, active/revoked/expired sharing, restricted/void records, workspace switching, module/permission exclusions and approved revision matching beyond 250 records.
- 28 checks passed against disposable local MySQL 8.4 with native prepared statements, including retry-safe HazMat permission migration and admin-only template grants.
- 20 existing document approval checks passed after updating its stale module-registry test double. No production approval workflow changed.
- Core-only and all-module clean-schema checks passed: 110 core migrations, 18 selected extensions, 20 checks. Provider reference seeding that requires an installer account remains deferred by the existing test harness.
- Headless Chrome fragment previews passed at 1366 and 390 pixels with Bootstrap loaded, no horizontal overflow and no script errors. These are local fixtures, not the hosted login sessions.
- Hosted acceptance still needs Site/Agency/Viewer access checks, agency opt-out, direct-route denial, catalog searches and an actual KMZ import/review test using a MARPLOT export. Shapefile and native DBZ exchange remain unsupported. No live accounts or operational data were changed by these checks. This work is not the planned full security audit.

## Official sources checked October 15, 2026

- CDC/NIOSH: [Pocket Guide](https://www.cdc.gov/niosh/npg/default.html) and [official search](https://www.cdc.gov/niosh/npg/search.html).
- NOAA: [CAMEO Chemicals](https://cameochemicals.noaa.gov/).
- EPA: [MARPLOT software](https://www.epa.gov/cameo/marplot-software) and [geospatial sources](https://www.epa.gov/cameo/geospatial-data-sources-marplot).
- NOAA: [MARPLOT supported formats](https://cameo.noaa.gov/patch-11.21/m5.html). EPA's archived [MARPLOT release notes](https://19january2017snapshot.epa.gov/cameo/marplot-software) document KML import/export support; actual desktop round-trip acceptance remains pending.
- PHMSA and partner agencies: [Emergency Response Guidebook](https://www.phmsa.dot.gov/training/hazmat/erg/emergency-response-guidebook-erg).

These organizations own/publish the linked resources. No government endorsement or new redistribution of their software is implied. Existing locally imported catalogs retain their existing source attribution.

Navigation follow-up: 33 local checks passed for search, document visibility and the separate navigation entries; the earlier MySQL and clean-install checks cover the unchanged search SQL and schema. No migration is added by this navigation follow-up.

## Compact navigation and live CAMEO viewer - October 15, 2026

The sidebar uses 36-pixel minimum primary rows at standard desktop sizing, reduced header/separator spacing and a compact core search form instead of a separate Search row. Top navigation and mobile retain 44-pixel minimum targets. Current grouping, permissions, Document Library separation and keyboard focus indicators remain. Asset URL revision forces the updated navigation CSS to reload.

HazMat accepts four-digit UN/NA numbers, optionally prefixed UN or NA, and constructs a fixed NOAA report URL. The printable UN/NA datasheet loads only after explicit submission, in a titled lazy-loaded sandboxed iframe with no referrer. There is no arbitrary URL input for the CAMEO viewer. Open separately / print provides a fallback. External availability and framing policy can change; no local copy is made, and this content is not automatically included in an incident, SITREP, EOC record or OPSHUB printout. Name/CAS search and reactivity remain external. Local catalog imports and immutable chemical evidence remain future work.

## PubChem online lookup - October 21, 2026

The HazMat search form has a separate **Search PubChem online** action. Local HazMat searches do not call PubChem. After the user explicitly selects the PubChem action, OPSHUB sends only the chemical name or CAS search term to the fixed PubChem PUG REST compound-property endpoint over HTTPS. Returned CID, IUPAC name, molecular formula, molecular weight and InChIKey are displayed for that request only; they are not cached or saved. The lookup requires internet access from the OPSHUB server and PHP cURL. It is an identity/property lookup, not emergency response guidance or a Safety Data Sheet. No incident, agency or user content is sent to PubChem. PubChem provenance and contributor licensing vary by field/source; no bulk dataset is imported.

42 local SQLite access/input/rendering checks passed, including report URL validation and rejection of malformed/array/URL input. New navigation previews passed at desktop/phone widths in sidebar and top modes: 36-pixel desktop sidebar rows, at least 44 pixels elsewhere, no horizontal overflow. Existing search/HazMat previews passed. A separate headless Chrome instance loaded the actual public UN1017 report within the new sandbox successfully. These are local and public-provider checks, not hosted OPSHUB acceptance or a full security audit. No additional migration.

## Core search continuation - November 17, 2026

Build 2026111710 preserves the existing first-page helper defaults used by HazMat and Document Library. Pagination does not change source permissions, approved document visibility, restricted/void filtering or reference-catalog enablement. The core controller no longer calls the unused agency-list helper, avoiding its distinct-organization scans on every search. This is a focused core usability/performance change, not a new search index or a general security audit.

Acceptance: 106 SQLite and 107 native disposable MySQL 8.4 checks passed, including 106 accessible matches across three pages in each of the five sources with interleaved hidden rows, literal query handling, approved content, permission/module rechecks, invalid page rejection and escaped base-path-safe links. Seventy-six actual-controller HTML checks passed in local Chrome at desktop, tablet and phone widths; mobile rendering was inspected. Document policy (50), approval authority (20) and management visibility (14) regressions passed. The separate acknowledgment-report harness requires a staged full installation and was not exercised in this pass. Hosted search acceptance after installation remains separate. No database migration or external provider request is included.

Hosted follow-up, November 17: Chrome confirmed installed build 2026111710 after the verified signed-update sequence. Core search reached NIOSH pages of 50/50/41 results, retained category/query/base path in both directions, reset page on query changes and opened an existing reference detail. Page-zero and forged agency inputs displayed 422 and 403 respectively. Desktop/tablet/phone hosted overflow checks passed. This used the existing Admin session and does not establish separate-role or provider acceptance.
