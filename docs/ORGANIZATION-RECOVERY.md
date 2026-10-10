# Correct an agency entry

Site Administrators can move an incorrect agency's accounts, records and settings to an existing active agency. Open Organizations, edit the old agency, choose Delete, then **Transfer records to another agency**.

1. Create and download a site backup. Ask affected agencies to stop editing until the correction finishes.
2. Select the destination and preview. Check the names, affected records and conflicts. Resolve any blocking entries first.
3. Enter a correction reason and type TRANSFER. The reviewed preview expires after ten minutes. Changed agency profiles or affected counts require another preview.
4. Review transferred integrations before enabling them. Active911 connections and pager rules are paused. Credentials and record IDs stay unchanged.
5. Reconfirm NERIS ownership and rerun validation and approval. Current reporting links use the destination identity where both agencies had an identity for the same reporting system.
6. The old agency remains inactive. Download and remove its stored backup copies, then use the separate Delete action if the entry should be removed permanently. Remaining dependencies are listed and must be resolved.

The destination profile remains. Existing destination membership permissions and sharing settings win over duplicate links; a moved primary membership remains primary. Account passwords and enrolled authenticator material remain unchanged. Destination members may gain access to the transferred records; moved members may gain access to destination records according to their permissions.

Agency appearance settings move only where the destination has no saved value. A public-home reference to the old agency moves to the destination. The old agency's backup password stays with its retained backup archives. Audit history and original historical snapshots/packages are not rewritten. Previously published or exported content may therefore still identify the old agency and requires separate review.

Disabled modules are included in the ownership inventory. Integer organization ownership fields, actual organization foreign keys and linked reporting-entity keys are examined. Unknown unique-key conflicts block the operation; records are not silently discarded. The operation is transactional. Active ingestion leases block preview, and applying a transfer locks the relevant job rows. Administrators must still stop human editing during the correction.

This is agency transfer, not a general operational-data purge. Arbitrary IDs embedded in JSON, archived content, text or third-party exports are not rewritten automatically. Module-specific recovery and permanent purge controls remain separate work.

No new database migration is required beyond the previously installed Core Refresh backup migration 103. Local acceptance uses a disposable complete MySQL schema, fictional accounts and records, and makes no provider requests. Hosted acceptance remains required.
