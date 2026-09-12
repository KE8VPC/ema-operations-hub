# Core 1.3.36 — cumulative administration checkpoint

Status: cumulative FTP testing package prepared on 2026-09-11; hosted acceptance pending. Earlier 1.3.34 and 1.3.35 ZIPs do not contain all of these changes.

## Included work

- 1.3.34: role-based Incident, EOC and SITREP print endpoints and buttons.
- 1.3.35: recoverable user deletion, inactive restoration, revoked sessions/memberships/devices and retained historical attribution.
- 1.3.36: Home navigation label; SITREP permission grouping; role editor filters and guidance; user directory search/status/role-profile filters and 25-user pages; read-only lifecycle history with 25-event pages.

The next cumulative package must include migrations 047, 048 and 049. Migration 049 creates the 1.3.36 in-development changelog entry; it does not mark deferred releases accepted or overwrite manually edited entries. Existing migration files remain unchanged.

## One upload, combined acceptance

When ready, back up files and database, upload the new cumulative package over the correct application root, apply all pending Core migrations, and confirm Core 1.3.36 and zero pending migrations. Already-applied migrations are skipped. No module changes are required for this checkpoint.

Use disposable accounts and records. Keep a working System Administrator account and backup available throughout testing.

1. **Installation/navigation:** correct version, no pending migrations, Home link retains dashboard destination, existing modules available.
2. **Role editor:** SITREP group, print/selected filters, search, Clear and empty state; hidden selections preserved; protected System Administrator role unchanged.
3. **User directory:** searches and combined filters, 25-row pages with preserved filters, empty results, stable equal-name ordering and invalid-page clamping; agency administrator sees only existing manageable scope.
4. **Reports:** complete all six direct-URL/print-role checks in RELEASE-1.3.34.md. Test authorized print, view-without-print, print-without-view, revoked print and inaccessible records.
5. **Account lifecycle:** complete RELEASE-1.3.35.md checks: delete disposable user, deny login/session/device access, preserve authorship, reject stale edit, protect current/last-admin accounts, restore inactive, review before intentional reactivation.
6. **Lifecycle history:** correct actor/time/reasons, newest-first pagination, multiline/special-character escaping, history retained after restoration and direct URL denial for non-system administrators.
7. **Presentation:** phone layout and keyboard navigation; directory filters work without JavaScript. Check fresh application logs for unexpected errors.

Track results as pending/pass/fail/deferred per check. Do not treat a successful upload or a rendering page alone as authorization acceptance. Static checks are not PHP/MySQL execution; no local PHP runtime was available.

The explicit source file inventory is tools/dev/release-1.3.36-files.json. The FTP ZIP contains 27 files and excludes configuration, recordings, storage, database dumps, credentials and unchanged modules. Each archive file must match its source hash before delivery.
