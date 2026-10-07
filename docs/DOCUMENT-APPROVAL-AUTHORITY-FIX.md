# Document approval authority workflow fix

The approval step now includes an Approval authority field. An authorized approver can enter the official, role or approving body while the document is under review, without returning the content to draft. The signed-in approving account is recorded separately. Authority is still required and limited to 190 characters.

Approval saves the authority to the document and the current revision metadata in the same transaction as approval. The approved reader snapshot therefore displays the authority. Other revision metadata is preserved, content stays unchanged, and before/after authority values are included in the workflow audit. Existing permissions, organization and restricted-document checks remain enforced. A stale status/revision or missing/invalid snapshot stops approval.

Upload all contents directly into the site root, reopen the document under review, enter Approval authority in the approval section, and choose Approve revision. Module version 0.5.3-alpha. No migration is required.
