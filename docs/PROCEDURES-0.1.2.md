# Procedures 0.1.2-alpha — accepted 2026-09-09

The operator accepted the hosted update on 2026-09-09. This records operator-reported acceptance, not an independently observed browser test.

Adds procedure administration search, status filtering and 25-row pagination. Search and counts are restricted to permitted active agency memberships. Out-of-range page numbers are clamped. Editor links retain search state. Corrects stale Return to Help wording to Return to Procedures.

Upload this module over the accepted Procedures 0.1.1 installation after backing up. Deactivate Procedures, apply module migration 002_guides_release_changelog.sql and reactivate. Core remains 1.3.33. Migration 001 is included unchanged.

Migration 002 adds the requested accepted Guides/Procedures 0.1.1 changelog entry under version procedures-0.1.1-alpha, with status Released and date 2026-09-09. It leaves public visibility off and does not change an existing entry with the same version. It does not claim 0.1.2 has passed acceptance.

Hosted checks: title/body search, each status, clear, no results, previous/next on a library exceeding 25 records, editing from filtered results, and counts/results scoped to the editor's agencies. Verify the accepted Guides entry appears in changelog administration without manual text entry. Existing public-reader and print behavior remains unchanged.

Local whitespace, manifest, and archive checks passed. Hosted acceptance was reported by the operator. Migration 002 remains unchanged after deployment.
