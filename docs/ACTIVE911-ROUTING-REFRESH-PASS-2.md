# Active911 settings refresh: second pass

Extract into the existing site root. This cumulative patch includes the first routing pass and migration 015. If 015 is already applied, no new migration is required.

## Arrange rules

Open **Arrange call rules** in Active911 settings. Move rows up or down and select **Save rule order** once. Each connection has its own list. The first matching specific rule wins. Known-label defaults follow; All other calls remains a fallback regardless of its position. The connection owner is the last default. Inactive rules remain visible but do not match. If someone changes the list while the page is open, refresh before saving again.

The controls work with touch and keyboard. Drag-and-drop is not included. Existing numeric order fields remain available for compatibility.

## Correct known labels

Open **Edit label** beside a known/reference label. Correct the Active911 value or name shown in Hub. The entry keeps its kind, parent and assigned agency. It also keeps its provider ID and discovery source. Another label of the same kind cannot use the same value in the same connection. Editing this directory does not rewrite explicit routing rules or historical calls; review any rule that uses the old value.

Agency administrators can correct labels belonging to their connection, including labels assigned to other receiving agencies on that shared connection. Site Administrators can edit or delete known-label entries. Deletion removes the directory entry; it does not delete incident reports or matching rules. Parent references on child entries are cleared by the existing database relationship.

Local validation: 11 ordering/editing checks cover foreign IDs, duplicate rows, incomplete and stale lists, duplicate labels and preservation of agency ownership. MySQL temporary-table checks exercised ordering locks and label edits. PHP syntax and package content checks passed. Hosted checks remain pending.

Remaining work: separate agency reports, unit ownership/ranges and outside-agency records, explicit unit-time prefilling, coordinate-source choices, and final routing acceptance. ACK/ONS shorthand parsing is excluded.
