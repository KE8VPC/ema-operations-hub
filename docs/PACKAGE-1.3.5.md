# EMA Operations Hub 1.3.5 package manifest

This upgrade package is for an accepted Core 1.3.4 and Damage Assessment 1.3.0-beta installation. It contains the Core 1.3.5 media update, optional Safety References files already accepted in the working tree, and Damage Assessment 1.4.0-beta location-provenance update. Apply Core migration `015_incident_media.sql` and module migration `005_offline_location_provenance.sql` in that order.

No configuration, uploads, audio, logs, backups, database dumps, or credentials are included. The archive is forward-only and does not delete existing attachments, incidents, assessments, photos, verification history, or NIOSH records.

See `docs/RELEASE-1.3.5.md` for deployment and acceptance tests.
