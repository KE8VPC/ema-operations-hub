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

A request to implement, commit, or push changes does not authorize a production deployment.

Use the documented Windows deployment workflow. Review a fresh dry run, confirm required backups, and obtain explicit approval before applying changes to production.

Protect production configuration, credentials, databases, uploaded files, and runtime data during deployment.

## Documentation and completion

Update relevant documentation when behavior, configuration, or operating procedures change.

Create changelog entries and changelog migrations only when the user explicitly marks a milestone as completed or finalized. Technical schema migrations may be added when required.

When handing off work, state what changed, how it was validated, whether it was committed and pushed, and any remaining limitations.
