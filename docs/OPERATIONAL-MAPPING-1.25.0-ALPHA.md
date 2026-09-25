# Operational Mapping 1.25.0-alpha

This incremental agency-map update reduces accidental overlapping and duplicate workspace features.

## Included

- Existing active points and lines that the editor is authorized to access remain visible while a feature is created or edited.
- The current draft remains visually distinct from muted existing entries.
- Exact geometry, nearby points, points near lines, intersecting or near lines, matching names, and matching categories produce a review warning.
- A possible overlap requires explicit confirmation before submission, and the server repeats the check rather than trusting the browser.
- Editing a feature excludes that feature itself from overlap comparisons.
- No restricted workspace or external-layer data is added to the editor.

## Upload and acceptance

Upload the package over the application root with paths preserved, then deactivate and reactivate Operational Mapping so its `1.25.0-alpha` manifest is reloaded. There is no database migration.

1. Open an agency map that already contains at least one point or line and select **Add feature**.
2. Confirm the existing entries are visible and muted in the editor.
3. Add a clearly separated point and confirm no overlap warning appears.
4. Move the draft onto or very close to an existing entry and confirm the warning identifies the existing feature.
5. Confirm the first save attempt is stopped until the acknowledgement is selected.
6. Select the acknowledgement, save, and confirm the intentional overlapping feature appears separately.
7. Edit an existing feature without moving it and confirm it does not warn against itself.
8. Confirm a view-only shared user still cannot add or edit features.

This is an incremental alpha acceptance package and does not create a milestone changelog entry.
