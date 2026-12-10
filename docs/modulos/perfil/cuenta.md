# Cuenta del viajero

Todas las rutas de `/cuenta` están bajo `auth:web` y utilizan componentes Livewire con `layouts.home`.

| Ruta | Componente | Función |
| --- | --- | --- |
| `/cuenta` | `Perfil\Inicio` | Menú principal de cuenta |
| `/cuenta/mi-perfil` | `Perfil\Perfil` | Nombre y apellido |
| `/cuenta/mi-perfil/clave` | `Perfil\Credenciales` | Cambio de contraseña |
| `/cuenta/mis-viajeros` | `Perfil\MisViajeros` | Agenda privada de viajeros |
| `/cuenta/mis-reservas` | `Perfil\MisReservas` | Historial privado |
| `/cuenta/mis-reservas/{reserva}` | `Perfil\DetalleReserva` | Detalle privado de la reserva |

`Perfil\Inicio` reemplazó a `Route::view('/', 'perfil.inicio')`. Su vista es `livewire.perfil.inicio`, sin envolver manualmente `layouts.home`. `components/perfil/pagina` y `navegacion` comparten la presentación. El cierre de sesión es el componente `Auth\CerrarSesion`.

## Mis viajeros

`MisViajeros::mount()` parte de `$this->usuario()->viajeros()`, llama a `deTienda()`, exige estado activo y ordena por nombre y apellido. Cada dominio muestra únicamente los viajeros creados en ese contexto:

- Zarpi: viajeros propios con `viajeros.agencia_id IS NULL`.
- Agencia: viajeros propios con `viajeros.agencia_id = TiendaAgencia::id()`.

Los pasajes y las reservas no amplían la lista ni cambian el origen. Por ejemplo, Ana Paula creada en Zarpi solo aparece allí; María José creada en BeachCamp solo aparece en BeachCamp; CoralBeach no muestra ninguna si no se creó allí.

La propiedad del usuario proviene de su relación, no del scope por sí solo. La edición vuelve a aplicar ambos filtros y devuelve 404 si no encuentra el viajero permitido.

`guardarPasajero()` valida el formulario recibido, guarda identidad y fecha y devuelve `datosDeLista()`. Al crear, asigna `agencia_id` desde `TiendaAgencia::id()` en el servidor: null para Zarpi o el ID de la agencia. El navegador no puede elegir ese valor y la edición no lo cambia. La migración existente se modificó y renombró a `2026_12_09_000001_add_agencia_id_to_viajeros_table.php`: añade la columna nullable con índice a `viajeros`. No se utiliza tabla intermedia. No se ejecuta `fresh` automáticamente.

El formulario y el listado local de Alpine están en los componentes de pasajeros. El cifrado del documento y su hash se mantienen en `Viajero` y `PersonalData`. Guardar un viajero no lo añade a una reserva.

## Mis reservas y detalle

`MisReservas::render()` parte de las reservas del usuario, añade `agencia_id` cuando hay tienda, aplica los estados admitidos y pagina de diez en diez por fecha de compra e ID descendentes. Actualmente admite Pagada, Pendiente y Cancelada; no equivale a mostrar todos los estados de la tabla.

`DetalleReserva` guarda `$reservaId` como `#[Locked]` y vuelve a consultar usuario y agencia en cada render. Excluye canceladas y usa `findOrFail`: una reserva ajena, de otra agencia o no disponible devuelve 404. Muestra snapshot, unidades compradas, pasajes, pagos y tipo de cambio de la reserva existente. Las reservas pagadas de programaciones finalizadas con comentarios habilitados muestran «Calificar viaje» hasta que el titular envía su puntuación. El modal admite una puntuación de 1 a 5, comentario general, incomodidades y sugerencias de mejora. Los guías asignados se pueden valorar individualmente con una opinión positiva o negativa, un comentario y una puntuación opcional de 1 a 5. Cada campo de comentario admite hasta 100 caracteres. Al guardar, el sitio comprueba la reserva y la asignación de los guías, y guarda todo en una sola transacción.

No se consultan reservas ajenas por conocer su ID. La lectura del historial no crea ni cancela reservas y no ejecuta los servicios HTTP de checkout.

## Contexto y pruebas

`Inicio`, `MisViajeros`, `MisReservas` y `DetalleReserva` usan `ConTienda` para proteger el contexto del estado Livewire. El dominio es resuelto de nuevo por el middleware en cada actualización.

`TiendaAgenciaTest` cubre autenticación obligatoria, inicio Livewire, pertenencia de reservas, aislamiento y creación de viajeros, aislamiento por origen aunque existan reservas previas y cierre de sesión en Zarpi y tienda. Ver [Dominios](../../logica/dominios.md).

El correo se muestra como dato de solo lectura en el perfil. No existe la ruta `/cuenta/mi-perfil/correo` ni la acción Livewire `actualizarCorreo`; `Credenciales` permite únicamente cambiar la contraseña.

## Colores por dominio

El layout hereda del contexto de agencia las variables CSS `--cuenta-fondo`, `--cuenta-texto`, `--cuenta-activo` y `--cuenta-texto-activo`, usando `colores_sidebar` del CRM. El saludo y las tarjetas conservan el degradado a 112 grados, desde una variante un 24 % más oscura del fondo hasta el fondo configurado. Textos, bordes y botones acompañan la paleta. La opción activa del menú comparte con Zarpi un fondo azul muy suave y texto oscuro, sin franja naranja ni fondo activo intenso del CRM. Los campos conservan fondo blanco y texto oscuro. En Zarpi no se inyecta esta paleta y se mantiene el diseño original. No hay consultas adicionales para obtener el tema.

En Mis reservas, el filtro de estado seleccionado comparte el degradado y color de texto del saludo de la agencia. Los filtros no seleccionados conservan fondo blanco; en Zarpi se mantiene su estilo predeterminado.
