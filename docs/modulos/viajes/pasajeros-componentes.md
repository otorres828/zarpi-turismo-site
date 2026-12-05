# Componentes de pasajeros

PasajerosReserva conserva la reserva y las operaciones de su API; el contacto web es informativo. PasajerosLista conserva el catálogo de viajeros del usuario, el modal y la selección. Los importes y los datos del itinerario se muestran desde el resumen recibido del CRM.

El formulario vacío incluye apellido y tipoDocumento con valor 1, compatible con el select y su validación.

Después de cargar, agregar o remover, el padre emite reserva-pasajeros-actualizados con reservaId y los pasajeros confirmados. El hijo comprueba el ID, reemplaza su referencia al resumen y deriva sus seleccionados de viajero_id. No necesita repetir el GET. Mientras una selección espera respuesta, los controles de las tarjetas permanecen deshabilitados.

Si agregar falla, pasajero-seleccion-fallida restaura seleccionado=false. Si remover falla, restaura seleccionado=true. Ambos liberan el estado de procesamiento. Se conserva el dispatch remover-pasajero al eliminar un viajero; si no está en la reserva, no se envía DELETE ni se presenta un error por esa ausencia.

El contrato actual no ofrece editar datos de un pasaje. Por eso un viajero registrado debe desmarcarse antes de abrir su edición y volverse a seleccionar después de guardar. El guardado comprueba también esta condición para un modal que ya estuviera abierto. No se modifica automáticamente un pasaje ni se inventa un endpoint de actualización.

La pantalla principal escucha error en Alpine init y muestra Swal.fire. El listener se libera en destroy para navegación Livewire. Si falla cargar el resumen, se limpia la propiedad reserva y se muestra un estado visible con Reintentar fuera de su condicional. Los errores no cierran la sesión.

PasajerosComponentesTest verifica los valores iniciales, el guardado de un viajero, sincronización y reversión en ambos sentidos, la condición de edición, el reintento y el evento de recuperación cuando falla DELETE. Usa SQLite y servicios simulados; no realiza operaciones reales en el CRM.

Tipos de pasajero: Adulto, Niño (5-17) e Infante (0-4). El documento es opcional para niños e infantes. El infante puede elegir con o sin asiento en el modal; esa preferencia pertenece a la reserva y se mantiene en asientosInfantes, no como campo de Viajero. En el listado también puede elegirse antes de seleccionar a un infante existente. El evento agregar-pasajero transmite conAsiento y PasajeroService envía con_asiento como booleano JSON. El padre fuerza true para adultos y niños según el tipo real del viajero autenticado. No se recalculan precios en el sitio.

Volver al detalle del viaje ejecuta cancelarReserva: valida la pertenencia local, consume POST /api/v1/reservas/{reservaId}/cancelar con Bearer y solo redirige cuando recibe la reserva cancelada. Ante un fallo permanece en la pantalla y muestra SweetAlert. Al confirmar la cancelación descarta la confirmación en caché de esa tarifa y el contacto borrador de esa reserva. No cierra la sesión. ReservaCancelacionTest y test_back_cancels_before_redirecting_and_stays_on_failure verifican el POST, la caché, el reintento y la navegación sin cancelar reservas reales.

El modal ahora mantiene formularioLocal, indiceEdicion y viajerosLocales en Alpine. El array inicial se pasa desde Blade antes de inicializar Alpine. Abrir, cargar edición y cerrar no invocan métodos Livewire. La fecha conserva Flatpickr mediante localModel, sin entangle remoto. Guardar envía el formulario y el ID de edición una sola vez; Laravel valida propiedad de la reserva, propiedad del viajero y reglas de identidad, y devuelve el viajero confirmado. Alpine añade o reemplaza ese elemento. Eliminar confirma con SweetAlert, espera la respuesta del servidor y filtra el ID del array local. El servidor también modifica su listado en memoria sin volver a consultar todo el catálogo. Seleccionar y desmarcar siguen usando la API porque cambian cupos e importes. tests/frontend/pasajeros-local.cjs verifica el flujo local con llamadas simuladas; PasajerosComponentesTest verifica el guardado y las reglas en Laravel.

En móvil el resumen se presenta como panel inferior desplegable. El total USD/Bs y Continuar quedan siempre visibles; al desplegar se muestran importes y cupón. resumen-importes es compartido por escritorio y móvil, sin cálculos monetarios adicionales. El menú inferior se oculta en pasajeros y pago. El panel se oculta mientras el modal de pasajeros está abierto o el teclado ocupa pantalla al editar un campo fuera del panel; no se oculta al escribir dentro del propio panel. Los listeners del viewport y del foco se liberan al salir. El cupón móvil tiene IDs propios para no interferir con el formulario de escritorio.

## Contacto informativo de la compra web

Contacto de la reserva es un bloque informativo adaptable. Muestra:
«Enviaremos tus pasajes a {correo}». El correo se obtiene
cada render desde Auth::guard('web')->user()->email en el servidor y se
entrega a la vista como correoUsuario; no es una propiedad editable de Livewire.
No hay formulario, teléfono, botón Validar contacto ni island.
Se retiraron email, telefono, contactoValidado, guardarContacto y sus reglas.

No se envía contacto a la API, no se modifica el perfil y no se usa comprador_json,
reservado a las ventas de taquilla. Continuar solo comprueba la reserva vigente
y la presencia de pasajeros. El siguiente paso de pago sigue pendiente.
Las pruebas cubren el bloque sin inputs, continuar sin requisito de contacto,
el rechazo sin pasajeros y la reserva vencida.
## Asiento y apertura del formulario

Con/sin asiento del infante se elige únicamente en la tarjeta del listado.
El formulario de identidad no envía ni valida conAsiento, ni modifica
asientosInfantes al guardar. Adultos y niños mantienen asiento obligatorio;
la selección del infante se envía al agregarlo a la reserva.

Al abrir el diálogo, el foco inicial va al título (tabindex -1 y autofocus),
no al input de nombre. No se abre el teclado móvil automáticamente.