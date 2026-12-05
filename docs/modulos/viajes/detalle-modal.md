# Resultados y detalle local

ResultadosService consulta GET /v1/resultados?origen=...&destino=...&fecha=... desde Laravel,
con timeout y parámetros de consulta. La respuesta contiene data con cada viaje y cotizar.
El sitio genera url_detalle con su propia ruta para compartir la página pública.
Los cupos de cotizar actualizan disponibilidad y el estado agotado del resultado.

Alpine abre el modal y muestra cotizar sin peticiones de cotización ni a Livewire.
El mapa y las comodidades se generan con los datos recibidos. Seleccionar llama al
componente DetalleModal y aplica la reserva en el CRM. Si falta autenticación,
conserva la tarifa y continúa después del login. La cotización del listado es
informativa: el CRM valida disponibilidad e importes al aplicar la reserva.

La página independiente de detalle conserva su consulta individual para enlaces compartidos.