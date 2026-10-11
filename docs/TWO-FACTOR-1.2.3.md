# Authenticator two-factor authentication 1.2.3

Version 1.2.3 adds time-based one-time-password (TOTP) protection without requiring email or SMS. It works with common authenticator applications that accept a manual setup key.

## Security design

- A valid password creates only a short-lived pending challenge when 2FA is active. It does not create an authenticated application session.
- TOTP secrets are encrypted with Sodium authenticated encryption and the 256-bit installation key in `config/app.php`.
- Secrets, current codes, recovery codes, and enrollment addresses are never written to audit events or the integration outbox.
- The verifier accepts the current 30-second step and one neighboring step for clock tolerance, then records the accepted step to prevent replay.
- Challenges expire after the configured number of minutes. Repeated failures are limited per pending session and across recent account/IP attempts.
- Ten recovery codes are generated. Only password hashes are stored, and each code can be used once.
- Administrator resets require the administrator's current password and a reason, revoke the user's sessions, destroy the old secret and recovery codes, and force re-enrollment.
- The SSH-only recovery utility can reset an administrator's authenticator enrollment when no web administrator can recover access.

## Enrollment

1. Sign in with the account password.
2. Open **Account Security** or follow the required-enrollment redirect.
3. In the authenticator app, add a time-based account manually and enter the displayed setup key.
4. Enter the current six-digit code on the EMA Operations Hub setup page.
5. Print or securely save the ten one-time recovery codes.
6. Sign out and test a password-plus-authenticator login before relying on the account operationally.

The setup page also displays the standard `otpauth://` enrollment address for compatible local tools. The application does not send the secret to an outside QR-code website. A camera-scannable, locally rendered QR code is not included in this release; manual key entry avoids introducing an unreviewed QR dependency.

## Default policy

- System Administrators: required
- Agency Administrators: required
- Operators: required
- Viewers: optional
- Existing-account grace period: 7 days
- Challenge lifetime: 5 minutes
- Maximum invalid challenge attempts: 5
- Trusted-device bypass: not supported
- Public registration: not supported

Administrators can change role enforcement, grace period, challenge lifetime, and attempt limit at `/admin/security`. A user who is inside the grace period is directed to Account Security after login and must enroll before the deadline. An administrator reset requires immediate re-enrollment.

## Hosted acceptance test

1. Back up the database and `config/app.php`.
2. Apply `005_two_factor_authentication.sql` through **Updates**.
3. Open **System Health** and confirm Sodium, the encryption key, and HTTPS pass.
4. Keep one SSH session available while enrolling the first System Administrator.
5. Enroll the administrator, save recovery codes, sign out, and verify a complete 2FA login.
6. Try the same authenticator code twice; the second use must fail.
7. Use one recovery code, sign out, and verify the same recovery code cannot be reused.
8. From a second administrator account, reset a test user's 2FA with a reason and confirm the test user's sessions are revoked and re-enrollment is required.
9. Review audit events. Confirm no secret or one-time code is recorded.

Do not make the site public until these checks pass on the target host. Server time must be accurate because authenticator codes are time-based.
