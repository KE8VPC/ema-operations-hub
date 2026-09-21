# Email delivery and account messaging — Core 1.3.53

Core 1.3.53 introduces a disabled-by-default, provider-neutral SMTP foundation for queued account messages. It includes account recovery, agency-scoped invitations, email verification, required security messages, optional notification preferences, bounded retries, audit events, and protected SMTP credentials.

## Installation

1. Back up the application and database.
2. Upload the cumulative FTP package over the application root with paths preserved.
3. Apply Core migration `067_email_delivery_and_account_tokens.sql` through **System → System updates**.
4. Confirm Core 1.3.53, no pending migrations, and that existing users remain active with their current email addresses grandfathered as verified.
5. Open **System → Email delivery**. Email and its worker start disabled.

## Safe SMTP configuration order

1. Enter the SMTP hostname, port, encryption, credentials, From address/name, and optional Reply-To address. Leave **Enable outbound email** off and save.
2. Send a test to an address you control. Confirm SMTP accepted it and that it arrived. Acceptance by SMTP is not proof of inbox delivery.
3. Reopen/save the unchanged connection with **Enable outbound email and queue worker** on. A successful test fingerprint is required after the latest connection or credential change.
4. Enable visitor triggering only when pseudo-cron is intended. Global pseudo-cron must also be enabled under Scheduled Jobs. For real cron, leave visitor triggering off and run `tools/process-email-queue.php` through PHP CLI once per minute.

## Account workflows

- **Recovery:** the public sign-in page offers a generic, non-enumerating recovery request. Only verified, active accounts receive a one-hour single-use link. A successful reset clears lockout state and revokes existing sessions.
- **Invitations:** System Administrators may invite Agency Administrators, Operators, or Viewers. Delegated agency administrators may invite Operators or Viewers only within an organization where their active membership grants user administration. Invited accounts and memberships stay inactive until the 72-hour single-use link is accepted and a password is chosen.
- **Verification:** existing accounts are marked verified during migration to preserve access. Invitation acceptance verifies the invited address. Changing an account's email through user administration clears verification. Users can request a new 24-hour verification link under **Account → Email and notifications**.
- **Preferences:** users can opt out of future operational categories. Invitation, verification, recovery, and essential security messages cannot be disabled.

## Security and reliability boundaries

SMTP passwords are encrypted with the application key through Sodium. Tokens are random, stored only as SHA-256 hashes, expire, and are invalidated when replacements are issued. The queue processes at most five messages per scheduled run, retries with backoff, stops after five failed attempts, recovers abandoned 15-minute delivery leases, and records only bounded error summaries in the database. Tokens and SMTP passwords are not written to audit details.

This release does not yet emit every optional incident, pager, EOC, weather, or reminder event. It creates the preference and queue contract those notification producers will use. Do not treat SMTP testing as proof of spam-filter acceptance, SPF, DKIM, DMARC alignment, or delivery to every provider.

## Hosted acceptance

1. Apply migration 067 and confirm Email delivery opens without error.
2. Save SMTP settings disabled, send and receive the test, then enable email.
3. Invite a disposable Viewer from a delegated agency-admin account; confirm it cannot choose another agency or privileged role, remains inactive before acceptance, and activates after choosing a valid password.
4. Request recovery for an unknown address and a known verified address; confirm the browser responses are indistinguishable and only the known account receives mail.
5. Use a recovery link once, confirm reuse fails, and confirm prior sessions are revoked.
6. Change a disposable user's email, confirm it becomes unverified, send verification, and confirm the link restores verified status.
7. Disable one optional notification preference and confirm it saves. Security mail remains mandatory.
8. Force a temporary SMTP failure, confirm retry/backoff without a page-level 500, then restore SMTP and process the queue successfully.

## Release status

Released on September 21, 2026 after hosted SMTP, invitation, activation, recovery, verification, preference, delegated-scope, and queue acceptance. The hosted invitation column/value mismatch found during acceptance was corrected before finalization.
