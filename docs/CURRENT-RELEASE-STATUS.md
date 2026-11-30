# Current release status — November 30, 2026

Stable application: **1.3.57 / 2026113002**, installed on `ke8vpc.net/opshub`. The matching consolidated clean install is published. The current runtime delta (ten application/module files changed since source 815a1b2) matches committed HEAD after CRLF/LF normalization, verified read-only over pinned SSH. Later acceptance/documentation commits require no application deployment. This is content-equivalence evidence, not exact byte identity or a fresh whole-site comparison.

## Completed acceptance increments

### Report-link increment — available, not yet installed

Signed Stable and Preview build **2026113003** is published from source **72759e9**. It adds Copy report link to all four report pages, preserving the displayed fixed filters and providing manual copying when clipboard access fails. The package changes three files including release identity, with zero migrations. Local checks passed: 106 calendar/report-filter checks, 120 clipboard/fallback/responsive checks and 84 quick-period browser checks, plus PHP lint. Hosted installation is pending because Chrome is signed into the restricted acceptance account. Build 2026113002 remains the last confirmed installed version. See REPORT-LINKS.md for behavior and privacy boundaries.

Signed Stable and Preview build **2026113004**, source **4f18cdb**, follows 3003. Incident and Unit Activity CSVs append a timezone column, their print headers identify timezone, and their report/print responses use private no-store caching. Existing CSV field order, permission checks, formula protection and missing-value handling remain. Exact-column-count CSV consumers must accommodate the trailing field. Validation: 38 actual CSV serialization/local HTTP header checks with synthetic report sources across three timezones, 12 real-renderer incident print cases, 112 chart/print-link browser checks and changed PHP lint. No migrations. Both updates remain available for the administrator updater; the SSH publisher was verified disabled and was not re-enabled. No live installation or hosted acceptance of these increments is claimed.

- Signed Stable update installation with database recovery archive 41 and full-site backup; zero migrations.
- Actual current-ZIP all-module installation on disposable MySQL 8.4.13; selected Weather sections, paused jobs and populated-schema refusal.
- Independent Operator sign-in; administration, backup, GPIMS and export denials; restricted EOC resource/count exclusion.
- Dedicated non-administrator document approver: administrator-authored revision approved independently, reader copy/attribution, locked approved revision, own change-request controls excluded, cancellation retained in history.
- Hosted CSV receipts for all four report routes: populated Incident, Unit and EOC, plus empty Damage. Local parsing matched visible report values.
- GPIMS restock/undo, asset checkout/Good return, quantity checkout/partial/final returns, and Needs-attention maintenance outcome, using labeled test records. Test asset restored available; quantity fixture restored to three.
- Private Windows daily Stable/Preview feed renewal, with its first scheduled execution successful. Requires workstation uptime/sign-in and credentials.

## Scope and remaining gates

- Incident Reporting 1.0.0 is local-only; official NERIS submission is removed from scope. Existing host module remains disabled. Local validation is distinct from enabled independent-user hosted reporting.
- Active911 remains Alpha and disabled pending authorized live provider acceptance or an explicit scope decision. No credentials or provider activation are inferred.
- Agency sharing is configuration-only by explicit earlier decision; cross-install data exchange remains disabled.
- Remaining acceptance: customer-host/browser onboarding, native print pagination/physical printing, saved-photo export, real-device GPS/offline operation, forced provider lost-response retry, other GPIMS return outcomes, document replacement-revision round trip and isolated hosted restore/interruption recovery. Earlier user deferrals still apply. Existing local tests do not become hosted/device evidence.

No new compliance certification, full-audit completion or provider acceptance is claimed. Historical roadmap entries are superseded where the dated records above establish newer evidence.
