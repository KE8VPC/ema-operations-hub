# EMA Operations Hub 1.3.25

This testing milestone adds a review-only ERG 2024 Green Table dataset. It extracts Table 1 initial-isolation and protective-action distance groups and Table 3 container/wind matrices from the same pinned official English PDF used by the accepted ERG foundation.

The extraction contains 369 Table 1 distance groups covering all 522 Green-marked material names in the independently extracted Yellow index, with zero missing or extra names. It also contains all 22 Table 3 container rows across eight printed material headings representing the six common TIH gas groups.

These values are not operationally available. No calculator, incident decision tool, public output, alert, evacuation recommendation, or map geometry is introduced. Administrator approval means only that the extracted rows were compared with the official PDF; it cannot activate operational use.

## Upgrade

1. Back up the application and database.
2. Upload the FTP update over the application root with paths preserved.
3. Apply Core migration `038_release_1_3_25.sql`.
4. Apply Emergency Response Guidebook migrations `003_green_table_review_schema.sql` and `004_erg_2024_green_table_review_data.sql`.
5. Reactivate Emergency Response Guidebook `0.2.0-alpha` and confirm it reports healthy with zero pending migrations.
6. Open ERG → Edition and validation to review the extracted sample and Table 3 rows.
7. Leave both review statuses pending until an authorized reviewer compares the selected rows with the official PDF.

## Hosted acceptance

1. Confirm 369 Table 1 groups and 22 Table 3 rows.
2. Confirm validation reports all 522 Green-index names with zero missing or extra names.
3. Compare representative Table 1 rows from the beginning, middle, Table 3-referral set, plus-distance set, and end against the official PDF.
4. Compare every Table 3 row because that table has only 22 rows.
5. Save pending, approved, and rejected review states and confirm the audit log records `erg.green_table_reviewed`.
6. Confirm ordinary ERG material and guide lookup still works.
7. Confirm no Green Table calculator, incident distance result, public display, or map zone is available.

Do not approve the 1.3.25 changelog entry until hosted acceptance passes. Do not treat an approved review status as authorization to build or use an operational calculator.

Pre-acceptance correction: the generated Table 1 row identity now includes its pinned PDF page and row position. This distinguishes repeated material/distance entries and prevents a duplicate-key failure while retaining deterministic generation. A failed earlier attempt at migration `004` is safely replaced because the migration clears only the new Green review tables before inserting the complete dataset.
