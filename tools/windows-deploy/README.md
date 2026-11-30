# Windows deployment to DreamHost

Double-click **Deploy-OpsHub.cmd** in this directory. It opens a read-only comparison first. Close the window or answer anything other than YES to finish without deploying. If you choose YES, it compares again and requires the exact phrase **DEPLOY OPSHUB** before uploading or creating backups. Python 3, Git and Windows OpenSSH must be on PATH. This workstation already has them. WSL enumeration returned Access denied; this workflow does not need WSL, rsync, GitHub Actions, or third-party Python packages.

Destination: `ke8vpc@iad1-shared-b8-35.dreamhost.com:/home/ke8vpc/ke8vpc.net/opshub/`. Uses the existing `%USERPROFILE%\.ssh\opshub_deploy` key without copying it. Batch authentication requires a usable key or ssh-agent; authentication failure stops the run. The ED25519 fingerprint is pinned to `SHA256:WS+44fp6yPWzY44zS3Ymp1IO0RgofkBjYE4yo0eOWuY`, supplied from the server console. A host-key mismatch stops the run; verify an intentional rotation independently before editing that value.

## Commands

From this directory:

```powershell
python deploy.py --offline  # local payload validation only
python deploy.py            # live comparison, no remote writes
python deploy.py --apply    # comparison, typed approval, backups, deployment
python test_deploy.py       # disposable offline safety checks
```

The source is the repository containing these scripts. Tracked and staged modifications must be committed first; untracked files are never packaged. Verify the intended commit and review the generated plan in `outputs/windows-deploy/` before approving. The workflow does not fetch, pull, push, or choose a release for you.

## Scope and protection

Only tracked application files under `app`, `config`, `modules`, `plugins`, `public`, and `themes`, plus `index.php`, `robots.txt`, and `site.webmanifest`, are eligible. It never overwrites `config/app.php`, any hidden file (including every `.htaccess`), storage, audio, environment files, database directories, SQL files, common database files, backups, tools, local outputs, or the repository metadata. It never deletes server-only files. This is an update workflow for an existing installation, not a fresh installer or a full mirror. Review changes to excluded runtime tools, server rules, and database migrations separately. No SQL migrations or application bootstrap commands run during deployment.

Dry run reads remote files and hashes and creates only a local report. After approval, SCP uploads a payload into a private directory outside the website. The server checks paths, rejects symlinks and unsafe archive entries, verifies hashes, lints eligible PHP files with its CLI PHP, and refuses a changed production baseline. It requires PHP and mysqldump.

Before copying application files, the server creates a MySQL dump including table data, routines and triggers, and a compressed backup of the entire site. Database credentials come from the existing PHP configuration and a temporary mode-restricted options file, removed in a finally block; they are never placed on the command line or printed. The workflow verifies that every base table uses InnoDB, then takes a consistent snapshot with `--single-transaction`, `--skip-lock-tables` and `--no-tablespaces`; this avoids requiring the hosting account's global `RELOAD` or `PROCESS` privileges. OPSHUB uses its `scheduled_jobs` tables and pseudo-cron rather than native MySQL events, so the dump does not request the hosting account's unavailable `EVENT` privilege. The consistency check rejects other table engines. Avoid schema changes while the backup is running. A permissions, dump, lint, archive or validation failure prevents application file copying. Full-site backups require sufficient account disk space and can be large.

Backups remain private at `/home/ke8vpc/.opshub-deploy/run-*/`: `database.sql`, `site-before.tar.gz`, `manifest.json`, and `applied.json`. Protect these as sensitive production data. Failed uploads or checks can leave private staging directories; no automatic pruning is performed. Keep successful backups according to your retention policy and retrieve a separate copy when needed.

File replacements are atomic individually, but the whole release is not atomic. Arrange a quiet maintenance window, stop other deployments and avoid editing production files while deploying. Runtime uploads can change while the filesystem archive is made; the site archive and SQL dump are separate snapshots. A mid-copy error can leave a partial release; the script reports failure and retains backups and its list of applied files. Copy, hash-verification and optional HTTP health failures now attempt automatic code-only rollback. Rollback checks the expected deployed hash before restoring each file, refuses concurrent edits, verifies backup bytes, and removes only newly introduced code files from this run. Interrupted processes or recovery failures still require manual inspection; there is no automatic retry.

## Recovery and acceptance

Use the printed private backup directory to inspect `applied.json` and `manifest.json`. During a maintenance window, restore only affected code files from `site-before.tar.gz` and remove newly introduced files listed with a null before-hash if necessary. Do not blindly extract the entire archive over a running site: that would replace protected configuration and runtime data. Database restore is a separate deliberate operation using the SQL backup; the deployment itself does not alter the database. Review recovery with the site administrator before executing it.

After deployment, check sign-in, dashboard and the changed feature in a browser. PHP syntax and hash checks do not establish application behavior or schema compatibility. Database changes require their own reviewed migration procedure and backup. Do not approve a release requiring absent migrations through this code-only workflow.

No GitHub workflow is added or changed by these scripts. The existing `deploy-dreamhost.yml` preview workflow uses only `workflow_dispatch` (manual execution); pushing this change does not trigger it. GitHub-hosted billing is irrelevant to local deployment.


## GitHub push-to-live replacement

The GitHub Actions workflow now replaces the old preview-only workflow and inactive Windows poller. The manual Windows tool remains for reviewed maintenance and recovery. See [GitHub SSH publication setup](GITHUB-AUTO-DEPLOY.md) for the exact reset, preview, activation and recovery procedure. No matching OpsHub Windows scheduled task was found during the reset. The old `watch_push.py` entry point now refuses to run.

The new workflow reuses only the existing `DREAMHOST_SSH_KEY` secret. Its destination and host fingerprint are pinned in the reviewed deployment tool, removing the broken host/username/path/known-hosts variable dependencies. Automatic publishing stays off unless repository variable `OPSHUB_DREAMHOST_AUTO_DEPLOY` is explicitly set to `true`.
