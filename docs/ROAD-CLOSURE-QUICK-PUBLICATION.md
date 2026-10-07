# Road closure visibility workflow

Built October 6, 2026. Hosted acceptance pending.

Add road closure is shown only on the Incident & Damage and Public Conditions map views. Manage road closures is removed from the Maps landing page; closure management remains reachable from those two relevant views and from the closure form/list.

Authorized users with mapping.import and update access to the owning agency may select Make this closure public when saved. Saving publishes it immediately, without a separate approval step or the additional advanced-publication permission. New closures default to internal unless explicitly checked. Editing a published closure retains a checked option. Uncheck and save to withdraw; clearing the operational closure also withdraws its public notice. The independent advanced public-details page remains available to users with its existing permission.

The public projection contains only closure name/road name, geometry, normalized reason, effective/expected reopening times and the separately entered optional public note. Operational description, incident link, organization/user details and responder information are not copied. Existing advanced limits, direction and detour fields are retained when a public notice is updated. Saving the closure and its public projection is atomic. Changes remain audited and agency-scoped.

This uses the existing operational_map_public_closures table from Operational Mapping migration 031. No new migration is introduced. If an older installation has not applied its existing public-closure schema update, the checkbox is disabled and the page explains that prerequisite; internal closures remain usable.

Upload the ZIP directly into the site root. Verify a fictional closure as an agency editor: save privately, check public and save, view the no-login public conditions map, update the public note, then uncheck or clear and confirm withdrawal. Do not use real closures for a test unless intentionally publishing them.

Local validation: 12 isolated database/controller tests cover publication without advanced publisher permission, safe field selection, updates/no duplicates, withdrawal/republish/clear, private defaults, other-agency denial, public-note length and atomic failure rollback. Nine rendered view checks cover the two intended map views, other map views, Maps landing and form guidance. Existing closure layer/static checks and desktop/mobile Chrome form checks passed. Hosted MySQL/public-route acceptance remains to verify.

About-page maintenance review: its existing local-road-closure capability description remains accurate; no new About content is needed for this workflow refinement.
