# Reusable filtered report links

Incident, unit activity, EOC and damage reports provide **Copy report link** beside the quick periods. The link preserves the displayed result's fixed date range and filters, including the selected incident/unit chart presentation. Run the report before copying changed date or category inputs. A rolling quick period becomes fixed dates so a later visit does not silently select a different reporting period.

If clipboard access is unavailable or denied, a labeled, selected read-only field allows manual copying. No clipboard permission is required to run, print or export a report.

Links are bookmarks to live queries, not frozen report snapshots. Counts can change as authorized source records change. Every visit still requires authentication and the existing report/source permissions. A link never grants access or exports records. It contains filter values in its URL; share it only with intended recipients.

This is independent of the later server-stored templates, ownership and sharing workflow. No database changes or browser storage are introduced.

Incident and Unit Activity CSV exports append a `timezone` column, matching EOC and Damage export conventions. Existing columns retain their order; consumers that require an exact column count must allow the new trailing field. Their print headers also identify the installation timezone. Dates remain recorded local values; this does not convert historical timestamps or infer missing ones. Incident and Unit report/print responses now use private, no-store cache policy, consistent with EOC and Damage. Existing authorization and CSV formula protection are retained.

Manually edited report URLs must contain scalar text dates and chart filters, and whole nonnegative numeric identifiers. Malformed arrays, impossible/NUL-containing dates, fractional or mixed-text identifiers and integer overflow return controlled validation errors. Empty identifiers remain unfiltered, leading-zero IDs remain accepted, and unknown scalar chart styles retain the existing bar fallback. Quick periods can still replace invalid old date fields; resolved ranges remain fixed in copied/printed/exported links. No permission or query-scope changes are derived from validation.

Local validation: `php tools/dev/test-report-periods.php`, `node tools/dev/test-report-link.cjs`, and `node tools/dev/test-report-periods-ui.cjs`. Browser fixtures cover all four report types at desktop, tablet and mobile widths, clipboard success/denial, fixed displayed filters and exclusion of unrelated URL parameters. These are local checks, not hosted acceptance.
