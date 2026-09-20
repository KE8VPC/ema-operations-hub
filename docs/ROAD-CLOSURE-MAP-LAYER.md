# Authorized road-closure map layer — Mapping 1.10.0-alpha

Imported operational features categorized as `road_closure` now appear as a dedicated layer on the authenticated Operational Map. This does not create closures and does not publish them on the public home page.

## Visibility and presentation

- The existing server-side feature query remains authoritative. Organization-only closures require active membership, incident-linked closures require current incident access, and restricted incidents require the corresponding restricted-record access.
- The selector supports all authorized closures, hidden closures, or one visible owning organization.
- Point closures use dark markers with a warning outline. Line closures use a wide dashed road segment. Polygon closures use a shaded area.
- The authorized-item sidebar includes searchable closure names, owning organizations, and incident numbers when available.
- Selecting a sidebar record enables the closure layer and moves the map to that feature.
- A popup shows the existing public-safe operational feature fields already authorized for the signed-in user: name, category, organization, collection, incident label, and description.

## Acceptance

1. Import disposable Point, LineString, and Polygon features using the Road closure category.
2. Confirm each appears with the intended style and popup.
3. Confirm All, Hide, and organization filters work independently of Hydrants.
4. Confirm selecting a closure in the sidebar enables a hidden layer and moves to it.
5. Test organization-only and incident-linked closures with appropriately scoped accounts and direct URLs.
6. Confirm no closure appears on the public home page and no public record is created.

Public road-closure publication remains a separate planned workflow with explicit review, expiration, disclosure, and public-safe geometry rules.
