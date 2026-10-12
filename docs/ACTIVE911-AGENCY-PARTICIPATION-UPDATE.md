# Active911 agency participation and reporting

Extract into the existing site root. No new migration is added; earlier module migrations 015, 016 and 017 must be installed. This cumulative patch includes the preceding routing, unit-directory, coordinate and explicit-unit-time changes.

## What changes

New incidents created from shared call rules now grant configured dispatched participants **participation** access when no incident share exists. Reviewed creation does the same for selected current participant proposals. Access is granted only to agencies actually added as active participants. Existing manual, relationship, expired or revoked shares are preserved rather than overwritten or revived. Existing view-only access is not silently upgraded.

Automatic creation for another agency now enforces the receiving agency's existing **shared dispatch incident creation** permission. If that permission is off, the call stays in review. Agency module opt-outs still apply. Configure consent on the receiving agency before enabling its automatic creation route.

Creating twice from the same alert for the same agency is blocked using a locked saved-call record and active linked-incident check. Different provider alerts remain separate, including alerts sharing a run number. This does not automatically merge incidents based on address or run number.

Rechecking routing now clears an unmatched call owner and retires obsolete pending Shared route proposals. Accepted participation history and explicit reviewer rejections remain intact. An automatically retired proposal can return when its route is configured again. Linked incident ownership does not move during a recheck.

Site-admin editing of a saved call rule now includes its incident-type selection, so editing a label no longer silently clears that type. Agency saved rules display their receiving agency. System Health includes the shared-route and unit-directory tables.

## Review existing calls

Open a linked call and review **Agency participation and reporting**. Each row distinguishes call routing, incident participation, access, and agency reporting. Report links/status are shown only where the user has the relevant agency and module access. NERIS is optional; this does not imply every agency must submit a NERIS report.

An incident manager with assignment, sharing and CAD-review permissions can use **Review / add participation** for a currently routed agency. It adds missing dispatched participation and missing participation access. It does not create a reporting draft or confirm actual response. Existing access restrictions remain; use the normal incident sharing controls to review view-only, expired or revoked access. Restricted incidents require the normal explicit sharing workflow.

For several calls about one event, use the existing Link incident control to attach authorized dispatches to a shared incident, or relate separate incident records using **Related incidents / Same event**. Each agency manages its own reporting draft and unit entries. Dispatch arrival order does not select another dispatch's agency.

## Validation

153 cumulative local checks passed. This pass added 18 participation/access checks, 10 automatic creation/duplicate/consent checks, and 9 routing-recheck/history checks. MySQL tests used temporary tables and notification stubs; no provider request or live email was made. PHP syntax and package hashes passed. Hosted role and live-routing acceptance remain pending.

Suggested acceptance: review one shared-group call, verify configured participants have the intended access, open each authorized agency's own unit/report page, test an unmatched call recheck, and confirm duplicate creation is blocked. Verify a mixed CERT block does not inherit another unit's times. Existing historical incidents are not bulk rewritten by upload.
