> Historical prototype notes. The November 4, 2026 signed application updater is implemented separately under `app/Updates`; see [APPLICATION-UPDATES.md](APPLICATION-UPDATES.md) for setup, limits, publisher tools and recovery. The CLI prototypes below remain read-only development fixtures and are not the production endpoints. Hosted update acceptance is still required.

# Optional browser-based development updater - proposal only

User asked on 2026-09-12 whether browser uploads could replace the FTP workflow. No executable updater, signing key, new permission or public endpoint has been implemented.

## Local foundation - 2026-09-14

`tools/dev/UpdateManifest.php` validates an in-memory manifest contract only. Run `php -n tools/dev/test-update-manifest.php` for positive and rejection fixtures. It does not parse ZIPs or authenticate a publisher. Never use a passing result as permission to install code.

The v1 draft requires exact format/base/target/files fields, numeric Core versions with an exact installed base and forward target, and file entries with path, integer size, SHA-256 and previous SHA-256 (null means the destination must not already exist). Future installation must independently check both hashes against actual archive and destination bytes. Limits: 2000 files, 20 MiB per file, 100 MiB expanded total. Initial paths are restricted to app, modules, plugins, assets and database/migrations; configuration/runtime paths and hidden/reserved names are rejected. Root bootstrap files and deletions are intentionally unsupported pending explicit recovery design.

This draft is not yet a complete deployment security boundary. Existing FTP packages are not compatible signed updater packages.

### Signed archive inspection prototype

`tools/dev/UpdatePackage.php` now provides read-only inspection using PHP ZIP and Sodium (PHP 8.2+ is needed for index-based entry streams). The caller supplies a trusted raw Ed25519 public key; a key inside the archive is never trusted. Tests generate ephemeral keys in memory, not release keys. No signing-key enrollment or rotation UI exists.

Draft ZIP layout: `manifest.json`, `manifest.sig` (64 raw signature bytes), and exactly one `payload/<path>` entry for each manifest file. No directory entries or additional files are allowed. The detached signature covers the exact original JSON bytes. JSON must round-trip exactly through PHP `json_encode` with JSON_UNESCAPED_SLASHES, compact formatting and no trailing newline; this deliberately rejects duplicate keys, alternate escapes and noncanonical numeric encodings. Key ordering is preserved, not sorted. This is a project-specific encoding rule, not a general JSON canonicalization standard.

Inspection validates the contract, exact inventory, unencrypted stored/deflated entries, DOS files or Unix regular files (not symlinks), case-insensitive duplicate names, 110 MiB archive limit, bounded metadata/payload sizes and maximum 200:1 per-entry compression ratio. Payload hashes are streamed with exact byte counts. No extraction, destination access, scripts or installation occurs. A valid signature authenticates the supplied key only; it does not prove the code is safe or approved for deployment.

Local tests: 27 manifest checks plus 15 real-ZIP/signature cases passed, including altered same-size payloads, wrong keys/signatures, traversal, symlinks, encryption, extra/missing files, case collisions, duplicate JSON keys, base mismatch and compression ratio rejection. Run `tools/dev/test-update-package.php` with ZIP and Sodium enabled. Synthetic archives are removed after each test; no private release key is written.

Still required: operator-controlled trust enrollment/rotation, private immutable staging and archive identity checks across requests, actual destination-file hashes, filesystem containment/symlinks and write conflicts, host compatibility, reauthentication/CSRF/access control, backup and concurrency/maintenance locks, bounded deployment, interruption recovery, migration recovery and hosted acceptance. The CLI prototype must not be exposed as an upload endpoint yet.

API references: [PHP detached signature verification](https://www.php.net/manual/en/function.sodium-crypto-sign-verify-detached.php) and [read-only ZIP index streams](https://www.php.net/manual/en/ziparchive.getstreamindex.php).

## Proposed operator flow

System > Updates > Upload package, validate, preview version/file changes and backup requirements, confirm installation, run appropriate database migrations, verify health. FTP/SFTP remains a recovery path. One initial FTP deployment would be needed to install the updater itself.

## Minimum design constraints

- System Administrator only, enforced at every endpoint, with CSRF and recent reauthentication/2FA. Uploading PHP is equivalent to code deployment, not an ordinary attachment.
- Accept a dedicated signed update format with an exact file/hash manifest and base/target version requirements. A checksum alone detects corruption but cannot authenticate who produced a package. Keep the release signing private key off the web host and out of distributed ZIPs; support deliberate key rotation.
- Reject traversal, absolute/drive paths, symlinks, case collisions, duplicate entries, unexpected files, oversized archives, excessive expanded size/file counts, unauthorized deletions and downgrades. No unrestricted extraction into the live application tree.
- Stage outside the public web root, verify before mutation, preserve config and all runtime data, and require exact expected source hashes for overwrite conflict detection. No arbitrary uploaded install scripts or shell commands.
- Maintenance/deployment lock with scheduler coordination, bounded work to survive PHP request timeouts, interruption recovery, and explicit completion state. PHP needs narrowly scoped write access; do not recommend world-writable application directories.
- Preflight available disk, PHP extensions, permissions and compatibility. Back up changed files and database before migrations. File rollback cannot undo arbitrary MySQL DDL/data migrations: database restoration or an explicitly compatible forward fix must be a separate documented recovery decision.
- Protected audit trail, no credentials in logs; post-deployment verification and opcode-cache considerations. Keep a tested FTP/SFTP recovery package if the web app cannot boot.
- Initially development-only and disabled by default, with an obvious indicator and documented shutdown/removal process before production.

## Next decision

Build this as a separate tested milestone after 1.3.38 cleanup, not as an unrestricted ZIP upload added to a maintenance release. Test malicious packages, partial writes, concurrent requests, missing write permissions, interrupted migrations, rollback and recovery before using it to replace normal deployment.
