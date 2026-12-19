# Estándar de programación del sitio

ZarpiSite usa Laravel, Livewire, Blade y Alpine. Las pantallas y los servicios del sitio viven en este repositorio. El CRM administra las agencias, el catálogo y las operaciones. Su guía tiene sus propios ejemplos. [Estándar del CRM](estandar-programacion-crm/README.md)

## Pantallas, consultas y servicios

- Registrar pantallas interactivas con `Route::livewire`. El componente carga el estado inicial en `mount`, devuelve la vista en `render` y coordina las acciones desde métodos explícitos. Reutilizar las rutas nombradas y los layouts del proyecto.
- Declarar los filtros y las opciones que deben conservarse en la URL como propiedades públicas de Livewire mediante `#[Url]` o la configuración de query string del componente. La consulta inicial, la paginación y los enlaces comparten esos filtros.
- Consultar desde el sitio mediante los modelos y servicios que ya maneja cada flujo. Reutilizar `OfertaPublica` para las salidas publicadas y aplicar las condiciones en SQL antes de paginar. Usar Alpine para la interacción local, como el borrador de filtros móviles. Cuando una app necesite la misma operación, reutilizar el servicio desde su controlador de API. [Resultados](../app/Livewire/Viajes/Resultados.php)
- El detalle del viaje usa `cargarCotizacion()` y `CotizacionService::obtenerDetalleViaje()`. Mantener una única ruta de detalle y usar el identificador de la programación y `opcion` según las rutas vigentes. Antes de continuar al checkout, comprobar la sesión y usar el flujo de autenticación existente. [DetalleViaje](../app/Livewire/Viajes/DetalleViaje.php) · [CotizacionService](../app/Services/CotizacionService.php)
- En las consultas de reservas, conservar el contrato de respuesta del servicio y reutilizar `TraitReserva::datosResumen()`. Validar cada entrada en el punto responsable y pasar el resultado a Livewire. `ConsultarViaje` recibe el localizador y `ReservaService` consulta el modelo. [ConsultarViaje](../app/Livewire/Viajes/ConsultarViaje.php) · [ReservaService](../app/Services/ReservaService.php)

## Dominios y cuenta

- Resolver la agencia con `TiendaAgencia`. Dentro de un dominio de agencia, generar los enlaces con las rutas del dominio y aplicar su alcance en el servidor. Los enlaces a `/resultados` del dominio prescinden del ID de la agencia. En el portal central, el ID sí sirve para filtrar.
- En la cuenta central se muestran todos los pedidos del usuario y los viajeros con `agencia_id` nulo. En la cuenta de una agencia, las reservas y los viajeros corresponden al dominio actual.
- Gestionar los viajeros guardados desde `MisViajeros` con su listado y el modal de pasajeros. La ficha de cuenta contiene los datos del viajero. Los campos propios de una reserva pertenecen al checkout. [Dominios y tiendas](logica/dominios.md) · [MisViajeros](../app/Livewire/Perfil/MisViajeros.php)

## Cambios y verificación

- Reutilizar los componentes, modelos y validaciones del flujo que se modifica. Mantener cada cambio en el archivo responsable y comprobar el comportamiento desde su ruta real.
- El CRM mantiene las migraciones del esquema compartido. Cuando se agrega una columna durante el desarrollo actual, actualizar la migración original de esa tabla. Para una base existente, preparar el SQL incremental que conserva sus registros y aplicarlo antes del despliegue que lee la columna. [Migraciones del CRM](estandar-programacion-crm/references/backend-y-modulos.md#servicios-migraciones-y-exportaciones)
- Verificar los cambios de componentes compartidos en escritorio y móvil. Para filtros, comprobar la URL, su valor activo, los estados vacíos y la paginación. Para cambios de dominio, probar el catálogo central y el de una agencia.
- Actualizar el documento del módulo cuando cambie su funcionamiento. Los lineamientos de legibilidad y los ejemplos visuales están en la [guía de vistas Blade](estandar-vistas.md).
