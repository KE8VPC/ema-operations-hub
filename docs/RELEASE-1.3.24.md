# EMA Operations Hub 1.3.24

This testing milestone adds the Emergency Response Guidebook 2024 module. It provides permission-controlled lookup by UN/NA number or material name, the complete Orange Guide sequence from 111 through 174, incident reference linking, provenance and validation reporting, and a guarded CSV export.

The bundled reference migration was generated from the official accessible English ERG 2024 PDF only after its 392-page count and SHA-256 hash were verified. The independently extracted Yellow and Blue indexes contain the same 2,767 UN/NA-to-guide pair rows, with no missing or extra pairs. Known anchors for UN 1017 Chlorine / Guide 124, UN 1203 Gasoline / Guide 128, and UN 1005 Ammonia, anhydrous / Guide 125 are also recorded as validation checks.

This is an initial transportation-response reference aid, not a replacement for the complete official guide, current shipping papers, container markings, local protocols, qualified hazardous-materials personnel, or emergency consultation. Green Table 1 and Table 3 protective-action distance values are deliberately not imported and no distance calculation or map overlay is enabled in this milestone. Their rotated table layout requires a separate extraction and dual-review acceptance process.

## Upgrade

1. Back up the application and database.
2. Extract the FTP update over the application root with paths preserved.
3. Apply Core migration `037_release_1_3_24.sql` from System updates.
4. Open System → Modules, apply both Emergency Response Guidebook migrations, and activate `emergency-response-guidebook` 0.1.0-alpha.
5. Assign `erg.view`, `erg.link`, `erg.manage`, and `erg.export` only to appropriate roles.
6. Review the private 1.3.24 changelog entry after acceptance testing.

## Acceptance checks

1. Modules reports the ERG module enabled and healthy with zero pending migrations.
2. ERG administration reports 2,767 materials, 64 guides, the pinned source hash, passing PDF/guide/anchor checks, and an exact Yellow/Blue UN/NA-to-guide pair comparison.
3. Searches for `1017`, `Chlorine`, `1203`, and `Gasoline` return Guide 124 or 128 as appropriate.
4. A material opens its guide and the guide displays its response text and associated materials.
5. An authorized user can link a material to a visible test incident; the linked ERG card appears on the incident page; unlinking removes it.
6. A user without `erg.link` cannot create or remove incident links. Existing organization, sharing, and restricted-incident visibility rules remain enforced.
7. CSV export downloads only for a role with `erg.export` and opens without active spreadsheet formulas.
8. The interface states that Green Table distances are unavailable rather than estimating or presenting incomplete values.

Hosted acceptance completed successfully on 2026-09-06. The module reported healthy with zero pending migrations; material and guide lookups, incident linking and unlinking, permission enforcement, CSV export, source validation, and the explicit Green Table calculation limitation were confirmed. The administrator reviewed the 1.3.24 changelog entry on the hosted installation.
