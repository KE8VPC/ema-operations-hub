# Optional browser-based development updater - proposal only

User asked on 2026-09-12 whether browser uploads could replace the FTP workflow. No executable updater, signing key, new permission or public endpoint has been implemented.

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
