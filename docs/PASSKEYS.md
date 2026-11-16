# Passwordless passkeys and security keys

OPSHUB supports user-initiated passwordless WebAuthn sign-in. A registered device or compatible FIDO2 security key verifies its user with a biometric or PIN. Registration requires a discoverable credential and user verification; older touch-only U2F keys cannot provide this flow. Available choices depend on the browser, operating system and authenticator.

OPSHUB stores the public credential, a random account handle, a user-supplied name, counters and security timestamps. It does not receive biometric data or the private key. Attestation is `none`; this feature does not certify particular hardware or enforce a hardware-only policy. There is no external authentication provider, metadata download or automatic credential prompt.

## Updating an existing installation

1. Back up the database and installation, then replace the files from the combined update. Preserve private configuration, storage, database files and existing `.htaccess` files.
2. Apply additive core migration **114_passkey_credentials.sql** through the existing System Updates page. It creates three InnoDB tables and does not rewrite users, passwords, authenticator enrollments or operational records. Do not run a fresh installer or reset the database.
3. Keep the configured public base URL on HTTPS, with PHP OpenSSL and mbstring enabled and the existing application key intact. Serve the complete application over HTTPS; the host's HTTPS enforcement remains required. Passkey controls remain unavailable until the schema and prerequisites are ready. Existing password/authenticator login continues before migration.
4. Sign in normally and open **Account → Account security → Passkeys and security keys**. Enter a name and the current account password, then complete the browser/device registration yourself. If an authenticator is already configured and its verification is not recent, enter a fresh code. A code already consumed at login cannot be reused.
5. Keep an independent backup method before relying on one device: another passkey or a configured authenticator with privately saved recovery codes. Sign out and test **Sign in with a passkey or security key**. Email and password are not required for that button.

The browser's credential creation and biometric/PIN prompts must be completed by the account owner. Never send credentials, QR codes, recovery codes or PINs to support or into a chat.

## Existing login and recovery

- Password plus the configured authenticator/recovery-code flow remains available. A registered key can also complete the challenge following password entry.
- For a key-only account, a password alone cannot obtain an authenticated operational session. Password recovery does not remove registered keys. Losing every key without an authenticator backup requires the existing authorized administrator recovery process.
- Existing role-based and individually forced MFA requirements accept a verified passkey. A password-only account that must enroll is sent to Account security to choose a passkey or authenticator. A successful passkey sign-in does not require an additional authenticator code.
- Adding or removing credentials requires the current password and, where already enrolled, a recent verified passkey/authenticator session or a fresh authenticator code. Recent verification lasts five minutes. An account may have up to ten active keys.
- Removing a key retains its revoked registration for security history and signs out every account session. The last key cannot be removed from an account requiring MFA until another key or authenticator is configured. Credential removal and session revocation must both succeed in the same database transaction.
- The existing authorized administrator MFA reset now revokes passkeys as well as authenticator enrollment/recovery codes and sessions, and requires enrollment again. Its existing permission, configured-agency boundary, administrator-password and reason requirements remain. Self-reset from that page is forbidden. A credential-schema inspection error fails the reset rather than claiming unknown credentials were revoked.

## Hostnames, transfers and privacy

The relying-party ID is the hostname from the configured public HTTPS base URL. Verification additionally requires its exact origin, including a nondefault port. OPSHUB does not derive this trust boundary from a request Host header or accept framed/cross-origin ceremonies.

Passkeys are scoped to a hostname, not an application folder. Untrusted applications or separately managed agencies should use distinct hostnames; installing in different paths on one hostname does not create WebAuthn origin isolation. Moving to a new hostname requires registration there. Existing backup/restore procedures still require review before moving accounts between installations.

The new credential, handle and attempt tables are excluded from portable configuration and agency-scoped data exports. They are retained in encrypted full-site backups for recovery on the original hostname. Optional agency sharing does not exchange passkeys or member login credentials.

After a fresh installation or configuration restore, a browser can still offer a passkey saved for the same hostname. Check **Account Security → Passkeys and security keys** after using another configured sign-in method. If the key is absent, register a new one on the current installation and verify it before removing any older browser entry.

## Verification and operating limits

Challenges are session-bound, single-use at verification and expire after three minutes. Assertions require exact origin, RP hash, account handle, signature, user presence and user verification. Account eligibility, registration state, pending-login binding and secure session registration are checked before granting authority. Revoked keys cannot authenticate. Known keys cannot silently become password-only accounts when part of the passkey schema is unavailable.

Non-backup credentials enforce increasing nonzero signature counters. Synced passkeys may have counters that differ across devices; their valid signed assertions retain the maximum counter and audit a counter warning when appropriate. Fresh challenges and user verification remain mandatory. Backup eligibility cannot change unexpectedly, and an invalid backup-state combination is rejected.

Passkey starts and failed authentications have five-minute IP budgets; enrollment/revocation has an account-and-IP budget. IPs in this table are application-keyed hashes. Successful authentications do not consume the failed-login budget. Attempt rows currently remain until ordinary database maintenance; no new automatic deletion or scheduled job is introduced.

Local validation on PHP 8.5:

- 73 real-signature, account/session, fallback, partial-schema, revocation and portable-export checks using synthetic keys and an isolated SQLite SQL adapter.
- 37 isolated Chrome checks using a virtual CTAP2 authenticator and real local PHP routes: registration, passwordless and password-pending login, required-MFA gates, CSRF/no-store responses, malformed input, cancellation, unsupported-browser fallback and 1366/768/390 layouts. The test shell substitutes local layout/module services; its redirect adapter preserves destinations/cookies using intercepted navigation. It does not prove native hosted HTTP redirects or real hardware behavior.
- 39 enrollment/password routing checks, 10 login-lockout checks, 11 optional cleanup-entry authentication checks, 13 authorization-performance checks and 60 real PHP session-cookie/rotation checks. Some identity, routing and SQL services are fixture adapters.

The older generic configuration-restore harness still lacks its single-agency fixture dependency and was not a passing restore check. The new focused tests exercise real scoped configuration export and verify exclusion of all three credential tables. No production backup, restore or native MySQL migration/concurrency acceptance is claimed.

Remaining hosted acceptance after upload: apply migration 114; register a real device and, if available, a separate security key; test fresh passwordless login, retained password/authenticator/recovery-code login, cancellation and unsupported devices; test removal/session sign-out and authorized administrator recovery on a fictional account. Do not reset the only administrator's enrollment as a test. Native MySQL locking, the hosted session handler, actual HTTPS redirects and browser/device interoperability remain acceptance boundaries.

## Dependency provenance

Verification uses vendored [lbuchs/WebAuthn 2.2.0](https://github.com/lbuchs/WebAuthn/tree/20adb4a240c3997bd8cac7dc4dde38ab0bea0ed1), pinned to commit `20adb4a240c3997bd8cac7dc4dde38ab0bea0ed1`. Its MIT license, original source notices and per-file SHA-256 manifest are in `app/Libraries/WebAuthn/`. Only attestation `none` is enabled. OPSHUB adds stricter exact-origin, framing, encoding, account and session checks around the library. See also the [WebAuthn specification](https://www.w3.org/TR/webauthn-3/).
