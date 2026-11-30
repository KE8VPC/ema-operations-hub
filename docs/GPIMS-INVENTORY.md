# GPIMS inventory

GPIMS remains the inventory source for the configured OPSHUB agency. The `gpims-inventory` plugin manages the server-to-server connection and synchronization. The optional GPIMS module has a **GPIMS** link in the main menu.

On an isolated installation, apply the connector migration through Module Management, enable the connector, then enable GPIMS. Open **Settings & Administration** and look for **GPIMS inventory**. Enter the public HTTPS GPIMS v1 API URL and a token scoped to `read`. Save and select **Refresh inventory**. The token is encrypted using the installation key and never appears in the inventory or the connection form.

Automatic sync starts disabled. Its setting enables the ten-minute scheduled job. Hosting cron can run the [unified scheduled-job dispatcher](UNIFIED-SCHEDULED-JOBS.md). Sites without hosting cron can opt into visitor-triggered GPIMS sync when visitor triggering is enabled in Scheduled Jobs. An administrator can also use **Scheduled jobs → GPIMS inventory sync → Run now** to run the enabled job and see its result. The inventory page reads the last completed refresh locally. Failed refreshes retain the saved inventory and display its last refresh time.

On the inventory page, combine text search with **Item type** and **Status** filters. The options come from the saved inventory, and the filters remain applied as you page through results. GPIMS v1.5 fixed items appear as **Fixed inventory** with their saved quantity and location.

## Inventory actions

1. Apply the GPIMS inventory-actions migration from the signed update. The migration adds the action history and the **Perform GPIMS inventory actions** permission, initially granted to system administrators. Inventory operators also need **View GPIMS inventory**.
2. Use a GPIMS integration token with `read` and `write`. Include `read_people` if operators need to select GPIMS people for checkout. Save the token in **GPIMS settings**, select **Verify API access** to check its permissions, and refresh inventory. The access check reads the GPIMS metadata endpoint.
3. From **GPIMS**, open an item. The form shows its current GPIMS stock and the actions available for that item type. Use the optional incident reference to associate a movement with an existing OpsHub incident number in GPIMS history.

| Item type | Actions |
| --- | --- |
| Consumable | Record use, restock, record count |
| Fixed inventory | Restock, record count |
| Asset | Check out, return |
| Returnable | Restock, record count, check out a quantity, return against an open checkout |

**GPIMS activity** shows confirmations, rejections and uncertain outcomes. Use **Retry same action** within 24 hours to reuse its exact request and idempotency key. A pending action blocks another movement on the same item during that window. Check the item in GPIMS when a retry expires. The operator who recorded confirmed stock use, a restock or a count can request an undo for up to seven days. GPIMS checks whether another movement or any other condition prevents undo.

GPIMS 1.1.0 adds activity paging in groups of 50, with **Action** and **Result** filters. Previous/Next retain the selected filters; submitting a filter starts again at page one. Older entries remain available beyond the original 100-entry limit. Unconfirmed results include expired retries; paging does not extend the retry or undo windows. On narrow screens, the history table scrolls horizontally to keep names readable.

The forms submit the reviewed stock revision to GPIMS with each movement. If the revision changed, reopen the item and review the current state. A changed installation, integration, restore generation or backward cursor requires an administrator to verify the connection and refresh inventory. Uncertain requests from a different connection identity stay in local history for review. Checkout names are fetched for the checkout form. The inventory cache and completed action history do not store holder names or request bodies.

The connector follows v1.4 sync behavior as implemented by GPIMS 6d and accepts the additive fixed item type from v1.5. The first sync, nightly reconcile, manual refresh, and expired item cursor rebuild the cache. Normal scheduled runs pick up changes from both feeds. The complete cache and cursor position are published together. Limits are 5,000 items, 4 MiB of cached data, 80 requests, and about 45 seconds per run.

The active API manages stock movements and asset checkout/return. Item creation, catalog editing, people administration and independent inventory settings remain in GPIMS. A signed release containing the actions migration requires administrator review and will not apply through code-only automatic updates.

Local verification used MySQL 8.4.13 on a disposable installation. The all-module installer applied the new migration. Connection tests exercised encrypted credential storage, distinct route permissions, disabled-by-default scheduling, and keeping the last successful cache during a simulated failure or restore. Browser checks used the real module templates with fixture inventory at desktop, tablet, and phone widths.

The OPSHUB request payloads also passed 37 checks against a separate disposable GPIMS 6e database and the actual GPIMS API running on localhost. The checks covered all movement types, read-only scope enforcement, checkout-holder redaction, stale-stock rejections, one transaction per idempotency key and preservation of the incident reference on undo.

On November 16, 2026, hosted verification on the ke8vpc.net installation (build 2026111609) confirmed the direct GPIMS menu link, successful HTTPS access checks for read, write and checkout scopes, the stock use, restock, physical count, asset checkout and return forms, and the activity page. Live inventory transactions still need operational acceptance.

