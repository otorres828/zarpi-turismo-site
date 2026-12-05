# Clases de parada-site

Referencia del código vigente del sitio público. Revisada el 15/10/2026.
Describe las piezas del flujo actual; las reglas de negocio de reservas y precios
se ejecutan en el CRM a través de su API.

## Pantallas y componentes Livewire

| Clase | Responsabilidad | Vista |
| --- | --- | --- |
| [Home](../../app/Livewire/Home.php) | Inicio y acceso al buscador. | livewire.home |
| [Components\SearchForm](../../app/Livewire/Components/SearchForm.php) | Buscar terminales, seleccionar origen/destino y enviar la fecha a resultados. | livewire.components.search-form |
| [Viajes\Resultados](../../app/Livewire/Viajes/Resultados.php) | Consultar resultados del CRM y actualizar el listado al cambiar fecha. | livewire.viajes.resultados |
| [Viajes\DetalleModal](../../app/Livewire/Viajes/DetalleModal.php) | Procesar la selección desde resultados y continuar tras autenticación. El detalle visual usa cotizar desde Alpine. | livewire.viajes.detalle-modal |
| [Viajes\DetalleViaje](../../app/Livewire/Viajes/DetalleViaje.php) | Página compartible del viaje, cotización individual y aplicación de reserva. | livewire.viajes.detalle-viaje |
| [Checkout\PasajerosReserva](../../app/Livewire/Checkout/PasajerosReserva.php) | Comprobar propiedad y vigencia; mantener el resumen y coordinar pasajeros, cupones y regreso a resultados. | livewire.checkout.pasajeros-reserva |
| [Components\PasajerosLista](../../app/Livewire/Components/PasajerosLista.php) | Catálogo de viajeros del usuario, guardar/editar/desactivar y comunicar selección o deselección al checkout. | livewire.components.pasajeros-lista |
| [Auth\Login](../../app/Livewire/Auth/Login.php) | Inicio de sesión local. | livewire.auth.login |
| [Auth\LoginModal](../../app/Livewire/Auth/LoginModal.php) | Autenticación durante la selección del viaje. | livewire.auth.login-modal |
| [Auth\Register](../../app/Livewire/Auth/Register.php) | Registro local de clientes. | livewire.auth.register |
| [Perfil\CuentaMenu](../../app/Livewire/Perfil/CuentaMenu.php) | Menú de cuenta y cierre de sesión. | livewire.perfil.cuenta-menu |
| [Components\Navigation](../../app/Livewire/Components/Navigation.php) | Cabecera compartida según la pantalla actual. | livewire.components.navigation |

Las rutas principales se definen en [web.php](../../routes/web.php).
Continuar desde pasajeros abre la preparación de pago. El reporte envía el pago al CRM y muestra estado pendiente de verificación; no confirma aprobación.

## Contenido público

[Page](../../app/Livewire/Page.php) es la base de páginas informativas y usa
JSON de resources/data. Las pantallas de ayuda son [Help](../../app/Livewire/Help.php),
[HelpAlternative](../../app/Livewire/HelpAlternative.php),
[Categories](../../app/Livewire/Categories.php), [Category](../../app/Livewire/Category.php)
y [Article](../../app/Livewire/Article.php). [Promotions](../../app/Livewire/Promotions.php)
presenta promociones. Su existencia no implica una consulta de preguntas frecuentes
contra la base de datos: las vistas actuales usan el contenido configurado para esas páginas.

## Servicios

| Clase | Operaciones actuales |
| --- | --- |
| [AutenticacionService](../../app/Services/AutenticacionService.php) | ingresar: validación, límite de intentos y autenticación de cuentas locales activas. |
| [JwtClienteService](../../app/Services/JwtClienteService.php) | generar: JWT del usuario mediante tymon/jwt-auth, con vigencia de cinco minutos. |
| [ResultadosService](../../app/Services/ResultadosService.php) | obtenerResultados, prepararResultado y consultaValida: petición HTTP y adaptación de cotizar a las tarjetas. |
| [CotizacionService](../../app/Services/CotizacionService.php) | obtenerDetalleViaje y prepararDetalle: cotización y presentación de la página individual. |
| [ReservaService](../../app/Services/ReservaService.php) | aplicar, obtenerResumen y vaciar: operaciones del CRM para la reserva actual. |
| [PasajeroService](../../app/Services/PasajeroService.php) | agregarViajero y removerViajero: selección de viajeros y recepción del resumen actualizado. |
| [CuponService](../../app/Services/CuponService.php) | aplicar y remover: código del cupón, JWT, control de concurrencia y resumen confirmado por el CRM. |

Los servicios privados usan el cliente HTTP de Laravel, Bearer y Accept JSON,
con límites de conexión y respuesta. No envían usuario_id para identificar
al comprador ni calculan los importes de la reserva en el navegador.

