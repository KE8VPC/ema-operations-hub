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
