# OPSHUB checkpoint — October 10, 2026

Operator requested commit and push after confirming the latest neutral mapping defaults upload/migration, satisfactory logo loading, and updated GIS. This is a development checkpoint, not a release-candidate or compliance declaration.

Scope: agency workspace/role hierarchy and automation controls; multi-agency member directory; reporting branding; SITREP image copies and frozen river charts; selected river graph dashboard tiles; river controls and snapshot deletion; request lookup and batched gauge query improvements; database/GIS storage diagnostics; original-preserving logo derivatives; neutral GIS/weather text, dynamic GIS asset versions and validated map fallbacks; safe new-install OHGO boundary defaults; documented source cleanup and optional one-time hosted cleanup utility.

Technical migrations: Core 106/107 were confirmed applied earlier. Operational Mapping 000_neutral_traffic_bounds_defaults.sql now confirmed uploaded/applied. It inserts missing neutral defaults without overwriting saved settings or historical migration checksums. No fresh install requested or required for the checkpoint.

Validation: all 130 changed/new PHP files linted and git diff whitespace checks passed. Earlier targeted checks covered agency roles/modules/automation, report image preservation, graph scope, snapshot deletion, query equivalence, logo generation/fallbacks, inventory eligibility, coordinate precedence, provider-default preservation and cleanup boundaries. Package ZIP/source/checksum verification completed for delivered updates. Chrome checked neutral GIS/weather fields and 14-feature township rendering; old overlay asset wording led to the dynamic cache fix subsequently included in the operator-confirmed update.

117 source deletions exactly match the documented obsolete-file list: duplicate NERIS Core references, unreferenced historical package instructions, unminified editor script duplicates and unused TypeScript definitions. Current reference copies, minified editor assets and license notices remain. Hosted one-time obsolete-file cleanup execution has not been confirmed.

Next: measure large GIS viewport query, payload and browser-rendering costs before changing storage. Preserve full-resolution source geometry and label edits. Complete mobile/print/recovery/role regression checks before a release candidate; NERIS official submission acceptance and clinical ePCR compliance are not established. No approved development budget; continue low-cost efficient PHP/MySQL/shared-hosting work.

Generated exports, installed configuration, credentials, logs, uploads and local databases are excluded from Git. See ROADMAP-SUMMARY.md for current priorities.
