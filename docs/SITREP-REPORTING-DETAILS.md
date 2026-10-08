# Expanded situation report details

Built October 7, 2026; hosted acceptance pending. Core migration `082_sitrep_reporting_details.sql` adds one nullable structured-data column. It is discoverable through the normal System Updates page, safe to rerun before the migration ledger is recorded, and does not backfill older reports. No milestone changelog is added.

## Hosted verification October 7, 2026

Chrome Site Administrator checks passed on the uploaded build using fictional, Test-classified report `SITREP-2026-0001` (id 1, owned by Site Admin). Created and reopened all added text fields and declarations, estimated power 120, confirmed fatalities 0, unknown injuries, confirmed shelter count 1 and estimated population 25, with source/as-of data. Revised power to 100 with a change reason; revision 2 and prior revision history/hash appeared. Submitted for review and approved with the user accepting Chrome's native dialogs. Approved editing controls disappeared and a direct edit URL returned the expected 409 return-to-draft requirement. Printable HTML retained the expanded values and counts. The successful save establishes the new database column is available; the migration ledger was not independently inspected.

The printable view was visually checked at desktop and a narrow effective viewport (488 CSS pixels, Chrome did not apply the requested 390 exactly); no horizontal overflow was observed. Local 390-pixel form checks passed separately. Agency-account hosted checks, actual print-preview page breaks, and older hosted reports remain unverified (the accessible list initially had no reports). The approved internal Test report was retained for inspection. No milestone finalization or compliance claim is made.

Follow-up: the operator confirmed the standard print-footer patch worked. Chrome reinspection showed the approved report retains the reporting period, approval date/time, all expanded values, and a plain Generated date/time/timezone footer, without the removed FEMA/NIMS wording. The browser connector did not expose Chrome's native print preview, so physical page-break acceptance remains pending. No agency session was exposed during this follow-up; agency testing requires a signed-in agency tab.

Later the same day, the signed-in Auglaize County EMA agency account passed scoped creation (only its own reporting organization selectable), save/reopen, an edit producing revision 2 and history, and authorized printable content. Fictional Test report `SITREP-2026-0002` (id 2) retains confirmed zero fatalities, unknown injuries, unreported counts, declaration No with no date, and added next-period timeframe. Direct detail and print requests for Site Admin-owned report id 1 returned non-disclosing 404 responses. The agency draft remains for inspection. Agency approval was not repeated; the approval lifecycle was verified with Site Administrator earlier. Native print pagination and additional restricted-role permutations remain separate acceptance gates.

## Included

- Named preparer, role/title and agency, separate from creator account.
- Jurisdiction, threat/magnitude and locally named EOC level at reporting time.
- Yes/No/Unknown/Not reported declaration status and a date required for Yes.
- Water/wastewater, communications, road closures, bridge damage, transit, human services, and impact source/as-of notes.
- Power customers, fatalities, injuries, shelters open and shelter population. Each has status, optional count, source, as-of time and notes. Estimated/Confirmed require a nonnegative integer; Unknown/Not reported/Not applicable require no number. Confirmed zero remains zero.
- Critical shortfalls, outstanding State EOC/regional requests, allocations/fulfillment, next priorities and their timeframe.

All fields pass through create/edit, saved detail/review, printing and the existing revision snapshot. They do not change live EOC records, declarations or NERIS reports. No live source values are automatically incorporated. Existing narrative sections and workflow submission requirements remain available. Older reports show Not recorded. Dates use the existing site reporting-period convention.

## Installation and hosted check

Upload package contents into the existing site root, preserving paths. As Site Administrator, apply System Updates and confirm `082_sitrep_reporting_details.sql`. A premature save returns a clear update-needed message. Existing report reading/printing can still show the legacy Not recorded state.

Create a Test report with all existing review-required narrative fields, named preparer, declaration Yes/date, an estimated power count, confirmed fatalities 0, injuries Unknown, shelter count, source/as-of details, requests and priorities. Save/reopen and compare detail and print. Edit with a reason, verify the revision history, submit/review/approve, and verify approved editing stays blocked. Check with an agency account and on a phone. No external distribution or reporting submission occurs.

Local checks cover actual controller save/update, prior data/hashes, approved lock, permission/ownership denial, invalid counts/dates, old reports, escaped text, mobile/desktop fields, and existing incident-context privacy tests. The migration still requires hosted MySQL execution; SQLite fixtures do not establish MySQL migration acceptance.
