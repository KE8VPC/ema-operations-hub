# EMA Operations Hub 1.3.22

This navigation-only milestone consolidates the existing Safety References module beneath one top-level **NIOSH** menu. Its child links are labeled **Reference lookup** and **Catalog and official imports**, making the operational and administrative workflows easier to distinguish.

No database migration is required. Upload the update, deactivate and reactivate Safety References so version `1.2.1-beta` is recorded, then refresh the application.

Acceptance must confirm that users with `safety_references.view` can see Reference lookup without receiving catalog administration access; users with `safety_references.manage` can see Catalog and official imports; both child routes retain their existing server-side permission checks; the correct child is highlighted; direct bookmarks still work; and no separate top-level Safety References navigation link remains.

Hosted acceptance completed on 2026-09-05 for menu consolidation, child labels, page headings, routing, bookmarks, and removal of the separate top-level link. A dedicated view-only account test was deferred; existing route-level permission enforcement remains unchanged and should be exercised during the next multi-role acceptance session.
