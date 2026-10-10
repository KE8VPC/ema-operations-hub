# River gauge snapshots for incidents and situation reports

Extract opshub-river-reporting-snapshots-update-20261009.zip into the site root.
This package includes the recent River Gauges updates, including CSV imports,
external email recipients and Home alert visibility.
Apply pending River Gauges migrations in System Updates, including
005_gauge_snapshots.sql. Older 003/004 migrations must be applied first if pending.
No EOC schema migration is required: SITREP copies use existing reporting details.

## Automatic incident snapshot

When an enabled gauge alert creates an incident, a fixed snapshot is captured in
the same transaction. It records the gauge and agency, measurement reference,
water level/streamflow and supported measurements, units/datums, observation times,
source/quality/observer, capture time and site timezone, and alert status at capture.
The incident and its printable incident report display the snapshot for authorized
users with River gauge view access. Automatic incident creation does not copy
snapshots into a SITREP without the report preparer's selection.

## Capture an update manually

Open an individual gauge and expand Save a reporting snapshot. Enter a title and
optional reporting notes. Optionally choose an incident you can update. Save.
The snapshot can be viewed and printed. Later readings do not change it. Capture
additional snapshots for later operational updates. A gauge reading is required.
Stale or missing status remains identified in the captured facts.

Expand Saved gauge snapshots to review them. Source snapshots survive deletion of
the gauge; they contain their own frozen data rather than querying the deleted
readings. Agency deletion removes its source snapshots through the normal database
relationship. Created incidents are independent of gauge deletion.

## Include snapshots in a SITREP

Create or edit a draft SITREP and expand Include saved river gauge snapshots.
Select up to 20 authorized snapshots, then save the draft. These are fixed tables,
not live charts or provider queries. Review the facts against the reporting period.

The saved SITREP keeps its own copies. Later gauge updates, source snapshot/gauge
deletion, or River Gauges deactivation do not change those copied reporting facts.
Copies appear on the SITREP view and printed report and are included in the normal
revision history. Existing copied facts remain during edits when River Gauges is
inactive. New source imports require the module and source permissions.
Approved SITREPs retain their existing return-to-draft and approval workflow.
Restricted sources require restricted SITREP distribution.

The selector checks agency and incident access. Shared-incident snapshots can be
included only when the source snapshot and linked incident are accessible. Copy
content is loaded from the server; posted snapshot payloads are not trusted.

## Scope

This update saves current measurements and alert status as fixed reporting tables.
It does not freeze graph images or add an incident/damage-assessment photo picker.
SITREP photo selection, captions, ordering and preserved image copies are a future
addition, separate from the gauge snapshots implemented here.

## Verification

Local MySQL tests passed for automatic incident capture, manual capture, incident
printing, gauge snapshots retaining their values after readings change, integrity
hash checks, agency scope, malformed selections, restricted distribution, the
actual SITREP save and print controllers, copied facts surviving source deletion,
and SITREP edits/revision history with River Gauges inactive. Existing river alert,
CSV and Home rendering checks passed. All packaged PHP syntax and ZIP contents
were verified. Hosted upload/migration and visual acceptance remain to be checked.
