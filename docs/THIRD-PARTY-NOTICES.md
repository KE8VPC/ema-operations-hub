# Third-party software and source notices

EPA List of Lists public reference data: HazMat bundles the April 2025 main consolidated chemical table and its code notes, with publisher attribution, source URLs, raw source values, row numbers and workbook hash. Other worksheets and the PDF introduction/appendices are excluded. [EPA source](https://www.epa.gov/epcra/consolidated-list-lists) and [EPA disclaimer/reuse notice](https://www.epa.gov/web-policies-and-procedures/epa-disclaimers) govern the source; this application does not grant additional reuse rights or claim EPA endorsement. See `docs/HAZMAT-LOCAL-REGULATORY-CATALOG.md` for scope and update procedures.

MapLibre inventory updated October 15, 2026; other inventory reviewed October 8, 2026 for the current browser libraries used by Ops Hub. Full upstream notices are retained in app/Resources/licenses and displayed on the authenticated About page. Do not remove them from distributions that include these integrations. This inventory does not set a license for Ops Hub itself or grant third-party data reuse rights.

| Component | Used version | Notice source | Local notice |
| --- | --- | --- | --- |
| Bootstrap | 5.3.8 | https://raw.githubusercontent.com/twbs/bootstrap/v5.3.8/LICENSE | app/Resources/licenses/bootstrap-5.3.8.txt |
| Popper (Bootstrap bundle dependency) | 2.11.8 notice | https://registry.npmjs.org/@popperjs/core/2.11.8 | public/assets/vendor/bootstrap-5.3.8/POPPER-LICENSE.txt |
| MapLibre GL JS | 6.4.1 | https://raw.githubusercontent.com/maplibre/maplibre-gl-js/v6.4.1/LICENSE.txt | app/Resources/licenses/maplibre-gl-6.4.1.txt |
| QR Code Generator by Kazuhiko Arase | 2.0.4 | https://raw.githubusercontent.com/kazuhikoarase/qrcode-generator/master/LICENSE ; copyright/license declaration in the configured qrcode-generator script | app/Resources/licenses/qrcode-generator-2.0.4.txt |
| lbuchs/WebAuthn | 2.2.0, pinned commit 20adb4a240c3997bd8cac7dc4dde38ab0bea0ed1 | https://raw.githubusercontent.com/lbuchs/WebAuthn/20adb4a240c3997bd8cac7dc4dde38ab0bea0ed1/LICENSE | app/Libraries/WebAuthn/LICENSE; byte-identical About notice app/Resources/licenses/webauthn-2.2.0.txt |

Bootstrap 5.3.8 CSS, the JavaScript bundle (including Popper), source maps and its MIT license are served locally from `public/assets/vendor/bootstrap-5.3.8/`. The reproducible `tools/dev/vendor-bootstrap.py` builder verifies official npm package SHA-512 integrity and the CSS/JS SRI hashes previously pinned by the application. `manifest.json` records component hashes; no runtime npm or CDN connection is needed for Bootstrap. This does not make external map, weather, video or other provider services available offline.

MapLibre 6.4.1 is served locally as a classic-script compatibility bundle with its separate local worker and CSS. The reproducible development builder verifies the official distribution file hashes and uses esbuild 0.25.12; no Node.js runtime is needed by the website.

MapLibre's upstream notice includes Mapbox, glfx.js/Evan Wallace and d3-color/Mike Bostock notices. The QR generator notice identifies its MIT license and Kazuhiko Arase copyright; its script also identifies QR Code as a registered trademark of DENSO WAVE INCORPORATED.

OpenFreeMap attribution guidance: https://openfreemap.org/quick_start/ and https://github.com/hyperknot/openfreemap . Credit OpenFreeMap, OpenMapTiles and OpenStreetMap contributors as applicable. OpenStreetMap license/attribution reference: https://www.openstreetmap.org/copyright . Keep map-specific attribution visible; the About page is additional acknowledgment, not its replacement.

The page also acknowledges NOAA/NWS, Ohio DOT/OHGO, GIS publishers, CDC/NIOSH, DOT/PHMSA ERG, Ohio EMA, FEMA, Active911 and Google for reference data or optional integrations. Each publisher's actual terms, edition and reuse authorization still govern its material. Agency-uploaded documents, camera feeds, media and additional GIS layers require their own source records and attribution. No endorsement or certification is claimed.

November 6, 2026 maintenance review: About now credits the already bundled WebAuthn library, including Lukas Buchs and Thomas Bleeker, and displays its MIT notice. The notice and library hashes were checked against the pinned local inventory; the license and author metadata were verified against that exact upstream commit. No library version or license was changed. About also acknowledges the bundled April 2025 EPA consolidated List of Lists table/code notes and the online-only PubChem lookup. EPA's [source page](https://www.epa.gov/epcra/consolidated-list-lists) and NCBI's [official API description](https://www.ncbi.nlm.nih.gov/home/develop/api/) were checked. Those acknowledgments do not add data-redistribution permission or imply a complete local PubChem/CAMEO database.

When changing library versions or adding dependencies, retrieve the corresponding notices and update the inventory/page. Locally copied or modified third-party source must retain its own required notices. This direct-component inventory is not a legal certification or a complete audit of every upstream transitive dependency or agency-supplied asset.

TinyMCE Community 8.9.3 (email template editor): Copyright Ephox Corporation DBA Tiny Technologies, Inc.; GPL-2.0-or-later. Bundled license, upstream notices and unminified source are in `public/assets/vendor/tinymce/`. Upstream: https://github.com/tinymce/tinymce/tree/8.9.3 . See `docs/EMAIL-TEMPLATE-EDITOR.md` for integration and distribution details.

The Software license notices section includes TinyMCE's component notice, the full GNU GPL v2 text and TinyMCE's upstream dependency inventory (DOMPurify, PrismJS and Prism Themes). Bootstrap's notice now matches version 5.3.8. The reviewed direct runtime libraries contain no other declared GPL-family component; this does not cover arbitrary future plugins, external source content or server runtime software. Review newly added dependencies and refresh this section with each dependency change.

## lbuchs/WebAuthn 2.2.0

The server-side WebAuthn verifier is bundled under `app/Libraries/WebAuthn/`, pinned to upstream commit `20adb4a240c3997bd8cac7dc4dde38ab0bea0ed1`. It is MIT licensed; the original LICENSE and source copyright notices (including the derived ByteBuffer notice) are retained. The dependency manifest records its archive and individual file SHA-256 values. Only upstream source, license and package metadata are bundled; its demonstration endpoints are excluded.

Source: https://github.com/lbuchs/WebAuthn/tree/20adb4a240c3997bd8cac7dc4dde38ab0bea0ed1
