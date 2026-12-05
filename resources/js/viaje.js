import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

L.Icon.Default.mergeOptions({
    iconUrl: markerIcon,
    iconRetinaUrl: markerIcon2x,
    shadowUrl: markerShadow,
});



function obtenerCoordenadas(valor) {
    try {
        const coordenadas = JSON.parse(valor);
        if (!Array.isArray(coordenadas) || coordenadas.length !== 2
            || coordenadas.some(valor => valor === null || String(valor).trim() === '')) return null;

        const [latitud, longitud] = coordenadas.map(Number);
        return Number.isFinite(latitud) && Number.isFinite(longitud)
            && Math.abs(latitud) <= 90 && Math.abs(longitud) <= 180
            ? [latitud, longitud] : null;
    } catch {
        return null;
    }
}

export function inicializarMapa(contenedor) {
    const elemento = contenedor.querySelector('[data-route-map]');
    if (!elemento || elemento._leaflet_id) return;

    const origen = obtenerCoordenadas(elemento.dataset.originCoordinates);
    const destino = obtenerCoordenadas(elemento.dataset.destinationCoordinates);
    if (!origen || !destino) {
        elemento.hidden = true;
        elemento.parentElement.querySelector('[data-map-unavailable]').hidden = false;
        return;
    }

    const mapa = L.map(elemento, {scrollWheelZoom: true, dragging: true, touchZoom: true});
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(mapa);

    const linea = L.polyline([origen, destino], {
        color: '#0091FF',
        weight: 4,
        opacity: 0.8,
        dashArray: '8 8',
    }).addTo(mapa);

    for (const [coordenadas, nombre, etiqueta] of [
        [origen, elemento.dataset.originName, 'Salida'],
        [destino, elemento.dataset.destinationName, 'Llegada'],
    ]) {
        const contenido = document.createElement('span');
        contenido.textContent = etiqueta + ': ' + nombre;
        L.marker(coordenadas).addTo(mapa).bindPopup(contenido);
    }

    mapa.fitBounds(linea.getBounds(), {padding: [35, 35], maxZoom: 14});
    return mapa;
}