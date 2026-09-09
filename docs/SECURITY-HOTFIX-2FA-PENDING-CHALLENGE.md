# 2FA pending-challenge enforcement hotfix

This focused update closes a navigation bypass in which a valid password for a 2FA-enabled account could create a pending challenge while the browser still navigated to other routes. The central request router now redirects every request with an active pending challenge to the 2FA verification page, allowing only verification and explicit sign-out until the challenge succeeds or expires.

## FTP update

1. Back up the application files and database.
2. Upload `app/Core/App.php` with its path preserved over the application root.
3. Upload this document under `docs/` if release documentation is desired.
4. Keep the existing scheduled jobs disabled only for the brief file replacement window, then restore their prior state.
5. Start a fresh login in a private browser session, submit the password for a 2FA-enabled account, and attempt to open Dashboard, Incidents, EOC, Administration, and a direct URL before entering the code. Each must return to the verification page.
6. Complete a valid code and confirm normal navigation resumes. Confirm Cancel/sign-out returns to login and does not leave an authenticated session.

This is a request-flow security fix and does not require a database migration. It does not change the configured grace period, challenge lifetime, recovery codes, or role policy.
