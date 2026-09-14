# Filename decoder local verification - 2026-09-14

Core 1.3.41 / Pager Audio 1.4.0-beta remains a hosted-test candidate.

Follow-up validation added 12 passing checks without changing deployed runtime
source or the previously issued FTP ZIP:

- Four real local MySQL/scanner checks using synthetic, non-playable file fixtures:
  identical content from another receiver remains duplicate; distinct same-second
  content is retained; overlapping profiles yield unassigned review; corrupted
  stored profile JSON prevents importing instead of silently falling back.
- Eight controller unit checks with explicit authentication/database/view test
  doubles: GET and POST deny non-system administrators, required permission and
  CSRF rejection, preview without writes, invalid action rejection, ambiguous
  sample save rejection, and authorized save/audit/redirect.

The expanded scanner suite passes 12 checks total. Combined decoder/profile/view/
controller/scanner coverage now totals 67 checks. The prior 22 interface regression
checks are separate. Temporary tables shadow mutated database tables; synthetic
file fixtures were removed, and the local MySQL server was shut down afterward.
No hosted data or user account was changed. Controller test doubles are not proof
of live session enforcement; hosted direct-URL tests remain required.

Still pending: actual hosted upload/version confirmation, profile save/reload,
real MP3 playback, rule exclusions, unknown agency workflow, incident linking and
cross-agency access checks. Follow docs/RELEASE-1.3.41.md. Do not mark released
solely from local validation.
