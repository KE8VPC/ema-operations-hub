# Initial ePCR draft pages

Extract into the site root. Apply the ePCR module migration 001_epcr_drafts.sql through System Updates / module updates. This is a module migration, not a Core migration. Enable ePCR after applying it if currently disabled.

Incidents > ePCR now opens a searchable agency-scoped list with ten drafts per page, New draft, detail, edit and typed-confirmation delete pages. Fields cover run number, agency, unit, optional response start/end, operational outcome and an existing patient-care system report reference. Site timezone applies. Unknown times stay blank. Concurrent changes are detected using draft revisions.

This is the initial non-clinical workflow. Patient identities, clinical narratives, treatments, medications, signatures, clinical validation and provider submission are not implemented. No reporting compliance is claimed. Existing clinical records stay in the agency's authorized system.

The new epcr.manage permission is granted to Site Administrator only by migration. To allow agency entry, assign View ePCR drafts and Manage ePCR drafts to the appropriate role, together with agency update access. General incident sharing does not expose ePCR drafts. Module deactivation blocks every ePCR page and mutation. No background jobs or external delivery are introduced.

The ePCR, River Gauges and CoCoRaHS Home cards have been removed as requested. Permission-aware navigation remains under Incidents and Weather.

After upload/migration, verify a fictional draft save/edit/delete with Site Administrator, then agency-scoped access and mobile layout. Hosted acceptance remains pending.
