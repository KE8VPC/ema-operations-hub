# Formatted SITREP export and feedback fixes

The Google export previously flattened the saved printable report into plain text with one Arial 10-point style. This lost heading hierarchy, table alignment, images and page-break instructions. The revised export prepares a self-contained Word-format interchange document and imports it as a new editable Google Doc in the already authorized destination folder. Google supports Word-to-Docs conversion through its [Drive upload/import API](https://developers.google.com/workspace/drive/api/guides/manage-uploads#import_to_google_docs_types).

## Preserved content and layout

- The saved report template supplies all content, with the same incident-reference visibility filtering. No unsaved Linked operational briefing content is added, and no Hub report/revision is modified.
- Titles/headings have separate styles. Paragraphs retain emphasis and line breaks; reporting details and snapshot readings use real tables with fixed widths, borders and repeating header rows. Evidence retains its page-start instruction.
- Frozen report photos are embedded directly after their existing hash validation. Their captions and provenance remain in the saved report text. The authorized agency logo can also be embedded from its approved local logo folder.
- Saved chart SVGs are converted locally to PNG using a bounded drawing vocabulary (lines, line-only paths, polylines, points, bars and axis labels). Existing gaps and manual dashed lines remain distinct. Unsupported drawings fail explicitly before an upload, rather than silently dropping a chart. The original saved chart/data remains unchanged.
- Images are packaged inside the document. Google does not need public access to protected Hub image routes; no Drive sharing/permission change is requested.

The Google copy remains editable and independent of the saved Hub revision. Its pagination may differ from the browser's printable report; this is a formatted document export, not a pixel-identical browser capture. Existing Google copies are unchanged. Create a fresh copy to use the new formatting.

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
