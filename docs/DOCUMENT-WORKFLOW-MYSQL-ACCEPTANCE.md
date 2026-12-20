# Document Library native database acceptance

## December 20, 2026

The published clean installer for version 1.3.57/build 20261213144318 was extracted into a new ignored stage and installed with all selectable modules on disposable MySQL 8.4.13, bound only to loopback port 33317. No hosted database, account, policy, attachment or provider configuration was used.

The existing acknowledgment report suite passed 12 checks with actual database/session and permission helpers. It verified approved-snapshot selection while a replacement draft exists, current-revision audience/totals, retained inactive-reader history, exclusion of legacy-agency users/documents, restricted-document and report-management access, stale-revision refusal, required explicit acknowledgment and saving the current revision acknowledgment.

The new `tools/dev/test-document-workflow-mysql.php` passed 29 checks using actual controllers, permission/session helpers and native SQL. Identities are injected through fixture sessions; redirects are intercepted. This is controller/database acceptance, not a browser authentication or native-dialog test.

The sequence creates a synthetic document through the save controller, submits it and approves it as another local account. A revision request cannot self-approve. Another reviewer authorizes replacement drafting; saving versions the replacement. A stale form cannot overwrite current content. Reader view continues to serve the original approved snapshot during review. A reader cannot approve; the replacement's submitting author cannot self-approve even with approval permission. Returning a draft requires a reason, clears submission state and retains the existing revision authorization. Editing, resubmission and independent approval then complete the request and advance the reader copy while preserving the original snapshot.

The same synthetic record exercises deletion requests: requester self-review is refused, rejection preserves the approved document, and approval by another local account changes its retained status to deleted. Reader access is then refused, while both approved revision snapshots remain in the database. This is retained document retirement, not a database purge or proof of every administrative recovery permutation.

Run only on an all-module disposable staged installation with a database name beginning `ema_smoke_documents_`, configured at `127.0.0.1:33317`:

```powershell
php -d extension=pdo_mysql -d extension=mbstring -d extension=sodium tools/dev/test-document-acknowledgment-report.php outputs/disposable-document-stage
php -d extension=pdo_mysql -d extension=mbstring -d extension=sodium tools/dev/test-document-workflow-mysql.php outputs/disposable-document-stage
```

The acknowledgment fixture expects a fresh setup database. The workflow fixture creates uniquely named users/roles and synthetic records; it retains them for inspection. Stop/remove the owned disposable database container when finished. Never substitute a running installation or operational database. Generated configuration, credentials and records stay outside Git.

No application defect was reproduced, so this pass changes tests/documentation only. Earlier hosted initial/replacement approval evidence remains valid; browser return/retirement checks, uploaded attachments and native printing retain their own acceptance boundaries. No changelog milestone or module promotion is inferred.
