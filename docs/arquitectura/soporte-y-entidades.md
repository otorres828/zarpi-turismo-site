# Arquitectura: soporte, datos y contexto de agencia

El sitio es una aplicación compartida entre Zarpi y las tiendas. [Dominios](../logica/dominios.md) explica el recorrido completo de `/destinos`; [Clases](clases.md) enumera las pantallas registradas.

## Responsabilidades

| Pieza | Responsabilidad |
| --- | --- |
| DNS y dominio conectado en Cloud | Llevar la petición al entorno correcto y atender HTTPS |
| `ResolveAgenciaDomain` | Leer `$host`, reconocer Zarpi o consultar `agencias.dominio` y guardar `tienda_agencia` |
| `TiendaAgencia` | Leer datos e ID de esa petición, y comprobar una agencia explícita |
| `HomeService` y `OfertaPublica` | Aplicar el contexto a las consultas del catálogo |
| Relaciones de `User` y `Viajero::deTienda()` | Aplicar propiedad y agencia a datos privados |
| `ConTienda` | Rechazar estado Livewire reutilizado en un contexto de tienda distinto |
| `VerifyLivewireOrigin` | Validar el origen HTTP de una acción Livewire |
| Componentes Livewire | Coordinar carga, validación, acciones y render |
| Blade y Alpine | Presentar datos, navegación y controles locales |

No se selecciona una conexión distinta por agencia. Todas las consultas usan la conexión configurada del entorno. Tampoco hay una redirección oculta de una URL corta a una ruta con ID de agencia.

## Datos del catálogo

`Home` consulta categorías, ofertas, destinos y agencias reales en la base. En una tienda, `HomeService::agencia()` arma la identidad, banners, próximas salidas y destinos valorados. `Resultados` usa `OfertaPublica::searchStore()` y el detalle usa `CotizacionService` sobre `OfertaPublica::detalle()`.

`OfertaPublica::publicadas()` exige estados activos, salida futura y ventas habilitadas. Comprueba que los paquetes principal y ofertado correspondan a la agencia del destino; añade el dominio cuando hay una tienda. La disponibilidad retenida se consulta para el detalle y para próximas salidas de agencia; el listado general de ofertas no equivale a una confirmación de compra.

`ImagenCatalogo` forma URLs con carpeta, agencia y nombre de archivo. Usa `catalogo.media_url`, permite URLs HTTP/HTTPS completas y descarta nombres que representan rutas arbitrarias.

## Cuenta y aislamiento

El guard `web` autentica `User`. Las rutas de cuenta usan `auth:web`. Los viajeros se obtienen desde la relación del usuario y se filtran por su origen: `agencia_id` nulo en Zarpi o el ID de la tienda actual. Una reserva histórica no cambia ese origen. Las reservas parten de la relación del usuario y añaden agencia cuando corresponde. El comprobante vuelve a consultar la propiedad en cada render.

`PersonalData` normaliza documento y teléfono y crea hashes HMAC para búsquedas; los casts de los modelos cifran los valores sensibles. Cambiar claves de cifrado o hash no es parte de un cambio de dominio.

## Sesión y estado provisional

`SeleccionSalida` recupera cantidades por programación desde `turismo.selecciones.{id}`, conserva solo ofertas del detalle y prepara líneas de resumen en centavos. No crea reservas, bloquea cupos ni confirma pagos. `url.intended` conserva la salida y oferta para regresar tras autenticarse.

`TiendaAgencia` lee el contexto de la petición, no la sesión. Las credenciales de usuario pueden ser las mismas entre tiendas, pero eso no significa una sesión compartida automáticamente entre dominios.

## Limitadores y autenticación

`ActionRateLimiter::identity()` identifica la cuenta autenticada o la IP de invitado. `AppServiceProvider` lee los límites de `config/security.php` y los aplica al endpoint POST de Livewire. El primer exceso bloquea Livewire durante 24 horas para la IP o identidad que alcanzó el límite. La caché conserva el vencimiento original y `Retry-After` indica cuántos segundos faltan. Los intentos durante ese plazo reciben HTTP 429.

`AppServiceProvider` también registra el limitador `web-get`. El login y registro mantienen sus propios límites. `UpdateSessionOnAuth` solo asocia sesiones de base de datos cuando su esquema tiene las columnas previstas.

## Integración heredada y pendiente

Los servicios HTTP de reserva, pasajeros y cupones siguen en el repositorio, pero las rutas de checkout antiguas no están registradas. El botón de continuación del resumen turístico está comentado y la rama de viajeros referencia un componente inexistente. La selección de ofertas funciona como borrador; el pago turístico completo no está implementado.

La suite actual es `tests/Feature/TiendaAgenciaTest.php`. No se conservan las antiguas pruebas de terminales, checkout o cupones que citaba la documentación anterior; no se atribuye cobertura actual a esos nombres.

La [revisión de métodos de modelos](limpieza-modelos.md) documenta los métodos sin consumidores eliminados y las relaciones, accesores y hooks que siguen siendo necesarios.
