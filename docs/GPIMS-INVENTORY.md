# GPIMS inventory preview

GPIMS remains the inventory source for the configured OPSHUB agency. The `gpims-inventory` plugin manages the server-to-server connection and synchronization. The GPIMS module presents a searchable saved inventory. Both extensions are optional.

On an isolated installation, apply the connector migration through Module Management, enable the connector, then enable GPIMS. Open **Settings & Administration** and look for **GPIMS inventory**. Enter the public HTTPS GPIMS v1 API URL and a token scoped to `read`. Save and select **Refresh inventory**. The token is encrypted using the installation key and never appears in the inventory or the connection form.

Automatic sync starts disabled. Its setting enables the ten-minute scheduled job. This job uses the server's existing cron configuration. It does not run as part of a visitor's request. The inventory page reads the last completed refresh locally. Failed refreshes retain the saved inventory and display its last refresh time.

On the inventory page, combine text search with **Item type** and **Status** filters. The options come from the saved inventory, and the filters remain applied as you page through results. GPIMS v1.5 fixed items appear as **Fixed inventory** with their saved quantity and location. The page remains read-only and can display future item types without a connector change.

When OPSHUB detects a new installation, integration, restore generation, or a backward cursor, it holds the refresh until an administrator accepts the new identity or sync position. The preview does not send stock movements or store checkout-holder names. Stock use, counts, restocking, checkout and return, and undo await coordinated write implementation and restore acceptance.

The preview follows v1.4 sync behavior as implemented by GPIMS 6d and accepts the additive fixed item type from v1.5. The first sync, nightly reconcile, manual refresh, and expired item cursor rebuild the cache. Normal scheduled runs pick up changes from both feeds. The complete cache and cursor position are published together. Limits are 5,000 items, 4 MiB of cached data, 80 requests, and about 45 seconds per run. Tune these limits only after measuring provider behavior on a representative inventory.

Before a live connection, validate the wire format with Claude's GPIMS instance, including authenticated scope, item list/detail shapes, feed marks and pagination, concurrent changes during sync, token rotation, and backup restoration. The connector introduces a module migration, which the code-only DreamHost publisher cannot apply.

Local verification used MySQL 8.4.13 on a disposable installation. The all-module installer applied the new migration. Connection tests exercised encrypted credential storage, distinct route permissions, disabled-by-default scheduling, and keeping the last successful cache during a simulated failure or restore. Browser checks used the real module templates with fixture inventory at desktop, tablet, and phone widths.
