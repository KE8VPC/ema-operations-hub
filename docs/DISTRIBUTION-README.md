# OPSHUB

OPSHUB is a modular PHP/MySQL platform for agency-controlled incident coordination, EOC operations, mapping, weather monitoring, documents and reporting.

Start with [INSTALL.md](INSTALL.md). Use an empty database for a new installation. The installer asks for your site title, site URL, timezone, installation profile and Site Administrator account. For a **Single agency** installation, create the agency after signing in; the installing Site Administrator also receives Agency Administrator access to it. For **Multiple agencies**, create each agency and assign its Agency Administrator separately. Choose only the modules you need. No operational data or provider credentials are bundled. Automatic jobs remain off until configured.

- Hosting requirements: [docs/HOSTING.md](docs/HOSTING.md)
- Updating an existing site: [docs/UPGRADING.md](docs/UPGRADING.md)
- Encrypted backups and recovery: [docs/DATA-BACKUPS.md](docs/DATA-BACKUPS.md)
- Account and role transfer: [docs/ACCOUNT-AND-ROLE-TRANSFER.md](docs/ACCOUNT-AND-ROLE-TRANSFER.md)
- Third-party notices: [docs/THIRD-PARTY-NOTICES.md](docs/THIRD-PARTY-NOTICES.md)

Detailed operational instructions and integration guides are available inside Help & How-To. License texts remain in app/Resources/licenses and with bundled software. Development notes, tests and historical update documents are deliberately excluded from the install distribution.

Keep config/app.php, private uploads and downloaded backup passwords secure. Never copy another installation's configuration into a blank install unless following the documented recovery procedure. This clean package does not contain a site configuration backup.
