# Capability correction and deletion

Open Organizations and access > Organization capabilities. Select Review deletion beside an incorrect capability.

The page lists every affected agency, including inactive agencies. Only the Site Administrator can choose a replacement for assigned agencies. The replacement must be a different active capability. If an agency already has it, the destination assignment metadata remains and a primary designation from either assignment is retained. This does not change user access permissions.

Enter a reason, type DELETE, then delete. An unused capability can be deleted without a replacement. Assigned capabilities require one. The assignments are checked again during submission; unknown database dependencies block the action. Database changes and the audit reason save together or roll back together.

Removing Fire Suppression can change NERIS reporting readiness because that service is used for eligibility. Review the agency reporting settings afterward. Historical exports are not rewritten. No module callback is invoked, and disabled modules remain disabled.

No migration is required. This is part of the Core Refresh, not a declaration that every module is ready for release.
