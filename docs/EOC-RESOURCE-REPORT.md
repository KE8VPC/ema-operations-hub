# EOC resource-request register

EOC Coordination 1.1.0 adds **Printable resource requests** to an activation's Resource Status and Requests section. The report supports all requests, activation-wide requests, a particular operational period, and a recorded status. It uses the shared report branding and print footer.

Both `eoc.view` and `eoc.print` are required. Activation access uses the existing EOC agency scope. Restricted requests and their counts remain hidden without restricted-record access. Period filters must belong to the selected activation. The report performs no writes or provider calls and requires no migration.

This is a current-record register, not a frozen revision, resource order, or availability confirmation. It preserves quantities with their individual units and does not sum unlike units. Missing values remain identified as missing. Voided activations are labeled. Long descriptions and fulfillment notes may flow across printed pages.

## Validation

- `php -d extension=pdo_sqlite tools/dev/test-eoc-resource-report.php`: 23 checks using real SQLite queries with identity/request adapters. Covers permission denial, activation scope, restricted counts, filter validation, escaping, missing values, and branding.
- `node tools/dev/test-eoc-resource-report.cjs`: 18 local Chrome checks at verified widths 1366, 768, and 390, including print-control hiding and long-record flow; generates Letter and A4 PDFs.
- Synthetic Letter/A4 text checks retain both long-record end markers and exclude interactive controls. First and continuation Letter pages visually inspected.

These are local synthetic checks, not hosted acceptance or a native MySQL integration test. Evidence is in ignored `outputs/eoc-resource-report/`.
