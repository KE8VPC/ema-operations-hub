# Active911 keyword classification

Keyword rules classify a call after agency routing has selected the primary receiving agency. Rules belong to that destination agency, including when a shared dispatch connection belongs to a different agency. Site Administrators can configure any active agency; agency administrators can manage only their owning agency with an active administrative membership.

## Setup

1. Upload the package contents directly into the site root.
2. As Site Administrator, open Administration → Modules and plugins and apply Active911 migration `014_keyword_classification.sql`.
3. Open Active911 settings → Keyword rules. Agency administrators use Agency Admin → Active911 → Keyword rules. Site Administrators choose the destination agency first.
4. Give a rule a plain-English name. Enter matching phrases one per line and choose an active incident type.
5. Add exclusions if needed. Any exclusion skips that entire rule.
6. Start with Suggest only. Save, then test against a saved call. The preview does not contact Active911, refresh tokens, reroute calls, create incidents, or change stored calls.
7. If the results are correct, edit the rule and choose Use this type during automatic incident creation. This does not enable the existing automatic-creation service or polling settings.

For a shared account that routes to another agency, configure that destination agency's rules. The account owner cannot edit another agency's classification rules unless acting as Site Administrator.

## Matching and rule order

Match any listed phrase, using complete words. Capitalization, repeated whitespace and punctuation differences do not matter. `lift-assist` matches `lift assist`; `EMS` does not match the longer code `TEAMEMS`. Separate unit, address and property/resident fields are not classification inputs. Known WS, XSTREET, coordinate, dispatched-time and numeric unit-marker lines are removed from details before matching. Other provider-specific metadata or names embedded in narrative text may still require exclusions. Rules search call details, provider call type, or both, as selected. A phrase must occur within one field; a phrase is not assembled across fields.

Exclusions are literal phrases. For example, a rule matching `smoke showing` can exclude `no smoke showing` and `smoke detector test`. This is a configurable phrase matcher, not a language model: other wording or later narrative updates can still require review. An exclusion skips the whole rule, even if another positive phrase appears in the same chosen fields.

Lower order numbers run first; equal numbers use the older saved rule ID first. The first matching enabled rule with an active incident type wins. A winning suggestion-only rule also prevents a later automatic rule from taking over. Disabled rules and inactive incident types are skipped. Each agency can store up to 200 rules, with up to 30 match phrases and 30 exclusions per rule, each no longer than 120 characters.

## Review and automatic creation

On the call review page, a matching custom rule provides the suggested type and name. The reviewer can select a different type. Enabled custom rules replace built-in review hints for that agency, so an excluded custom rule cannot silently be bypassed by a built-in hint. Agencies with no enabled custom rules retain the built-in review-only hints, using whole-word matching.

For a newly imported call eligible for automatic creation, a winning automatic rule overrides the routing rule's incident type default. A suggestion-only winner or no match retains the routing default. If neither supplies an active type, the call stays in review. A keyword rule may supply the type when routing selected an agency but did not supply a type.

All existing automatic-creation and dispatch timestamp requirements remain. The feature does not enable automatic creation. New automatically generated titles use the agency and selected incident type, keeping the title consistent with classification. Routing, priority handling, incident sharing, provider payloads, and credential logic are not changed by keyword matching.

Only future automatic creations use changed rules. Previewing, editing, deleting, or disabling a rule does not reclassify an existing incident. Existing stored calls can be reviewed manually with current suggestions.

## Explanations and history

Preview shows the first winning rule, matched phrase, proposed type and the type automatic creation would actually use. It lists rules skipped by an exclusion, disabled rules, nonmatches and lower-priority matches. It uses current saved rules and the current type default on the saved call's last matching routing rule; it is not a reconstruction of a past creation.

Automatic creation stores the selected type, rule name, phrase, rule ID, mode, and whether the selection came from a keyword or routing default. The call review page displays that original decision. Changing or deleting a rule preserves this snapshot and leaves existing incidents unchanged. Audit entries record configuration changes and automatic classification metadata without copying the full call narrative.

## Validation

Local executable tests cover matching, punctuation, whole words, exclusions, ordering and ties, suggestion/automatic behavior, agency isolation, configuration permissions, CSRF, saved-call preview, actual automatic incident creation and retained explanations. Mobile and desktop form/preview checks pass. Provider requests are not used in these tests.

The technical migration is new; previous applied migrations remain unchanged. Hosted MySQL migration application and acceptance using authorized saved calls remain to verify after upload.
