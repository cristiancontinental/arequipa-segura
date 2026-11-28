/**
 * Mapa Preventivo: dibuja el mapa de calor con las alertas vigentes.
 * Librerías externas (ver README):
 *  - Leaflet 1.9.4 (BSD-2-Clause) https://leafletjs.com/
 *  - Leaflet.heat 0.2.0 https://github.com/Leaflet/Leaflet.heat
 *  - Mapa base: © colaboradores de OpenStreetMap (ODbL) https://www.openstreetmap.org/copyright
 */
document.addEventListener('DOMContentLoaded', async () => {
  const contenedor = document.getElementById('mapa');
  const estado = document.getElementById('mapa-estado');

  if (!contenedor) return;

  // Al inicio se ve toda la región Arequipa; luego se acerca a las alertas.
  const region = JSON.parse(contenedor.dataset.limites);
  const mapa = L.map(contenedor).fitBounds(region);

  // Mapa base de OpenStreetMap (la atribución es obligatoria por su licencia).
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
  }).addTo(mapa);

  try {
    const respuesta = await fetch(contenedor.dataset.url, {
      headers: { Accept: 'application/json' },
    });

    if (!respuesta.ok) throw new Error('Respuesta no válida');

    const puntos = await respuesta.json();

    if (puntos.length === 0) {
      estado.textContent = 'No hay alertas vigentes por ahora.';
      return;
    }

    // Encuadra las alertas (sin acercarse demasiado si hay una sola).
    mapa.fitBounds(L.latLngBounds(puntos.map((p) => [p.lat, p.lng])), { padding: [30, 30], maxZoom: 13 });

    // Cada punto es [latitud, longitud, intensidad]; las coordenadas ya son aproximadas.
    L.heatLayer(
      puntos.map((p) => [p.lat, p.lng, p.intensidad]),
      {
        radius: 30, blur: 20, maxZoom: 15, minOpacity: 0.45,
        // Del lavanda de la marca (pocas alertas) al rojo (muchas alertas).
        gradient: { 0.35: '#b6abe3', 0.65: '#7c55b8', 1: '#c3281f' }
      }
    ).addTo(mapa);

    estado.textContent = `Zonas con alertas recientes: ${puntos.length}.`;
    estado.classList.add('conteo-activo');
  } catch (error) {
    console.error(error);
    estado.textContent = 'No se pudo cargar el mapa. Revisa la lista de alertas de abajo.';
  }
});
