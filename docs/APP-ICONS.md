# Ops HUB application icons

The interim application identity is a white shield with large dark Ops / HUB lettering on navy, without a red star. The source artwork is `public/assets/icons/ops-hub-master-v1.png`.

Versioned PNG assets cover 16/32px browser icons, the 180px Apple touch icon, 192/512px install icons, and a padded 512px Android maskable icon. Application, guest, public, and wallboard layouts share the icon head partial.

The root `site.webmanifest` uses relative URLs for domain-root and subfolder installations and opens the existing authenticated dashboard. Field Assessment retains its own manifest, launch URL, scope, colors, and offline behavior; it now uses the same icon family. This change does not add offline operation to the main application.

Upload the icon update ZIP into the existing application root, overwriting its matching files. No database migration or configuration change is needed. Include the packaged `.htaccess`, which declares the web manifest MIME type.

After upload, refresh the browser and check a new mobile home-screen installation. Existing installed applications may retain cached artwork. Synchronize any pending offline Field Assessment records before removing an existing field installation. Hosted rendering and actual iOS/Android installation require device acceptance.
