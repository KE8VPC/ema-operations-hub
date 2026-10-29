# Baseline headers and migration maintenance — October 28, 2026

## Public header observation

A credential-free GET of the hosted login page returned 200 with nosniff, SAMEORIGIN framing, strict-origin-when-cross-origin referrers and camera/microphone disabled with same-origin geolocation. No CSP or HSTS header was present. HEAD returned an application 404 and was not used to infer the GET route's behavior. No settings were changed by the observation.

## Baseline CSP increment

Application bootstrap sends this policy before pseudo-cron/application routing:

`Content-Security-Policy: base-uri 'self'; object-src 'none'; frame-ancestors 'self'`

This blocks changing the document base to another origin, object/embed content and framing by another origin. It permits same-origin embedding and does not introduce script, style, image, media, frame-source, connection or form-action allowlists. Consequently this is a limited baseline, not comprehensive XSS prevention or an audit certification. The existing dedicated dashboard policy remains authoritative on its routes and contains these protections already. Earlier PHP CSP headers are appended to rather than relaxed; web-server policies can also apply.

Document PDF previews use iframes rather than object/embed. Local Chromium fixtures cover same-origin iframe content, an externally hosted test frame, inline/external scripts, styles, PDF response loading, rejected object/base changes and foreign-framing denial. All HTTP destinations are intercepted fictional origins; no credentials, device location or provider traffic are involved. These tests do not establish every installed plugin or phone PDF renderer's acceptance.

Four PHP emission/initialization checks and twelve isolated Chrome checks pass. Syntax checks pass. The two-file runtime update changes only app/bootstrap.php and adds app/Core/SecurityHeaders.php. No schema, session, permission, static assets, uploads, configuration or .htaccess is changed. The runtime helper is required alongside bootstrap: upload both files together. Hosted login, appearance iframe, Document Library PDF preview, maps, dashboard/wallboard and report acceptance follow upload.

## HSTS delegated to the hosting provider

The operator chose to leave HSTS to the hosting provider on October 28, 2026. OPSHUB will not emit, enable, disable or override an HSTS policy in this increment. The baseline CSP package is unchanged and contains no HSTS code. This closes the application-level decision; do not reopen it as an outstanding implementation task unless the operator changes direction.

The public GET observation above did not find an HSTS header at that time. Delegating its management is not evidence that the provider has enabled it. Existing enforced HTTPS and certificate management remain host responsibilities. Any later host policy must be verified separately; no provider setting was changed or certified here.

References: [MDN HSTS](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Strict-Transport-Security), [MDN CSP](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Content-Security-Policy), [MDN PDF/frame embedding](https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Structuring_content/General_embedding_technologies).

## Historical migrations and line endings

The read-only inventory tool records 262 tracked migrations and six groups of byte-identical SQL across distinct ledger identities. In particular, CoCoRaHS observations/station/snapshot SQL has copies in CoCoRaHS, Weather Alerts and Weather. Distinct `(module_id, migration)` ledger entries can refer to each path, and ModuleMigrator rejects missing or changed applied files. Deleting, renaming, renormalizing or rewriting these historical copies is therefore not a safe cosmetic cleanup.

All 262 migration files are retained without changes. Future component-specific schema changes should have one new source under the owning component's migrations (CoCoRaHS, River gauges, Wind or Alerts); the Weather parent already traverses component migrations through applyWithComponents. New Weather workspace/evidence schema belongs under Weather itself. Do not propagate a new component migration into historical parent/Alerts copies. A future consolidation would require an explicit compatibility resolver and acceptance against real historical ledgers, not removal by file hash.

The new .editorconfig guides future edits: LF for first-party text, CRLF for Windows launchers, with SQL, vendor and binary resources excluded from normalization. It does not rewrite existing files or alter .gitattributes. No broad reformatting or git renormalization was run. Existing migration checksum and vendor/SRI byte rules are preserved. Full normalization and dense-code formatting remain separate deliberate maintenance work.

Run `python tools/dev/inventory-migration-ownership.py` for an output-only inventory of raw hashes and line-ending counts. Its JSON remains under ignored outputs; it never changes SQL or database ledgers. No release/changelog milestone is created by this maintenance increment.
