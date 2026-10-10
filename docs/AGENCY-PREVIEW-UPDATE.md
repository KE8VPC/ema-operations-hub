# Site Administrator agency preview

Extract into the site root. No migration required.

Open **System → View as agency user**. Select an active agency, Show agency accounts, then select an active account with that primary agency. Choose an Agency Administrator to view agency settings, or another user to inspect that role's navigation and record access. Site Administrator accounts cannot be selected.

The preview uses the selected user's actual permissions and memberships, including sharing and restricted-access permissions. It does not change their roles, primary agency, credentials, two-factor configuration or sessions. Your authenticated administrator session remains yours. No user password is needed. All preview audits remain attributed to the administrator and include the target context.

Preview is read-only, including blocking posted actions, account-security routes, email-verification and OAuth callbacks. Pseudo-cron does not run from preview requests. Existing print and download permissions still apply. A banner with Return to Site Administrator appears in the main and print views (hidden on paper). Return to normal access to make repairs.

Preview expires after 30 minutes. An inactive target user or primary agency ends it. Writes submitted from an expired preview are rejected, and changing mode rotates the form token. It applies to every tab sharing this browser session; use another browser session if normal administrator access is needed alongside it. The feature cannot represent a hypothetical role without an actual account and does not validate that user's sign-in, device or provider credentials.

Local validation: 20 identity, permission, membership, administrator-bypass, write-blocking, expiry, audit and session checks passed against a disposable database. Hosted acceptance remains pending upload.
