# Pago y reporte de la reserva

`App\Livewire\Checkout\PagoReserva` utiliza `layouts.checkout` y la ruta autenticada `checkout/pagar/{programacion_tramo_id}/{reserva_id}`. Se encarga únicamente de preparar y reportar el pago. La confirmación tiene su propia clase PendienteReserva y la ruta checkout/pendiente/{reserva_id}.

## Preparación

`wire:init="cargarPago"` muestra el skeleton compartido antes de consultar. La acción comprueba propiedad y vigencia con `Reserva::searchReserva` y utiliza `ReservaService::obtenerPago`: GET `/v1/reservas/{reservaId}/pago`, desde Laravel con Accept JSON y Bearer del JWT existente, sin body ni query params.

El resumen permanece en `reserva`, protegido por Locked. Se validan IDs, importes USD/Bs, vencimiento y cuentas. No se recalculan precios. `pago=[]` se presenta como flujo aún no disponible; no se inventan cuentas ni se habilita el reporte para la plataforma.

## Formulario local

`x-pago.cuentas` y su objeto Alpine `pagoCuentas` mantienen método, cuenta, última selección por método, fecha y referencia localmente. Los cambios de cuenta y método no realizan solicitudes. Teléfonos, documentos, cuentas y referencias se conservan como texto.

Se muestran solo métodos disponibles (tipo 1 Pago móvil, tipo 2 transferencia), con selección automática cuando hay una cuenta. La fecha utiliza el componente Flatpickr compartido: DD/MM/YYYY en pantalla, YYYY-MM-DD internamente, hoy por defecto y rango desde hace siete días hasta hoy. No se limita la referencia a seis dígitos.

El resumen de pago aparece primero en escritorio; en móvil usa la barra fija compartida. El cupón es informativo y el enlace Ver detalles está oculto. El botón Continuar emite reportar-pago hacia el formulario. Alpine valida cuenta, fecha y referencia; inicia el loader inmediatamente y bloquea doble clic y edición de cuenta/campos durante el envío.

## Reporte desde Livewire

`PagoReserva::reportarPago($metodoPagoId, $fechaPago, $referenciaPago)` comprueba propiedad y valida de nuevo:

- Cuenta incluida en `reserva.pago.datos_bancarios`.
- Fecha obligatoria Y-m-d, dentro de los últimos siete días y no futura.
- Referencia obligatoria, string y máximo 255 caracteres.

`ReservaService::reportarPago` utiliza POST `/v1/reservas/{reservaId}/pago/reportar` con Bearer, Accept y Content-Type JSON. El cuerpo contiene exclusivamente `metodo_pago_id`, `fecha_pago` y `referencia_pago`. El ID corresponde a la cuenta, no al tipo de pago. No envía usuario, importe, tasa, comprobante ni tipo_pago; no cambia modelos locales.

Un bloqueo temporal por usuario/reserva evita envíos simultáneos. No hay reintentos automáticos. No se rechaza por cupos disponibles en cero. Tampoco se impone estado nuevo al reportar: después de una respuesta perdida, la API admite el reintento idempotente con la misma cuenta y referencia mientras el pago esté pendiente.

## Respuesta y confirmación pendiente

El HTTP 200 debe devolver data con reserva_id coincidente, codigo_referencia no vacío y estado_pago=3. telefono_empresa es opcional. Esta respuesta mínima se envía a sesión por usuario y reserva, nunca reemplaza `reserva` ni sus pasajeros/importes. PagoReserva marca pagoReportado y redirige a checkout.pending. Una respuesta que no cumpla ese contrato no anuncia éxito.

La confirmación muestra un icono de espera, el título Tu pago está pendiente de verificación, la explicación La empresa revisará el pago reportado, localizador copiable, Ir al inicio y contacto de empresa cuando procede. No anuncia aprobación ni reserva confirmada, ni promete plazos o envío de pasajes.

El teléfono procede exclusivamente de telefono_empresa. Se reutiliza PersonalData::normalizarTelefono, sin inventar prefijos. Un número con + internacional válido, o un número venezolano que ya incluya 58 y su longitud correspondiente, permite construir wa.me con solo dígitos y mensaje codificado que incluye el localizador. Un teléfono local, ausente o inválido no genera enlace; el valor recibido puede mostrarse como texto.

Al quedar pendiente se detiene el contador y se redirige a PendienteReserva. Su mount consume la confirmación mediante session()->pull(), muestra el estado con su propia vista y no inicia contador ni consulta la API. Al recargar sin esa sesión, redirige provisionalmente a Mi reserva (/consultar-viaje), hasta implementar el detalle de reserva del perfil. Es la última confirmación de reporte recibida, no una consulta posterior de estado. No se llama a vaciar, no se remueven pasajeros/cupones y no se agregan endpoints de consulta, aprobación o cancelación.

## Errores

Los datos locales de cuenta/fecha/referencia y el resumen se conservan ante rechazo. `errorReporte` muestra el mensaje público. En 422 se asocian errors.metodo_pago_id, fecha_pago y referencia_pago a sus campos; errors.reserva, pasajes, cupon y pago se muestran en el bloque de errores. Los textos de negocio se limpian y limitan antes de mostrarlos.

401 y 403 siguen el manejo existente, sin cerrar la sesión web ni reintentar automáticamente. 404 informa que la reserva no está disponible. 429 respeta Retry-After en segundos o fecha HTTP: Livewire impide reenviar antes del plazo y el botón muestra la espera. Red/servidor indican que puede reintentarse con la misma cuenta y referencia; no se asegura que el CRM haya descartado el primer intento.

## Verificación

Las pruebas HTTP simuladas y de Livewire verifican POST exacto con JWT, ceros iniciales, validaciones, cupos cero, errores por campo, Retry-After, respuesta mínima, reintento tras respuesta perdida, confirmación, contactos válidos/ausentes/inválidos y ausencia de GET o nuevo reporte después del éxito. Las pruebas de Alpine verifican doble clic, loader, conservación de campos, selección local y detención del vencimiento. Las vistas y estilos se compilan.

No se realizaron reportes contra el CRM real. La validación visual en un navegador móvil autenticado queda para la revisión del sitio.

Véase [PendienteReserva](pendiente-reserva.md) para el consumo de sesión y el destino provisional al recargar. El script de copia se comparte mediante components/pago/script-copiar.blade.php; la página pendiente no carga la lógica del formulario de pago.
