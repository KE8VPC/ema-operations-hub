# Formatted SITREP export and feedback fixes

The Google export previously flattened the saved printable report into plain text with one Arial 10-point style. This lost heading hierarchy, table alignment, images and page-break instructions. The revised export prepares a self-contained Word-format interchange document and imports it as a new editable Google Doc in the already authorized destination folder. Google supports Word-to-Docs conversion through its [Drive upload/import API](https://developers.google.com/workspace/drive/api/guides/manage-uploads#import_to_google_docs_types).

## Preserved content and layout

- The saved report template supplies all content, with the same incident-reference visibility filtering. No unsaved Linked operational briefing content is added, and no Hub report/revision is modified.
- Titles/headings have separate styles. Paragraphs retain emphasis and line breaks; reporting details and snapshot readings use real tables with fixed widths, borders and repeating header rows. Evidence retains its page-start instruction.
- Frozen report photos are embedded directly after their existing hash validation. Their captions and provenance remain in the saved report text. The authorized agency logo can also be embedded from its approved local logo folder.
- Saved chart SVGs are converted locally to PNG using a bounded drawing vocabulary (lines, line-only paths, polylines, points, bars and axis labels). Existing gaps and manual dashed lines remain distinct. Unsupported drawings fail explicitly before an upload, rather than silently dropping a chart. The original saved chart/data remains unchanged.
- Images are packaged inside the document. Google does not need public access to protected Hub image routes; no Drive sharing/permission change is requested.

The Google copy remains editable and independent of the saved Hub revision. Its pagination may differ from the browser's printable report; this is a formatted document export, not a pixel-identical browser capture. Existing Google copies are unchanged. Create a fresh copy to use the new formatting.

## Pagination follow-up — November 5, 2026

The operator's six-page Google-exported PDF confirms bounded agency branding, custom header/footer text, native tables, two river graphs and a precipitation graph in a real converted document. It also shows an excessive gap before impact counts, graph notes on the following page, and an export timestamp alone on page six. That sample contains no saved photos, so it does not establish live photo-export acceptance.

The follow-up lets impact counts flow in the Google document while preserving the Evidence section's explicit page start and the Hub's existing printable layout. Table cells use compact paragraph spacing; mixed label/value rows are no longer marked as repeating column headings. Charts have a 2.35-inch height limit, their measurement labels stay with them, and the final river graph stays with its provenance notes. Saved photos retain their previous size limit. The export timestamp moves from the report body to a compact native document footer with PAGE and NUMPAGES fields. Custom report footer text remains in the saved body. Existing Google copies are not changed: create a new copy after updating.

Local checks: 41 formatted-document checks, 19 controller authorization checks and 45 OAuth callback lifecycle checks pass. Short/long template comparisons preserve all 89/724 saved text runs respectively. Desktop/tablet/mobile and browser-PDF regressions are recorded in RELEASE-CANDIDATE-20261105.md. Native Word rendering remains unavailable because LibreOffice is absent; final Google pagination and field conversion require a fresh hosted export. No Google documents or operational records were changed during this follow-up.

### Hosted result and compact empty sections

Chrome verification subsequently confirmed build 2026110511 complete, recovery archive 13 and the full-site backup retained. A new Google Docs copy of the operator's test SITREP exported to five pages instead of six. Visual review of all five PDF pages confirmed branding, both river graphs with their notes, precipitation graph and correctly evaluated Page X of 5 footer fields. The timestamp-only final page was gone. The Hub report stayed at saved revision 1; the newly created Google copy is independent. No photo was present in this report.

One empty Weather summary section still occupied page three alone. The next patch marks empty narrative sections in the saved-report template and formats only those sections as compact label/value paragraphs in the Word interchange, for example `Weather summary: None recorded.` Populated narratives and mismatched markup retain their full heading/body layout. The Hub screen/print appearance, Evidence page break, values, missing-data wording, graphs and permissions are retained. Final Google pagination for this follow-up remains pending installation and a fresh export; no exact page-count promise is made.

Current local validation: 47 formatted-document checks pass, including all eight empty sections rendered through the real report template. The repaired operational-context harness passes 49 checks, including configured-agency member/administrator rejection of retained foreign shares and disabled-incident metadata suppression. The fixture now supplies current core dependencies and reads report keys from the actual module templates; its existing legacy compatibility assertions are retained. Evidence services in that context harness are empty stubs, with export evidence covered separately. These are local SQLite/synthetic checks, not a new hosted role test or native MySQL acceptance.

Hosted follow-up on installed build 2026110513: a new Google copy of the same saved test report exported to four pages. All four pages were visually reviewed; compact empty-state lines, Evidence start, branding, tables, both river graphs with their notes, precipitation graph and Page X of 4 footer fields passed. No nearly empty Weather summary page remains. The saved Hub report was not edited. Saved-photo conversion and physical printing remain separate checks.

## Requirements and bounds

Formatted export requires PHP DOM, ZIP, mbstring and GD when charts or a WebP logo are present, plus the existing cURL/Google connection requirements. The existing owning-agency checks, SITREP view/print permissions, CSRF validation, restricted-report access and saved destination-folder validation remain in place. The import uses the existing Google account and OAuth setup; no new public sharing is required.

Only approved local logo bytes and validated inline PNG/JPEG report photos are embedded; arbitrary file paths and remote image URLs are rejected. Charts cannot execute scripts, load entities or fetch external resources. Limits include 200,000 text characters, 60 images, 10 MiB aggregate image data and a 5 MiB final document. Temporary package files use private permissions and are removed after packaging. A failed Google conversion removes only the newly created failed copy when its ID is known. Do not automatically retry an indeterminate network upload; inspect Google Drive before creating another copy.

## Web layout corrections

The Linked operational briefing now uses all available width when only one of the primary incident, EOC activation and operational period cards is present. Two cards use halves and three use thirds on wide screens; narrower screens stack them. The live-context warning and access-filtered source content remain intact.

The incident activity-correction form now places its text area across the available width and gives the selector/reason fields and action button room to wrap. Its action, record IDs, required fields, size limits, CSRF protection and permission guards are unchanged.

## Validation and deployment boundary

- 33 local formatted-report checks passed: Word package/XML structure, title/heading styles, native tables, page breaks, Unicode, images, chart safety and synthetic Google multipart conversion/failed-copy cleanup.
- Actual saved-report templates generated short and long local documents. The long fixture contains four native tables and six embedded images; Python's Word-document reader successfully reopens the generated test documents.
- 19 checks passed through the actual SITREP export controller for permission, CSRF, owning-agency and restricted-report gates and the saved-template boundary. Database/scope services were synthetic; no Google request occurred.
- 54 desktop/tablet/phone layout checks passed for the activity form and one/two/three briefing-card arrangements. A local chart raster and responsive screenshots were visually reviewed.
- The six existing report route/link permission checks passed. The older OAuth callback and operational-context standalone harnesses could not run because their fixtures omit newer core classes (`SingleAgencyMode` / `IncidentAvailability`); this is recorded as a harness limitation, not a passed regression or demonstrated application failure. The disposable native MySQL Google integration harness was updated for the formatted upload but was not run in this environment.
- Native Word/PDF pagination was not verified: the documented renderer stopped because LibreOffice is absent on this Windows machine. Google conversion, final Google pagination, web-PHP extension availability and a real exported report still require hosted acceptance after upload. No Google document was created, modified or shared during development.

The combined signed update targets read-only-confirmed hosted build 2026110506 and advances to 2026110510. It includes the pending 2026110507 queue feature as well as these feedback fixes, with no SQL migrations. Install this combined package instead of the earlier standalone queue-feature ZIP. The earlier optional 0508/0509 identity-test packages start from 0507 and are not applicable after this combined build.
