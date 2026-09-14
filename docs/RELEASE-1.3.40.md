# Core 1.3.40 - Changelog without pins

Acceptance: user confirmed the hosted update on 2026-09-14. This records user
acceptance, not a new independent browser test. Live Released/Public status is
not independently verified. Distributed migrations and ZIP remain unchanged.

Removes the pin checkbox, admin Pinned badge, public Latest badge and highlighted
card borders associated with pins. Both lists sort by version descending, then
record ID descending for a stable tie-break. Existing database flags are ignored;
changelog saves write zero regardless of a stale or crafted pin input.

The legacy column remains for compatibility with historical migrations. No old
migration checksums change. Incident activity pinning is unrelated and unchanged.
Publication permissions, CSRF checks, Released/Public filtering and release text
are unchanged. Migration 053 adds this update as Ready for Testing / Private;
the one-time historical publication in 052 does not auto-publish future entries.

## Cumulative FTP update from Core 1.3.37 through 1.3.39

1. Back up files and database.
2. Extract the ZIP and upload its contents over the active application directory
   (currently /EOCHUB/), preserving paths. No configuration or runtime data included.
3. In System updates apply pending Core migrations 051, 052 and 053 in order.
   Already applied migrations need not be repeated. No module reactivation needed.
4. Confirm Core 1.3.40 and zero pending Core migrations.
5. Check public and admin changelogs: no pin badges/highlights, newest versions
   first even when old entries were pinned. Confirm the add/edit form has no pin.
6. Edit and save an existing entry, confirming its text and publication settings
   remain intact. Confirm private entries stay absent from the public page.

After hosted acceptance, mark 1.3.40 Released and Public in changelog administration.
No clean-install ZIP or browser updater is included. Future clean-install packages
will use the corrected source. Existing downloaded archives remain unchanged.
