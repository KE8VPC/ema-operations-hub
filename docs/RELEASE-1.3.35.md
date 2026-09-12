# Core 1.3.35 — recoverable user deletion and deferred print permissions

Status: implementation candidate; hosted testing deferred by the operator into a later cumulative package. No clean-install package. Subsequent administration usability changes are local and are not included in the previously generated 1.3.35 ZIP.

## Install

Back up files and database. Upload the cumulative FTP package over the correct application root with paths preserved. Apply Core migrations 047 and 048 through System updates; an already-applied 047 will be skipped. Confirm Core 1.3.35 and zero pending migrations. Module files and migrations are unchanged.

Users now has a System Administrator-only Delete or restore users link. Deletion requires a reason, keeps the user row and authorship, disables the account and memberships, revokes sessions and registered field devices, and writes transactional lifecycle history plus an audit event. The email stays reserved. It is not erasure of personal data. Restoration removes the deletion marker but leaves account and memberships inactive; explicitly review roles/memberships and reactivate through Edit User. Device registrations remain revoked.

Only System Administrators with users.manage can use either lifecycle route. Current-account and last-active-admin checks apply. Stale edit forms cannot save a deleted account. Device-local downloaded content cannot be remotely erased; disconnected devices may retain previously authorized local content until their offline authorization expires. In-flight requests may finish, but subsequent authenticated requests must fail for inactive users.

## Hosted acceptance — use disposable test accounts

1. Delete a test account with a recorded author/incident history. Confirm it disappears from normal Users, appears deleted in lifecycle management, and historical attribution remains intact.
2. Its existing session and new login are denied. Membership access and registered field-device sync are unavailable.
3. A stale Edit User submission cannot reactivate the deleted account.
4. Self deletion is denied; last-active-admin protection is present. Do not remove real administrator access to test this; use isolated fixtures if needed.
5. Agency administrators and other roles cannot open or submit lifecycle routes. Missing/invalid CSRF, short reasons and repeated stale delete/restore requests fail without changes.
6. Restore the account: it remains inactive, with sessions/memberships disabled and devices revoked. Review and explicitly reactivate; verify permitted access only. Historical authorship remains unchanged.
7. Check lifecycle reasons and audit events, including rollback behavior on failed changes.
8. Complete ALL deferred 1.3.34 report permission tests in docs/RELEASE-1.3.34.md, including direct-URL denial and authorized report access. Default print grants are System Administrator only.

Local source assertions and ZIP hash verification do not prove PHP/MySQL runtime correctness. PHP is not available locally; hosted testing is required before acceptance. No destructive hosted tests have been performed by the assistant.
