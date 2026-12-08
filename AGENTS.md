# OPSHUB repository instructions

## Git workflow

While this repository is private, work directly on `main` and push completed, authorized changes to `origin/main`. Do not create development branches or forks unless the user explicitly requests one.

Preserve existing uncommitted work. Do not discard, overwrite, or include unrelated changes in a commit.

Verify the remote before pushing. Use ordinary non-forced pushes, and do not change repository visibility.

Keep packages, runtime data, credentials, local configuration, database backups, and local attachments out of Git.

## Scope and implementation

Follow existing application patterns and conventions. Keep changes focused on the requested task and avoid unrelated refactoring.

Preserve existing permissions, organization and agency boundaries, and access controls when modifying features.

Preserve operational records, uploaded files, original identifiers, and source evidence. Do not replace missing or unavailable data with values that imply a confirmed result.

Keep standalone applications independent unless integration is explicitly requested.

## Database changes

Use the repository's migration mechanism for schema changes.

Consider existing installations and existing records when changing schemas. Do not delete or reset operational data to make a migration succeed.

Describe any destructive or irreversible database operation and obtain explicit approval before executing it.

## Validation

Run checks appropriate to the change and follow any documented repository validation requirements.

For interface changes, check relevant desktop, tablet, and mobile layouts. Retain existing handlers, validation, and permission checks.

Clearly distinguish local tests, mocks, and replay checks from hosted, production, provider, or device acceptance.

If a required check cannot run, report what was not verified and why.

## Deployment

Current automation choice (2026-12-08): the user authorized GitHub-hosted signed publishing/renewal and unattended installation on their existing site. Tested eligible pushes to main may publish code-only updates to Preview and Stable through `signed-releases.yml`. Enrolled sites install through their existing signed automatic worker with mandatory backups. This supersedes manual installation approval for eligible code-only automatic runs, but does not waive migration/protected-path review, signature checks, exact-base conflicts or backups. Do not re-enable the SSH auto-publisher. New independent customer installations require their own local enrollment.

The user explicitly approved GitHub SSH automatic publication on 2026-11-09. While repository variable `OPSHUB_DREAMHOST_AUTO_DEPLOY` is `true`, eligible tested pushes to `origin/main` are authorized to publish through `.github/workflows/deploy-dreamhost.yml`. Account for that live effect before pushing completed changes; never push unrelated or unvalidated work.

Current publication choice (2026-11-30): treat `ke8vpc.net/opshub` as an independently hosted customer installation. Ordinary publication uses tested signed GitHub releases and the application's own updater; routine installation and hosted acceptance must not rely on SSH access. Leave the SSH auto-publisher disabled. The earlier conditional SSH authorization does not authorize reactivation under this workflow. Preserve signed-package verification, exact-base upgrade paths, explicit installation approval and mandatory database/site backups. Do not infer that a source push alone distributes or installs an update.

The documented GitHub SSH workflow remains available only for separately authorized maintenance or a future explicit workflow change. Preserve its exact-source/main-branch guards, schema checks, host pinning, mandatory database/site backups, login preflight/post-checks and rollback. Do not bypass a failed check or apply migrations through the code-only publisher.

A request to implement, commit, or push does not independently authorize a manual production deployment outside that standing workflow. For manual maintenance/recovery use the documented Windows workflow, review a fresh dry run, confirm required backups, and obtain explicit production approval. Do not re-enable a disabled publisher or change its destination/authorization without explicit instructions.

Protect production configuration, credentials, databases, uploaded files, and runtime data during deployment.

For signed release before-hashes after build 2026113007, start with its canonical clean-install manifest and overlay only newer signed manifests. Do not overlay older historical raw-byte inventories over that baseline. Unknown local edits must remain staging conflicts.

## Documentation and completion

Update relevant documentation when behavior, configuration, or operating procedures change.

Create changelog entries and changelog migrations only when the user explicitly marks a milestone as completed or finalized. Technical schema migrations may be added when required.

When handing off work, state what changed, how it was validated, whether it was committed and pushed, and any remaining limitations.
