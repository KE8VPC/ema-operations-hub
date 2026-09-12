# Timestamp correction and clean-install candidate

Requested 2026-09-11. Original UTC-normalization proposal below is retained as deferred work, not a completed feature. The 1.3.37 clean candidate instead adopts the existing application-local DATETIME contract consistently on fresh installs, gates it through an installer-written clock policy, validates named zones, aligns MySQL session offsets and adds UTC clock-skew diagnostics. This narrower choice avoids silently reinterpreting existing local timestamps. See CLEAN-INSTALL-1.3.37.md for the known DST ambiguity/duration limits and exact acceptance scope. Do not reuse a 1.3.36 archive as a timezone-fixed release.

## Scope and preservation

- Include the current working-tree administration changes through 1.3.36, all bundled modules/plugins and reference seed migrations.
- Current sample data need not be converted, but deletion of the hosted database, recordings, accounts or configuration is not authorized by this plan. Use a separate empty database and installation directory for initial validation; retain a rollback copy.
- A clean-install package is explicitly requested for this milestone. Do not create unrelated clean-install packages.
- Keep the full 1.3.36 acceptance gaps visible; a fresh install is not proof of untested permission, device, or lifecycle behavior.

## Findings from source

- Database::connection does not set the MySQL session timezone.
- ErrorHandler::register selects app.timezone for PHP; View::dateTime parses timezone-less database values as that timezone.
- UserLifecycleController inserts NOW() into lifecycle rows; this explains a plausible source of the observed three-hour mismatch but the live MySQL timezone has not been measured.
- Pager scanner converts recorder filename time to application local time; its administration display separately estimates the database offset. A UTC-only connection change would not correct these boundaries by itself.
- SessionRegistry compares database timestamps using TIMESTAMPDIFF; scheduler leases and retention use database clock expressions. PHP-generated deadlines and file modification times are also stored. These paths must remain consistent during conversion.
- A broad search found timestamp-related expressions in 102 source files; this is an inspection inventory, not a count of defects.
- Installer timezone input is currently free text without named-zone validation before DDL. Installer copy still refers to Core 1.3.1.
- Installer uses an override PDO for initial DDL, while bundled module helpers use the default connection/configuration. Verify and correct first-run connection/configuration propagation before claiming automatic module installation is verified.
- No PHP/MySQL runtime was found on PATH in this inspection. Do not claim PHP syntax, database integration, or clean-install execution from archive/source checks alone.

## Required implementation and verification

1. Establish one documented timestamp contract: UTC persisted instants; named application timezone for display/local inputs; explicit recorder timezone; date-only values remain dates. Reject ambiguous/nonexistent local inputs or require an explicit offset where ambiguity matters.
2. Introduce shared conversion helpers and use them at write/read boundaries, including form values, exports, printed reports, JavaScript/offline payloads, external weather feeds, pager rules and scheduler/retention calculations. Do not globally reinterpret existing DATETIME values without a migration strategy.
3. Configure every normal, installer and CLI database session to UTC; keep clock arithmetic in one domain. Format logs with explicit UTC offset/timezone and provide a matching local preview.
4. Validate the installer-selected named timezone before DDL. Compare PHP UTC and MySQL UTC to detect real clock skew separately from timezone differences. Show effective DB session timezone, server/global setting, selected display timezone and seasonal offsets in setup/System Health. Use PHP named-zone rules for DST, not a hard-coded three-hour adjustment or a manual DST toggle.
5. Validate installer module setup against the same newly created database. No real sample users/incidents/recordings should be bundled. Keep external scanning, retention and outbound notifications off by default until deliberately configured.
6. Run PHP lint and executable tests for winter/summer, both DST boundaries, non-DST zones, fractional offsets, invalid zones, session expiry, scheduling and retention. Run clean-install integration with a real supported MySQL server and check module migration ledgers/checksums and initial admin/2FA flow.
7. Package a candidate only after implementation. Use an explicit allowlist of runtime directories, reviewed docs, schema and migrations. Exclude config/app.php, secrets, logs, uploads, caches, backups, sessions, recordings, repositories, old archives and development artifacts; retain required writable directory placeholders and access protections.
8. Verify every ZIP entry and path, reject empty archives, compare entry hashes to source, and provide SHA-256 plus installation instructions. Distinguish package/static validation from hosted acceptance.
9. User deploys to an empty database and new/configurable base path. Recheck installation, module health, 2FA, PHP/MySQL clock comparison, lifecycle log timestamps, incident input/display, pager filename time and scheduled-job timestamps before enabling jobs or retiring the old test installation.

Historical sample data conversion is out of scope for this clean-only candidate. Any in-place upgrade must be explicitly supported or clearly blocked/documented; do not silently turn a clean-only timestamp change into an existing-install update.
