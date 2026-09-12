# 1.3.37 candidate validation - 2026-09-11

## Executed locally

- Official PHP 8.5.10 portable runtime; archive SHA-256 matched the PHP download page: 22ec430195984d233eb9e62c637a945bbcda06efca2f392d9d96d62c6acd34f8.
- Official MySQL 8.4.11 portable runtime; mysqld Windows Authenticode signature valid, Oracle America, Inc. No Windows service or Docker deployment was installed.
- PHP lint passed across application runtime PHP, including new/changed installer, Clock, Database and PagerAudioController code.
- 18 executable timezone/parser checks: New York winter/summer, both DST transition offsets, Phoenix, Kathmandu, Adelaide, Kiritimati, UTC, four invalid timezone values, original filename timestamp, recorder-to-application conversion and invalid date rejection.
- Full installer executed against two new disposable MySQL databases: New York with /eoc-test subfolder configuration; Kathmandu with domain-root/subdomain configuration. MySQL global timezone deliberately set to -07:00 in both tests.
- Both produced one admin and one organization, no incidents/EOC activations/recordings, all Core migrations applied, and nine extensions activated with zero pending migrations, matching checksums and passing health checks.
- PHP/MySQL session clocks matched (-04:00 and +05:45 respectively); measured UTC clock difference rounded to 0.00 seconds. Lifecycle event times matched PHP's local clock.
- Session registration and immediate validation passed, activity refresh passed, simulated three-hour inactivity expired. 2FA encryption round trip and configured login URL generation passed.
- Installer rejected CSRF mismatch, invalid timezone, mismatched URL/base path and nonempty database without adding users.
- Fresh jobs/importer/pseudo-cron disabled. Explicit Pager Audio settings save enabled scan/reconciliation, left retention disabled; manual scan of a newly created empty local folder completed successfully. No external recording folder was used and no source file was deleted.
- Existing source-level print permission, user lifecycle and pager agency scope regression tests passed. These remain static tests, not new hosted authorization acceptance.

## Package checks

The build script uses an explicit runtime-directory/type allowlist plus individual configuration defaults, protected storage placeholders, runtime CLI tools and these release documents. It excludes generated configuration, runtime storage, development tests, archives, keys and credentials. Every ZIP entry is reopened, size/hash checked against source, and checked for unsafe/duplicate paths. A separate manifest and archive SHA-256 are supplied.

## Not yet proven

Hosted FTP transfer, Apache rewrite/access rules, host PHP/MySQL versions and permissions, browser login/2FA enrollment, public/private layouts and integrations, offline devices and the outstanding administration authorization cases. Two local configuration tests are not Apache subfolder routing tests. Runtime tests did not simulate a running job crossing DST or prove elapsed-time behavior across DST boundaries. The local DATETIME limitations in CLEAN-INSTALL-1.3.37.md remain.

This evidence supports an isolated hosted acceptance candidate, not production readiness or a full UTC migration.