On build 2026111611, the hosted **Scheduled jobs → GPIMS inventory sync → Run now** action completed successfully for 116 items and wrote a successful job record. The 1.0.0 release covers these verified flows and the transaction behavior tested on disposable GPIMS inventory.

In a separate browser run with disposable OPSHUB and GPIMS databases, the OPSHUB forms submitted stock use, undo, checkout and return to the GPIMS 6e API over localhost. Both databases recorded exactly four confirmed transactions after a duplicate form submission, undo restored the initial quantity and incident reference, and the return restored the asset to available. The fixture used a loopback-only transport in place of the production HTTPS client.

### November 19, 2026 acceptance

### November 30, 2026 hosted asset checkout/return

Needs-attention outcome passed through OPSHUB: synthetic asset 123 checkout **129** and return **130** confirmed. GPIMS independently displayed maintenance and retained needs-attention history/reference. Its signed-in UI then explicitly restored this test asset to available, recording status history. Real equipment was untouched. Evidence: ignored `outputs/gpims-checkout-20261130/needs-attention.jpg`. Damaged/lost/used outcomes and forced lost-response retries remain separate.

Quantity-returnable follow-up also passed: fixture item **124**, `OPSHUB RETURNABLE ACCEPTANCE ONLY 2026-11-30`, began with three synthetic units. OPSHUB checkout **126** issued two to the operator's existing holder entry, leaving one in storage. Good-return **127** returned one, leaving two stored and one outstanding; reopening the return form showed the remaining 1.00 accurately. Final Good-return **128** restored all three in storage with no outstanding checkout. GPIMS independently displayed every quantity transition and retained reference `OPSHUB-TEST-QTY-20261130` and synthetic notes. The test item/history remain; real stock was untouched. Evidence: `outputs/gpims-checkout-20261130/quantity-*.jpg`. Other outcomes, forced retry behavior and independent-role checks remain separate.

Created synthetic asset **123**, `OPSHUB CHECKOUT ACCEPTANCE ONLY 2026-11-30`, tag `OPSHUB-TEST-ASSET-20261130`, through the signed-in GPIMS UI. OPSHUB's normal refresh discovered it. The OPSHUB checkout form retrieved authorized GPIMS people; checkout to the operator's existing Mike Beam entry confirmed transaction **123**. GPIMS independently showed checked-out status and the expected holder. Immediate return with outcome Good confirmed transaction **124**; GPIMS returned to available and retained both history entries with reference `OPSHUB-TEST-20261130`, synthetic-only notes and return attribution to Admin. OPSHUB activity showed both confirmations and no browser console errors. No real item was changed. The labeled fixture remains available for review, not deleted or archived.

Screenshots are retained in ignored `outputs/gpims-checkout-20261130/`. This closes hosted single-asset checkout/Good-return acceptance. Quantity-returnable movements, other return outcomes, forced lost-response retries, and independent-role hosted checks remain separate. No schema or runtime changes were needed.

Claude confirmed GPIMS 1.0.0 retains API contract v1.5. The connector does not parse or compare `app_version`; regression checks cover `6e`, `1.0.0` and an arbitrary future label without changing connection identity or cursor interpretation.

Chrome acceptance on the live ke8vpc.net applications created consumable item 122, **OPSHUB ACCEPTANCE ONLY 2026-11-19**, with zero starting stock. OPSHUB refreshed the new item and submitted one-unit restock #121 using reference `OPSHUB-TEST-20261119`. A double-click on the form resulted in one visible movement and stock of one. OPSHUB undo #122 restored stock to zero. GPIMS's Integrations panel showed both movements, the unchanged reference and operator attribution. The labeled item and history were retained; no operational item was changed. This verifies hosted restock/undo and the observed double-click result, not a captured raw API `Idempotent-Replay` header or a forced lost-response retry. Those exact-request behaviors retain their separate local API acceptance evidence.

The hosted scheduler also showed repeated successful cron-triggered GPIMS refreshes (116 items before the test), including 15:44, 15:55, 16:14 and 16:37 on November 19. This is a sampled run-history check, not extended unattended monitoring. Other live movement types remain outside this hosted pass.

Activity paging passed 24 native MySQL/controller checks with a temporary synthetic table, including 110 matching entries with tied timestamps, foreign-agency exclusion, malformed inputs, permission checks and unchanged follow-up eligibility. Another 33 browser checks cover explicit 1366/768/390 widths, filter submission, retained paging parameters and readable horizontally scrollable tables. No schema change is required.

Signed build **2026111903**, source `5332473`, installed through the live updater with six files, zero migrations, database recovery archive **37** and a verified full-site backup retained in private update storage. Hosted Admin checks passed for combined Restock/Confirmed filters (two matching records), empty Restock/Rejected results, return to all four actions, retained follow-up controls and no captured browser errors. More-than-100-entry paging is local synthetic acceptance; the live history has only four actions. The extension's requested mobile viewport override did not change the observed width, so hosted mobile acceptance is not claimed. No manual upload was required.
