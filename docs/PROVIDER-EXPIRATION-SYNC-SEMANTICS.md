# Provider expiration and synchronization semantics

Weather and Alerts 0.4.1-alpha and Operational Mapping 1.19.2-alpha separate a provider record's lifecycle from importer health.

## Record lifecycle

- An NWS alert is current only while it is active and its `ends` or `expires` timestamp is absent or in the future.
- An OHGO record is mapped only while it is active and its `end_at` timestamp is absent or in the future.
- Expired records are omitted automatically even if a later provider poll has not yet marked the cached row inactive.
- History remains stored for administrative and review workflows.

## Provider synchronization

The last successful NWS or OHGO synchronization is a separate feed-health signal. When it is older than three configured polling intervals (with a 15-minute minimum), the interface says synchronization is delayed. It does not relabel each still-effective record as stale and does not discard an unexpired NWS alert solely because a poll is late.

The delayed-sync warning remains important because a provider may cancel, replace, or otherwise change a record before its originally stated end time. Provider-defined expiration controls automatic display lifecycle; synchronization health indicates whether the cache has received recent corrections.

## Hosted acceptance

1. Confirm Weather and Alerts version `0.4.1-alpha` and Operational Mapping version `1.19.2-alpha`; no database migration is required.
2. With a successful recent poll, confirm current NWS and OHGO records display normally.
3. Allow or temporarily simulate an overdue poll. Confirm still-unexpired records remain visible and are not individually labeled Stale.
4. Confirm a feed-level **synchronization delayed** warning appears where provider health is shown.
5. Confirm an NWS record whose `ends`/`expires` time has passed leaves Active views and displays as Ended in History.
6. Confirm an OHGO record whose `end_at` has passed is omitted from authenticated and public maps.
7. Run both provider synchronizations and confirm delayed-sync warnings clear without changing records that are still within their effective periods.
