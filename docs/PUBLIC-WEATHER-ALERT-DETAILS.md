# Public weather-alert details

Weather and Alerts 0.3.2-alpha changes the public-home alert action from a raw NWS API link to an in-page **Show details** disclosure.

The disclosure displays the locally stored official NWS description and, when supplied, safety instructions. Hard line breaks from the plain-text alert feed are reflowed for the browser, while labeled sections such as `WHAT`, `WHERE`, and `WHEN` remain separate paragraphs. The browser can therefore use the full available width without large blank gaps. All provider text is escaped before rendering. A separate link opens the human-readable Weather.gov active-alerts page. The original API source URL remains stored with the alert for internal provenance.

## Hosted acceptance

1. Apply module migration `004_public_alert_details_changelog.sql` and reactivate Weather and Alerts.
2. Run the NWS poll from Weather & Alerts settings if no current alert is stored.
3. Open the public home screen and expand **Show details** on an active published alert.
4. Confirm the description is readable, safety instructions appear when supplied, and the Weather.gov link does not open raw JSON.
5. Confirm HTML-like text in provider content is displayed as text rather than executed.
