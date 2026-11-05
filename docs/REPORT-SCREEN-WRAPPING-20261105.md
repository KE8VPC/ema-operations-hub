# Printable report screen wrapping — November 5, 2026

The hosted mock incident report exposed whole-page horizontal scrolling around
its long identifier. Local long Incident and HazMat fixtures reproduced the
problem: wrapping and bounded participant columns existed only inside print
media rules, leaving the on-screen printable page wider than the viewport.

The shared print layout now applies text/cell wrapping, bounded table width and
fixed participant-table layout to screen viewing as well. Existing print-only
column proportions, fonts, page breaks, footers and image limits are retained.
No content is clipped or hidden to suppress overflow. Routes, permissions,
stored records, source evidence and database schemas are unchanged.

Validation used actual templates with synthetic data and local assets:

- 180 screen checks across 12 report scenarios at explicit 1366, 768 and 390
  pixel viewports passed, including exact viewport assertions, no whole-page
  horizontal overflow, loaded/in-bounds images and runtime checks. The first
  harness iteration incorrectly passed viewport options to context.newPage;
  it was corrected to setViewportSize before recording these results. Its
  early image-bound warnings were not established runtime image defects.
- All 24 Letter/A4 PDFs regenerated, and 1,174 content, margin, image,
  section-placement and pagination checks passed. Raster review of the long
  participant table and HazMat source table retained the earlier print layout.
  Mobile Incident and HazMat screen captures were also visually inspected.
- Twelve incident-print renderer cases, six report-route/link guards, PHP
  syntax and Git whitespace checks passed.

A pinned read-only SSH comparison confirmed hosted build 2026110409 and the
exact prior print-layout hash against the retained clean-install inventory.
The signed patch advances that baseline to 2026110501, replacing the shared
print layout and generated build identity only. There are no database updates.
No deployment, migration or record cleanup was performed by this build.

After installation, reload the populated mock report and check its long text
and participant table on screen. Native hosted populated print-preview/PDF
acceptance remains pending after the browser-control interruption. The existing
Test-classified incident ID 1 is retained for that continuation; this source
fix does not change it. Physical printer acceptance remains separate.

## Incident report actions near the heading

The operator requested moving Printable incident report and Situation reports
out of the lower incident sidebar. The existing report-action card now sits
directly below the incident heading and before administrative controls and the
Situation narrative. The NERIS readiness link moves with that same card when
its module and permission are available. Existing per-link permissions, module
guards, destinations and the printable report's separate-tab behavior are
unchanged. Buttons stack on phones and wrap into a row on wider screens.

The actual action fragment passed local layout checks at 1366, 768 and 390
pixels: each link occurs once, precedes the narrative and fits without page
overflow. PHP syntax and the existing report-route/link permission checks
passed. This is a synthetic fragment preview, not hosted interaction acceptance.

A fresh read-only comparison confirmed the host has advanced to build
2026110501 with expected report-layout and incident-detail hashes. The next
signed patch advances that baseline to 2026110502, replacing the incident-detail
view and generated build identity only. No database update is required, and
no runtime deployment was performed while preparing it.
