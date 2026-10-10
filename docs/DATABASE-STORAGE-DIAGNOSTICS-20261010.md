# Database storage diagnostics

Extract into the existing site root. No migration is required.

As Site Administrator in the platform workspace, open System Health and expand Database storage details. Tables are sorted largest first, with estimated rows, data size, index size and combined size. Agency accounts and agency support/workspace views do not receive the site-wide diagnostic.

The diagnostic performs one metadata SELECT against information_schema.TABLES for DATABASE() and BASE TABLE entries. It does not scan records, delete data, rebuild tables or run OPTIMIZE. InnoDB row counts and storage figures are estimates. Allocated data/index space is not equivalent to reclaimable space. Downloaded SQL/backup size can differ from this number. Metadata refresh/statistics may lag recent changes.

Use the largest table names to identify the source of growth before selecting any retention policy. GIS snapshots, readings, operational history, audit/email queues and reference catalogs should be reviewed individually. Disabled modules may retain useful data. This update does not infer that a large table is unnecessary.

Validation: three PHP files linted; 11 query scope, permission, arithmetic and real MySQL metadata checks passed. Local fixture database had 165 tables and 15.53 MiB; this is not the hosted installation. Hosted size diagnosis remains pending after upload.
