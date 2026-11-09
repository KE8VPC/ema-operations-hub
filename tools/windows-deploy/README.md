# Windows deployment to DreamHost

Double-click **Deploy-OpsHub.cmd** in this directory. It opens a read-only comparison first. Close the window or answer anything other than YES to finish without deploying. If you choose YES, it compares again and requires the exact phrase **DEPLOY OPSHUB** before uploading or creating backups. Python 3, Git and Windows OpenSSH must be on PATH. This workstation already has them. WSL enumeration returned Access denied; this workflow does not need WSL, rsync, GitHub Actions, or third-party Python packages.

Destination: `dh_2xwy54@auglaize.co:/home/dh_2xwy54/auglaize.co/hub/`. Uses the existing `%USERPROFILE%\.ssh\opshub_deploy` key without copying it. Batch authentication requires a usable key or ssh-agent; authentication failure stops the run. The ED25519 fingerprint is pinned to `SHA256:WS+44fp6yPWzY44zS3Ymp1IO0RgofkBjYE4yo0eOWuY`, supplied from the server console. A host-key mismatch stops the run; verify an intentional rotation independently before editing that value.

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

Backups remain private at `/home/dh_2xwy54/.opshub-deploy/run-*/`: `database.sql`, `site-before.tar.gz`, `manifest.json`, and `applied.json`. Protect these as sensitive production data. Failed uploads or checks can leave private staging directories; no automatic pruning is performed. Keep successful backups according to your retention policy and retrieve a separate copy when needed.

File replacements are atomic individually, but the whole release is not atomic. Arrange a quiet maintenance window, stop other deployments and avoid editing production files while deploying. Runtime uploads can change while the filesystem archive is made; the site archive and SQL dump are separate snapshots. A mid-copy error can leave a partial release; the script reports failure and retains backups and its list of applied files. Copy, hash-verification and optional HTTP health failures now attempt automatic code-only rollback. Rollback checks the expected deployed hash before restoring each file, refuses concurrent edits, verifies backup bytes, and removes only newly introduced code files from this run. Interrupted processes or recovery failures still require manual inspection; there is no automatic retry.

## Recovery and acceptance

Use the printed private backup directory to inspect `applied.json` and `manifest.json`. During a maintenance window, restore only affected code files from `site-before.tar.gz` and remove newly introduced files listed with a null before-hash if necessary. Do not blindly extract the entire archive over a running site: that would replace protected configuration and runtime data. Database restore is a separate deliberate operation using the SQL backup; the deployment itself does not alter the database. Review recovery with the site administrator before executing it.

After deployment, check sign-in, dashboard and the changed feature in a browser. PHP syntax and hash checks do not establish application behavior or schema compatibility. Database changes require their own reviewed migration procedure and backup. Do not approve a release requiring absent migrations through this code-only workflow.

No GitHub workflow is added or changed by these scripts. The existing `deploy-dreamhost.yml` preview workflow uses only `workflow_dispatch` (manual execution); pushing this change does not trigger it. GitHub-hosted billing is irrelevant to local deployment.


## Optional push-to-live worker (inactive until approved)

`watch_push.py` prepares a Windows Task Scheduler alternative to hosted Actions. It polls the verified repository's `origin/main` in a **dedicated clean clone**, validates fast-forward history, lints deployable PHP and runs the selected standalone/permissions regressions before using this same SSH backup/apply engine. It uses no webhook endpoint or public deployment credential. A one-minute task can normally pick up pushes within minutes; the Windows machine must stay awake, online, and have working GitHub/hosting authentication. No scheduled task is installed by this change.

The default `push-policy.example.json` is disabled. Activation is a separate production approval. Before activation:

1. Review a fresh Windows deployment dry run and privately retained backup/rollback evidence. Verify hosting PHP, MySQL backup permissions and free space, and perform hosted role/login/settings acceptance. Establish the exact full Git commit currently accepted on production; do not assume `main` is already live.
2. Obtain explicit approval for the first release and future automatic `main` pushes. Keep the existing typed manual confirmation for the first baseline deployment. Do not claim production rollback acceptance based on disposable tests.
3. Create a dedicated clone outside the developer checkout. Keep the reviewed worker/deployment scripts in the trusted operator checkout. The worker refuses automatic changes to its own deployment scripts, SQL/migration files, module/plugin manifests, tracked file deletions, or the protected application updater; these require manual release review. Maintain a repository policy that only tested, reviewed commits reach `main`.
4. Copy the example policy to a private directory **outside all source checkouts**. Set `accepted_live_commit` to the verified 40-character live commit. Only after approval set `enabled` to true and `approval` to `ENABLE OPSHUB PUSH TO LIVE`. Keep the exact target, `main` branch and HTTPS login health URL from the example. Keep policy/state files out of Git and restrict them to the deployment account.
5. Test one cycle with `python tools/windows-deploy/watch_push.py --policy PRIVATE_POLICY_PATH --checkout DEDICATED_CLONE_PATH`. Register the same command every minute in Windows Task Scheduler, using an account that can access its SSH key and GitHub. Set the task to skip a new instance while one is running. The worker also takes an exclusive local lock and the server serializes deployment with its existing lock. Do not store secrets in scheduler arguments.

The worker records accepted and failed commits, UTC timestamps, status and errors beside the private policy. The server records commit/timestamps/status in each private `manifest.json`. Any failure blocks later cycles until an operator inspects the state, backups and live site; it does not repeatedly deploy a failed commit. A leftover `.lock` after interruption requires confirming no process is still running before removing it. After manual recovery, update the verified `deployed_commit` and remove `failed_commit` deliberately. The worker never edits its activation policy.

Automatic runs require a successful HTTPS request to the exact login URL with the password form present after copying. TLS errors, redirects, HTTP failures or absent form trigger code rollback. This establishes basic public availability, not authenticated database, module/provider or device acceptance. A rollback never restores the database or operational data. Database/schema changes stop for manual release review; no migrations run through this worker. Per-file replacement still allows a brief mixed-code interval and is not a whole-release atomic switch.
