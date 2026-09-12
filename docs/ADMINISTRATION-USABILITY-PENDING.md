# Administration usability — local follow-up

Included in the cumulative Core 1.3.36 FTP testing package. Not hosted-accepted. Existing 1.3.34/1.3.35 test deferrals remain until the combined checklist passes.

- Home label replaces the main Dashboard navigation text; URL unchanged.
- User lifecycle history shows actor, action, timestamp and reason with 25-event server-side pagination. It uses migration 048's existing history table; no extra migration. System Administrator plus users.manage required on direct URLs. No history editing/deletion controls.
- Role editor: SITREP grouping, print/selected filters, Clear filters and explanatory guidance. Existing assignments remain unchanged unless saved by the operator.
- Users: GET search, status and exact combined-role-profile filters, stable 25-user pages, preserved filters in navigation and empty-result guidance. Works without JavaScript. Filters and role choices derive only from the already-authorized, nondeleted directory results.

## Later hosted checks

1. Search by name, email and agency; combine role/status filters; Clear restores the scoped list.
2. With over 25 test users, check consecutive pages, preserved filters, no duplicate equal-name rows, and clamping invalid/out-of-range page values.
3. A delegated administrator cannot see foreign/global/multi-agency accounts outside the existing scope or their role choices. Deleted users stay excluded.
4. Edit and session-revocation actions retain their checks. Browse on a phone and with JavaScript disabled.
5. Role filters retain hidden selections on save, group select/clear affects visible permissions only, System Administrator remains protected, and no-match feedback is clear.
6. Complete deferred print and user-deletion acceptance before release.
7. Lifecycle history: empty state, delete/restore event order, special characters/multiline reasons, over-25 pagination and invalid-page clamping. Non-system administrators must be denied the direct history URL; unknown users return 404 for authorized administrators. History remains after restoration.

No local PHP executable is available. Source checks are not runtime validation. User directory filtering currently runs over the existing scoped result set in PHP; database pagination optimization remains separate.
