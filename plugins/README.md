# Integration plugins

Place trusted integration plugins in a folder matching their manifest ID. Each plugin uses `plugin.json`, declares `"type": "plugin"`, and follows the same routes, permissions, migrations, activation, failure-isolation, and recovery rules documented in `docs/MODULES-1.2.4.md`.

Plugin code is installed only through SFTP or SSH by a trusted administrator. The application does not upload or download executable plugin packages through the browser.
