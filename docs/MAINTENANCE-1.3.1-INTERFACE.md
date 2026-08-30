# 1.3.1 consolidated interface maintenance update

This is a file-only maintenance overlay for EMA Operations Hub 1.3.1. It does not apply or replace database migrations, `config/app.php`, stored uploads, logs, Pager Audio recordings, or runtime cache files.

## Included changes

- Finalized login-session registration, anonymous-session renewal, and database-clock inactivity checks.
- Pager Audio list reduced to five columns, with agency and page time combined.
- Wider, labeled Pager Audio review controls and responsive horizontal scrolling.
- Cleaner Pager-generated incident headings, readable dispatch time, short reference, and expandable technical incident number.
- Cleaner names for newly generated Pager incidents.
- Two-column compact System Health checks on large screens, while Module Health remains full-width.
- Generic Pager Rule placeholders and a required neutral Organization prompt.

## Installation

1. Keep the Pager Audio cron disabled if the 1.3.1 Core and plugin migrations have not yet been applied and manually accepted.
2. Back up the existing application files and database.
3. Upload the ZIP into the directory containing `index.php`, normally `auglaize.co/ema/`.
4. From that directory, inspect it with `unzip -l ema-operations-hub-1.3.1-consolidated-interface-update.zip`.
5. Extract it with `unzip -o ema-operations-hub-1.3.1-consolidated-interface-update.zip`.
6. Run the syntax checks below.
7. Remove only the uploaded ZIP after successful extraction.
8. Sign out and back in once, then hard-refresh the Pager Audio, incident, Pager Rules, and System Health pages with Ctrl+F5.

## DreamHost syntax checks

Run from the application directory:

```sh
php -l app/Core/Session.php
php -l app/Core/SessionRegistry.php
php -l app/Views/admin/pager-rules.php
php -l app/Views/health.php
php -l app/Views/incidents/show.php
php -l plugins/pager-audio/Views/index.php
php -l plugins/pager-audio/src/PagerScanner.php
php -l plugins/pager-audio/src/Controllers/PagerAudioController.php
```

Every command must report `No syntax errors detected`.

## Acceptance checks

1. Complete password and 2FA login, open several pages, sign out, and sign in again.
2. Confirm the newest `app_sessions` record is not immediately revoked.
3. Confirm Pager Audio displays Agency and Page Time together and Review actions are not clipped.
4. Expand link, ignore, create, or unlink controls without performing an unwanted operational action.
5. Open an existing `PAGER-...` incident and confirm it has a readable heading while preserving the technical incident number.
6. Open System Health on desktop and mobile widths; compact checks should use two columns only when space permits, while Module Health remains full-width.
7. Open Pager Rules and confirm the generic placeholders and required Organization selection.
8. Review the protected application log for new errors.

## Database boundary

This overlay contains no SQL. If the 1.3.1 migrations are still pending, apply Core migrations `009_multi_agency_sharing.sql`, `010_background_scheduler.sql`, and `011_release_1_3_1.sql`, followed by Pager Audio plugin migration `002_agency_candidates.sql`, using the normal update workflow. Keep the Pager Audio cron disabled until a manual post-migration scan succeeds.
