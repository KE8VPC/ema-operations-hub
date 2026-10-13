'use strict';
(() => {
 const element = document.getElementById('utility-outage-map');
 if (!element || typeof maplibregl === 'undefined') return;
 const readings = JSON.parse(document.getElementById('utility-outage-data').textContent);
 const map = new maplibregl.Map({container: element, center: [0, 0], zoom: 1,
  style: {version: 8, sources: {base: {type: 'raster', tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'], tileSize: 256, maxzoom: 19, attribution: '© <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap contributors</a>'}}, layers: [{id: 'base', type: 'raster', source: 'base'}]}});
 map.addControl(new maplibregl.NavigationControl());
 const bounds = new maplibregl.LngLatBounds();
 for (const reading of readings) {
  const coordinates = [Number(reading.longitude), Number(reading.latitude)];
  if (!coordinates.every(Number.isFinite)) continue;
  const content = document.createElement('div');
  const heading = document.createElement('strong'); heading.textContent = reading.provider + ' · ' + reading.county; content.append(heading);
  const details = document.createElement('p'); details.textContent = reading.customers === null ? 'Affected customers unknown' : reading.customers + ' customers affected'; content.append(details);
  for (const [field, label] of [['source', 'Source'], ['started', 'Started'], ['restoration', 'Estimated restoration']]) if (reading[field]) {const line = document.createElement('p'); line.textContent = label + ': ' + reading[field]; content.append(line);}
  new maplibregl.Marker({color: reading.provider === 'Manual observation' ? '#b7791f' : '#b91c1c'}).setLngLat(coordinates).setPopup(new maplibregl.Popup().setDOMContent(content)).addTo(map); bounds.extend(coordinates);
 }
 if (!bounds.isEmpty()) map.fitBounds(bounds, {padding: 50, maxZoom: 12, duration: 0});
})();
