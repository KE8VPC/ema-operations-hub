# Independent CoCoRaHS module

Extract the update into the site root. Apply core System Update
`108_independent_cocorahs_module.sql`, then apply the three pending migrations
under Weather - CoCoRaHS in System Updates. If the previous Weather module was
disabled, activate Weather - CoCoRaHS in Modules when you want to use it.

The agency availability page now lists Weather - Alerts and Weather - CoCoRaHS
separately. The transfer inherits the old Weather site status, agency opt-outs
and role permissions once. Subsequent changes are independent. Existing station
selections, observations, revisions, snapshots and job settings are retained.

The daily observation feed remains shared site configuration. Disabling
CoCoRaHS for one agency hides its pages and prevents new snapshot selection for
that agency; the shared feed can continue for other enabled agencies. If all
active agencies opt out, its polling routine skips provider requests. Site-wide
deactivation pauses its scheduled job. NWS alerts have separate job ownership.

Historical Weather migrations retain their original checksums. Old CoCoRaHS
source files left by an overlay upload are no longer used by registered routes;
the clean source tree places the implementation in modules/cocorahs.

Saved SITREP snapshot copies remain printable without the source module.
No fresh installation or provider credential changes are required.

Local evidence: 16 disposable-MySQL checks cover role and opt-out transfer,
repeat migration safety, preserved observations, independent agency availability,
direct-route denial, module autoload and separate scheduled-job pause behavior.
No live provider polling was performed. Hosted acceptance remains to be checked.
