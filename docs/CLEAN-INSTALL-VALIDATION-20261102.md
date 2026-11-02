# Clean-install package validation - November 2, 2026

Artifact: outputs/opshub-clean-install-20261102-r2.zip. Application version remains 1.3.57; no milestone/changelog was finalized. Runtime includes main through 9b7c844. The packaging-only follow-up permits exactly the pinned WebAuthn LICENSE and immutable EPA SQLite reference catalog alongside the existing immutable Weather catalog. It does not permit arbitrary SQLite databases or runtime files.

Validation completed locally:

- 1,447 archive entries; every size/hash checked by the builder and every SHA-256 independently rechecked in Python; ZIP CRC check passes.
- All 862 staged PHP files pass syntax checks using local PHP 8.5.11.
- All 16 pinned WebAuthn files match their integrity manifest.
- Both immutable reference SQLite catalogs pass read-only PRAGMA integrity_check.
- HazMat catalog fixtures pass 112 checks (mbstring explicitly enabled for the local test process); Weather catalog suite passes 2 tests; radar fixtures pass 27 checks.
- Packaged unconfigured installer GET returns HTTP 200 on an isolated local PHP server, with System checks present and no multi-agency selector. No config/app.php was created.
- No installed configuration, account/agency data, uploads, logs, operational backups, development tools or local attachments are included. Storage contains only access protection and empty placeholders. The only SQLite files are the two named public reference catalogs.

Archive SHA-256: 4de01a998376df397daeec62dde523359b518cabeee3dcfdcd7bba6c2625320e

Limitations: no local MySQL server was available at the guarded smoke-test endpoint; full fresh database setup/migrations were not rerun. Existing hosted acceptance does not substitute for a new empty-host installation. No hosted files or database were modified by this build. No deployment, data deletion, migration or account creation was performed. Previously recorded WeatherWise embedding, larger radar view, device/recovery and print acceptance boundaries remain unchanged.
