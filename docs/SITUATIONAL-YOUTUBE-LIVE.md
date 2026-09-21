# YouTube Live sources — Situational Awareness 0.6.1-alpha

Normal YouTube watch, live, short, and embed URLs can be saved as an **Embedded page** source. The application converts recognized links to the privacy-enhanced `www.youtube-nocookie.com` player with muted autoplay and inline playback.

For the current acceptance example, enter:

- Type: `Embedded page`
- Label: `YouTube Live`
- URL: `https://www.youtube.com/watch?v=KHTVAXzWAt4`
- Attribution: `YouTube`

The saved URL should become:

`https://www.youtube-nocookie.com/embed/KHTVAXzWAt4?autoplay=1&mute=1&playsinline=1&rel=0`

If **Approved source domains** is not blank, add `www.youtube-nocookie.com` on its own line before saving the source. Disable **Automatically refresh tile content** for the dashboard profile so periodic iframe refresh does not restart the live stream.

The iframe permits scripts, same-origin provider operation, presentation/fullscreen, encrypted media, picture-in-picture, and muted autoplay. The dashboard supplies only the application origin as a cross-origin referrer; it does not send the application path or query string. YouTube can still collect the viewer's network and browser information and can block or restrict a stream according to its own embedding policy.

Every recognized YouTube iframe also displays **Open on YouTube**. Use that top-level link when the creator has disabled third-party playback, the video is private, age restricted, or otherwise unavailable to embedded players. These provider decisions cannot be bypassed by the application. When a stream is known to prohibit embedding, configure it as an **External link** source to skip the player attempt entirely.

Hosted acceptance:

1. Upload the overlay and reactivate Situational Awareness if required. No database migration is needed.
2. Confirm module version `0.6.1-alpha`.
3. Add `www.youtube-nocookie.com` to the approved domains when an allowlist is configured.
4. Save the example watch URL as an Embedded page source.
5. Confirm the stored source host becomes `www.youtube-nocookie.com` and Test source does not produce a server error.
6. Open the dashboard and wallboard. Confirm the player loads when the owner permits embedding, can be enlarged, and can return to the wallboard.
7. Confirm **Open on YouTube** launches the normal watch page in a separate top-level browser tab. For the example stream, use this fallback if the owner prohibits embedding.
8. Confirm fullscreen and picture-in-picture availability depend on the browser and YouTube player.
9. Leave automatic tile refresh disabled and confirm the stream is not periodically restarted.
