# PendienteReserva

Clase: `App\Livewire\Checkout\PendienteReserva`.
Vista: `livewire.checkout.pendiente-reserva`.
Layout: `layouts.checkout`.
Ruta autenticada: `/checkout/pendiente/{reserva_id}`, nombre `checkout.pending`.

Esta pantalla presenta únicamente la confirmación de que el pago fue reportado y está pendiente de verificación. No prepara ni reporta pagos, no mantiene un contador y no consulta ni modifica la reserva.

## Entrada y ciclo de sesión

Después del HTTP 200 válido de reporte, PagoReserva guarda reserva_id, codigo_referencia, telefono_empresa y estado_pago en `checkout-pago-pendiente.{usuarioId}.{reservaId}` y redirige a esta ruta.

mount consume ese dato una sola vez con session()->pull y comprueba el ID, estado 3 y localizador. La propiedad pago está protegida con Locked. El código de la cuenta de otro usuario no permite acceder a su confirmación porque la clave se construye con el usuario autenticado en el servidor.

La primera carga muestra la confirmación. Al refrescar o abrir la ruta sin sesión disponible se redirige a la ruta lookup, /consultar-viaje (Mi reserva). Este destino provisional fue autorizado hasta disponer del detalle de la reserva en el perfil; esa futura página no se crea en este cambio.

## Presentación

Reutiliza x-pago.pendiente para el localizador copiable, Ir al inicio y contacto de la empresa cuando el teléfono recibido permite un enlace internacional válido. Solo carga el script de copia compartido, con respaldo si Clipboard API no está disponible. El mensaje es pendiente de verificación, nunca aprobación.

No se llama al GET de preparación, al resumen, a vaciar ni a acciones de pasajeros/cupones al entrar, salir o recargar. La confirmación es la respuesta del reporte, no una consulta actualizada del estado del pago.

## Verificación

Se prueba redirección después del POST, consumo único de sesión, primera carga por HTTP, recarga hacia Mi reserva, aislamiento por usuario, teléfonos válidos/ausentes/inválidos y copia compartida. Las pruebas no hacen solicitudes al CRM real.
