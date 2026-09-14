# Hosted 1.3.37 baseline verification

Date: 2026-09-12 (America/New_York). Site: https://www.auglaize.co/EOCHUB/
User reported successful fresh setup. Checked the user-provided System Administrator Chrome session through the browser extension. Read-only examination: no application settings, accounts, records, release status or jobs changed.

## Observed passes

- Core 1.3.37; zero pending Core updates. All nine bundled extensions enabled, compatible, zero pending migrations and healthy in System health.
- PHP 8.5.5; database connected; required health checks pass; writable storage/uploads; 100 MB application MP4 limit below 512 MB effective PHP request limit.
- Configured and detected base path both /EOCHUB. Observed internal navigation retained that prefix.
- Clock policy application-local-v1. At the first check, PHP and database both displayed 2026-09-12 20:21:15, session offset -04:00 and America/New_York. UTC difference 0.00 seconds; seasonal offsets January -05:00, July -04:00.
- Account security reports authenticator 2FA active. No secret/recovery code was opened or changed. This is not a new logout/login challenge test.
- Exactly one active System Administrator shown in user directory. Initial organization is the user-created Dev Test. Empty incidents, EOC activations, SITREPs, assessments, devices and Pager Audio queues.
- EOC operational-status form renders without error and no status history exists. No status was declared or published.
- OpenFreeMap tiles visibly rendered, map selectors and empty authorized-items list present. No facility/incident point fixtures exist to test filtering/editing.
- Weather page renders and reports polling has not run. Situational Awareness renders its expected no-profile state.
- Guides menu contains Help and Procedures; Devices is nested beneath Damage Assessments; Weather settings beneath Weather & Alerts; NIOSH lookup/catalog and ERG links present.
- Help contains nine guides. Procedures renders an empty published-procedure list. NIOSH reference catalog contains seeded entries; ERG index contains seeded materials; health reports 2,767 ERG materials and 64 guides. Reference verification/operational-readiness flags were not changed or independently certified.
- Pseudo-cron switch off. No scheduled runs recorded. Importer switch off, blank source path, service user not selected, retention Keep indefinitely and reconciliation pseudo-cron switch off. Individual job-enabled state is not exposed in the current Scheduled Jobs table, so it was not independently verified from that screen. No Run/Purge/Reconcile/Send action invoked.
- Audit page 1 shows 1-25 of 37; Next page shows 26-37. Recent setup, login and 2FA events use aligned local timestamps.
- 1.3.37 changelog entry exists, In Development / Private. Left unchanged.
- Direct navigation to /EOCHUB/config/ and /EOCHUB/database/schema.sql returned Forbidden. The host's additional ErrorDocument error is cosmetic; this verifies these two paths only, not every storage/access boundary.
- Returned user's tab to System health. No 500 errors encountered in the checked screens.

## UI follow-ups (not changed)

1. Scheduled Jobs shows Due now/Run now without an explicit enabled/disabled indicator. Display the actual saved job state to prevent confusion.
2. Pager importer hint says enabling does not enable a scheduled job; fresh-install behavior now enables the relevant job records on a settings save. Clarify that this does not create host cron or enable global pseudo-cron, while correctly describing job-record enablement.
3. Help describes system guides as version 1.3.33. Clarify guide revision versus running application version, or use the intended dynamic version.
4. Dashboard Coming next text mentions already available modules. Existing copy could be refreshed; not an installation failure.

## Remaining functional acceptance

- New login/logout with actual 2FA challenge and enrollment enforcement; recovery-code use if explicitly authorized.
- Disposable non-admin accounts for multi-agency/direct-URL boundaries, print gates, deleted-account session/device revocation and remaining prior administration cases.
- Create/edit incident, EOC, SITREP/handoff and assessment fixtures; media uploads, reports, layout and offline synchronization.
- Configure a separate sample MP3 folder/rules, verify event-vs-import times, linking, exclusions, playback and duplicate handling. Do not enable retention or live outbound integrations incidentally.
- Configured weather/situational profiles and freshness, map points/filtering and public-page behavior as a signed-out user.
- Full protected storage/upload and backup endpoint checks, responsive/mobile layouts and logs.

Conclusion: hosted fresh-install baseline PASSED. Complete functional acceptance and release approval remain pending. This report does not certify all functionality or resolve the documented local-DATETIME DST limitations.
