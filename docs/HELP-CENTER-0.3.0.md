# Help Center 0.3.0-alpha — superseded combined-module candidate

Superseded by the separate Procedures module and Help Center 0.3.1-alpha. Use GUIDES-PROCEDURES-SPLIT.md for current installation instructions. The legacy migration remains unchanged for compatibility; the following describes the earlier combined candidate.

Adds agency-authored local procedures with title, plain-text content, draft/published/archived status, revision counter, agency provenance, search, and printing. Published procedures are separate from bundled system guides. Drafts and archived entries remain available to managers.

## Installation

Back up the hosted files and database. Deactivate Help Center, upload this package over the application root, apply Help Center migration 001_local_procedures.sql under System > Modules, and activate Help Center. Core remains 1.3.33. Assign Manage local procedures only to intended editors. Activation grants the new permission to System Administrator.

## Access rules

Reading requires View help center plus active agency membership. System administrators may read across active agencies. Printing also requires Print help guides. Managing requires View help center and Manage local procedures; non-system administrators may manage only agencies in which they have active membership. Incident shares do not grant procedure access. The owning agency cannot be changed after creation.

Content is plain text and HTML is escaped. Publication follows the agency's external approval process; there is no separate in-app approval workflow. Each save increments a revision counter and writes an audit event without body content. This is not a full revision-content archive. Concurrent edits using an older revision are rejected. Lists show up to 100 records; reader searches can narrow results.

## Hosted acceptance

1. Confirm module 0.3.0-alpha, zero pending migrations, and healthy status.
2. Create a fictional draft; confirm it is absent from reader search and print.
3. Publish it; confirm title/body search, owning agency, revision, and printed content.
4. Edit from two tabs; save one and verify the older tab is rejected without overwriting.
5. Archive and restore to published; verify reader visibility and audit entries.
6. Test an editor with membership in only agency A: agency B must be unavailable, including direct edit URLs and submitted IDs. Test a read-only role and print-denied role.
7. Test HTML-like text and multiline content: it must display literally without execution.

Package/source checks are local only; PHP/MySQL runtime and hosted access tests remain pending. Do not mark this release accepted until the hosted checklist passes. Update the changelog manually after acceptance; no changelog-only migration is supplied.
