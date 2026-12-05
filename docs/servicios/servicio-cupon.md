# Cupón de la reserva

`CuponService::aplicar(reservaId, codigo)` consume desde Laravel
`POST /api/v1/reservas/{reservaId}/cupon/aplicar`, usando el JWT de cliente
existente, Accept JSON y cuerpo JSON con únicamente `codigo`.
El timeout de conexión es 5 segundos y el total 10 segundos. El token no
se expone al navegador ni se registra. Un bloqueo por usuario y reserva
evita peticiones concurrentes durante la aplicación.

`PasajerosReserva::aplicarCupon` valida código obligatorio, string y máximo
255 caracteres y comprueba la reserva vigente del usuario. El CRM comprueba
pasajeros, propiedad y reglas del cupón; no se envía usuario_id.

Un 200 sustituye el resumen completo por data, tras comprobar identificadores
e importes USD/Bs. Se sincronizan los pasajeros y los cupos con el listado.
No se recalculan precios ni se solicita otro resumen. El cupón aplicado procede
únicamente de data.cupon: codigo y descuento (usd y bs), o null si no existe.
El formulario usa codigoCupon solo como entrada. El badge, su código y el estado
visual se leen del resumen, incluso al recargar la página.
El mismo código conserva el resultado confirmado por el CRM. Un reemplazo
válido actualiza resumen y código. Un reemplazo inválido conserva ambos.
Los errores 422 de codigo, cupon y reserva aparecen bajo el formulario.
401, 403 y 404 muestran el error siguiendo el manejo existente, sin cerrar sesión.
Conexión, 5xx y 429 permiten reintentar y no se presentan como éxito.

`x-pasajeros.cupon` se comparte entre escritorio y móvil, con identificadores
distintos, campo diferido y botón deshabilitado durante la petición.
Alpine muestra el loader desde el clic y lo oculta en finally.

Pruebas HTTP simuladas: CuponServiceTest verifica ruta, Bearer, cuerpo y errores.
PasajerosComponentesTest verifica aplicación, repetición, reemplazo válido,
rechazo, conservación del resumen y validación local. Las pruebas no aplican
cupones a reservas reales del CRM.

## Remover cupón

CuponService::remover(reservaId) usa DELETE /api/v1/reservas/{reservaId}/cupon/remover,
con Bearer y Accept JSON, sin cuerpo ni query params. Comparte con aplicar
el bloqueo de concurrencia por usuario/reserva y los timeouts del cliente HTTP.

PasajerosReserva::removerCupon verifica la reserva actual y recibe data como
resumen completo. Tras validar identificadores e importes, sustituye el resumen,
sincroniza pasajeros y disponibilidad y limpia codigoCupon. La ausencia del cupón se lee de data.cupon = null.
No hace cálculos ni otra petición de resumen. La repetición sin cupón es válida.
El vencimiento y los pasajeros mostrados proceden del resumen devuelto por el CRM.

La insignia azul junto a Descuento permite remover el cupón cuando data.cupon no es null. El formulario aparece cuando data.cupon es null.
Los botones Aplicar y Remover se bloquean durante ambas operaciones. El loader
aparece inmediatamente desde Alpine. En errores se conservan resumen y código;
422 muestra errors.reserva o message. 401/403/404 mantienen el manejo anterior.

CuponServiceTest verifica DELETE, cuerpo vacío, repetición y errores 422 con y sin
errors.reserva. PasajerosComponentesTest verifica rechazo de reserva no editable,
conservación del estado, eliminación correcta, repetición, pasajeros y vencimiento
sin modificaciones locales. Se usan respuestas simuladas, no reservas reales.