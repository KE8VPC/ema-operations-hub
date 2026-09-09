# Help Center 0.2.1-alpha — accepted 2026-09-09

Operator reported hosted acceptance passed: new guide visibility, offline/weather searches, printing a subset, limited-role guide filtering, and print-permission enforcement. These are operator-confirmed results, not local PHP runtime test results.

Adds four system guides: Pager Audio, operational mapping, weather alerts, and field/offline assessments. Each uses the corresponding feature view permission for search and print visibility. Total bundled guides: nine.

Upload the complete module folder. Deactivate and reactivate Help Center to refresh the installed version. No migrations; Core remains 1.3.33. This package includes the 0.2.0 print functionality.

Test the four guides as an administrator, search for offline and weather, and print a subset. With a limited role, verify unavailable feature guides are excluded from both search and print. Confirm a user without help-center.print cannot open /help/report directly. Printing also requires help-center.view.

Manually record the accepted module changelog entry. No changelog-only migration is included.
