# Report printing follow-up — October 28, 2026

## Findings and fixes

Local Chrome PDF fixtures exposed two correctness defects in the shared print layout. A long unbroken identifier could force a table or narrative outside the printable width, silently clipping participating-agency columns or shrinking the entire report. A large Incident Volume chart group could push its content forward while leaving the section heading alone on a nearly empty page. Visual review also found the negative Bootstrap row margin crowding the Protected photos heading.

The update wraps long print content, uses readable 10-point report tables, gives incident participant columns explicit printable proportions, and gives evidence tables bounded fixed-width columns. Analytics panels flow vertically in print so long category lists can continue across pages with repeating table headers; charts still start on their own page. Photo-grid print margins no longer overlap the heading. Print heading keep-next behavior covers all heading levels. The analytics fallback text now says Authorized incident report, consistent with the single-agency direction.

These are presentation-only changes to the shared print layout, incident report table class and analytics report classes/text. Screen layout rules, routes, permissions, source records, evidence hashes, saved report content, module activation and databases are unchanged. There is no migration.

## Validation

- Nine real report-template scenarios in Letter and A4: short/long incidents, short/long SITREPs, long EOC, Weather evidence with forecast, bar/table analytics and damage-assessment photos. All data and portrait/landscape images are synthetic. No private configuration, operational records, external provider traffic or form submissions are used.
- 18 PDFs generated in isolated Chrome with local Bootstrap. Print controls are hidden, images load, and photo-grid geometry clears its heading. Actual core/module view resolution and the common print layout are used.
- 861 PDF extraction checks verify content retention, page margins, image bounds, no blank/footer-only pages, non-orphaned analytics section headings, separate SITREP evidence, separate protected photos, 40 activity entries, 35 analytics categories, 65 saved station readings and all 24 forecast periods. PDF text-flow extraction preserves wrapped neighboring table cells. Results are under outputs/report-pagination and are excluded from Git.
- Poppler raster inspection covered the reproduced clipping region, the corrected participant table, analytics heading/content, protected photo placement, SITREP evidence placement and A4 Weather tables. Short report and forecast behavior is included in the automated fixture inventory. These are local browser/PDF checks, not physical-printer acceptance.
- Twelve existing incident analytics print scenarios and twelve module view-boundary checks pass. Existing damage-assessment print permission checks pass. The old six-route print guard test was updated to follow the current EOC module routes/controllers/views; the six route gates and matching link guards pass without changing runtime permissions.
- Changed PHP/JavaScript/Python syntax and Git whitespace checks pass. No historical migration is edited and no release/changelog milestone is created.

## Reproduce

Run tools/dev/generate-report-test-images.py with Pillow, then tools/dev/render-report-pagination-fixtures.php, tools/dev/test-report-pagination.cjs and tools/dev/check-report-pagination.py. The fixture tools require local PHP, Chrome/Playwright and Python pdfplumber; their dependency paths follow the other local development scripts. Never point them at a hosted operational database. The PDF checker expects the nine fixture names in both paper sizes.

## Upload and acceptance boundary

Back up the site/database and upload the three-file update preserving paths. It contains no SQL, configuration, storage, .htaccess, generated PDFs or operational data. After upload, verify a normal incident printable report, a SITREP with saved evidence, an EOC report, Weather snapshot printing and the Incident Volume report. Check Letter/A4 print preview or saved PDF with the intended printer scaling and margin settings; actual browser/printer choices can alter pagination. Physical printing and independent permission-session acceptance remain separate. Do not infer a new complete security audit from these print checks.
