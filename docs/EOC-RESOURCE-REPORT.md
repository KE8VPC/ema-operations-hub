# EOC resource-request register

EOC Coordination 1.1.0 adds **Printable resource requests** to an activation's Resource Status and Requests section. The report supports all requests, activation-wide requests, a particular operational period, and a recorded status. It uses the shared report branding and print footer.

Both `eoc.view` and `eoc.print` are required. Activation access uses the existing EOC agency scope. Restricted requests and their counts remain hidden without restricted-record access. Period filters must belong to the selected activation. The report performs no writes or provider calls and requires no migration.

This is a current-record register, not a frozen revision, resource order, or availability confirmation. It preserves quantities with their individual units and does not sum unlike units. Missing values remain identified as missing. Voided activations are labeled. Long descriptions and fulfillment notes may flow across printed pages.

## Validation

- `php -d extension=pdo_sqlite tools/dev/test-eoc-resource-report.php`: 23 checks using real SQLite queries with identity/request adapters. Covers permission denial, activation scope, restricted counts, filter validation, escaping, missing values, and branding.
- `node tools/dev/test-eoc-resource-report.cjs`: 18 local Chrome checks at verified widths 1366, 768, and 390, including print-control hiding and long-record flow; generates Letter and A4 PDFs.
- Synthetic Letter/A4 text checks retain both long-record end markers and exclude interactive controls. First and continuation Letter pages visually inspected.

These are local synthetic checks, not hosted acceptance or a native MySQL integration test. Evidence is in ignored `outputs/eoc-resource-report/`.

## Release preparation

Source commit `815a1b2` is pushed. Signed build 2026111905 targets installed build 2026111903: seven files, no migrations. Previous-file hashes were verified against both the November 15 build 1502 and November 16 build 1601 clean-install archives with all published overlays through 1903 applied. The clean-install inventory must precede update inventories when supplying `--baseline-manifest`; Git bytes alone can differ from packaged Windows line endings.

The earlier 1904 offer was withdrawn after detecting that baseline mismatch; its immutable artifact was retained for traceability. The prior 1903 channel offer was restored. At this checkpoint, public GitHub feed caching prevented the publisher's digest check from accepting the restored feed, so 1905 publication has not completed. Do not install 1904 or override a changed-file conflict. The live administrator session expired before installation; no production files or database were changed during this increment. Hosted acceptance awaits sign-in and completed channel publication.
