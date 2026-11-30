# Report printing follow-up — October 28, 2026

## November 30 — empty SITREP regression coverage

The existing template generator produced an empty SITREP, but the screen and PDF runners omitted it. Both now exercise all thirteen report fixtures. The PDF checker enumerates the expected filenames explicitly, so an unrelated old PDF in the output directory cannot satisfy or disrupt the suite. Missing expected PDFs still fail.

Current-source validation passed 213 screen checks at desktop/tablet/phone widths and 1,228 PDF content, margin, image and pagination checks across 26 Letter/A4 files. The empty SITREP retains all eight narrative labels and their explicit None recorded wording, has no evidence section, and passes the same blank/footer-only page and margin guards. Required metadata and missing-value fields can span multiple pages; no arbitrary one-page limit or removal of unknown information is imposed.

This increment changes development checks only. Generated reports contain synthetic data and intercepted local assets. It does not establish native Chrome print-preview, physical printing, hosted protected-photo export or fresh visual review of every generated page. No runtime patch, schema change or signed application release is required.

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

## Hosted upload verification — October 28, 2026

Authenticated Chrome checks after operator upload confirmed the new participant-table class and shared print CSS on test incident 2, with the saved manual mutual-aid participant retained. SITREP 1 renders its Evidence and attachments section with a page-start class. EOC 1 renders with the updated print rules. Weather snapshot 7 retains seven station graphs and its separately labeled forecast, and loads the bounded evidence-table rules. The Incident Volume printable Pie report renders four updated chart panels, a page-start chart heading and the print flow rules, and omits the incident detail listing. Normal report-page rendering was visually inspected; no unexpected error page appeared.

These checks verify uploaded templates, content and print-style presence. The actual hosted Chrome print dialog, physical printer scaling and damage-assessment photo printing were not exercised during this browser run; use the separate local Letter/A4 synthetic PDF results for bounded pagination evidence. No report, setting or record was saved, and no print job or provider refresh was requested. No additional upload or migration is needed for this verification record.

## Follow-up — November 5, 2026

The current source generated 24 synthetic PDFs from 12 actual-template scenarios
in Letter and A4, now including observed-only Weather, forecast-only Weather
and fixed HazMat evidence. The PDF checker passed 1,174 content, margin, image,
section-placement and pagination checks. Twelve incident-print scenarios and
the six report-route/link permission guards also passed. Visual inspection of
six rasterized pages covered long participant identifiers/tables, SITREP
evidence starting on a new page, protected portrait/landscape photos, analytics
charts, the separately identified Weather forecast and fixed HazMat source
fields. No clipping, photo-heading overlap or new defect was found in those
inspected pages. Generated fixtures remain excluded from Git.

The initial hosted navigation was unauthenticated; after operator passkey
sign-in, Chrome showed the administrator Reports page and successfully loaded
Incident volume and response times and its printable Pie report. The period
October 7 through November 5 contained zero accessible incidents. Native Chrome
print preview finished generating two pages: summary on the first page and
the chart-section heading/no-data breakdowns on the second, with numbered
footers. No print job or hosted PDF save was submitted. This closes only the
empty-report preview check; populated hosted incident/SITREP/EOC/Weather/photo
pagination and physical printing remain unverified.

The operator reported a frozen login transition. An extension page-read attempt
timed out, but native observation subsequently showed successful authenticated
navigation, and extension reads/navigation then worked. No passkey request was
repeated and no credential/security setting was changed. These observations do
not identify the cause of the delay. Native interaction was paused when Chrome
reported user activity; report preview was not deliberately saved or printed.

### Populated hosted incident prepared for preview

Using the operator's prior authorization for mock agency/incident data, created
incident ID 1, **TEST ONLY — Hosted report pagination — 2026-11-05**, in the
configured Test agency. It is classified **Test**, status Draft, type Exercise,
priority Low, with no entered coordinates or real event. A fictional manual
mutual-aid participant and a clearly marked test activity entry were added.
Manual participation creates no account or installation access. Before creation,
the administrator Email delivery page showed outbound email and visitor-triggered
delivery disabled, with an empty queue; no email settings were changed.

The printable incident page rendered the Test classification, all 16 synthetic
narrative sections, the long unbroken identifier and final narrative marker,
participant table and final activity marker without an application error.
The Weather evidence library was empty, so no existing snapshot was linked or
modified. A local verification screenshot was retained outside Git.

The Print report request timed out while Chrome was in use in another tab.
Populated native print preview/page breaks remain pending. The operator was
asked to resolve any open print preview and leave the OPSHUB report tab active
before another request. The test incident and fictional participant are retained
for continuation; no record was deleted or voided, and no print job was sent.

### Activity-column follow-up — November 5, 2026

Authenticated Chrome confirmed that the printable-report and Situation reports actions appear immediately below the incident heading. The populated report still loads its synthetic narrative, participant and activity content. A new print-button attempt timed out; native inspection did not confirm an opened preview, so no second print action or print job was submitted.

The operator supplied a screenshot showing the activity table's Author heading split into “Autho” and “r”. Its automatic table layout let long activity text squeeze the rightmost column. The focused fix gives this table a fixed layout with 20% Time, 18% Type, 42% Entry and 20% Author, shared by screen and print. Long values continue wrapping within their own cells; no report content or permissions change. The long fixture now includes an unbroken activity identifier. Local desktop/tablet/phone checks explicitly verify that the Author heading stays on one line and retains its column share; Letter/A4 generation checks the same rules. Hosted acceptance of this patch remains pending.

Validation passed: 198 screen checks at 1366/768/390 pixels, 24 regenerated Letter/A4 PDFs with 1,180 content/margin/pagination checks, targeted activity-column print assertions, PHP syntax and six report permission/link guard checks. Visual review of the 390-pixel activity table and the Letter PDF activity section confirmed a readable Author heading and preserved author names. Signed build 2026110505 targets the read-only-confirmed 2026110504 baseline and changes the incident template, shared print layout and build identity only, with zero database updates. Generated images/PDFs remain outside Git.
