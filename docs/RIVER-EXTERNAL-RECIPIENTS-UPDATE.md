# Outside recipients for river gauge alerts

Extract opshub-river-external-recipients-update-20261009.zip into the site root.
This package also includes the preceding gauge notification and incident update.
Apply pending River Gauges migrations in System Updates: 003_gauge_alert_actions.sql
if it has not been applied, then 004_external_alert_recipients.sql.

Open Weather, River gauges, select a gauge, then Alert levels and monitoring.
Edit the desired alert level. Enter Outside email recipients, one address per line,
and save. Commas and semicolons also separate addresses. Up to 20 distinct email
addresses are supported per level. Duplicate addresses are removed and malformed
addresses are rejected before anything is saved.

Outside contacts receive one alert email per new crossing even when Email
subscribers is off. They need no OPSHUB account. The default message contains the
gauge name, level, reading, threshold, measurement reference and observation time.
It does not include protected incident or dashboard links or grant access to OPSHUB.
The Site Administrator can edit the separate River gauge alerts - outside contacts
email template. Outbound email and email delivery must be enabled.

Registered OPSHUB accounts must use the normal notification preferences rather
than this list. If an outside contact later registers, direct messages from this
list are skipped and their account permissions and preferences take over.

Remove an address and save to stop future alerts. Clear the list to stop all outside
messages for the level. Already queued messages are not recalled. Disabling the
alert level or module pauses new alerts. Repeated readings during the same crossing
do not resend messages. A fresh reading back within limits rearms the level.
Historical imports and stale readings remain quiet.

Local validation passed: normalization, duplicate addresses, invalid and excessive
addresses, registered-account checks, saving and rendering recipients, messages
without protected links, subscriber emails off, repeated alert suppression and
removal of contacts. Existing incident, permission, historical import and email
template checks also passed. No SMTP messages were sent; hosted delivery remains
an acceptance check after upload and migration.
