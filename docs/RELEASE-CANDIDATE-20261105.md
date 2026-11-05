# November 5 release preparation

This is a focused release checklist, not a new repository-wide security audit or a declaration that all historical roadmap items are complete.

## Ready locally

- The numbered local updater queue and previous report/form fixes are in installed build 2026110510, confirmed by read-only comparison with retained release inventories on November 5.
- The next patch addresses the Google SITREP pagination defects in the supplied six-page PDF: impact-count spacing, compact tables, bounded charts, graph-note grouping and an export timestamp/page-number footer. It does not change schemas, saved reports, existing Google copies or export permissions.
- Formatted document structure, embedded chart/image safety and synthetic provider import: 41 checks passed. Actual export controller authorization and saved-template boundary: 19 checks passed. OAuth callback lifecycle: 45 checks passed, including configured-agency changes during authorization. Provider/database services in these tests are synthetic.
- All 89/724 saved text runs in short/long actual-template documents are unchanged from the previous exporter. Generated documents reopen through the local Word-format reader.
- Browser screen layouts: 198 report checks and 54 correction-form/briefing-card checks passed at desktop, tablet and phone widths. Six report route/link permission pairs passed static checks. These are local synthetic checks, not hosted or physical-device acceptance.

## Follow-up checkpoint

- Chrome confirmed build 2026110511 complete, with database recovery archive 13 and full-site backup retained. A fresh real Google export was reviewed on all five pages: branding, tables, two river graphs, precipitation graph, graph notes, timestamp footer and evaluated page fields passed. Existing Hub report/revision content was unchanged. This closes the original 0511 conversion gate for this test report; saved-photo conversion and physical printing remain separate.
- An empty Weather summary section still occupied its own page. Build 2026110512 condenses only explicitly empty narrative sections into label/value lines, retaining every `None recorded.` status, full populated narratives and the Evidence page boundary. Final Google pagination awaits a fresh export after installation.
- Current formatted-export checks: 47 passed. The restored context/reference harness passes 49 checks, including configured-agency rejection of foreign legacy shares and disabled-incident suppression. The 19 export-controller and 45 OAuth checks still pass.
- Module setup: 15 obsolete-form/CSRF/navigation checks and 231 single-agency settings-interface checks passed at desktop/tablet/phone widths. The 198 report-screen checks and 1,180 checks across 24 browser-generated PDFs still pass. These do not establish every hosted module/provider workflow.
- Read-only provider checks through the application's actual client fetched and parsed AES Ohio (24 county entries), Midwest (7) and Pioneer (11) successfully from the development computer on November 5. This does not establish that DreamHost polling succeeded or explain the earlier saved AES failure. No hosted provider reading or scheduler setting was changed by those local requests.

## Next upload acceptance

1. Install the signed 2026110511 → 2026110512 patch through the existing updater. It contains three runtime files, including build identity, and no database migrations. Existing backup and approval steps still apply.
2. Create a fresh Google Docs copy of the same saved SITREP. Check the compact empty sections, final page flow and retained graph notes/footer/branding. Existing copies do not acquire new formatting.
3. Check one report containing a saved photo. The supplied PDF confirmed logo and chart conversion, not photo conversion. Inspect native print/PDF page breaks and a physical print when available.

## Remaining release decisions and limitations

- The existing queue implementation still needs hosted multi-release sequence/recovery acceptance. Remote multi-release discovery is future work; it is not part of the local upload queue.
- Successful updater backups are not proof of restoration. Isolated restore and interrupted-update recovery remain separately recorded acceptance tasks.
- An independent Document Library reviewer session and real device GPS/offline field acceptance remain open. These were previously deferred; they are not newly discovered defects or a reason to restart the completed source review.
- AES Ohio's last reviewed saved utility reading reported a check failure while two other providers were current. Partial coverage is explicitly shown and the failed reading excluded. Its cause has not been established; no provider polling or settings were changed in this pass.
- The older standalone operational-context fixture limitation is resolved locally with 49 passing checks. Native MySQL Google integration was not rerun here.

Before customer handoff, decide which outstanding acceptance items are required for that customer's enabled features and record any deferrals. Do not present deferred device/provider/recovery checks as completed. Changelog publication remains reserved for an explicitly finalized milestone.