## Modelos conservados

| Modelo | Uso o responsabilidad |
| --- | --- |
| [User](../../app/Models/User.php) | Autenticación, registro, relaciones de cliente y contrato JWT. |
| [Viajero](../../app/Models/Viajero.php) | Datos de los viajeros del usuario; cifrado y hash de documento. |
| [Reserva](../../app/Models/Reserva.php) | searchReserva y relaciones: pertenencia al usuario, tramo y vigencia de la reserva. |
| [ProgramacionTramoPrecio](../../app/Models/ProgramacionTramoPrecio.php) | Consultas locales del buscador de terminales y filtro de salidas vigentes. |
| [Terminal](../../app/Models/Terminal.php) | Terminales de origen/destino y relación con el estado. |
| [Estado](../../app/Models/Estado.php) | Nombre del estado en el buscador y búsqueda por ubicación. |
| [Transporte](../../app/Models/Transporte.php) | getTiposTransporte, constantes de servicios y relaciones. |
| [Programacion](../../app/Models/Programacion.php) | Relaciones de programación, viaje, transporte y tramos. |
| [Viaje](../../app/Models/Viaje.php) | Relaciones del viaje con empresa y terminales. |
| [Empresa](../../app/Models/Empresa.php) | Entidad relacionada con viajes y transportes. |
| [Pasaje](../../app/Models/Pasaje.php) | Relaciones y casts de pasajes; no ejecuta la selección ni los cálculos del CRM. |
| [PagoReserva](../../app/Models/PagoReserva.php) | Modelo conservado para el paso de pago pendiente. |
| [PreguntaFrecuente](../../app/Models/PreguntaFrecuente.php) | Entidad de ayuda conservada para el sitio. |
| [CategoriaPreguntaFrecuente](../../app/Models/CategoriaPreguntaFrecuente.php) | Agrupación de preguntas frecuentes. |
| [ModelHelper](../../app/Models/ModelHelper.php) | Base Eloquent con constantes comunes de estado. |

Se mantienen casts, relaciones y hooks automáticos. Las escrituras del flujo
actual del sitio corresponden a usuarios y viajeros; las operaciones de reserva
se solicitan al CRM.

## Traits, soporte y arranque

- [TraitReserva](../../app/Traits/TraitReserva.php): getToken, formularioVacio,
  cargarViajeros y resumenCuponValido. Esta validación recibe los IDs por parámetro.
- [AuthenticatesModel](../../app/Traits/AuthenticatesModel.php): contratos y
  comportamiento de autenticación del usuario.
- [TraitGeneral](../../app/Traits/TraitGeneral.php): utilidades de fechas
  compartidas presentes en los modelos.
- [PersonalData](../../app/Support/PersonalData.php): normalización y hashes de
  datos personales; participa en los hooks de usuarios y viajeros.
- [ActionRateLimiter](../../app/Support/ActionRateLimiter.php): identidad para
  límites de solicitudes por cliente o invitado.
- [AppServiceProvider](../../app/Providers/AppServiceProvider.php): límites
  registrados de solicitudes y listeners de autenticación.
- [UpdateSessionOnAuth](../../app/Listeners/UpdateSessionOnAuth.php): asociación
  de la sesión con la cuenta cuando se usa el driver database y las columnas existen.

La distribución de responsabilidades y las llamadas HTTP se describen en
[Soporte y entidades](soporte-y-entidades.md).
## Página de pago

[PagoReserva](../../app/Livewire/Checkout/PagoReserva.php) consulta las cuentas bancarias mediante ReservaService::obtenerPago y muestra el resumen recibido. La ruta checkout.payment recibe tarifa y reserva; el reporte del pago está integrado y presenta la confirmación pendiente de verificación. Véase [documentación de pago](../modulos/viajes/pago-reserva.md).

DetalleViaje, PasajerosReserva y PagoReserva utilizan layouts.checkout, separado de layouts.app. Conserva cabecera, recursos y loader; omite el footer e incluye robots noindex/nofollow y viewport con zoom deshabilitado. El desplazamiento vertical permanece disponible.

[Checkout/PendienteReserva](../../app/Livewire/Checkout/PendienteReserva.php) presenta la confirmación en checkout/pendiente/{reserva_id}, separada de PagoReserva. Consume la sesión al montar y, si se recarga, vuelve provisionalmente a lookup hasta implementar el detalle de reserva en el perfil. No consulta la API ni inicia contador.

[Viajes/ConsultarViaje](../../app/Livewire/Viajes/ConsultarViaje.php) sustituye Lookup en /consultar-viaje (nombre de ruta lookup), con vista livewire.viajes.consultar-viaje y layout app. La conexión de consulta a la API está pendiente del endpoint que proporcionará el propietario.
