# GIS script cache correction and hosted check

Chrome Site Administrator check: GIS discovery/layer URL placeholders use neutral guidance, old county-layer example section is absent, weather custom-code placeholder is neutral, and the township overlay loads 14 features. Saved sources and monitored codes remain. Loaded overlay status still used the old fixed attribution wording. The script URL retained ?v=1.13.1, despite changed contents. A direct current-asset browser check was blocked by the browser client, so cached versus unuploaded script was not conclusively distinguished.

This package includes current overlay/review scripts and changes both templates to derive the asset version from the first 12 SHA-256 characters of the hosted script contents. Browser cache URLs now change automatically when a script is replaced; no global cache clearing or setting changes are needed.

Extract into existing site root, then reload the GIS reference page and select a layer. Source text should use the configured host and say Saved reference snapshot, not live provider data. No migration. No hosted configuration or record was edited during the check.

Local validation: both PHP templates linted; overlay behavior checks with configured attribution passed. Hosted confirmation of this fix remains pending upload. Other map fallback coordinates and install defaults remain future audit work.
