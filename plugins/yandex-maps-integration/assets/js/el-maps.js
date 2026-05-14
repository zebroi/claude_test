/* global ymaps3 */

(function () {
  'use strict';

  // Russia center
  const RUSSIA_CENTER = [37.618423, 55.751244];

  document.addEventListener('DOMContentLoaded', async () => {
    await ymaps3.ready;

    const {
      YMap,
      YMapDefaultScheme,
      YMapDefaultFeaturesLayer,
      YMapControls,
      YMapZoomControl,
      YMapGeolocationControl,
    } = ymaps3;

    const { YMapDefaultMarker } = await ymaps3.import('@yandex/ymaps3-markers@0.0.1');
    const { YMapClusterer, clusterByGrid } = await ymaps3.import('@yandex/ymaps3-clusterer@0.0.1');

    document.querySelectorAll('.el-map').forEach((el) => {
      const type = el.dataset.mapType;
      if (type === 'single') {
        initSingleMap(el, { YMap, YMapDefaultScheme, YMapDefaultFeaturesLayer, YMapControls, YMapZoomControl, YMapDefaultMarker });
      } else if (type === 'cluster') {
        initClusterMap(el, { YMap, YMapDefaultScheme, YMapDefaultFeaturesLayer, YMapControls, YMapZoomControl, YMapGeolocationControl, YMapDefaultMarker, YMapClusterer, clusterByGrid });
      }
    });
  });

  // ---------------------------------------------------------------------------
  // Single-location map
  // ---------------------------------------------------------------------------

  function initSingleMap(el, { YMap, YMapDefaultScheme, YMapDefaultFeaturesLayer, YMapControls, YMapZoomControl, YMapDefaultMarker }) {
    const loc  = JSON.parse(el.dataset.location);
    const zoom = parseInt(el.dataset.zoom, 10) || 16;
    const coords = [parseFloat(loc.lng), parseFloat(loc.lat)];

    const map = new YMap(el, {
      location: { center: coords, zoom },
      theme: 'light',
    });

    map.addChild(new YMapDefaultScheme());
    map.addChild(new YMapDefaultFeaturesLayer());

    const controls = new YMapControls({ position: 'right' });
    controls.addChild(new YMapZoomControl());
    map.addChild(controls);

    const marker = new YMapDefaultMarker({
      coordinates: coords,
      title:       loc.title,
      subtitle:    loc.address,
      color:       '#c0392b',
      onClick:     () => openBalloon(map, loc),
    });
    map.addChild(marker);
  }

  // ---------------------------------------------------------------------------
  // Clustered archive map
  // ---------------------------------------------------------------------------

  function initClusterMap(el, { YMap, YMapDefaultScheme, YMapDefaultFeaturesLayer, YMapControls, YMapZoomControl, YMapGeolocationControl, YMapDefaultMarker, YMapClusterer, clusterByGrid }) {
    const locations = JSON.parse(el.dataset.locations);
    const zoom      = parseInt(el.dataset.zoom, 10) || 4;

    const map = new YMap(el, {
      location: { center: RUSSIA_CENTER, zoom },
      theme: 'light',
    });

    map.addChild(new YMapDefaultScheme());
    map.addChild(new YMapDefaultFeaturesLayer());

    const controls = new YMapControls({ position: 'right' });
    controls.addChild(new YMapZoomControl());
    controls.addChild(new YMapGeolocationControl());
    map.addChild(controls);

    const points = locations.map((loc) => ({
      type:        'Feature',
      id:          loc.yandexId,
      geometry:    { type: 'Point', coordinates: [parseFloat(loc.lng), parseFloat(loc.lat)] },
      properties:  loc,
    }));

    const clusterer = new YMapClusterer({
      method:  clusterByGrid({ gridSize: 64 }),
      features: points,
      marker:  (feature) => new YMapDefaultMarker({
        coordinates: feature.geometry.coordinates,
        color:       '#c0392b',
        onClick:     () => openBalloon(map, feature.properties),
      }),
      cluster: (coordinates, features) => new YMapDefaultMarker({
        coordinates,
        color:    '#8e44ad',
        title:    String(features.length),
        onClick:  () => map.setLocation({ center: coordinates, zoom: map.zoom + 3, duration: 300 }),
      }),
    });

    map.addChild(clusterer);
  }

  // ---------------------------------------------------------------------------
  // Balloon / popup
  // ---------------------------------------------------------------------------

  let activeBalloon = null;

  function openBalloon(map, loc) {
    closeBalloon();

    const stars = ratingStars(loc.rating);
    const reviews = loc.reviewCount
      ? `<span class="el-balloon__reviews">${loc.reviewCount} отзывов</span>`
      : '';

    const html = `
      <div class="el-balloon" id="el-balloon">
        <button class="el-balloon__close" aria-label="Закрыть">✕</button>
        <div class="el-balloon__body">
          <strong class="el-balloon__title">${escHtml(loc.title)}</strong>
          <p class="el-balloon__address">${escHtml(loc.address)}</p>
          ${loc.rating ? `<div class="el-balloon__rating">${stars} ${loc.rating} ${reviews}</div>` : ''}
          <a class="el-balloon__link" href="${escHtml(loc.url)}">Открыть страницу →</a>
        </div>
      </div>`;

    const wrapper = document.createElement('div');
    wrapper.innerHTML = html;
    const balloon = wrapper.firstElementChild;

    balloon.querySelector('.el-balloon__close').addEventListener('click', closeBalloon);
    map._container.appendChild(balloon);
    activeBalloon = balloon;
  }

  function closeBalloon() {
    if (activeBalloon) {
      activeBalloon.remove();
      activeBalloon = null;
    }
  }

  // ---------------------------------------------------------------------------
  // Helpers
  // ---------------------------------------------------------------------------

  function ratingStars(score) {
    if (!score) return '';
    const full  = Math.round(score);
    const stars = '★'.repeat(full) + '☆'.repeat(5 - full);
    return `<span class="el-balloon__stars" aria-label="Рейтинг ${score} из 5">${stars}</span>`;
  }

  function escHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }
})();
