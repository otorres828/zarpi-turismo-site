# Clases y rutas del sitio turístico

Revisado el 9 de diciembre de 2026. El registro efectivo está en [web.php](../../routes/web.php) y [agencias.php](../../routes/agencias.php), cargado desde el primero bajo middleware web.

## Pantallas conectadas

| Clase en app/Livewire | Ruta / propósito | Vista |
| --- | --- | --- |
| `Home` | `/`: catálogo general o home de tienda según dominio | `livewire.home` o `livewire.agencias.home-agencia` |
| `Agencias\HomeAgencia` | `/agencias/{agencia_slug}`: home de una agencia permitida | `livewire.agencias.home-agencia` |
| `Catalogos\Agencias` | `/agencias`: catálogo de agencias publicadas | `livewire.catalogos.agencias` |
| `Catalogos\Destinos` | `/destinos`: destinos activos del contexto | `livewire.catalogos.destinos` |
| `Viajes\Resultados` | `/resultados`: ofertas publicadas y filtros | `livewire.viajes.resultados` |
| `Viajes\DetalleViaje` | `/programaciones/{programacion_id}`: detalle y selección de ofertas | `livewire.viajes.detalle` |
| `Auth\Login`, `Auth\Register` | `/iniciar-sesion`, `/registrarse` | `livewire.auth.login`, `livewire.auth.register` |
| `Perfil\Inicio` | `/cuenta`: menú de cuenta | `livewire.perfil.inicio` |
| `Perfil\Perfil` | `/cuenta/mi-perfil`: datos personales | `livewire.perfil.perfil` |
| `Perfil\Credenciales` | `/cuenta/mi-perfil/clave` | `livewire.perfil.credenciales` |
| `Perfil\MisViajeros` | `/cuenta/mis-viajeros`: catálogo privado por contexto | `livewire.perfil.mis-viajeros` |
| `Perfil\MisReservas` | `/cuenta/mis-reservas`: historial privado | `livewire.perfil.mis-reservas` |
| `Perfil\DetalleReserva` | `/cuenta/mis-reservas/{reserva}`: comprobante privado | `livewire.perfil.detalle-reserva` |
| `ComoElegirViaje` | `/como-elegir-tu-viaje` | `livewire.como-elegir-viaje` |
| `Legales\PaginaLegal` | `/sobre-nosotros`, `/terminos-condiciones`, `/politicas-privacidad` | `livewire.legales.pagina` |

`Auth\CerrarSesion` se inserta dentro de la navegación de cuenta y ejecuta una acción Livewire, sin ruta de cierre propia. `Auth\LoginModal`, `Perfil\CuentaMenu` y `Components\Navigation` permanecen como componentes auxiliares; no son nuevas rutas de página.

## Servicios y recursos vigentes

- [HomeService](../../app/Services/HomeService.php): consulta catálogo y home de agencia mediante SQL.
- [CotizacionService](../../app/Services/CotizacionService.php): obtiene el detalle publicado mediante `OfertaPublica`; no consume el antiguo endpoint de tarifas.
- [AutenticacionService](../../app/Services/AutenticacionService.php): autenticación local y salida.
- [OfertaCardResource](../../app/Http/Resources/OfertaCardResource.php), [SalidaCollection](../../app/Http/Resources/SalidaCollection.php) y [DetalleViajeResource](../../app/Http/Resources/DetalleViajeResource.php): formato de tarjetas, salidas y detalle.

[ResultadosService](../../app/Services/ResultadosService.php), [ReservaService](../../app/Services/ReservaService.php), [PasajeroService](../../app/Services/PasajeroService.php), [CuponService](../../app/Services/CuponService.php) y [JwtClienteService](../../app/Services/JwtClienteService.php) existen como integración HTTP heredada. No conforman el checkout turístico conectado: ver [Servicios](../servicios/README.md).

## Modelos usados en catálogo y cuenta

- `OfertaPublica`: consulta de ofertas, salidas, paquetes, categorías, destinos y agencias; no requiere un modelo individual para cada tabla unida.
- `PaqueteCategoria`: catálogo de categorías.
- `BannerDestacado`: promoción principal y activa de una agencia; relación con la oferta publicada y contenido superpuesto a su imagen.
- `User`, `Viajero`: cuentas, relaciones y datos personales.
- `Reserva`, `ReservaPaquete`, `Pasaje`, `PagoReserva`, `TipoCambio`: lectura del historial y comprobantes existentes.
- `ModelHelper`: base y constantes compartidas.

Otros modelos y utilidades heredados permanecen en `app/Models`; este documento no los presenta como funcionalidades conectadas. No existe una limpieza de tablas implícita en el inventario.

## Soporte, middleware y estado

- `ResolveAgenciaDomain`, `TiendaAgencia` y `ConTienda`: contexto por dominio y protección de estado Livewire.
- `VerifyLivewireOrigin`: origen permitido para actualizaciones.
- `ImagenCatalogo`, `SeleccionSalida`, `PersonalData`, `ActionRateLimiter`: imágenes, selección provisional, hashes e identidad del limitador.
- `AppServiceProvider`, `UpdateSessionOnAuth`: endpoint Livewire, limitadores y asociación de sesiones de autenticación.

El funcionamiento de cada pieza está en [Dominios](../logica/dominios.md) y [Soporte y entidades](soporte-y-entidades.md).

## Archivos heredados sin ruta actual

`CategoriaExperiencias`, `PoliticasEmpresa` y `Viajes\ConsultarViaje` conservan clases, pero no tienen rutas de página en los archivos actuales. Las clases `Checkout\PasajerosReserva`, `Checkout\PagoReserva`, `Checkout\PendienteReserva`, `Components\SearchForm`, `Components\PasajerosLista` y `Viajes\DetalleModal` del flujo documentado anteriormente ya no existen.

También quedan vistas de demostración de ayuda, pago y pasajes. Su existencia no registra rutas ni completa una compra. No existe la ruta `trip`, el alias `/home` ni el detalle antiguo bajo `/agencias/{agencia_id}/programaciones/...`.

La revisión de métodos de los 18 modelos, incluidas las llamadas implícitas de Laravel, está en [Limpieza de modelos](limpieza-modelos.md).
