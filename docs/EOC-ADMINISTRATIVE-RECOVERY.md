# Remove an incorrect EOC activation

Activate EOC Coordination, then Site Administrators open **Module administration → EOC recovery**. The list includes voided activations and inactive agencies. Recovery navigation, direct routes, Help and underlying routines are unavailable while EOC Coordination is disabled. An activation page also offers **Administrative delete** when enabled.

1. Find the activation by number, name or agency. The recovery list shows ten records per page.
2. Choose Preview deletion and review the activation, owning agency and linked records.
3. Create and download a site backup, then stop human editing of the activation during cleanup.
4. Resolve any item marked Needs correction. Enter a reason and type DELETE.

Activation-owned operational periods, objectives, essential information, resource requests, activity logs, staffing assignments and handoffs are permanently removed. Incident associations are removed, but the incidents themselves remain. Independent SITREPs remain; activation and operational-period references to deleted records are cleared. Approved report content and approval state remain. Archived snapshots and exports may still describe the original activation and are not rewritten.

Operational status linked to the deleted activation remains internally. Its activation link is cleared, its public mode becomes Hidden and its review date is set to now. The level itself is not changed to an invented replacement. Status history records the review change. After review, use Operational status to select a correct level and publish it again if appropriate; enable EOC Coordination to access that normal settings page.

Permanent deletion has no Restore button. Use Void instead when records should remain in the operational history. Original files, exports, previously queued/sent emails, event-outbox history and audit logs remain. A saved site backup can be recovered only through the isolated backup recovery process.

The operation runs in one database transaction. It inspects installed foreign keys and activation ownership fields across disabled modules, blocks unrecognized or composite restrictive dependencies and limits custom cascade traversal. A failed dependency operation rolls back deletion, public status changes and added status history. The reviewed preview expires after ten minutes and must be repeated if the activation, linked counts or associated status changes. Administrators must stop human editing during deletion.

Recovery logic, controllers, routes and domain views live inside EOC Coordination. Routes register only while the module is active. Retained legacy class/view bridges also require activation and cannot bypass that check. Site Administrator permission does not override module deactivation.

The Site Administrator can edit an activation belonging to an inactive agency when the EOC module is enabled. A voided activation still needs Restore before ordinary editing. Guided EOC ownership transfer and approved-document/GIS recovery remain further work.

No database migration is required. Local acceptance uses a disposable MySQL database, fictional activations and a simulated failure; it sends no email and uses no provider APIs. Hosted acceptance remains pending.
