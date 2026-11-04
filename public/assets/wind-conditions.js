'use strict';
(() => {
 const container = document.getElementById('wind-station-map');
 if (!container || typeof maplibregl === 'undefined') return;
 const stations = JSON.parse(document.getElementById('wind-map-data').textContent);
 const map = new maplibregl.Map({container, center: [0, 0], zoom: 1, style: {version: 8,
  sources: {base: {type: 'raster', tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'], tileSize: 256, maxzoom: 19, attribution: '© <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap contributors</a>'}},
  layers: [{id: 'base', type: 'raster', source: 'base'}]}});
 map.addControl(new maplibregl.NavigationControl());
 const bounds = new maplibregl.LngLatBounds();
 for (const station of stations) {
  const coordinates = [Number(station.longitude), Number(station.latitude)];
  if (!coordinates.every(Number.isFinite)) continue;
  const element = document.createElement('span');
  element.textContent = station.toward === null ? '●' : '↑';
  element.style.cssText = 'font-size:32px;color:#164e72;background:white;border-radius:50%;padding:0 6px;line-height:1.3';
  element.setAttribute('role', 'img');
  element.setAttribute('aria-label', station.name + ': ' + (station.arrow_label || station.status));
  element.dataset.directionState = station.toward === null ? 'unavailable' : station.historical ? 'historical' : 'current';
  if (station.historical) { element.style.color = '#6c757d'; element.style.border = '2px dashed #6c757d'; }
  const popup = document.createElement('div');
  for (const text of [station.name, station.status, 'Observed: ' + station.observed, 'Speed: ' + station.speed, 'Wind FROM: ' + station.from, station.arrow_label]) {
   if (!text) continue;
   const line = document.createElement('p'); line.textContent = text; popup.append(line);
  }
  new maplibregl.Marker({element, rotation: station.toward ?? 0, rotationAlignment: 'map'}).setLngLat(coordinates).setPopup(new maplibregl.Popup().setDOMContent(popup)).addTo(map);
  bounds.extend(coordinates);
 }
 const show = () => { map.resize(); if (!bounds.isEmpty()) map.fitBounds(bounds, {padding: 50, maxZoom: 12, duration: 0}); };
 container.closest('details')?.addEventListener('toggle', () => { if (container.closest('details').open) requestAnimationFrame(show); });
 if (container.closest('details')?.open) requestAnimationFrame(show);
 if (!container.closest('details')) { map.on('load', show); requestAnimationFrame(show); }
 if (typeof ResizeObserver !== 'undefined') new ResizeObserver(() => map.resize()).observe(container);
})();
