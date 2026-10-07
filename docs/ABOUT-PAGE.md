# About page

Built October 6, 2026. Hosted acceptance pending.

About is the last item in the authenticated primary navigation in both sidebar and top layouts. All signed-in users may view it; it does not expose operational records or require an administrator role. Existing pending two-factor and password-change gates still apply.

The page summarizes project intent, scope, current capabilities, affordability/modularity/mobile goals and separately labeled future work. It credits Mike Beam as creator/project lead and OpenAI Codex for AI-assisted development. Third-party software notices are included locally and displayed in expandable, escaped text sections. Data/provider credits do not replace attribution on individual maps, imported records or external sources.

Upload the package directly into the site root. No database migration or new setting is required. Refresh, open About, and check its position/content with an ordinary account as well as an administrator.

Local checks passed for PHP syntax, the controller sign-in guard, final/active navigation item, license availability and desktop/mobile Chrome rendering in sidebar and top modes. Live hosted account/session verification remains pending.

## Keeping the page current

Requested October 6, 2026. Review the About page whenever a significant capability, project goal, integration or dependency changes, and include this review in release/package preparation. Also perform a monthly maintenance review; a Codex thread heartbeat is configured for the sixth day of each month at 10:00 local time, subject to the desktop scheduler being available.

Compare app/Views/about.php with docs/PROJECT-INTENT.md, the current roadmap, implemented module behavior and actual configured library versions. Update capability wording, planned/current distinctions, scope and goals when evidence changes. Preserve Mike Beam and OpenAI Codex credits. Verify new or changed third-party notices and provider attribution using authoritative sources; retain required upstream notices and map/source-specific credits.

Change the displayed overview date only after a substantive update or a completed factual review. Do not imply hosted acceptance, compliance, official submission or availability merely because code or a roadmap entry exists. Keep the page concise and usable on mobile.

When corrections are needed, prepare a reviewed site-root update package and explain the changes. Do not deploy or commit/push automatically. Monthly reviews should remain quiet if no action is needed. The hosted page changes only when its update package is uploaded.
