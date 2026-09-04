# EMA Operations Hub 1.3.14 public home foundation

This update adds a public, mobile-friendly entry page at the application root. The authenticated operations dashboard moves to `/dashboard`. All paths continue to use the configured base URL and base path.

## Installation

1. Back up the application files and database.
2. Extract and upload the FTP update over the application root with paths preserved. Do not delete `config/app.php`, `storage/`, uploaded evidence, Pager Audio recordings, or module data.
3. Sign in. Successful authentication now opens `/dashboard`.
4. Open System, then System updates, and apply `025_public_home_foundation.sql`.
5. Confirm Core reports version 1.3.14 with no pending Core migration.
6. Open Administration, then Public home page.

## Safe initial configuration

The migration publishes only generic introductory content. EOC and weather sections are hidden by default. Configure the page title, public introduction, approved contact information, and preparedness link before enabling additional sections.

The EOC and weather fields in this milestone are manual publication controls. They do not inspect or expose incidents, assessments, personnel, internal EOC notes, or external feeds. A future release may connect approved data through an explicit server-side publication policy.

## Acceptance checklist

1. While signed out, open the application root and confirm the public page loads without a login redirect.
2. Confirm Staff sign in opens the existing secure login and successful login opens `/dashboard`.
3. Confirm the authenticated navigation Dashboard link opens `/dashboard`.
4. As a System Administrator, open Administration, then Public home page.
5. Save a test public notice, contact method, EOC status, and weather fallback. Confirm only enabled sections appear publicly and all text renders as text rather than HTML.
6. Enter a non-HTTP URL and an invalid email and confirm each is rejected.
7. Disable public content and confirm the root shows a minimal unavailable message plus Staff sign in, without exposing configured status details.
8. Test at phone width and confirm navigation, cards, buttons, and long text remain usable without horizontal scrolling.
9. Confirm `/incidents`, `/eoc`, `/damage-assessments`, `/health`, and `/dashboard` still require their existing authentication and permission checks.
10. Review the protected log for new errors, then remove any test notice before acceptance.

Do not mark the 1.3.14 changelog entry Released or public until this checklist passes on the hosted test installation.
