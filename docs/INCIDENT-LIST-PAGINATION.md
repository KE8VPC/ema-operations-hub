# Incident list pagination and sources

Built October 6, 2026; hosted acceptance pending.

Default 10 incidents per page, with 25/50/100 choices. The scoped total and page query use the same agency, restricted-record, voided-record, status, source and search filters. Ordering is opened time descending, then ID descending. Search includes agency names as advertised by the existing search field. Filtering starts on page one; pagination links preserve all filters and page size.

The Source selector has only All, Audio and Active911. All includes manually created and other incidents. An incident linked to both dispatch sources appears under either corresponding filter; its Source column can still show Audio + Active911. Pager-generated incident numbers preserve their audio origin even if the recording is no longer linked. Current linked/created audio records also qualify. Active911 / CAD requires an active, non-unlinked CAD association with the active911 provider profile; this includes retained development fixtures for that provider and does not claim every record was fetched live. Repeated links do not duplicate rows. Source labels expose no payload or credentials and grant no extra source-view or playback permissions.

Optional integration tables are discovered before querying them so a fresh installation without those modules remains usable. No database migration is required. Original incident records are unchanged.

Local scoped SQLite tests cover more than the former 250-row cap, deterministic pages, final/invalid pages, selectable sizes, empty results, missing integration tables, source filters and removed-option fallback, duplicate links, inactive CAD associations and excluded agency/restricted/voided incidents. Desktop/mobile render checks passed. Hosted MySQL and real-account acceptance remain pending. The About page was reviewed; its existing capability summary remains accurate.

Upload the ZIP directly into the site root and refresh Incidents. Test 10-per-page navigation and source filters using your existing records.
