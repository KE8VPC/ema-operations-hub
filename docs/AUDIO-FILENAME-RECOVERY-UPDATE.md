# Audio filename recovery

Extract into the site root. No migration required.

Chrome inspection confirmed the saved Tone Sentry profile recognizes receiver Testtop and decodes Wayne_Twp_FD-EMS_2026-10-09_19-23-51_Testtop_c872c5.mp3 as Wayne Township with recording time October 9, 2026 at 19:23:51 America/New_York. The existing record was imported before that profile matched and remains malformed. A fresh scan reported one file, zero new imports and zero errors because its fingerprint already exists.

This update adds Decode filename again under Review actions for an unlinked malformed recording, Site Administrator only. It uses current saved profiles and requires exactly one active agency rule. It restores parsed fields on the original record and moves it to Review. It leaves the MP3, import identity and historical detection time intact. It does not automatically create incidents or send notifications. Review the repaired entry, then create or link an incident as appropriate; review any pager-test schedule before doing so.

Local validation: 20 filename profile checks passed. A controller recovery test using the exact supplied filename restored the time and agency with no duplicate recording or incident. PHP syntax and package files verified. Hosted recovery requires upload.

Includes the previously deferred river graph filter alignment change.
