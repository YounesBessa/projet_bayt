/* Carte d'accueil : professionnels filtrés par mode de garde et triés par distance du lieu recherché. */
(function () {
    'use strict';

    var COLORS = { creche: '#e0525b', assistantemater: '#e0a526', babysitter: '#8e5bd6' };
    var DEFAULT_CENTER = [49.4431, 1.0993]; // Rouen

    var form = document.getElementById('search-form');
    var placeInput = document.getElementById('location-search');
    var roleSelect = document.getElementById('sitter-select');
    var list = document.getElementById('results-list');
    var title = document.getElementById('results-title');
    var status = document.getElementById('search-status');

    // Pas de vue initiale : la carte se cale directement sur les résultats (évite de charger des tuiles inutiles)
    var map = L.map('maCarte', { scrollWheelZoom: false });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    var layer = L.layerGroup().addTo(map);
    var searchMarker = null;
    var searchPoint = null; // {lat, lon, label}
    var markersById = {};

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function distanceKm(a, b) {
        var R = 6371, toRad = Math.PI / 180;
        var dLat = (b.lat - a.lat) * toRad, dLon = (b.lon - a.lon) * toRad;
        var h = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(a.lat * toRad) * Math.cos(b.lat * toRad) * Math.sin(dLon / 2) * Math.sin(dLon / 2);
        return 2 * R * Math.asin(Math.sqrt(h));
    }

    function formatDistance(km) {
        return km < 1 ? Math.round(km * 1000) + ' m' : km.toFixed(1).replace('.', ',') + ' km';
    }

    function formatRate(rate) {
        return rate == null ? '' : rate.toFixed(2).replace('.', ',') + ' €/h';
    }

    function popupHtml(pro) {
        return '<div class="popup">' +
            '<span class="badge badge-' + escapeHtml(pro.role) + '">' + escapeHtml(pro.roleLabel) + '</span>' +
            '<strong class="popup-title">' + escapeHtml(pro.name) + '</strong>' +
            (pro.city ? '<span class="popup-line">' + escapeHtml(pro.city) + '</span>' : '') +
            (pro.rate != null ? '<span class="popup-line">' + escapeHtml(formatRate(pro.rate)) + '</span>' : '') +
            '<span class="popup-line">' + escapeHtml(pro.phone) + '</span>' +
            '<a class="popup-link" href="index.php?page=single&amp;id=' + encodeURIComponent(pro.id) + '">Voir la fiche</a>' +
            '</div>';
    }

    function setStatus(message, isError) {
        status.textContent = message || '';
        status.classList.toggle('is-error', !!isError);
    }

    function render(pros) {
        layer.clearLayers();
        markersById = {};
        list.innerHTML = '';

        if (searchPoint) {
            pros.forEach(function (pro) { pro.distance = distanceKm(searchPoint, pro); });
            pros.sort(function (a, b) { return a.distance - b.distance; });
        }

        var roleText = roleSelect.options[roleSelect.selectedIndex].text.replace(/\s*\(\d+\)$/, '');
        title.textContent = pros.length + ' résultat' + (pros.length > 1 ? 's' : '') +
            (roleSelect.value ? ' · ' + roleText : '') +
            (searchPoint ? ' près de ' + searchPoint.label : '');

        if (!pros.length) {
            var empty = document.createElement('li');
            empty.className = 'results-empty';
            empty.textContent = 'Aucun professionnel ne correspond à cette recherche.';
            list.appendChild(empty);
            if (searchPoint) { map.setView([searchPoint.lat, searchPoint.lon], 14); } else { map.setView(DEFAULT_CENTER, 12); }
            return;
        }

        pros.forEach(function (pro) {
            var marker = L.circleMarker([pro.lat, pro.lon], {
                radius: 9, weight: 3, color: '#fff', fillColor: COLORS[pro.role] || '#555', fillOpacity: 1
            }).bindPopup(popupHtml(pro)).addTo(layer);
            markersById[pro.id] = marker;

            var item = document.createElement('li');
            item.className = 'result';
            item.innerHTML =
                '<span class="avatar avatar-' + escapeHtml(pro.role) + '" aria-hidden="true">' + escapeHtml(initials(pro.name)) + '</span>' +
                '<span class="result-body">' +
                '<a class="result-name" href="index.php?page=single&amp;id=' + encodeURIComponent(pro.id) + '">' + escapeHtml(pro.name) + '</a>' +
                '<span class="result-meta">' + escapeHtml(pro.roleLabel) + (pro.city ? ' · ' + escapeHtml(pro.city) : '') + '</span>' +
                '</span>' +
                '<span class="result-side">' +
                (pro.distance != null ? '<span class="result-distance">' + escapeHtml(formatDistance(pro.distance)) + '</span>' : '') +
                (pro.rate != null ? '<span class="result-rate">' + escapeHtml(formatRate(pro.rate)) + '</span>' : '') +
                '</span>';
            item.addEventListener('mouseenter', function () { marker.setStyle({ radius: 12 }); });
            item.addEventListener('mouseleave', function () { marker.setStyle({ radius: 9 }); });
            item.addEventListener('click', function (event) {
                if (event.target.tagName === 'A') { return; }
                map.setView([pro.lat, pro.lon], Math.max(map.getZoom(), 15));
                marker.openPopup();
            });
            list.appendChild(item);
        });

        var bounds = L.latLngBounds(pros.slice(0, searchPoint ? 6 : pros.length).map(function (p) { return [p.lat, p.lon]; }));
        if (searchPoint) { bounds.extend([searchPoint.lat, searchPoint.lon]); }
        map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 });
    }

    function initials(name) {
        return name.split(/[\s-]+/).slice(0, 2).map(function (w) { return w.charAt(0).toUpperCase(); }).join('');
    }

    function load() {
        $.getJSON('index.php', { page: 'map', role: roleSelect.value })
            .done(render)
            .fail(function () {
                list.innerHTML = '';
                map.setView(DEFAULT_CENTER, 12);
                setStatus('Impossible de charger les professionnels. Réessayez plus tard.', true);
            });
    }

    function updateUrl() {
        var params = new URLSearchParams({ page: 'home' });
        if (placeInput.value.trim()) { params.set('q', placeInput.value.trim()); }
        if (roleSelect.value) { params.set('role', roleSelect.value); }
        history.replaceState(null, '', 'index.php?' + params.toString());
    }

    function search() {
        updateUrl();
        var query = placeInput.value.trim();
        if (!query) {
            searchPoint = null;
            if (searchMarker) { map.removeLayer(searchMarker); searchMarker = null; }
            setStatus('');
            load();
            return;
        }
        setStatus('Recherche de « ' + query + ' »…');
        fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=fr&q=' + encodeURIComponent(query), {
            headers: { 'Accept-Language': 'fr' }
        })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                if (!data.length) {
                    setStatus('Lieu introuvable : essayez une adresse ou une ville plus précise.', true);
                    return;
                }
                searchPoint = { lat: parseFloat(data[0].lat), lon: parseFloat(data[0].lon), label: query };
                if (searchMarker) { map.removeLayer(searchMarker); }
                searchMarker = L.marker([searchPoint.lat, searchPoint.lon], { title: query }).addTo(map)
                    .bindTooltip('Votre recherche', { direction: 'top', offset: [-15, -12] });
                setStatus('');
                load();
            })
            .catch(function () {
                setStatus('Le service de géolocalisation ne répond pas. Les professionnels restent affichés sans tri par distance.', true);
                load();
            });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        search();
        document.getElementById('resultats').scrollIntoView({ behavior: 'smooth' });
    });
    roleSelect.addEventListener('change', function () {
        updateUrl();
        load();
    });

    if (placeInput.value.trim()) { search(); } else { load(); }
})();
