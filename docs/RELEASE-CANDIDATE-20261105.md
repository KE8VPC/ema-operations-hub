# November 5 release preparation

This is a focused release checklist, not a new repository-wide security audit or a declaration that all historical roadmap items are complete.

## Ready locally

- The numbered local updater queue and previous report/form fixes are in installed build 2026110510, confirmed by read-only comparison with retained release inventories on November 5.
- The next patch addresses the Google SITREP pagination defects in the supplied six-page PDF: impact-count spacing, compact tables, bounded charts, graph-note grouping and an export timestamp/page-number footer. It does not change schemas, saved reports, existing Google copies or export permissions.
- Formatted document structure, embedded chart/image safety and synthetic provider import: 41 checks passed. Actual export controller authorization and saved-template boundary: 19 checks passed. OAuth callback lifecycle: 45 checks passed, including configured-agency changes during authorization. Provider/database services in these tests are synthetic.
- All 89/724 saved text runs in short/long actual-template documents are unchanged from the previous exporter. Generated documents reopen through the local Word-format reader.
- Browser screen layouts: 198 report checks and 54 correction-form/briefing-card checks passed at desktop, tablet and phone widths. Six report route/link permission pairs passed static checks. These are local synthetic checks, not hosted or physical-device acceptance.

## Next upload acceptance

1. Install the signed 2026110510 → 2026110511 patch through the existing updater. It contains five runtime files, including build identity, and no database migrations. Existing backup and approval steps still apply.
2. Create a fresh Google Docs copy of the same saved SITREP. Check the impact-count gap, graph captions/notes, footer timestamp, page-number fields and agency branding. Existing copies do not acquire new formatting.
3. Check one report containing a saved photo. The supplied PDF confirmed logo and chart conversion, not photo conversion. Inspect native print/PDF page breaks and a physical print when available.

## Remaining release decisions and limitations

- The existing queue implementation still needs hosted multi-release sequence/recovery acceptance. Remote multi-release discovery is future work; it is not part of the local upload queue.
- Successful updater backups are not proof of restoration. Isolated restore and interrupted-update recovery remain separately recorded acceptance tasks.
- An independent Document Library reviewer session and real device GPS/offline field acceptance remain open. These were previously deferred; they are not newly discovered defects or a reason to restart the completed source review.
- AES Ohio's last reviewed saved utility reading reported a check failure while two other providers were current. Partial coverage is explicitly shown and the failed reading excluded. Its cause has not been established; no provider polling or settings were changed in this pass.
- The older standalone operational-context harness still needs fixture maintenance for current core dependencies. This is a known harness limitation, not a passing check or confirmed runtime defect. Native MySQL Google integration was not rerun here.

Before customer handoff, decide which outstanding acceptance items are required for that customer's enabled features and record any deferrals. Do not present deferred device/provider/recovery checks as completed. Changelog publication remains reserved for an explicitly finalized milestone.
