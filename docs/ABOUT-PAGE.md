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

## November 6, 2026 maintenance review

The October overview omitted implemented passkeys/security keys, numbered signed-update queues, radar/wallboards, local EPA reference lookup and online-only PubChem. It also still described the security audit as planned. Focused corrections add those capabilities, keep cross-install exchange and other future work explicitly planned, distinguish local assets/catalogs from internet services, and replace the stale audit sentence with feature-specific verification/recovery limits. Mike Beam and OpenAI Codex credits are preserved.

The already bundled lbuchs/WebAuthn 2.2.0 MIT notice is now visible with Lukas Buchs and Thomas Bleeker attribution. The notice matches the pinned library bytes and was checked against its upstream commit. EPA and PubChem provider acknowledgments were checked against authoritative source pages; unchanged browser-library versions match configured/bundled inventory. See THIRD-PARTY-NOTICES.md.

Validation: 18 actual-controller/template login/content/escaping/license checks and 12 local desktop/tablet/mobile layout/license-expansion checks passed. PHP syntax and ZIP payload hashes were checked. The focused site-root package contains the About controller, view and WebAuthn notice only; it changes no database or build identity and includes no private configuration/data. No hosted change, commit, push or changelog update was made by this monthly review. The earlier clean-install candidate remains unchanged and does not contain these pending About corrections. Coordinate manual upload with later signed-release baseline inventories, or incorporate these files into the next signed update.


## November 9, 2026 publication

The user explicitly requested build, commit and push of the remaining work after authorizing automatic publication. This supersedes the manual-only delivery note for this request. The pending November 6 About/controller/license corrections are included with the navigation wording/encoding corrections in the normal tested GitHub SSH publication path. Historical November 6 packaging/acceptance statements above describe that review's state, not the current deployment status. No schema, dependency version, build identity or changelog milestone is changed.
