# Wind monitoring location

Open Module administration > Weather > Wind and conditions. Monitoring location now supports:

- **Find ZIP:** enter a five-digit U.S. ZIP code. Online lookup through Zippopotam.us returns approximate GeoNames postal-area coordinates. Where several places are returned, select one. This is an area reference, not a device fix or street-address geocode.
- **Use my location:** explicitly request the browser's device location over HTTPS. The browser may ask for permission; desktops may provide a less accurate position than phones. Reported accuracy is shown where supplied. No continuous tracking is started.
- **Manual coordinates:** retained for precise setup and when the online service or device location is unavailable.

Review the proposed result and choose **Use this location**, then **Save location and settings**. Neither lookup automatically overwrites coordinates or saves settings. Station selections and saved observations are not changed. Choose **Discover stations near saved location** separately when desired.

The ZIP lookup requires Wind management permission, an active authorized agency/module, and a valid CSRF token. It is limited per session and uses a fixed HTTPS provider with bounded responses, verified TLS, public DNS pinning, and no redirects. Only the ZIP is sent to the postal service; no device coordinates, account, agency or operational records are sent. The service can record the hosting server's request IP. Device coordinates remain in the form until the administrator saves them using the existing Wind settings workflow. No browser location request occurs merely by opening a page.

No schema migration is required for this feature. The combined manual package also includes the preceding updater/ePCR removal work; apply any pending Core migrations 115 and 116 for those changes. Preserve local configuration, storage and server rules.

References: [Zippopotam.us API](https://api.zippopotam.us/), [provider documentation and accuracy limits](https://docs.zippopotam.us/docs/getting-started/). The online service is optional and unavailable ZIPs never become zero coordinates or a fabricated successful result.

Validation on November 4, 2026: 29 local parser/controller access checks and 137 isolated Chrome checks cover desktop, tablet and phone layouts, explicit replacement, multiple returned places, failed/stale lookups, and simulated device failures. The 231-check common settings suite and 26 Wind display/parser checks also passed. One read-only live provider lookup returned Wapakoneta for 45895. Real device positioning and authenticated hosted use remain unverified. The broader native MySQL Wind integration suite could not run because the guarded local database server at port 33317 is unavailable; this feature adds no schema or changes to the existing settings-save SQL.
