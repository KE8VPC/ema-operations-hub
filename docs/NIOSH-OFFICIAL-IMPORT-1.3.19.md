# NIOSH Official Catalog Import 1.3.19

Hosted acceptance completed September 5, 2026. Core 1.3.19, Safety References 1.2.0-beta, and all 677 Publication 2005-149 records passed the application checks.

Safety References 1.2.0-beta adds a reviewed migration dataset extracted from the administrator-supplied official September 2007 third printing of DHHS (NIOSH) Publication 2005-149. It also retains controlled administrator-initiated imports from the current official CDC/NIOSH Pocket Guide chemical-name indexes and NMAM 5th Edition method-number index. Historical records remain marked for verification and do not replace current CDC records or qualified professional judgment.

## Upgrade

1. Back up the application and database.
2. Deactivate Safety References and NIOSH NMAM.
3. Upload the package with paths preserved.
4. Apply Core migration `033_niosh_official_catalog_import.sql`.
5. Apply module migration `002_official_niosh_import.sql`.
6. Apply module migration `003_niosh_pocket_guide_2005_149.sql` to load the 677 historical Pocket Guide records.
7. Reactivate the module and confirm Core `1.3.19`, module `1.2.0-beta`, zero pending migrations, zero failures, and healthy status.

No changelog-only migration is included. After hosted acceptance, update the 1.3.19 changelog entry manually when notified.

## Population

Open NIOSH → Safety Reference Catalog. Import Pocket Guide letters individually from A through Z. Then run the NMAM 5th Edition method-index import. Each run is bounded, transactional, audited, and safe to repeat. The success message reports scanned, created, updated, and unchanged counts.

Some hosting networks may be blocked by CDC with an SSL timeout or HTTP 403 response. The administration page then shows a useful error instead of a 500. Use the official index link, save the corresponding page in the browser as HTML only, and upload it through the matching import form. Source HTML is limited to 5 MB, parsed in memory, and never retained or published.

New records remain `Verification needed`. A later import updates source-controlled metadata but does not erase an administrator's verification status, verification history, enabled state, or incident relationships.

Migration `003_niosh_pocket_guide_2005_149.sql` is retry-safe. It refreshes PDF-derived metadata while preserving existing verification decisions, enabled states, verification history, and incident relationships. The migration identifies every record by a stable Publication 2005-149 reference key and retains the original PDF page in its revision label and summary.

## Acceptance

1. Apply migration `003_niosh_pocket_guide_2005_149.sql` and confirm 677 Publication 2005-149 records appear as `Verification needed`.
2. Confirm representative A, M, and Z records show title, CAS number where supplied, synonyms, PDF page provenance, and the official publication URL.
3. Reapply checks through a clean test database and confirm records are not duplicated.
4. Verify one record and confirm a later controlled import preserves its verification status and history.
5. Import NMAM and confirm method numbers, names, 5th Edition label, and official CDC links appear.
6. Search by chemical name, synonym, CAS number, and method number.
7. Link a reviewed record to a test incident and confirm the link survives a metadata refresh.
8. Confirm each web import creates an audit event and a failed or changed CDC response makes no partial database changes.
9. Confirm users without catalog-management permission cannot invoke imports.

The Pocket Guide is general industrial-hygiene reference material. It does not replace the Emergency Response Guidebook, local protocols, a safety officer, medical direction, or a qualified industrial hygienist. NMAM method selection and sampling design require appropriate professional review.
