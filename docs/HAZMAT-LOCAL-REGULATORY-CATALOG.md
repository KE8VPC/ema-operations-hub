# Local EPA regulatory reference catalog

HazMat includes the **April 2025 EPA List of Lists main chemical table**, reviewed October 29, 2026. The 1,934 entries preserve the first ten displayed source columns, their native string/number/blank distinctions, Excel row numbers and the complete main-table code notes. The other worksheets, PDF introductory material and PDF appendices are outside this increment. Nothing in the catalog evaluates reporting obligations, exposure limits, evacuation distances or release plumes.

## Use and permissions

Enable HazMat and grant `hazmat.view` using the existing module and role controls. Search HazMat by chemical name, CAS/category identifier or CompTox identifier. The local EPA results do not require NIOSH, ERG, Document Library, a live EPA request, an agency discovery step or a provider account. Those other resources retain their own permissions and availability. PubChem and CAMEO retain their existing explicit online behavior.

The EPA card opens `hazmat/epa`, a dedicated alphabetical list with EPA-only search and 50 entries per page. It starts with a blank search and all catalog entries; it does not submit an example chemical. The main HazMat search continues to include EPA matches alongside other accessible sources.

Open a result to view its raw source values, source edition, scope, workbook SHA-256 and code notes. Blank source cells are identified as blank; they are not zero, a verified absence or a finding that reporting is unnecessary. Quantities and symbols are not parsed into decisions. Consult the official regulations and publisher introductions for interpretation and verify current requirements before use.

The printable view includes the same source values and all main-table code notes. A JSON reference download includes those values, provenance and a copy hash. `copy_sha256` is SHA-256 over the preceding object without that key, serialized using PHP `JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES` with compact separators and preserved insertion order. It is an integrity identifier, not a publisher signature. Downloads do not attach themselves to records. Use the destination record's explicit **Attach local HazMat reference** workflow for [fixed operational evidence](HAZMAT-FIXED-EVIDENCE.md). Row links contain the workbook hash prefix so replacing the edition cannot silently retarget an old reference link to a different chemical.

HazMat administration appears under Module administration and requires `modules.manage`. It shows catalog status and permitted NIOSH/ERG administration links. Operational lookup pages contain no catalog configuration controls.

## Distribution and updates

`modules/hazmat/data/` contains generated immutable public reference files, not an agency database:

- `epa-list-of-lists.json`: checked source rows, notes, column labels and provenance; required fallback.
- `epa-list-of-lists.sqlite`: optional read-only search index.
- `manifest.json`: byte hashes, source workbook hash and expected record count.

The reader checks the JSON hash and source metadata before use. It uses SQLite read-only with `query_only` when the extension and a matching SQLite file are available; otherwise it searches the checked JSON. A corrupt SQLite file falls back to JSON. Missing or corrupt JSON makes the catalog unavailable rather than presenting a false empty result. These checks detect mismatched/corrupt assets, not a malicious publisher or someone able to replace application code and its manifest.

Local lookup alone needs no MySQL migration, polling job or new runtime dependency. Fixed operational attachments additionally require HazMat module migration `002_fixed_reference_evidence.sql`. Upload the matching runtime files and all three assets together. The Windows SSH deployment allowlist excludes SQLite files; JSON lookup still works with that deployment method. A reviewed ZIP can include both public catalog assets. Never broaden the deployment allowlist to include operational databases.

Rebuild only from the reviewed official workbook using a development environment with Python and `openpyxl`:

```powershell
python tools/dev/build-hazmat-list-of-lists.py <local-reviewed-workbook.xlsx>
php -d extension=mbstring -d extension=pdo_sqlite tools/dev/test-hazmat-catalog.php
```

The builder pins the workbook SHA-256 and rejects another edition or altered workbook. A new edition requires explicit review of headers, row boundaries, source codes, scope and row IDs, followed by validation and a new matching asset set. Runtime lookup never downloads or rebuilds a catalog. Original downloaded workbook files remain outside Git; the upstream URLs and hash are retained.

## Sources and limits

- [Official EPA consolidated List of Lists](https://www.epa.gov/epcra/consolidated-list-lists)
- [April 2025 workbook](https://www.epa.gov/system/files/documents/2025-04/microsoft-excel-version-of-the-comprehensive-list-of-lists-updated-april-2025.xlsx)
- [April 2025 PDF with introductory material and appendices](https://www.epa.gov/system/files/documents/2025-04/consolidated-list-of-lists-updated-april-2025.pdf)
- [EPA disclaimers and reuse notice](https://www.epa.gov/web-policies-and-procedures/epa-disclaimers)

EPA identifies the consolidated list as a reference tool, not the definitive regulatory source. Preserve publisher notices and examine source-specific conditions before redistribution. No EPA endorsement, regulatory certification, continuous freshness guarantee or offline CAMEO/reactivity calculation is claimed.

Local catalog, permission and synthetic layout tests are distinct from hosted acceptance. Hosted acceptance is deferred at the user's request.

## Local verification — October 29, 2026

- Compared all 19,340 source cells and the 41 main-table notes to the reviewed workbook. All three generated assets reproduce byte-for-byte; a different workbook hash is rejected.
- Exercised SQLite and forced JSON readers, search parity, literal wildcard handling, read-only writes, corrupt/missing SQLite fallback, corrupt JSON rejection, pinned row IDs, unchanged-row exports and copy hashes.
- Exercised the new controller routes with denied permission, disabled module and unavailable module fixtures; rejected malformed IDs and another edition's IDs. Checked HTML escaping and rendered administration status.
- Checked search, administration and reference fixtures at 390, 768 and 1440 pixels in local Chrome. Generated Letter and A4 reference PDFs; checked source hash, final note and page contents, then visually inspected the rendered pages. The representative chlorine reference prints on three pages with complete notes.
- Existing module navigation, view boundary and baseline CSP checks pass. These are isolated local fixtures and source checks, not a hosted login, provider request or production deployment.
