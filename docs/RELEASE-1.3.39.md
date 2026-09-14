# Core 1.3.39 - Historical changelog publication

Owner-requested publication checkpoint: all changelog rows present when migration
052 runs become Released and Public, including custom entries. This deliberately
changes publication status only, not acceptance evidence. Titles, notes, existing
release dates (including unknown/null dates), pinning and user attribution remain.
The migration ledger makes this a one-time operation, not an ongoing publication
rule. Administrators can change statuses again afterward.

Fresh installs apply the same Core migration. The installer also publishes the
two historical module entries seeded afterward: procedures-0.1.1-alpha and
damage-assessment-2.2.1-beta. Future releases are not automatically published.
No previously distributed migration is edited and no module checksum changes.

## FTP installation from 1.3.37 or 1.3.38

1. Back up the site and database.
2. Extract the cumulative update and upload its contents into the active
   application directory with paths preserved (currently /EOCHUB/).
3. Open System updates and apply 051 if pending, then 052.
4. Confirm Core 1.3.39 and zero pending Core migrations.
5. Check the admin changelog for Released/Public on existing entries, then check
   the public changelog while signed out. Known release dates remain unchanged.

Includes the pending 1.3.38 interface cleanup. No module reactivation is needed.
Configuration, uploads, recordings, credentials and runtime data are excluded.
No clean-install ZIP is generated. The source change will be included when a
future clean-install package is requested. Previously downloaded ZIPs are unchanged.

Publication is an owner decision, not a claim that deferred tests passed.
