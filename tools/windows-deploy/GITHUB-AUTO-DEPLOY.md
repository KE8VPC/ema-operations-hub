# GitHub to DreamHost SSH publication

This replaces the old manual preview workflow and inactive Windows poller. The manual Windows deployment launcher remains available for reviewed maintenance/recovery. The three pending interface corrections are separate and are not changed by this reset.

## Settings

The reviewed destination is `ke8vpc@iad1-shared-b8-35.dreamhost.com:/home/ke8vpc/ke8vpc.net/opshub`, and its canonical sign-in probe is `https://ke8vpc.net/opshub/login`. The Actions wrapper takes both the destination and health URL from the deployment tool's pinned constants; the remote helper independently rejects other health URLs. The personal website at the domain root is outside the deployment target. Correcting these settings does not enable publication or authorize a deployment. Perform a fresh read-only preview and verify repository SSH credentials before any separately authorized reactivation.

The remote apply validates a supplied `app/release.json` after payload hash verification and before database backups or public-file copying. A lower build/version, conflicting version at the same build, or malformed identity stops the run. Scoped maintenance without that file preserves the installed identity. On November 30 the tracked identity was aligned with signed build 2026113005 only after signature/package verification and confirming no application-source changes since that release's exact source commit. This replaces the historical bootstrap marker, not the installed code. Future release-marker synchronization requires the same source/artifact review; never increment or relabel the identity merely to bypass this guard. A successful SSH/schema/read-only comparison alone does not establish readiness to publish: review the actual payload, release identity and authorization before reactivation. Automatic publication remains a separate explicit activation decision.

- Repository secret: `DREAMHOST_SSH_KEY`, containing the complete unattended private SSH key authorized on the host. Reuse and test the existing secret first; never reveal it in source, logs or chat.
- Repository variable: `OPSHUB_DREAMHOST_AUTO_DEPLOY`. Absent or `false` means automatic jobs are skipped without starting a runner. Set `true` only after the first accepted deployment and explicit activation approval. Changing to `false` stops future automatic jobs without interrupting an active deployment.
- No host/user/path/known-hosts variables are needed. The verified destination and ED25519 fingerprint remain pinned in the reviewed operator code.
- The old environment named `DREAMHOST_KNOWN_HOSTS` is obsolete. The original workflow never selected it; its stored value also lacked the hostname required by known_hosts format. Remove it after the replacement preview succeeds. No replacement environment or deployment approval rules are created or weakened by this workflow.

## Preview and first publication

1. Push this reviewed workflow with automatic publishing still off.
2. Open Actions, select **OpsHub DreamHost SSH publication**, then **Run workflow** on `main`, with mode `preview` and approval empty. Local checks run before credentials are exposed. SSH/schema checks and the file comparison are read-only: no staging, upload, backup or production copy occurs.
3. If authentication fails, the owner should update `DREAMHOST_SSH_KEY` directly in GitHub's secret form. Use a dedicated unencrypted deployment key and authorize its public key on the host separately. The workflow checks key format/passphrase and keeps it only in a temporary mode-restricted file.
4. If GitHub reports billing or spending restrictions, the account owner must resolve them. Resetting SSH cannot fix a runner that never starts. This work does not change a plan, spending limit or payment method.
5. Review the fresh comparison, migration compatibility, host backup permissions/free space, and the intended source commit. For the first approved publication, run mode `deploy` and enter `DEPLOY OPSHUB` in the approval input. This authorizes that manual run, including mandatory SQL/site backups and code replacement.
6. After hosted sign-in, administrator/viewer and changed-page acceptance, explicitly enable `OPSHUB_DREAMHOST_AUTO_DEPLOY=true`. Subsequent eligible pushes to `main` publish automatically with the same validation, backups and rollback. No manual phrase is required for an enabled push.

## Safeguards

