import { icon, map as createMap, marker, popup, tileLayer } from 'leaflet/dist/leaflet-src.esm.js';
import cup_pin from '../../public/cone@2x.png';
import laracon_pin from '../../public/laracon-pin@2x.png';
import laracon_pin_shadow from '../../public/laracon-pin-shadow@2x.png';

const node = document.getElementById('map');

const map = createMap(node, {
    // zoomDelta: 3,
    // zoomSnap: 3,
}).setView([56.838011, 60.597474], 5);

window.addEventListener('invalidatemapsize', () => {
    setTimeout(() => map.invalidateSize({ debounceMoveend: true }), 1);
});

tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
    maxZoom: 15,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a> + <a href="https://carto.com/attributions">CARTO</a>'
}).addTo(map);

const cities = JSON.parse(node.dataset.map);

const LaraconIcon = icon({
    iconUrl: laracon_pin,
    iconSize: [25, 34],
    iconAnchor: [13, 20],
    shadowUrl: laracon_pin_shadow,
    shadowSize: [40, 34],
});

const CoffeeCupIcon = icon({
    iconUrl: cup_pin,
    iconSize: [25, 34],
    iconAnchor: [13, 20],
});

cities.forEach((city) => {
    const coords = [city.location.latitude, city.location.longitude];
    const label = popup()
        .setLatLng(coords)
        .setContent(city.name);

    marker(coords, {
        title: city.name,
        icon: LaraconIcon,
        zIndexOffset: 1000,
    })
        .on('click', () => {
            if ('coffee_shops' in city) {
                const zoom = map.getZoom() > 10 ? 5 : 15;
                map.setView(coords, zoom);

                if (15 === zoom) {
                    label.openOn(map);
                }
            } else {
                label.openOn(map);
            }
        })
        .addTo(map);

    if ('coffee_shops' in city) {
        city.coffee_shops.forEach((tower) => {
            marker([tower.location.latitude, tower.location.longitude], {
                title: tower.radio,
                icon: CoffeeCupIcon,
            }).addTo(map);
        });
    }
});
