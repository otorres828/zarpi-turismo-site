# Arquitectura del sitio: soporte y entidades

Estado vigente de parada-site, revisado el 15/10/2026.
El inventario de clases está en [Clases](clases.md).

## Responsabilidades

parada-site presenta la búsqueda y la compra, autentica al usuario localmente
y administra su catálogo de viajeros. El CRM recibe las operaciones de reserva,
comprueba sus reglas y devuelve disponibilidad, pasajeros, descuentos, tasas
e importes USD/Bs. El sitio muestra esa respuesta sin recalcular precios.

## Recorrido de compra

1. El home usa SearchForm para consultar terminales locales. Origen, destino
   y fecha se envían a la ruta results.
2. ResultadosService consulta al CRM. Cada resultado contiene cotizar y el
   sitio prepara los valores de presentación y un enlace compartible local.
3. Las tarjetas se imprimen con Blade. Alpine filtra y ordena sin peticiones
   para precio, horario, servicio y transporte. Cambiar la fecha consulta el CRM.
4. Pulsar la tarjeta abre un modal Alpine con cotizar, sin otra consulta.
   Seleccionar ejecuta la aplicación de reserva; si falta autenticación se abre login.
5. El login de selección conserva la tarifa y permite continuar con la reserva.
   La página individual del viaje sigue disponible para accesos compartidos y
   utiliza su consulta de detalle.
6. PasajerosReserva recibe tarifa y reserva por la ruta, comprueba propiedad y
   vigencia con Reserva::searchReserva y obtiene el resumen del CRM.
7. Seleccionar/deseleccionar pasajeros y aplicar/remover cupón actualiza el
   resumen completo desde data. No se solicita un segundo resumen después
   de una operación exitosa.
8. Volver a resultados vacía primero los pasajeros mediante el CRM y conserva
   origen, destino y fecha de búsqueda.

Continuar valida la vigencia de la reserva y que haya pasajeros. La integración
real del siguiente paso de pago sigue pendiente.

## Autenticación y datos personales

El guard web usa User. Login y registro son locales, con validación en servidor.
Las contraseñas usan el cast hashed y el login limita intentos.
Para consumir operaciones privadas, TraitReserva::getToken usa JwtClienteService,
que genera el JWT mediante JWTAuth::fromUser con cinco minutos de vigencia.
El token se usa en Laravel y no se incluye en HTML, URLs ni datos de Alpine.

Viajero cifra documento_identidad y genera su hash mediante PersonalData.
Los hooks y casts de User y Viajero se conservan para mantener la escritura
coherente de datos personales. Los errores del CRM no cierran la sesión local.

El bloque Contacto de la reserva obtiene el correo del usuario autenticado en
el servidor. Es informativo: no tiene inputs, island ni validación propia.
La compra web envía pasajes y QR a usuario.email. comprador_json corresponde
a ventas de taquilla; el sitio no envía contacto de reserva ni modifica el perfil.

## Integración HTTP actual

La base se obtiene de services.api.base_url. Las rutas siguientes son relativas
a esa base; la configuración habitual ya incluye /api.

| Método | Ruta | Uso |
| --- | --- | --- |
| GET | /v1/resultados?origen=...&destino=...&fecha=... | Listado con cotizar por viaje. |
| GET | /v1/viaje/{tarifaId}/detalle | Cotización de la página individual compartible. |
| POST | /v1/reservas/aplicar | Cuerpo con tarifa_id; crea o reutiliza la reserva según el CRM. |
| GET | /v1/reservas/{reservaId}/resumen | Resumen de la reserva actual. |
| POST | /v1/reservas/pasajero/{reservaId}/{viajeroId}/agregar | Cuerpo con con_asiento. |
| DELETE | /v1/reservas/pasajero/{reservaId}/{pasajeId}/remover | Remover un pasaje seleccionado. |
| POST | /v1/reservas/{reservaId}/vaciar | Liberar pasajeros antes de volver al listado. |
| POST | /v1/reservas/{reservaId}/cupon/aplicar | Cuerpo con codigo. |
| DELETE | /v1/reservas/{reservaId}/cupon/remover | Sin body ni parámetros. |

Las operaciones privadas llevan Authorization Bearer y Accept application/json.
Los errores se muestran mediante validación o SweetAlert siguiendo el servicio.
Aplicar/remover cupón conserva el resumen anterior ante un rechazo. El estado
visual se obtiene de reserva.cupon: objeto con codigo y descuento, o null.
Los servicios de reserva y cupón utilizan bloqueos de concurrencia para evitar
operaciones duplicadas o simultáneas.

## Estado del navegador y componentes

PasajerosLista mantiene la selección confirmada y el catálogo del usuario.
Alpine abre, cierra y rellena el formulario de viajeros sin consultar al servidor;
guardar y desactivar sí son operaciones de backend.

Para infantes, la elección con/sin asiento se realiza solo en el listado. Se
inicializa desde pasajeros.con_asiento y se envía como booleano al seleccionar.
Adultos y niños siempre llevan asiento. Un pasajero seleccionado oculta Editar;
los infantes seleccionados muestran su condición de asiento como etiqueta.

Los resúmenes de escritorio y móvil comparten componentes Blade de importes.
El código de cupón se normaliza a mayúsculas y sin espacios. Si reserva.cupon
no es null, se oculta el formulario y aparece una insignia azul junto al descuento,
con acción para removerlo. Los precios de ambos resúmenes proceden de la API.

El loader global x-layout.loader.spin se controla con el store Alpine loader.
La selección de pasajeros lo mantiene visible hasta completar su sincronización.
El contador de expiración es local: al llegar a cero conserva Tiempo agotado y
muestra una alerta bloqueada. Entendido recarga; mount valida y redirige si venció.
La propiedad y vigencia también se comprueban en las acciones del servidor.

## Persistencia y entidades

Los modelos actuales y sus usos se enumeran en [Clases](clases.md).
El buscador conserva consultas locales a ProgramacionTramoPrecio, Terminal y Estado.
La reserva usa una consulta local por tarifa, ID y usuario autenticado para
comprobar pertenencia. El catálogo de viajeros usa la relación del usuario.
Los servicios de resultados, cotización, pasajeros y cupones trabajan con HTTP.

PagoReserva permanece disponible para el desarrollo del pago. PreguntaFrecuente
y CategoriaPreguntaFrecuente son entidades de contenido conservadas; las pantallas
de ayuda actuales siguen utilizando JSON de resources/data.

No se almacenan borradores del checkout ni importes de reserva en sesión para
pintar el resumen o autorizar la propiedad. La autenticación web sí usa su sesión
normal. Cache conserva los bloqueos y confirmaciones que utiliza ReservaService.

## Verificación y mantenimiento

Las pruebas actuales cubren autenticación, registro, terminales, resultados,
relaciones de modelos, pasajeros y cupones con respuestas HTTP simuladas.
Las pruebas de Alpine verifican filtros, formularios locales y expiración.
La referencia funcional del checkout está en
[Pasajeros y componentes](../modulos/viajes/pasajeros-componentes.md) y la de cupones en
[Servicio de cupón](../servicios/servicio-cupon.md).