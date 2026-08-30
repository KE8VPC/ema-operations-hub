# Changelog and release status 1.2.5

## Visibility model

The public page is available at `/changelog` under the configured installation path. It displays only entries that are both marked `Released` and explicitly set to `Publicly visible`. Planned, In Development, and Ready for Testing entries remain private even if an administrator attempts to select public visibility; the server rejects that combination.

System Administrators receive the `changelog.manage` permission after migration `007_changelog.sql`. The administrator page supports creating and editing version, title, summary, release date, status, categorized one-item-per-line notes, public visibility, and pinned placement. Every save records an audit event.

Public notes must not contain credentials, server paths, login thresholds, recovery commands, private integration addresses, security configuration, or unresolved vulnerability details.

## Acceptance test

1. Apply `007_changelog.sql` from **Updates**.
2. Confirm the Core version is 1.2.5 and there are zero pending migrations.
3. Open **Changelog** as a System Administrator and confirm versions 1.2.0 through 1.2.4 are Released and public.
4. Confirm version 1.2.5 is In Development, private, and pinned.
5. Open `/changelog` in a signed-out/private browser and confirm only Released/public entries appear.
6. Edit 1.2.5, set it Ready for Testing and select Publicly visible; confirm the application rejects the invalid combination.
7. After the full release passes acceptance testing, set 1.2.5 to Released, add the actual deployment date, enable Publicly visible, and save.
8. Confirm 1.2.5 appears first on the public page and the save appears in Audit.
9. Confirm Audit pagination controls work. Version 1.2.5 initially shipped with 50 records per page; the development build changes the next release default to 25.
