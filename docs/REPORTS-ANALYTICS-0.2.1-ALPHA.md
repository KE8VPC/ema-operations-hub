# Reports and Analytics 0.2.1-alpha

Printable incident reports now use the chart style selected on the interactive report: horizontal bar, pie, donut, or table. The Print selected chart style link carries that choice into the print view while preserving the response-time summary and complete incident-detail table.

Print charts use inline, print-safe markup and require no external chart library. This update has no database migration and no milestone changelog entry.

## Acceptance

1. Confirm Reports and Analytics shows version `0.2.1-alpha`, zero pending migrations, and healthy status.
2. Run a report and select Pie.
3. Open Print selected chart style and confirm the print page identifies Pie and displays four pie breakdowns.
4. Repeat for Donut, Horizontal bar, and Table only.
5. Confirm the printed counts and percentages match the interactive report and that the incident-detail table remains present.
