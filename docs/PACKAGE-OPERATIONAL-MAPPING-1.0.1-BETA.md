# Operational Mapping 1.0.1-beta upgrade package

Artifact: `outputs/operational-mapping-1.0.1-beta-upgrade.zip`

This FTP package updates the optional Operational Mapping module to use OpenFreeMap as its sole basemap source and MapLibre as its vector renderer. It includes an explicit continuity-mode switch and does not replace Core configuration, storage, uploads, recordings, other modules, or operational data.

Upload with paths preserved, then open **System > Modules**. Existing 1.0.0-beta installations apply the one pending `002_openfreemap_provider.sql` migration. Fresh installations apply both module migrations. Activation registers `mapping.view` and `mapping.manage` and grants them only to System Administrator.

No API key is required. No custom provider URL, Google request, bulk download, tile prefetch, offline tile storage, geocoding, routing, Active911, or CAD request is implemented.

Local PHP and MySQL runtimes are unavailable in this workspace. Manifest parsing, module structure, SQL statement boundaries, permission/privacy assertions, JavaScript parsing through the bundled Node runtime, secret scanning, diff checks, and archive/source comparison are local structural evidence. Hosted clean-install migration, PHP 8.5.5, module health, OpenFreeMap rendering, role defaults, fictional facility visibility, style persistence, continuity mode, audit logging, and protected-path acceptance passed on 2026-08-31 as recorded in `docs/OPERATIONAL-MAPPING-1.0.1-BETA.md`.
