# Situational Awareness display preferences — 0.5.1-alpha

Each dashboard profile now has two independent presentation settings:

- **Show stale-source notices** controls whether viewers see the stale overlay after a formerly successful source has exceeded the configured stale interval. Disabling it does not change the source status, check age, administration display, logs, or source-health process. Browser load failures and other unavailable/blocked/incompatible warnings remain visible.
- **Automatically refresh tile content** controls periodic image and iframe reloads and internal incident-summary fetches. Disable it for live embedded streams that lose autoplay, playback position, authentication state, or operator interaction when reloaded. Video elements were not periodically reloaded before this setting, but disabling the dashboard option also protects iframe-hosted video.

Source rotation remains separate and continues to switch among multiple sources in a tile. Background source tests and scheduled collection also remain independent. Viewers always receive a manual **Refresh now** button and a visible loaded time. Manual refresh intentionally reloads the page and any streams.

Existing and newly created profiles default both settings on, preserving previous behavior until an administrator changes the profile.

## FTP installation

1. Back up the application and database.
2. Deactivate Situational Awareness, upload the extracted ZIP contents with paths preserved, and apply module migration `004_dashboard_display_preferences.sql`.
3. Reactivate the module and confirm version 0.5.1-alpha, zero pending migrations, and healthy status.
4. Edit each dashboard profile under Situation Dashboard Settings and choose the desired settings.

## Acceptance

Test a dashboard containing an image, iframe/live stream, and incident-summary tile. With automatic refresh off, verify the iframe is not periodically reloaded and incident-summary network requests do not repeat. Confirm source rotation still works and Refresh now reloads by explicit choice. With stale notices hidden, verify the viewer overlay is absent while administration still reports the stale status and check time. Confirm non-stale failures remain visible. Re-enable both settings and verify prior behavior returns. Test the normal dashboard and wallboard, including enlarge/return behavior and mobile layout.
