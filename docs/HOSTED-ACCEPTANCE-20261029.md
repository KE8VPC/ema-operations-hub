# Hosted acceptance — October 29, 2026

## Scope

Authenticated Chrome checks of the uploaded EPA browsing, fixed HazMat reference evidence, and wind display changes. The source baseline was `d63fb21`, including the earlier fixed-evidence implementation in `e536b39`. This was a focused acceptance pass, not a renewed repository security audit or deployment certification.

## Confirmed on the hosted installation

- The dedicated local EPA list opens without a prefilled chemical search. It reports 1,934 records, displays 50 per page, and advances to page 2 of 39 correctly.
- Searching CAS 7782-50-5 returns the Chlorine record. The shared HazMat search also finds the EPA entry and the separate local NIOSH reference.
- The EPA detail page presents the April 2025 source edition, original fields, workbook provenance and 41 source notes. Blank source values remain explicit. The previously removed explanatory paragraph is absent from the card.
- The downloaded Chlorine JSON has a valid copy hash, the expected source row and CAS number, and all 41 source notes. This was a real UI download; hash verification ran locally afterward.
- A Chlorine reference was attached to an existing explicitly labeled Test incident. Its fixed evidence and test context appear in the hosted incident report.
- An Ammonia reference was attached to an existing Test/Exercise EOC activation. Searching its CAS returned distinct concentration entries; the exact Ammonia entry was selected. Its fixed evidence and context appear in the hosted EOC report. No activation status or public declaration was changed.
- A new Internal, Test-classification Draft SITREP was created for acceptance. Adding Chlorine advanced revision 1 to revision 2. An ordinary edit advanced it to revision 3 while preserving the reference's original capture time and SHA-256 exactly. The hosted printable SITREP includes the chemical values, test context and source notes.
- All seven displayed wind stations have directional arrows. Four current stations use current styling; three stale stations identify their last reported direction and use historical styling. The expanded map has matching current and historical markers.
- Wind temperatures display in Fahrenheit. No provider refresh or polling setting was changed during these checks.
- EPA and wind pages were inspected at normal desktop sizing and temporary narrow/tablet viewport overrides. The measured document widths had no horizontal overflow. The EPA narrow layout was captured visually. A narrow wind screenshot timed out, so that particular visual capture is not acceptance evidence. The viewport override was reset afterward.

## Test records retained

The new Test SITREP is `SITREP-2026-0002`, titled **TEST ONLY - HazMat hosted acceptance 2026-10-29**, at revision 3. It links to the existing explicitly labeled Test incident. The new test reference attachments on that incident, the Test/Exercise EOC activation and the new SITREP remain in place. Nothing was permanently deleted, published, approved or distributed.

Screenshots are retained under the ignored local `outputs/hosted-acceptance-20261029/` directory. They are not repository assets.

## Limits and remaining checks

- Only the existing administrator session was used. Restricted-user and permission-denial scenarios were not repeated on the host.
- Attachment removal/recovery was not exercised. Existing local evidence tests are not a substitute for hosted removal acceptance.
- Printable HTML was inspected. Physical printing, browser-generated PDF pagination and page-break acceptance remain separate checks.
- No migration or deployment was executed during this browser pass. Successful hosted saves demonstrate the exercised evidence paths work; they do not independently attest to every migration ledger entry or production file hash.
- No live lightning or mPING integration was implemented or tested. The requested scope is observation only. Lightning data authorization and mPING API access/license requirements must be resolved before integration. Radar work remains held pending provider selection.
