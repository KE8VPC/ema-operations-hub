# Agency Document Library 0.2.1-alpha hotfix

This hosted-acceptance hotfix registers the two controlled-document permissions introduced by 0.2.0-alpha even when the module remained enabled during an FTP upgrade.

Hosted acceptance completed on 2026-09-23. Approval, superseded-state visibility, restricted System Administrator access, reader publication, revision history, and permission registration passed.

## Installation

1. Upload the package over the application root with paths preserved.
2. Open **System > Modules**.
3. Apply Agency Document Library migration `005_document_library_permissions.sql`.
4. Confirm module version `0.2.1-alpha`, zero pending migrations, and healthy status.
5. Open **Administration > Roles > System Administrator > Permissions** and confirm `procedures.approve` and `procedures.restricted` are present and selected.

No deactivation is required. Other roles receive neither permission automatically; an administrator can grant either permission deliberately after reviewing the role's responsibilities.

## Acceptance continuation

1. Edit the fictional acceptance policy and confirm **Approved** and **Superseded** are available to the System Administrator.
2. Approve the policy and confirm it appears in the reader catalog.
3. Confirm ordinary readers still cannot see under-review documents or restricted documents without the corresponding permission.
