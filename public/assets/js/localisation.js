/* Localisation du professionnel : géocode l'adresse (Nominatim), affiche le point, puis envoie le formulaire. */
(function () {
    'use strict';

    var form = document.getElementById('loc-form');
    if (!form) { return; }
    var address = document.getElementById('adresse');
    var city = document.getElementById('ville');
    var zip = document.getElementById('codePostal');
    var lat = document.getElementById('lat');
    var lon = document.getElementById('lon');
    var status = document.getElementById('loc-status');
    var previewButton = document.getElementById('btn-preview');
    var geocodedFor = lat.value ? query() : null; // adresse déjà enregistrée => coordonnées valides

    var start = lat.value ? [parseFloat(lat.value), parseFloat(lon.value)] : [49.4431, 1.0993];
    var map = L.map('loc-map', { scrollWheelZoom: false }).setView(start, lat.value ? 16 : 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    var marker = lat.value ? L.marker(start).addTo(map) : null;

    function query() {
        return [address.value.trim(), zip.value.trim(), city.value.trim()].join(', ');
    }

    function setStatus(text, isError) {
        status.textContent = text;
        status.classList.toggle('is-error', !!isError);
    }

    function geocode() {
        if (!address.value.trim() || !city.value.trim() || !/^\d{5}$/.test(zip.value.trim())) {
            setStatus('Renseignez une adresse, une ville et un code postal à 5 chiffres.', true);
            return Promise.resolve(false);
        }
        setStatus('Localisation de l’adresse…');
        var params = new URLSearchParams({
            format: 'json', limit: '1', countrycodes: 'fr',
            street: address.value.trim(), postalcode: zip.value.trim(), city: city.value.trim()
        });
        return fetch('https://nominatim.openstreetmap.org/search?' + params.toString())
            .then(function (response) { return response.json(); })
            .then(function (data) {
                if (!data.length) {
                    setStatus('Adresse introuvable. Vérifiez le numéro, la rue et le code postal.', true);
                    return false;
                }
                lat.value = data[0].lat;
                lon.value = data[0].lon;
                geocodedFor = query();
                var point = [parseFloat(data[0].lat), parseFloat(data[0].lon)];
                if (marker) { marker.setLatLng(point); } else { marker = L.marker(point).addTo(map); }
                map.setView(point, 16);
                setStatus('Adresse trouvée : vérifiez le point sur la carte.');
                return true;
            })
            .catch(function () {
                setStatus('Le service de géolocalisation ne répond pas. Réessayez dans un instant.', true);
                return false;
            });
    }

    previewButton.addEventListener('click', geocode);

    form.addEventListener('submit', function (event) {
        if (geocodedFor === query() && lat.value) { return; } // coordonnées à jour
        event.preventDefault();
        geocode().then(function (ok) { if (ok) { form.submit(); } });
    });
})();
