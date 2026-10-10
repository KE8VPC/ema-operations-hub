# GIS administrator recovery

Operational Mapping must be active. Only the Site Administrator can use the GIS snapshot administration page.

Open Administration > Operational Mapping > Progressive GIS snapshots. On an active or previous run, expand **Delete this protected snapshot**. Download a backup first if you need a copy. Review the run number and explanation, enter a reason, type DELETE and press the delete button.

Deleting the active snapshot removes its reference layer from maps and pauses provider downloads for that source. The source settings and other snapshots remain. No older snapshot is automatically published. Restore the previous snapshot, or approve a completed replacement, then enable the source when ready.

Deleting the previous snapshot clears that rollback link while keeping the active layer and source schedule unchanged. Snapshot features and manual labels are permanently removed. Downloaded backups and operational records are not changed.

The removal uses the same exclusive GIS lock as import workers. If another operation is running, retry later. If the active or previous pointer changes before submission, refresh and review again. Database changes and the audit reason commit together or roll back together.

Cancel unfinished runs before using Delete obsolete snapshot. Remove source and snapshots deletes all runs for that source; use it only when the entire source should be removed.

No migration is needed for this update. Existing Operational Mapping migrations remain required.
