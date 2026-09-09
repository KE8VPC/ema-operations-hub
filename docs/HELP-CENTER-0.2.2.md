# Help Center 0.2.2-alpha — accepted 2026-09-09

The operator reported hosted acceptance passed: each contextual Help link opens its matching guide, existing page controls remain functional, and links are absent when Help Center is disabled or the reader lacks Help access.

Adds contextual Help buttons to Pager Audio, Operational Map, Weather Alerts, and Damage Assessments. Each opens a search for the matching guide in the current tab. The buttons require an enabled, compatible Help Center and help-center.view. Destination guides retain feature permission checks.

Upload the complete package with paths preserved over Core 1.3.33 and the accepted module versions. Deactivate and reactivate Help Center to refresh the version. No migration required. The package also contains four updated module/plugin index views.

Acceptance: follow Help from each of the four pages; confirm its matching guide and use browser Back to return. Verify links are absent when Help Center is disabled and for a role without help-center.view. Re-enable the module after testing. Verify existing page controls still render normally.

Local verification covered patch whitespace, manifest JSON, and ZIP/source consistency. Hosted acceptance is operator-confirmed; no local PHP runtime validation was performed. Update the changelog manually. No core version change or clean-install package.
