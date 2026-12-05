# Resultados de viajes

El buscador redirige a /resultados con origen, destino, fecha, minUsd, maxUsd,
sort y transporte. Origen y destino llevan el nombre del terminal seleccionado.

## Consulta

ResultadosService valida la búsqueda y consume el endpoint público del CRM:
GET /v1/resultados?origen=...&destino=...&fecha=.... La consulta de tramos,
estados, horarios y precios se ejecuta en el CRM, no en modelos del sitio.
Cada resultado incluye cotizar; Alpine usa esos datos para abrir el detalle
sin una consulta adicional. Los enlaces compartidos apuntan al detalle del sitio.
## Filtros y fechas

El objeto Alpine resultadosViajes utiliza métodos y getters en español.
init conserva el nombre requerido por el framework. Se retiraron utilidades
sin uso y los parsers de horas/duración: esos datos vienen del servicio.
La navegación de fechas y el filtrado de las tarjetas permanecen en cliente.

La ordenación usa x-model y el enlace diferido de sort, sin .live:
cambiar barato/rápido/temprano ordena las tarjetas en el navegador y actualiza
sort en la URL sin petición al backend. Los tipos de asiento también se
filtran localmente. sort se sincroniza con Livewire en la siguiente solicitud
que realmente necesite servidor, como cambiar la fecha.

El filtro usa ASIENTO_BUS y ASIENTO_CARRO de Transporte. Con todos muestra
ambas listas bajo «Tipo de Servicio»; con autobus muestra «Servicio de autobús»;
con carro muestra «Tipo de Vehiculo». La clave de tipo_asiento identifica el
servicio, sin convertirlo a IDs numéricos ni inferirlo del texto.
Cambiar de transporte limpia los tipos seleccionados.

Results declara origen, destino, fecha, minUsd, maxUsd, sort y transporte en
protected array $queryString. Alpine enlaza fecha y los filtros con entangle;
Livewire administra esos parámetros. La escritura manual de history solo
conserva slot y types, filtros adicionales locales.

Alpine filtra las salidas consultadas por rango USD, transporte, servicio,
horario y orden barato/rápido/temprano, conservando el querystring. También
conserva slot y types cuando se usan. Los servicios proceden de tipo_asiento.

Cambiar fecha limpia las tarjetas anteriores y ejecuta cambiarFecha para
consultar el nuevo día en servidor. Una respuesta anterior no reemplaza las
tarjetas si entretanto se eligió otra fecha.

## Componentes

La navegación superior presenta el origen y destino con nombres cortos.
El panel de filtros es compacto y las tarjetas mantienen horarios destacados,
terminales sin mayúsculas ni espaciado comprimido y acciones naranjas.

resources/views/components/results contiene header, filters, tipo_transporte-tabs,
dates, sort, trips, trip-card, mobile-filters y script. Se conserva la
distribución del demo y se adapta la paleta y el header a Rodando.

## Selección y pruebas

Seleccionar aplica la reserva en el CRM y avanza a pasajeros. Si falta
 autenticación, solicita login conservando la tarifa. El CRM confirma cupos
 e importes al crear la reserva.

ResultadosApiTest verifica el contrato HTTP; ResultsDatabaseTest verifica
la pantalla usando la API simulada y conserva las pruebas locales del buscador.
## Tarjetas Blade

x-results.trips recibe trips y recorre los resultados con foreach.
x-results.trip-card recibe trip e imprime su contenido mediante variables PHP.
Alpine conserva los filtros con x-show y la ordenación con la propiedad CSS order.
Al cambiar la fecha, Livewire vuelve a imprimir las tarjetas y Alpine actualiza
su listado de datos. Los identificadores mantienen las tarjetas y acciones vinculadas
al mismo viaje. Abrir el detalle sigue utilizando la cotización local de Alpine.