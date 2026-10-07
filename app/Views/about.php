<?php use App\Core\View; ?>
<article class="mx-auto" style="max-width:960px">
 <h1 class="h3 mb-3">About Operations Hub</h1>
 <p class="lead">One shared place to understand what is happening, who is involved, and what needs attention.</p>
 <p>EMA Operations Hub brings emergency management and public-safety coordination into a secure, agency-controlled workspace. It supports daily monitoring, incidents, EOC activations, exercises, planned events and recovery, while each agency retains control of its records and responsibilities.</p>

 <section class="card card-body mb-3" aria-labelledby="about-capabilities">
 <h2 id="about-capabilities" class="h5">Current capabilities</h2>
 <p class="small text-secondary">Availability depends on enabled modules, your permissions and configured connections. The project is under active development; individual integrations and workflows may still need local testing.</p>
 <ul class="mb-0">
  <li><strong>Incident and EOC coordination:</strong> incidents, participating agencies, operational periods, objectives, staffing, activity logs, handoffs and resource requests.</li>
  <li><strong>Situation awareness:</strong> situation reports with review and approval, agency dashboards, weather alerts and approved external camera, image and map sources.</li>
  <li><strong>Operational maps:</strong> agency maps, field features, local road closures, reviewed GIS and file imports, source attribution and controlled sharing.</li>
  <li><strong>Damage assessment and recovery:</strong> field assessments, evidence, jurisdiction information, street-sheet printing and exports, and optional agency Google Sheets connections.</li>
  <li><strong>Dispatch information:</strong> read-only Active911 intake with call rules, review and incident creation; pager-audio import, playback and incident links.</li>
  <li><strong>Documents and reference tools:</strong> agency document libraries, revisions, approvals, agreements, NIOSH references and Emergency Response Guidebook lookup.</li>
  <li><strong>Administration and accountability:</strong> agency permissions, invitations, two-factor security, audit history, reports, email notifications, themes and mobile layouts.</li>
 </ul></section>

 <section class="mb-4" aria-labelledby="about-goals"><h2 id="about-goals" class="h5">Our goals</h2>
 <p>Provide a practical, lower-cost alternative to commercial emergency-management and public-safety systems for the workflows an agency needs. Keep setup approachable, use plain language, support phones and tablets, and allow agencies to grow through optional modules and integrations with existing applications.</p>
 <p>Preserve agency ownership, explicit sharing, source history and human review. Keep the core usable across jurisdictions, with local terminology and optional regional guidance. Affordability is a design goal; costs depend on hosting, maintenance, training and integrations.</p>
 <p class="mb-0"><strong>Future development:</strong> guided plan reviews, jurisdiction-specific preparedness checklists and suggested next steps, broader reporting and additional integrations. Planned capabilities are not represented as completed features. The Hub supports coordination and documentation; official submissions, dispatch authority and required approvals remain with the responsible agencies and systems.</p></section>

 <section class="card card-body mb-4" aria-labelledby="about-credits"><h2 id="about-credits" class="h5">Project credits</h2>
 <p><strong>Mike Beam</strong> — project creator and lead, product direction, operational workflow design, field feedback and hosted testing.</p>
 <p class="mb-0"><strong>OpenAI Codex</strong> — AI-assisted design, software development, troubleshooting, documentation and testing, working with Mike Beam. Project decisions and operational acceptance remain under human direction.</p></section>

 <section class="mb-4" aria-labelledby="about-sources"><h2 id="about-sources" class="h5">Third-party software and sources</h2>
 <p>The project acknowledges the authors, contributors and providers below. Their names and marks belong to their respective owners; their inclusion does not imply endorsement or certification.</p>
 <ul>
  <li><a href="https://getbootstrap.com/">Bootstrap</a> 5.3.3, by The Bootstrap Authors — interface components, MIT license.</li>
  <li><a href="https://maplibre.org/">MapLibre GL JS</a> 5.12.0, by MapLibre contributors — map rendering, BSD 3-Clause license, including upstream notices for Mapbox, glfx.js and d3-color.</li>
  <li><a href="https://github.com/kazuhikoarase/qrcode-generator">QR Code Generator</a> 2.0.4, by Kazuhiko Arase — authenticator enrollment codes, MIT license. QR Code is a registered trademark of DENSO WAVE INCORPORATED.</li>
  <li><a href="https://openfreemap.org/">OpenFreeMap</a> — basemap hosting; © <a href="https://openmaptiles.org/">OpenMapTiles</a>, data from <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a> under the Open Database License. Map-specific attribution remains displayed on the maps.</li>
  <li><a href="https://www.weather.gov/">NOAA / National Weather Service</a> — weather and alert information; <a href="https://www.transportation.ohio.gov/">Ohio Department of Transportation / OHGO</a> — optional traffic information.</li>
  <li><a href="https://gis.auglaizecounty.org/arcgis/rest/services">Auglaize County GIS</a> and other configured GIS publishers — imported reference layers. Each layer retains its publisher and recorded reuse terms; local edits are separate from the original source.</li>
  <li><a href="https://www.cdc.gov/niosh/">CDC / NIOSH</a> and <a href="https://www.phmsa.dot.gov/hazmat/erg/emergency-response-guidebook-erg">U.S. DOT / PHMSA Emergency Response Guidebook</a> — safety reference material. Consult the original source and edition for authoritative guidance.</li>
  <li><a href="https://ema.ohio.gov/">Ohio EMA</a> and <a href="https://www.fema.gov/">FEMA</a> — planning and damage-assessment references where used. Templates and guidance retain their source and date.</li>
  <li><a href="https://www.active911.com/">Active911</a> and <a href="https://developers.google.com/">Google</a> — optional authorized integrations. Their services remain governed by their own terms and agency permissions.</li>
 </ul>
 <p class="small">This credit list does not grant permission to reuse third-party data, images or services. Additional imported layers and external dashboard sources remain subject to their publisher's terms and attribution requirements.</p>
 <details class="border rounded p-3"><summary class="fw-semibold">Software license notices</summary>
 <?php foreach($notices as $name=>$notice):?><details class="mt-3"><summary><?=View::e($name)?></summary><pre class="small mt-2" style="white-space:pre-wrap;overflow-wrap:anywhere"><?=View::e($notice)?></pre></details><?php endforeach;?>
 </details></section>
 <p class="small text-secondary">Project overview updated October 6, 2026.</p>
</article>
