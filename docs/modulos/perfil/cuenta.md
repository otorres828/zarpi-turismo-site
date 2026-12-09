# Cuenta del viajero

Todas las rutas de `/cuenta` están bajo `auth:web` y utilizan componentes Livewire con `layouts.home`.

| Ruta | Componente | Función |
| --- | --- | --- |
| `/cuenta` | `Perfil\Inicio` | Menú principal de cuenta |
| `/cuenta/mi-perfil` | `Perfil\Perfil` | Nombre y apellido |
| `/cuenta/mi-perfil/correo` y `/clave` | `Perfil\Credenciales` | Credenciales de la cuenta |
| `/cuenta/mis-viajeros` | `Perfil\MisViajeros` | Agenda privada de viajeros |
| `/cuenta/mis-reservas` | `Perfil\MisReservas` | Historial privado |
| `/cuenta/mis-reservas/{reserva}` | `Perfil\DetalleReserva` | Detalle privado de la reserva |

`Perfil\Inicio` reemplazó a `Route::view('/', 'perfil.inicio')`. Su vista es `livewire.perfil.inicio`, sin envolver manualmente `layouts.home`. `components/perfil/pagina` y `navegacion` comparten la presentación. El cierre de sesión es el componente `Auth\CerrarSesion`.

## Mis viajeros

`MisViajeros::mount()` parte de `$this->usuario()->viajeros()`, llama a `deTienda()`, exige estado activo y ordena por nombre y apellido. En Zarpi muestra los viajeros propios de todas las agencias. En una tienda, `Viajero::scopeDeTienda()` exige:

- Asociación explícita del viajero con la agencia en `agencia_viajero`; o
- Un pasaje de una reserva de esa agencia cuyo usuario coincida con el propietario del viajero.

La propiedad del usuario proviene de su relación, no del scope por sí solo. La edición vuelve a aplicar ambos filtros y devuelve 404 si no encuentra el viajero permitido.

`guardarPasajero()` valida el formulario recibido, guarda identidad y fecha y devuelve `datosDeLista()`. Al crear en una tienda, la transacción crea también la asociación mediante `asociarTienda()`. La migración `2026_12_09_000001_create_agencia_viajero_table.php` define la clave compuesta; los viajeros históricos pueden aparecer por sus pasajes sin una carga manual de asociaciones.

El formulario y el listado local de Alpine están en los componentes de pasajeros. El cifrado del documento y su hash se mantienen en `Viajero` y `PersonalData`. Guardar un viajero no lo añade a una reserva.

## Mis reservas y detalle

`MisReservas::render()` parte de las reservas del usuario, añade `agencia_id` cuando hay tienda, aplica los estados admitidos y pagina de diez en diez por fecha de compra e ID descendentes. Actualmente admite Pagada, Pendiente y Cancelada; no equivale a mostrar todos los estados de la tabla.

`DetalleReserva` guarda `$reservaId` como `#[Locked]` y vuelve a consultar usuario y agencia en cada render. Excluye canceladas y usa `findOrFail`: una reserva ajena, de otra agencia o no disponible devuelve 404. Muestra snapshot, unidades compradas, pasajes, pagos y tipo de cambio de la reserva existente.

No se consultan reservas ajenas por conocer su ID. La lectura del historial no crea ni cancela reservas y no ejecuta los servicios HTTP de checkout.

## Contexto y pruebas

`Inicio`, `MisViajeros`, `MisReservas` y `DetalleReserva` usan `ConTienda` para proteger el contexto del estado Livewire. El dominio es resuelto de nuevo por el middleware en cada actualización.

`TiendaAgenciaTest` cubre autenticación obligatoria, inicio Livewire, pertenencia de reservas, aislamiento y creación de viajeros, relaciones históricas y cierre de sesión en Zarpi y tienda. Ver [Dominios](../../logica/dominios.md).