- Restricts repository, event, branch and exact checkout SHA; stale queued runs refuse publication when a newer `main` exists.
- Immutable action pins, read-only repository permissions, serialized deployment jobs and no cancellation of an active publish. Credentials are limited to the SSH step.
- PHP 8.5 source validation and focused standalone/permission/deployment regressions. Host PHP performs its own pre-copy lint, so source validation does not imply host compatibility.
- Direct read-only database transaction checks core/module migration filenames and module checksums before staging. Each actual hosted migration file must match its recorded checksum exactly. Its LF-normalized content must also match the source, which accepts mixed CRLF/LF equivalents without weakening the recorded checksum. Migration files are never uploaded or executed. Missing, additional or changed migrations stop for a reviewed manual schema release. This deliberately requires the current installation's included modules to be at the reviewed schema baseline.
- Fresh installs omit retired ePCR. Its historical migration is checked when recorded on an upgraded installation. Publisher payloads exclude the retired ePCR and developer example modules.
- Protected-file allowlist, no deletion of server-only files, pinned host fingerprint, server lock, changed-baseline refusal, and verified database/full-site backups are retained. Configuration, credentials, uploads, databases and runtime data are excluded from the code payload.
- Preflight checks the canonical HTTPS login page before staging or backups. Copy/hash/post-copy HTTPS login-form failures attempt verified code-only rollback. Rollback refuses concurrent edits and never restores the database or runtime data.
- Successful publication records commit, UTC time and private backup-run name in `current.json` beside the private server backup runs. Per-run manifests retain status/errors/recovery evidence. GitHub keeps run logs and status; backups and manifests are not uploaded as public artifacts.
- The temporary SSH key/policy are removed when the SSH step exits. Host identity is verified before any connection uses the deployment credential.

Manual upload is outside these automated safeguards. An interrupted process or incomplete rollback requires inspecting private manifests/backups and the live site before retrying. Public login availability does not establish authenticated module, provider or device acceptance. No automatic database restore or schema migration is performed.

## Reset inspection and acceptance

The reset inspection found one existing repository SSH secret, no repository variables, an unused environment named `DREAMHOST_KNOWN_HOSTS`, and one historical failed Actions run stopped by billing/spending before its job started. That historical failure is not proof of the current billing state. A fresh preview is required to establish it.


## Accepted activation - 2026-11-09

The user explicitly approved the first backed-up production rollout, standing main-push publication after hosted checks, and removal of the obsolete environment. The first accepted apply is source `869d786`, GitHub run [42695130851](https://github.com/KE8VPC/ema-operations-hub/actions/runs/42695130851): mandatory SQL/site backups, host lint, unchanged-baseline and hash verification, and canonical HTTPS login health passed; no migrations or operational data changes were performed by the publisher.

Hosted administrator checks passed for System Health (connected database, zero pending updates, healthy enabled modules and writable storage), settings search, Users and Roles and permissions. Independent anonymous requests to dashboard, settings, users, roles and health required login. Independent signed-in Viewer, device/provider and database restoration acceptance remain separate; no operational records or accounts were created for these checks.

Repository variable `OPSHUB_DREAMHOST_AUTO_DEPLOY` is now `true`. The obsolete `DREAMHOST_KNOWN_HOSTS` environment has been removed; the current repository SSH secret and pinned host fingerprint remain. The manual Windows recovery path is retained. See AGENTS.md for the user's standing publication authorization.

**Cancellation/recovery:** canceling an Actions job does not guarantee that its remote helper has stopped. During the initial interrupted run, the remote helper continued and its old noncanonical login check triggered verified code rollback. The corrected subsequent run completed successfully. After any interruption, inspect the private server manifest, receipt, code baseline and active deployment state before retrying. Never infer that no production files changed merely because the Actions job was canceled or its buffered log was empty.

A small operator-documentation/logging checkpoint will verify the first automatic push trigger without changing the application payload. Its run status and private accepted-commit receipt are the end-to-end activation evidence; do not claim automatic-trigger acceptance merely from the variable being set.
