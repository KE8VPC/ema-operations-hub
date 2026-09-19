# Desktop navigation sidebar - interface overlay

## Split navigation follow-up

Desktop now uses the left sidebar for operational pages and a separate top bar for Organizations, Administration, System and Account. Registered module /admin/ links move to Administration. Map and Pager Audio settings shortcuts are added only when the module navigation exists and the viewer has permission. EOC operational-status configuration moves to Administration. No permissions or routes are changed. Mobile has separate Main pages and Administration/account toggles. Top menus can scroll when lengthy; sidebar scrolling remains independent.

This follow-up supersedes the sidebar-only layout, not the separate Incident Summary tile update. Upload both layout and CSS together. Core stays 1.3.42. Local render/static suite now contains 52 checks; hosted desktop/mobile, keyboard and restricted-account visual acceptance is pending. No migration required.

For the current Core 1.3.42 installation. No database migration, module reactivation, version bump or browser-updater code is included.

Upload `app/Views/layouts/app.php` and `public/assets/navigation.css` preserving paths at the application root. Back up the previous layout first. Refresh the page after upload. To reverse the change, restore the previous layout; the unused stylesheet can remain.

At widths of 992 CSS pixels and above, authenticated navigation becomes a fixed 16rem left sidebar, with independently scrollable links and inline expanding groups. Main content and footer occupy the remaining width. Below that breakpoint the existing top menu button and collapsible navigation remain. Long labels wrap. A keyboard skip link goes directly to main content. Existing authorization, update badges and CSRF-protected logout are retained. Public home, sign-in, dedicated print and wallboard layouts are unchanged.

Local validation: 36 PHP-render/static checks across administrator/restricted fixtures and root/subfolder paths, plus PHP lint. These tests do not replace visual or live authorization acceptance.

Hosted checks before acceptance:
- Desktop: 1366px and 1920px widths; all menu items and Account reachable on shorter screens.
- Open EOC, Administration, System and Account; submenus stay inside the sidebar and do not cover content.
- Check Home, Incidents, Pager Audio, Map and a long table for usable remaining width.
- Mobile/zoomed desktop below 992 CSS pixels: menu button opens/closes, grouped links and sign-out remain reachable.
- Keyboard: skip link, focus visibility, dropdown navigation and Escape; Bootstrap dependency still loads.
- Restricted account retains its permitted navigation only; dedicated print and full-screen wallboard unchanged.

No clean-install package generated. Browser-updater prototypes remain local and excluded. Next requested UI items: clickable dashboard tiles and administrator-selected default map center/zoom when no visible data exists.
