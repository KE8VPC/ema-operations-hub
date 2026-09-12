# EMA Operations Hub 1.3.37 clean-install candidate

Fresh install ONLY. Do not upload over an existing installation or reuse its database/configuration.
Keep the current site and a backup until this candidate passes hosted acceptance.

## FTP installation

1. Create a new empty database and a separate empty web folder or subdomain. Do not erase the current site.
2. Extract the ZIP and upload its contents (not its enclosing folder). Include all hidden .htaccess files. There is no pre-generated config/app.php.
3. Open the new location. Check requirements, then enter the database hostname assigned by your provider, database name, username and password.
4. For https://example.org/eoc-test use Base URL https://example.org/eoc-test and Base path /eoc-test. For https://ops.example.org use that Base URL and leave Base path empty. Case matters.
5. Choose the application's named timezone, e.g. America/New_York. Do not add a three-hour correction or manually switch DST. Installer checks PHP/MySQL clock alignment before creating tables.
6. Complete setup once, sign in, enroll authenticator 2FA, save recovery codes securely and test logout/login.
7. Confirm Core 1.3.37, zero pending core/module migrations and healthy modules. Bundled modules and Pager Audio are automatically migrated/activated; failures are reported for review. Developer Example is not shipped.
8. Confirm System health's application/database times match your selected timezone, UTC clock difference is small, and the base path matches.
9. Make a sample incident, EOC activation and disposable user; verify event, creation and lifecycle times. Test both authorized and unauthorized direct report links.
10. Configure a separate test MP3 directory and its recorder timezone. Test a known filename timestamp, delayed upload, pager-test exclusion and incident matching. Do not point at the original recording folder yet.
11. Jobs, pseudo-cron, importer and destructive retention start disabled. Configure and deliberately enable each only after review. Restore dedicated job scheduling when ready; no server cron is created by setup.

If setup fails, retain the error log. Do not repeatedly retry a partially populated database: this installer refuses nonempty databases. Use another empty test database after the cause is fixed. Never remove tables from the current site to recover this test.

## Clock contract and limitations

This candidate retains the existing local DATETIME storage model. PHP uses the named application timezone; MySQL sessions use its current numeric offset, including DST. No host/global timezone is changed. New connections (and subsequent Database::connection access after an offset transition) re-align the session. Logs retain explicit offsets.

The policy is written as app.clock_policy=application-local-v1 only by fresh setup. An older config does not silently opt in. Do not enable this flag on an old database without a conversion plan. Do not change the installation timezone after storing data.

Filename page time remains the source event time. Imported/created/audit times remain separate. Recorder clocks still need synchronization. Historical timestamp conversion is not included.

Local DATETIME cannot disambiguate the repeated fall-back hour and is not a UTC-normalized audit store. Long-running operations holding a PDO connection across a DST transition and local-time duration calculations spanning a DST boundary retain limitations. Full UTC storage and explicit ambiguous-time handling remain follow-up work, not a completed feature of this snapshot.

## Acceptance status

This is a testing candidate, not a released/production-certified build. See the accompanying release/check report for the exact local tests. Local PHP/MySQL checks do not prove hosted Apache rules, FTP permissions, browser 2FA, offline-device revocation or all cross-agency authorization combinations. Prior 1.3.36 acceptance gaps remain open.

No actual users, agency branding, incidents, recordings, credentials, uploads or logs are supplied. Reference catalogs, classifications, permissions and changelog seed data are included. NIOSH/ERG references and NERIS/NIMS features do not constitute regulatory certification or replace official guidance.
