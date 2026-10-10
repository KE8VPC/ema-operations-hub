# Replace and delete incorrect incident settings

Site Administrators open **Core settings → Incident configuration**, expand a value, and choose **Delete / replace**.

The review page lists current foreign-key references, including those in disabled modules. Pager Audio response categories are also checked by their stored name. Choose an active replacement and press Review replacement. Type DELETE to move references to the replacement and remove the old value. An unused value can be deleted without replacement, except the default Open status, which must transfer its internal key to another non-closed status.

The operation keeps at least one active value. It runs inside a database transaction: dependent conflicts stop it and leave records unchanged. Other users with ordinary configuration permission can delete unused values but cannot replace references across agency records.

Replacing a status with a different active/closed meaning requires an additional acknowledgment. Existing opening and closing timestamps remain; review them separately where appropriate. The default Open key cannot be transferred to a closed status.

For type replacements, if an agency has NERIS suggestions for both types, the existing replacement-type suggestion wins and the duplicate old-type suggestion is removed. This is explained on the preview. Affected NERIS drafts return to draft with previous validation and approval cleared. Historical snapshots, prepared packages and audit records remain unchanged; do not treat them as current after the correction. Other arbitrary JSON/text historical references are not rewritten.

No new migration is required for replacement controls. The same package includes backup migration 103 for installations that have not yet applied it.

System Health now shows **Latest site data backup** with its date/time or No backup yet. It also flags a missing/size-changed stored archive, recorded missing files, or an overdue enabled weekly site backup. With automatic backups disabled, the displayed date remains informational rather than a promise of weekly execution. Download checks still verify the full stored-file SHA-256; the health page uses lightweight existence/size checks.
