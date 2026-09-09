# Help Center 0.2.0-alpha — accepted through 0.2.1

Operator confirmed printing works. Remaining print access and guide filtering checks were reported passed with the 0.2.1 hosted acceptance on 2026-09-09.

Adds printable matching guides in a new tab, with a separate help-center.print permission and the same content filtering as search. Printing requires both help-center.view and help-center.print.

Upload the included module folder, then deactivate and reactivate Help Center to register the new permission and installed version. No migration is required; Core stays 1.3.33. Grant Print help guides to other roles only as desired.

Acceptance: print all available guides; print a searched subset; test no results; confirm print preview is legible; confirm a reader without print permission cannot open /help/report directly; confirm feature-restricted guides remain omitted from print output. Activation grants the new print permission to System Administrator.

This package extends printing only. Additional module guides and local procedures remain planned. Update the hosted changelog manually after acceptance; no changelog migration is supplied.
