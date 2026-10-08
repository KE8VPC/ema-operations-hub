# Search-and-add NERIS actions

Built October 7, 2026. This replaces the action category/checklist layout within the existing NERIS reporting form. Local controller round-trip and responsive interaction checks passed. Hosted Site Admin/EMA action-entry acceptance passed in Chrome on LaptopX.

## Entry workflow

Choose Actions taken, No action taken, or Not yet confirmed. Actions taken displays Find an action, Suggested actions, Selected actions and All actions. Search by words in the action name. Click a result or suggestion to add it; Remove corrects a selection. All actions opens a searchable checkbox picker, full-screen on phones. Done returns to the draft; it does not save. Use Save draft to persist your changes.

No action taken displays only the reason choices. Not yet confirmed keeps the decision open. When changing away from Actions taken, existing selections are retained temporarily on the page so switching back restores them. A visible note explains that saving the new decision clears those action selections from the draft. No-action reasons are posted only for No action taken. Previously saved immutable snapshots remain unchanged.

## Suggestions

Shortcuts use the current final NERIS reporting type choices, including edits not yet saved. They do not use the original dispatch label, keywords or provider details. The first applicable rule supplies a small list for each selected type; specific lift-assist, structure-fire and outside-fire rules precede category-wide rules. Multiple types combine shortcuts in round-robin order, remove duplicates and cap the visible list at eight. With no current type, a general list is shown. Invalid or deprecated types do not drive shortcuts.

The initial curated rules cover medical, fire, hazardous situation, public service, rescue, non-emergency and law enforcement. These are locally defined usability suggestions, not official requirements, performed-action inference, clinical recommendations, or agency-configurable mappings. They never select themselves. Users must record what actually happened. The complete pinned official action list always remains available through All actions.

Saved action identifiers and the existing response_details_json contract are retained. Unit/aid controls, incident routing, operational classifications, agency permissions and provider polling are unchanged. Full NERIS schema validation and submission remain future work. JavaScript is needed for the picker; saved selections are rendered server-side and retained when saving without changing the action decision if scripting is unavailable.

## Upload / rollback

Upload the search-and-add package directly into the site root and refresh the reporting page. No migration is needed; Core migration 086 must already be applied. New scripts and styles load from public/assets, matching the shared-host directory structure.

To return to the compact checkbox layout, upload the separate rollback ZIP directly into the site root. It restores the previous response view and unit/aid script. It does not modify or delete saved reports. Unused search-picker assets can remain on disk safely. The standalone preview page is independent and is not part of this production form update.

## Validation

Checks cover saved identifiers, zero staffing, unit/aid controls, actual browser FormData through the controller, action/no-action persistence, inactive field exclusion, search multiword/Enter behavior, picker selection, type-specific suggestions, mixed-type deduplication, selection retention through type/status changes, unknown/general fallback, official enum membership and every rule prefix matching a current catalog type. Desktop/mobile checks cover responsive width, full-screen picker, labels, add/remove controls and script errors.

After upload, use the fictional Site Admin and EMA Test incidents to verify saved actions, suggestions from their own selected final types, All actions, unit/aid buttons and agency isolation. Positive hosted reporting completeness still needs an officially enrolled entity. No external provider or reporting calls are made by this update.

## Hosted acceptance — October 7, 2026

Site Admin Test incident 125 searched/added Forcible Entry, picked Patient Assessment through All actions, saved and reopened both. Remove worked; the final saved selections are Assist Uninjured Person and Patient Assessment. Temporarily selecting a structure-fire final type changed suggestions to incident command, suppression, search and ventilation without changing selected actions. Reload restored the original saved three final types; no test type changes were saved.

EMA Test incident 126 picked Investigation, saved/reopened it, then switched to No action taken and saved Cancelled. Reload confirmed the reason and zero saved actions. Add/remove unit and aid buttons each created a second entry and removed it before save. Existing unit times and fictional partner aid remained. Opening the unshared Site Admin test report as EMA returned 404.

Proof: outputs/neris-actions-search-hosted-verified-20261007.png and outputs/neris-actions-agency-hosted-verified-20261007.png. No real incident response facts, enrollment, official identifiers, provider calls or external reporting submissions were modified. Responsive/mobile behavior remains locally verified; this hosted turn used the normal desktop viewport.
