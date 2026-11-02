# Hosted Chrome acceptance - November 2, 2026

Verified through the Chrome extension against the existing signed-in administrator session at the hosted /hub installation. This is a focused acceptance pass for recent Weather, setup, presentation and report changes, not a new full security audit or complete all-role certification.

## Confirmed

- System Health reports application 1.3.57, PHP 8.5.12, connected database, aligned application/database time, zero pending core updates and zero pending updates for the displayed modules. This is the application-reported status, not a production file-hash attestation.
- Weather has one Module administration entry opening Alerts, River gauges, CoCoRaHS, Wind and Radar configuration pages. Alerts loaded all 88 Ohio counties. CoCoRaHS and Wind show consolidated monitoring/job controls and Enabled task status. River administration opens without an agency chooser. Outage administration likewise contains the monitoring and scheduled-task controls together.
- Scheduled jobs show Enabled wind and outage tasks, recent successful recorded runs, and correct Job settings destinations. Active911 is Paused with a settings link. No manual job run or schedule/module change was performed. Hiding a disabled module was not retested by disabling a live module.
- Radar is available outside Situation Dashboard. NWS embedded radar rendered. Both configured KILN reflectivity and velocity GIFs loaded at intrinsic 600 x 550 dimensions. Radar administration correctly reads back the four saved sources; this pass did not resave provider configuration.
- WeatherWise remained blank in its embedded panel. Opening the configured public URL directly rendered its map. Root cause and radar-layer behavior were not established; do not count embedded WeatherWise as accepted.
- Bootstrap CSS and JS references resolve to local public/assets/vendor/bootstrap-5.3.8 files.
- Document Library administration opens through Module administration. It has no existing controlled documents, so independent approval/revision behavior was not exercised.
- Incident create and edit both expose an enabled Use my location button. No browser location permission was requested and real device positioning was not exercised.
- The current wallboard contains nine tiles; Weather alerts enlargement and Escape restoration work. Compact is on and Fit screen is off in this browser's stored preferences. Those preferences and dashboard configuration were preserved; this pass does not re-attest to the physical TV fit.

## Weather evidence and reports

The normal Check forecast action successfully refreshed the configured location's NWS hourly forecast. Two clearly labeled TEST ONLY snapshots were then created:

- Snapshot 8: TEST ONLY - hosted acceptance - observations only 2026-11-02, captured 09:23:00 America/New_York. Forecast excluded; no forecast heading rendered. Saved station names/IDs and temperatures in Fahrenheit are present; unknown values remain unknown.
- Snapshot 9: TEST ONLY - hosted acceptance - forecast included 2026-11-02, captured 09:23:11 America/New_York. Separate forecast contains source endpoint, issued/retrieved and valid/end times, Fahrenheit temperatures, precipitation percentages including confirmed 0%, and conditions text.

Snapshot 9 was attached to existing Test-classification incident INC-2026-00002 (TEST ONLY - Single-agency acceptance 2026-10-26). The incident detail and actual printable report tab render the saved forecast evidence alongside existing HazMat evidence. Snapshot printable view opens with bounded report branding. No incident classification, lifecycle state, narrative, source settings or HazMat reference was changed. Snapshot 7 was reopened after the refresh and retains its original October 26 capture and Not recorded fields; old evidence was not filled using newer forecast data.

The two snapshots and the new test incident attachment remain for review. Nothing was deleted, published or distributed. Screenshots remain in ignored outputs/hosted-acceptance-20261102/ rather than Git.

## Remaining acceptance and deferred work

- Larger radar viewing area/expand option remains deferred as requested. WeatherWise embedded compatibility needs follow-up.
- Native print preview, Letter/A4 pagination, saved hosted PDFs and physical printer output were not verified. Printable HTML success is not print-pagination acceptance.
- A requested browser viewport override did not change the actual desktop viewport; it was reset. Hosted phone/tablet layouts are not accepted from this pass. Existing local responsive fixtures remain separate evidence.
- Only the current administrator session was available. Independent restricted-user sessions, local document approvers, credential fallback/recovery/revocation and additional passkey devices remain separate acceptance. Do not reset the only administrator as a test.
- Real device GPS, source/provider outage behavior, disabled-module hiding, backup restore and other previously deferred destructive/device/provider gates remain outside this pass. Existing recorded job success is not a new SMTP-delivery or backup-restore test.

No source fix, migration, production deployment or changelog milestone was performed during this acceptance pass.
