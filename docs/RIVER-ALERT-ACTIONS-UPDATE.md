# River gauge notifications and incidents

## Install

Extract opshub-river-alert-actions-update-20261009.zip directly into the site root.
Open System Updates and apply the River Gauges module migration
003_gauge_alert_actions.sql. Existing gauge readings and alert levels remain.
Notification and incident options start off.

## Configure a gauge

Open Weather, River gauges, select a gauge, then expand Alert levels and monitoring.
Edit a level or add a new one.

- Email subscribers: optionally send one gauge alert email per subscriber for each
  new crossing. Recipients need a verified email, River gauge view permission,
  agency access, and the River gauge alerts preference under Account, Email and
  notifications. Site Administrators with those permissions can also subscribe.
- Create an incident: optionally create an Operational incident for the gauge's
  own agency. Select an active incident type, an open starting status and priority.
  Your account must have incident creation and river management permission and
  agency create/update access. Site Administrators can assist. Permissions are
  checked again when an incident would be created.

Save the level. Saving settings does not generate an incident. Enter a new current
manual observation or run the gauge's USGS check. Scheduled USGS imports use the
same actions. A successful check with an unchanged current observation can start
an initial alert if it has not already been evaluated.

The first current reading at or beyond a threshold starts an alert event.
Continuing readings beyond that threshold do not repeat the email or incident.
A fresh reading back within limits rearms that level; a later crossing starts
another event. Each level is independent, so two levels can create two incidents.
Stale/future/older observations and historical imports do not create alerts.
Corrections to an already evaluated observation do not rearm or replay it.
Enabling actions during a continuing recorded alert does not replay it.

Created incidents include the gauge name, level, measurement, reference,
observation time in the site timezone, and recorded value. Existing automatic
agency sharing applies. New-incident and shared-incident email preferences remain
separate from gauge alert emails; users who subscribe to both can receive both.

Open Recent alert events on the individual gauge page to see the latest 20 events
and their recovery times. Incident links appear only when the user can view the
incident. Recovery does not close an incident or send recovery emails. Use the
normal incident workflow and SITREP tools for follow-up.

Outbound email and its delivery job must be configured. Gauge messages use the
existing queue, retries, preferences and an editable River gauge alerts template.
Disabled modules pause actions. No USGS requests are made by a dashboard refresh.

Deleting a level deletes its alert history and action state. Deleting a gauge
also deletes its observations and alert history. Created incidents remain.
Deactivating a module retains its records. Back up data before deleting it.

## Acceptance check

1. Enable the two actions on a manual gauge level; select incident settings.
2. Subscribe under Account, Email and notifications, River gauge alerts.
3. Enter a fresh reading meeting the level. Check the gauge history, agency
   incident list and email queue/delivery.
4. Enter another reading beyond the level: no second event or incident.
5. Enter a fresh reading back within limits, then another crossing: one new event.

## Local validation

PHP syntax checks passed. Disposable MySQL tests passed for crossings, recovery,
duplicate suppression, current versus historical USGS ingestion, stale readings,
notification recipient scope and opt-in, permissions, rollback/retry, disabled
modules, action configuration, manual feet/inches entry, history and editors.
Email template tests passed, including required links and escaped field values.
No messages were sent to an SMTP server. Hosted acceptance and actual email
receipt remain to be checked after upload and migration.
