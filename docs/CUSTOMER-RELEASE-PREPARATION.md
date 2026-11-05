# Customer clean-install candidate preparation

The clean-install package is for an empty destination and an empty database. Existing installations continue to use the signed incremental updater. Do not overwrite a running installation with this ZIP.

Build only from a clean committed checkout. The packager now requires the intended release build explicitly:

```powershell
pwsh -File tools/dev/build-clean-install.ps1 -ReleaseBuild 2026110515 -Label opshub-clean-install-candidate-20261105-build2026110515
```

The source tree retains its original bootstrap identity for historical publishing compatibility. A distribution must use the reviewed build that matches its included code. The staged `app/release.json` is generated with the requested build and the committed application version; the source file is not changed. A separate `.build.json` next to the ZIP records source commit, build and version.

Runtime and required distribution files come from a Git archive of that commit, rather than working-copy bytes. This avoids Windows line-ending conversions breaking future signed-update before-hash checks. Pending tracked changes block distribution. Required files absent from the commit fail packaging. Existing runtime type/path, pinned resource-catalog, ZIP path, duplicate-entry and payload-hash checks remain.

The archive contains no site configuration, operational uploads, customer database, backups, signing private key, development attachments, Git checkout or prior update ZIPs. Only the public release-verification key is distributed. The two immutable SQLite reference catalogs are distributable resource data, not agency operational databases. Keep each installation's credentials, encryption key, public URL and private updater workspace independent.

Package checks and PHP lint do not establish a completed MySQL installation. Before customer operational use, complete a fresh setup on the intended host, create its agency/admin through the normal installer, verify selected module settings and application-update setup, and record any deferred acceptance checks from RELEASE-CANDIDATE-20261105.md. No hosted installation, migration, account credential entry or release publication is performed by this packaging command.
