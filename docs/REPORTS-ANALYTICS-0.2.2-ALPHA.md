# Reports and Analytics 0.2.2-alpha — accepted 2026-09-23

This corrective update replaces the print-only pie renderer's clipped thick SVG strokes with true wedge-shaped SVG paths. Pie charts now remain circular in Chrome print preview and saved PDF output, including reports with a single category representing 100 percent.

Donut, bar, table, report filtering, status totals, and incident data are unchanged. No database migration or milestone changelog entry is required.

## Acceptance

1. Confirm Reports and Analytics shows version `0.2.2-alpha` with zero pending migrations.
2. Select Pie and open Print selected chart style.
3. Confirm all four charts are circular rather than square.
4. Confirm a one-category 100-percent chart is a solid circle.
5. Confirm the chart legends still match the interactive report totals.

Hosted acceptance confirmed the corrected circular pie rendering and matching legends.
