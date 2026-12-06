/* Mini-carte de la fiche d'un professionnel (adresse stockée en base, plus de géocodage inverse). */
(function () {
    'use strict';
    var element = document.getElementById('single-map');
    if (!element || typeof L === 'undefined') { return; }

    var COLORS = { creche: '#e0525b', assistantemater: '#e0a526', babysitter: '#8e5bd6' };
    var position = [parseFloat(element.dataset.lat), parseFloat(element.dataset.lon)];

    var map = L.map(element, { scrollWheelZoom: false }).setView(position, 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    L.circleMarker(position, {
        radius: 11, weight: 3, color: '#fff', fillColor: COLORS[element.dataset.role] || '#555', fillOpacity: 1
    }).addTo(map);
})();
