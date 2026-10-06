# Themes and branding: initial hosted test package

Extract the update into the site root. No migration is required. Settings are stored in the existing application settings table, and agency logos reuse existing organization branding storage.

Site Administrator: Administration > Themes and branding. Select Site defaults, or choose an agency and Open settings to assist it. Save changes with Save appearance.

Agency Administrator: Administration > Agency themes and branding, or Agency administration > Choose appearance. This route always uses the administrator's account primary agency and checks active management membership.

Styles: Classic Blue, Slate & Teal, Field Green, High Contrast, Midnight, Modern Indigo and Crimson. Midnight styles common interface controls with a dark palette; maps, media and operational status colors retain their own presentation. Navigation: Left navigation or Top navigation on desktop; both collapse into expandable menus on phones. Agency theme, navigation and logo visibility can independently follow the site defaults.

All signed-in users, including Site Administrators, see their account primary agency appearance. Accounts without a primary agency use site defaults; secondary memberships and sharing never grant appearance management rights. Theme changes do not modify permissions, map/incident sharing, operational status colors or records.

Preview uses fictional cards, navigation, a table and form. Choose a style/layout and use the available-width, desktop, tablet or phone preview buttons. Preview selection does not save. Logo uploads and navigation name changes appear after saving. These controls style the signed-in interface; public pages, login, printable layouts and wallboards remain independent.

Logo files: PNG, JPEG or WebP, up to 2 MB / 4000 x 4000 pixels. Site logos are served only to signed-in users. Agency uploads update the existing agency logo used by report/public branding. Choose Hide logo to hide it in navigation without removing the stored image or changing report settings. Logo aspect ratio is preserved with a text fallback.

Local checks: 16 isolated scope, inheritance and invalid-input checks; PHP/JavaScript syntax; eight static style/layout previews; desktop Chrome rendering and phone DOM layout inspection; text, link, button and navigation palette contrast at least 4.5:1. Additional Chrome screenshot/menu checks were limited by browser timeouts. Hosted PHP/MySQL settings saves, actual logo uploads, full operational screens, and real phone/tablet acceptance are still pending.

Hosted acceptance:
1. Save a site style, refresh another page, and verify it persists.
2. Set an agency to Follow site default; verify its signed-in account inherits the site style. Then save its own style and verify accounts in other agencies keep their own appearance.
3. Test top navigation and its dropdowns at desktop widths, and both mobile menu buttons on a phone.
4. Upload a site logo and an agency logo; verify aspect ratio, hide/show and report branding behavior.
5. Review Home, incidents, GIS/maps, dashboards, Document Library and settings forms for wrapping, readable states and reachable actions.
