# EMA Operations Hub 1.3.10 notification-fix package

This incremental FTP package fixes update notification visibility over the 1.3.9 upload. It contains the layout, dashboard, Core migration cache/version change, migration 020, and supporting documentation. It does not contain configuration, storage, uploads, recordings, logs, credentials, database dumps, or prior generated archives.

Upload the extracted contents over the application root with paths preserved. Refresh any authenticated page as a System Administrator before applying updates; the repaired banner should report migration 020 and any earlier pending Core or module migrations. Apply Core migrations through **System updates** and module migrations through **Modules**.
