# ePCR removal

Removed from OPSHUB by operator request on November 4, 2026. No replacement ePCR Notes module is scheduled.

The module is no longer offered in setup, module administration, navigation, About, or Help. Agency administration no longer displays or saves its reporting identifier. Existing permission rows cannot grant ePCR access and are hidden from role configuration. Direct legacy URLs and saved identifier forms are rejected. NERIS and ordinary incident workflows remain available with their existing permissions.

Core migration **116_retire_epcr.sql** disables any legacy module and agency preference entries. It does not delete drafts, reporting identifiers, permission rows, audit history or migration ledgers. The original module migration remains byte-for-byte in source for historical reference and is excluded from fresh-install packages with the rest of the removed module. Accessing retained data requires a separately authorized recovery/export process; no clinical or notes interface is provided.

Update uploads do not need to delete the old server folder: discovery ignores the retired module even if its old manifest/controller files remain or its database flag is still enabled. A future separately managed removal of those unused source files is optional. Do not delete database tables to perform this update.

The combined manual update also includes the preceding signed-updater bootstrap, which was not confirmed uploaded. Apply pending Core migrations 115 and 116 in System > Updates. Preserve config/app.php, storage, all .htaccess files and server-only data. The new signed-update engine still requires its own configuration and hosted acceptance; this ZIP is a manual upload package, not a signed release.

Historical release and audit documents retain their original descriptions as history. This change does not publish a changelog milestone or claim hosted acceptance.
