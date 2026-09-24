# Reports and Analytics 0.3.1-alpha

Agency and Unit Activity now supports horizontal bar, pie, donut, and table-only presentations. The selected style is remembered in the browser and carried into a permission-protected printable report.

Single-organization results use configured organization logo and report information. True multi-organization results use neutral application branding. Printed charts show the top 20 reporting-unit groups while the detail table retains all authorized results and independent timing sample sizes. No database migration or milestone changelog entry is required.

## Hosted acceptance

Structurally accepted on the hosted test installation. Module health, selector behavior, all four protected print routes, and out-of-scope organization rejection passed. Populated-data chart geometry, single-organization branding, and non-print-role denial remain deferred until suitable test records and accounts are available.

## Acceptance record

1. Confirm Reports and Analytics shows version `0.3.1-alpha`, zero pending migrations, and healthy status.
2. Run Agency and Unit Activity and switch through bar, pie, donut, and table views.
3. Open Print selected chart style for each presentation and confirm the print chart and detail totals match the screen.
4. Confirm a selected organization uses its configured logo and report information.
5. Confirm a true multi-organization result uses neutral application branding.
6. Confirm an account lacking Reports print permission cannot open the print route.
