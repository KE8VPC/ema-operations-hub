# GIS storage inventory

Extract into the existing site root. No migration is required. As Site Administrator, open Mapping module administration, GIS imports, then expand GIS snapshot storage inventory.

The inventory includes every saved run, including runs outside the recent 30-run list, and shows source, run, feature count, saved feature-content size, saved label edit count and retention guidance. Active and rollback snapshots are identified. Cancelled imports with no label overrides and no active/previous pointer get an individual deletion shortcut. Approval-review, historical approved, label-edited and unfinished runs are not automatically classified for cleanup.

The shortcut uses the established module-active, Site Administrator, mapping.import, CSRF, confirmation, advisory lock, transaction and audit workflow. Eligibility is rechecked under the lock and transaction before the existing deletion method runs. It does not bulk-delete, remove source settings, approve snapshots or rebuild tables. Existing deliberate individual protected-run removal remains available separately.

Your downloaded GIS backups may be restored through the existing GIS backup upload workflow, then reviewed and approved. Local copies are not automatically checked by the server. Saved content bytes exclude indexes and allocation overhead; deleted rows may not immediately reduce hosting disk usage.

Validation: PHP syntax passed; 16 local MySQL temporary-table inventory and stale eligibility checks passed. No production or hosted records were modified. Hosted inventory review remains pending after upload.
