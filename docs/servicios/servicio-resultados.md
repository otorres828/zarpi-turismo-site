# ResultadosService — sitio público

`app/Services/ResultadosService.php` valida origen, destino y fecha y consume
`GET /v1/resultados?origen=...&destino=...&fecha=...` del CRM desde Laravel.
Utiliza Accept application/json, parámetros de consulta y timeout de 15 segundos.
Una consulta inválida devuelve una lista vacía; errores de conexión, respuestas
no exitosas o contratos inválidos producen un error visible en Resultados.

La API devuelve data con las tarjetas y el campo cotizar. El sitio conserva
esos datos, genera url_detalle con su propia ruta y utiliza cupos_disponibles
para la disponibilidad de la tarjeta. No consulta modelos locales para resultados.

Alpine filtra y ordena las tarjetas. Ver detalles abre el modal usando cotizar
sin otra petición. La creación de la reserva confirma importes y cupos en el CRM.
La página independiente de detalle conserva su consulta individual.

Pruebas: ResultadosApiTest cubre el endpoint, el enlace local y errores HTTP.
ResultsDatabaseTest conserva el buscador de terminales local y verifica la
pantalla de resultados con respuestas simuladas de la API.
## Contrato sin datos duplicados

Cada item conserva cotizar, servicio (etiqueta del tipo de asiento), logo,
tipo_salida y equipaje. El sitio obtiene de cotizar la tarifa, empresa,
terminales, fechas, transporte, amenidades, precios y disponibilidad.
Calcula para presentación el icono, horarios, duración, clasificación horaria,
precio formateado y estado agotado. Genera el enlace compartido localmente.
Por tanto estos campos externos pueden retirarse del contrato sin cambiar las tarjetas.
## Carga diferida

Resultados::render devuelve únicamente la vista, sin pasar resultsData ni consultar la API. transports y today se inicializan en mount; services utiliza la constante como valor inicial de su propiedad pública. wire:init cargarResultados realiza la primera búsqueda y conserva trips, resultadosCargados y errorResultados como propiedades protegidas. x-results.skeleton ocupa las tarjetas mientras carga; contador y estado vacío se muestran solo al terminar sin error. Al seleccionar una fecha, Alpine actualiza fecha mediante su enlace entangle y llama explícitamente a cargarResultados una vez. No existe cambiarFecha ni un watcher que consulte al cambiar fecha. Alpine lee trips y los catálogos directamente de las propiedades de Livewire y conserva sus filtros locales. Reintentar limpia el error anterior. Un nuevo render no repite la consulta.
