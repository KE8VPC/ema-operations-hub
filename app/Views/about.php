<?php use App\Core\View; ?>
<article class="mx-auto" style="max-width:960px">
 <h1 class="h3 mb-3">About OPSHUB</h1>
 <p>OPSHUB brings emergency management and public-safety coordination into a secure, agency-controlled workspace. It supports daily monitoring, incidents, EOC activations, exercises, planned events and recovery, with one agency controlling each installation and its records.</p>
 <section class="mb-4" aria-labelledby="about-goals"><h2 id="about-goals" class="h5">Our goals</h2>
 <p>Provide a practical, lower-cost alternative to commercial emergency-management and public-safety systems for the workflows an agency needs. Keep setup approachable, use plain language, support phones and tablets, and allow agencies to grow through optional modules and integrations with existing applications.</p>
 <p>Preserve agency ownership, source history and human review. Each installation serves one agency; independently hosted agencies may prepare optional links, but cross-install data exchange is not enabled. Keep the core usable across jurisdictions, with local terminology and optional regional guidance. Affordability is a design goal; costs depend on hosting, maintenance, training and integrations.</p>
 <p class="mb-0"><strong>Future development:</strong> guided plan reviews, jurisdiction-specific preparedness checklists and suggested next steps, broader reporting and additional integrations. Planned capabilities are not represented as completed features. The Hub supports coordination and documentation; official submissions, dispatch authority and required approvals remain with the responsible agencies and systems.</p></section>


 <section class="card card-body mb-3" aria-labelledby="about-capabilities">
 <h2 id="about-capabilities" class="h5">Current capabilities</h2>
 <p class="small text-secondary">Availability depends on enabled modules, your permissions and configured connections. The project is under active development; individual integrations and workflows may still need local testing.</p>
 <ul class="mb-0">
  <li><strong>Incident and EOC coordination:</strong> incidents, participating agencies, operational periods, objectives, staffing, activity logs, handoffs and resource requests.</li>
  <li><strong>Situation awareness:</strong> situation reports with reporting periods, preparer details, declaration and EOC status, infrastructure impacts, sourced counts, resource needs and next-period priorities; revision history, review and approval; agency dashboards, weather alerts, river gauges, CoCoRaHS precipitation, wind observations and optional forecast evidence, configured radar providers, utility outage monitoring, and approved external camera, image and map sources. Compact dashboard wallboards support shared displays. Fixed source snapshots can be selected for reporting; live displays remain separate from saved evidence.</li>
  <li><strong>Operational maps:</strong> agency maps, field features, local road closures, reviewed GIS and file imports, and source attribution. Visual import review lets reviewers identify features on a map, preview names and add missing information while preserving original source data.</li>
  <li><strong>Damage assessment and recovery:</strong> field assessments, evidence, jurisdiction information, street-sheet printing and exports, and optional agency Google Sheets connections.</li>
  <li><strong>Dispatch information:</strong> optional Alpha Active911 intake with call rules, review and incident creation; authorized provider acceptance remains required. Intake is read-only toward Active911. Pager-audio import supports playback and incident links.</li>
  <li><strong>Inventory and local reporting:</strong> configured GPIMS inventory synchronization, permission-checked stock movements, checkout, returns and activity history. Local Incident Reporting supports agency and unit drafts, review and prepared packages; official NERIS submission is not supported. Reports include incident, unit activity, EOC and damage activity views with filtered links, printing and CSV exports.</li>
  <li><strong>Documents and reference tools:</strong> agency document libraries with forms, plans, combined policy/procedure sections, checklists, agreements, revisions and approvals. HazMat brings together local NIOSH, ERG and EPA List of Lists lookup, accessible document search, online-only PubChem lookup, official CAMEO resources and map-file exchange tools. The live CAMEO UN/NA viewer requires internet and does not create a local report copy.</li>
  <li><strong>Search:</strong> one permission-aware search for incident names and numbers, approved documents and policies, EOC names and enabled reference indexes. Uploaded file contents are not indexed.</li>
  <li><strong>Administration and accountability:</strong> agency permissions, invitations, passwordless passkeys and security keys with existing sign-in methods as fallback, two-factor security, audit history, reports, editable email notifications, themes, mobile layouts, encrypted configuration transfer, and encrypted site/agency data archives with optional weekly copies. Signed application updates support GitHub release checks and numbered local ZIP queues. Locally enrolled installations may automatically install eligible code-only updates; manual installation and database updates require administrator review. Signature checks, exact-base conflict checks and verified backups remain required. Site recovery uses an empty database; automated agency data re-import is planned.</li>
 </ul><p class="small mt-3 mb-0">Bootstrap interface assets and the bundled reference catalogs are local. External radar, map, weather, camera and online reference services still need their configured connections and internet access.</p></section>

 <section class="card card-body mb-4" aria-labelledby="about-modules"><h2 id="about-modules" class="h5">Modules and plugins</h2>
 <p class="small text-secondary">Available in this installation. Disabled features keep their stored records; access to enabled features depends on your permissions and setup.</p>
 <?php foreach(['module'=>'Modules','plugin'=>'Plugins'] as $type=>$heading):if(empty($extensions[$type]))continue;?>
 <h3 class="h6 mt-2"><?=View::e($heading)?></h3><ul class="mb-2">
 <?php foreach($extensions[$type] as $extension):?><li class="mb-2"><strong><?=View::e($extension['name'])?></strong> &mdash; <?=View::e($extension['brief'])?> <span class="badge text-bg-<?=$extension['usable']?'success':'secondary'?>"><?=$extension['usable']?'Enabled':'Disabled / unavailable'?></span></li><?php endforeach;?>
 </ul><?php endforeach;?>
 <p class="small mb-0">Accounts, the installation agency, manually entered participating agencies, and Help and How-To are core features. Incident entry and participation records are provided by the optional Incidents module. Optional API linking is preparation only; data exchange remains disabled.</p></section>


 <section class="card card-body mb-4" aria-labelledby="about-credits"><h2 id="about-credits" class="h5">Project credits</h2>
 <p><strong>Mike Beam</strong> &mdash; project creator and lead, product direction, operational workflow design, field feedback and hosted testing.</p>
 <p class="mb-0"><strong>OpenAI Codex</strong> &mdash; AI-assisted design, software development, troubleshooting, documentation and testing, working with Mike Beam. Project decisions and operational acceptance remain under human direction.</p></section>

 <section class="mb-4" aria-labelledby="about-sources"><h2 id="about-sources" class="h5">Third-party software and sources</h2>
 <p>The project acknowledges the authors, contributors and providers below. Their names and marks belong to their respective owners; their inclusion does not imply endorsement or certification.</p>
 <ul>
  <li><a href="https://getbootstrap.com/">Bootstrap</a> 5.3.8, by The Bootstrap Authors &mdash; interface components, MIT license.</li>
  <li><a href="https://www.tiny.cloud/">TinyMCE</a> Community 8.9.3, by Tiny Technologies &mdash; email template editor, GPL-2.0-or-later. License and source are included with the editor.</li>
  <li><a href="https://maplibre.org/">MapLibre GL JS</a> 6.4.1, by MapLibre contributors &mdash; map rendering, BSD 3-Clause license, including upstream notices for Mapbox, glfx.js and d3-color.</li>
  <li><a href="https://github.com/kazuhikoarase/qrcode-generator">QR Code Generator</a> 2.0.4, by Kazuhiko Arase &mdash; authenticator enrollment codes, MIT license. QR Code is a registered trademark of DENSO WAVE INCORPORATED.</li>
  <li><a href="https://github.com/lbuchs/WebAuthn">lbuchs/WebAuthn</a> 2.2.0, by Lukas Buchs, with CBOR and ByteBuffer contributions by Thomas Bleeker &mdash; passkey verification, MIT license. Its upstream notice is included below.</li>
  <li><a href="https://openfreemap.org/">OpenFreeMap</a> &mdash; basemap hosting; &copy; <a href="https://openmaptiles.org/">OpenMapTiles</a>, data from <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a> under the Open Database License. Map-specific attribution remains displayed on the maps.</li>
  <li><a href="https://www.weather.gov/">NOAA / National Weather Service</a> &mdash; weather and alert information; <a href="https://www.transportation.ohio.gov/">Ohio Department of Transportation / OHGO</a> &mdash; optional traffic information.</li>
  <li><a href="https://www.usgs.gov/">USGS</a> &mdash; automated water observations; <a href="https://www.cocorahs.org/">CoCoRaHS</a> &mdash; precipitation observations. Agency-entered observations remain separately identified.</li>
  <li><a href="https://cameochemicals.noaa.gov/">NOAA / EPA CAMEO Chemicals</a> and <a href="https://www.epa.gov/cameo/marplot-software">MARPLOT</a> &mdash; linked chemical references and desktop map-file exchange resources. No CAMEO database redistribution, native DBZ importer or independent plume model is included.</li>
  <li><a href="https://www.epa.gov/epcra/consolidated-list-lists">U.S. EPA List of Lists</a> &mdash; bundled April 2025 consolidated chemical table and code notes, retaining source references; <a href="https://pubchem.ncbi.nlm.nih.gov/">NCBI / NLM PubChem</a> &mdash; optional online-only chemical lookup. The PubChem lookup does not create a local database or saved report copy.</li>
  <li>Configured GIS publishers &mdash; imported reference layers. Each layer retains its publisher and recorded reuse terms; local edits are separate from the original source.</li>
  <li><a href="https://www.cdc.gov/niosh/">CDC / NIOSH</a> and <a href="https://www.phmsa.dot.gov/hazmat/erg/emergency-response-guidebook-erg">U.S. DOT / PHMSA Emergency Response Guidebook</a> &mdash; safety reference material. Consult the original source and edition for authoritative guidance.</li>
  <li><a href="https://ema.ohio.gov/">Ohio EMA</a> and <a href="https://www.fema.gov/">FEMA</a> &mdash; planning and damage-assessment references where used. Templates and guidance retain their source and date.</li>
  <li><a href="https://myprofile.aes-ohio.com/Outages/Outages.html">AES Ohio</a>, <a href="https://midwestrec.outagemap.coop/">Midwest Electric</a> and <a href="https://pioneerec.outagemap.coop/">Pioneer Electric</a> &mdash; optional public utility outage feeds. Provider coverage is partial and outage locations are approximate; their data and services retain their own terms.</li>
  <li><a href="https://www.active911.com/">Active911</a> and <a href="https://developers.google.com/">Google</a> &mdash; optional authorized integrations. Their services remain governed by their own terms and agency permissions.</li>
 </ul>
 <p class="small">This credit list does not grant permission to reuse third-party data, images or services. Additional imported layers and external dashboard sources remain subject to their publisher's terms and attribution requirements.</p>
 <details class="border rounded p-3"><summary class="fw-semibold">Software license notices</summary>
 <p class="small mt-3 mb-0">Expand a component below to read its copyright and license notice. TinyMCE uses GPL-2.0-or-later; its notice and the full GPL version 2 text are included below. Its source is bundled with the editor. Other components retain their own licenses and included dependency notices.</p>
 <?php foreach($notices as $name=>$notice):?><details class="mt-3"><summary><?=View::e($name)?></summary><pre class="small mt-2" style="white-space:pre-wrap;overflow-wrap:anywhere"><?=View::e($notice)?></pre></details><?php endforeach;?>
 </details></section>
 <p class="small text-secondary">Release preparation continues: hosted acceptance and recovery checks remain feature-specific, and NERIS/HIPAA compliance is not established.</p>
 <p class="small text-secondary">Project overview reviewed December 6, 2026. Review this overview when capabilities or dependencies change, and during release preparation.</p>
</article>
