# Dominios de Zarpi y tiendas de agencias

Revisado contra el código el 9 de diciembre de 2026. Las líneas enlazadas corresponden a esta revisión; si el archivo cambia, buscar también el método indicado.

## Una aplicación con varias entradas

Zarpi y las tiendas usan la misma aplicación Laravel, las mismas rutas y la base de datos configurada en ese entorno. El dominio determina si se consulta el catálogo general o el de una agencia.

| Dirección de ejemplo | Contexto | `TiendaAgencia::id()` |
| --- | --- | --- |
| `https://zarpitravel.com/destinos` | Catálogo general | `null` |
| `https://beachcamp.zarpitravel.com/destinos` | BeachCamp, si es la agencia 1 | `1` |

Los IDs y destinos son ejemplos. La asociación real depende de `agencias` en la base de cada entorno. Cambiar la base local no modifica la de producción. El middleware no cambia la URL: selecciona el contexto para las consultas.

## Tres configuraciones que deben coincidir

1. **DNS:** dirige el dominio al alojamiento. Copiar los valores indicados por Cloud; no hay una IP de alojamiento codificada en Laravel.
2. **Dominio conectado en Laravel Cloud:** permite que ese entorno atienda el hostname y su certificado HTTPS.
3. **Base de datos:** `agencias.dominio` identifica a qué agencia pertenece ese hostname.

Para BeachCamp se guarda exactamente `beachcamp.zarpitravel.com`, sin `https://`, puerto, ruta ni barra final. El nombre anterior `beachcamp.zarpitrave.com`, sin la l de travel, no coincide. Los aliases www tampoco se resuelven automáticamente.

Un dominio desconocido o un recurso ajeno a la tienda devuelve 404. Si el dominio pertenece a una agencia inactiva o bloqueada por cobranza, muestra una pantalla de mantenimiento con HTTP 503.

## Recorrido de /destinos, archivo por archivo

### 1. Registrar el middleware

Archivo: [bootstrap/app.php:17](../../bootstrap/app.php#L17).

```php
$middleware->web(append: [ResolveAgenciaDomain::class]);
```

`$middleware` configura el grupo `web`. Cada petición de página y actualización Livewire que usa ese grupo pasa por `ResolveAgenciaDomain`.

### 2. Leer el dominio en $host

Archivo: [app/Http/Middleware/ResolveAgenciaDomain.php:20](../../app/Http/Middleware/ResolveAgenciaDomain.php#L20).

```php
$host = strtolower(rtrim($request->getHost(), '.'));
```

Al visitar `https://beachcamp.zarpitravel.com/destinos`:

- `$request` es la petición HTTP actual.
- `$host` contiene `beachcamp.zarpitravel.com`, sin protocolo, puerto ni `/destinos`.
- `$next` permite continuar con el procesamiento de esa petición.

Se normalizan mayúsculas y punto final. También se elimina el atributo `tienda_agencia` antes de resolver, para partir de un contexto vacío.

### 3. Reconocer el sitio general de Zarpi

Archivos: [config/tiendas.php:7](../../config/tiendas.php#L7) y [app/Http/Middleware/ResolveAgenciaDomain.php:25](../../app/Http/Middleware/ResolveAgenciaDomain.php#L25).

```php
if (in_array($host, config('tiendas.platform_hosts'), true)) {
    return $next($request);
}
```

`tiendas.platform_hosts` es una configuración construida con el host de `APP_URL`, `localhost`, `127.0.0.1` y los hosts adicionales de `PLATFORM_HOSTS`, separados por comas.

```dotenv
APP_URL=https://zarpitravel.com
PLATFORM_HOSTS=www.zarpitravel.com
```

Este ejemplo genera la lista `zarpitravel.com`, `localhost`, `127.0.0.1`, `www.zarpitravel.com`. Las funciones del archivo convierten a minúsculas, recortan espacios, quitan entradas vacías y duplicados y reindexan la lista.

Si `$host` está en esa lista, continúa sin seleccionar una agencia: `id()` será `null`. **No añadir dominios de agencias a PLATFORM_HOSTS**, porque se tratarían como catálogo general. Si se usa la URL `*.laravel.cloud` del entorno para el catálogo general, su hostname debe estar reconocido también.

### 4. Buscar la agencia y guardarla en $agencia

Archivo: [app/Http/Middleware/ResolveAgenciaDomain.php:31](../../app/Http/Middleware/ResolveAgenciaDomain.php#L31).

```php
$agencia = Agencia::searchHost($host);
abort_unless($agencia, 404);
```

`$agencia` es el registro de `agencias` cuyo dominio coincide con `$host`. `searchHost()` recupera también `estatus` y `bloqueada_por_cobranza_at`, para distinguir un dominio desconocido de una tienda suspendida.

Si `estatus !== 1` o `bloqueada_por_cobranza_at !== null`, el middleware devuelve `resources/views/agencias/mantenimiento.blade.php` con HTTP **503**, `Retry-After: 300` y caché desactivada. La pantalla muestra nombre y logo de la agencia, sin publicar el motivo del bloqueo. Es independiente del layout de compra y detiene las rutas y actualizaciones Livewire antes de ejecutar sus acciones. Al reactivar la agencia y retirar el bloqueo, la siguiente petición vuelve a funcionar sin cambiar DNS ni rutas.

### 5. Guardar tienda_agencia dentro de la petición

Archivo: [app/Http/Middleware/ResolveAgenciaDomain.php:39](../../app/Http/Middleware/ResolveAgenciaDomain.php#L39).

```php
$logo = ImagenCatalogo::url('logos', $agencia->id, $agencia->logo);
$request->attributes->set('tienda_agencia', [
    'id' => (int) $agencia->id,
    'nombre' => $agencia->nombre,
    'logo_url' => $logo,
    'logo_header_url' => ImagenCatalogo::url('logos', $agencia->id, $agencia->logo_header) ?? $logo,
    'logo_footer_url' => ImagenCatalogo::url('logos', $agencia->id, $agencia->logo_footer) ?? $logo,
    'favicon_url' => ImagenCatalogo::url('logos', $agencia->id, $agencia->favicon),
    'telefono_publico' => $agencia->telefono_publico,
    'colores_sidebar' => $agencia->colores_sidebar,
]);
```

El nombre exacto es **`tienda_agencia`**. Es un atributo interno de `$request`; no es una variable global, cookie, dato de sesión ni parámetro tomado del navegador. Solo pertenece a la petición actual.

### 6. Leerlo con TiendaAgencia::datos() e id()

Archivo: [app/Support/TiendaAgencia.php:13](../../app/Support/TiendaAgencia.php#L13) y [app/Support/TiendaAgencia.php:19](../../app/Support/TiendaAgencia.php#L19).

```php
public static function datos(): ?array
{
    return request()->attributes->get('tienda_agencia');
}

public static function id(): ?int
{
    return self::datos()['id'] ?? null;
}
```

`datos()` recupera el arreglo; `id()` devuelve su ID o `null`. No realizan otra consulta SQL. El contexto no filtra automáticamente todas las tablas: las consultas deben usarlo donde corresponde.

### 7. Cargar la ruta y el componente Destinos

Archivo: [routes/web.php:62](../../routes/web.php#L62).

```php
Route::livewire('/destinos', Destinos::class)->name('destinos.index');
```

Ambos dominios utilizan la misma ruta y `App\Livewire\Catalogos\Destinos`.

Archivo: [app/Livewire/Catalogos/Destinos.php:17](../../app/Livewire/Catalogos/Destinos.php#L17).

```php
public function mount(HomeService $catalogo): void
{
    $this->destinos = $catalogo->destinos();
}
```

`$catalogo` es la instancia inyectada de `HomeService`. `$this->destinos` es la propiedad del componente que recibirá el arreglo de destinos.

### 8. Limitar la consulta en HomeService

Archivos: [app/Services/HomeService.php:17](../../app/Services/HomeService.php#L17) y [app/Services/HomeService.php:36](../../app/Services/HomeService.php#L36).

```php
return DB::table('agencias')
    ->when(TiendaAgencia::id() !== null,
        fn ($query) => $query->where('agencias.id', TiendaAgencia::id()))
    ->where('agencias.estatus', 1)
    ->whereNull('agencias.bloqueada_por_cobranza_at');
```

`agenciasPublicas()` prepara la consulta base. `$query` es el constructor de consulta que recibe el callback de `when`.

- En Zarpi, `id()` devuelve `null`: no añade una condición por una agencia concreta.
- En BeachCamp, `id()` devuelve `1`: añade `WHERE agencias.id = 1`.

El método `destinos()` usa esa consulta:

```php
$consulta = $this->agenciasPublicas()
    ->join('destinos', 'destinos.agencia_id', '=', 'agencias.id')
    ->where('destinos.estatus', 1);
```

`$consulta` es el constructor de la consulta de destinos. El `join` conecta `destinos.agencia_id` con `agencias.id`, trasladando el filtro de agencia a los destinos. El método ordena por nombre e ID y transforma los registros en arreglos para la pantalla.

Este catálogo exige destino activo, pero no que tenga una salida publicada. Las opciones de filtros de resultados, en cambio, salen de las ofertas publicadas.

### 9. Pintar el listado ya filtrado

Archivo: [resources/views/livewire/catalogos/destinos.blade.php:15](../../resources/views/livewire/catalogos/destinos.blade.php#L15).

```blade
@forelse ($destinos as $destino)
    {{ $destino['nombre'] }}
@empty
    <p>No hay destinos disponibles.</p>
@endforelse
```

`$destinos` corresponde a `$this->destinos`. `$destino` es cada elemento del recorrido. La vista recibe los datos ya filtrados.

| Destinos de ejemplo | agencia_id |
| --- | --- |
| Mochima y Los Roques | 1 |
| Mérida | 2 |

Zarpi muestra los tres si sus registros y agencias cumplen las condiciones. El dominio de BeachCamp muestra Mochima y Los Roques.

## Restricciones en las otras pantallas

| Datos | Consulta que usa el contexto |
| --- | --- |
| Agencias y destinos | `HomeService::agenciasPublicas()` añade `agencias.id` |
| Ofertas y detalle | `OfertaPublica::publicadas()` añade `agencias.id`, además de sus reglas de publicación |
| Viajeros | `Viajero::deTienda()`, partiendo de `$usuario->viajeros()`, filtra `viajeros.agencia_id IS NULL` en Zarpi o `viajeros.agencia_id = TiendaAgencia::id()` en una agencia. Las reservas no modifican el origen |
| Reservas y detalle | `MisReservas::render()` y `DetalleReserva::render()` parten de la relación del usuario y añaden `reservas.agencia_id` |

No existe un scope global para todos los modelos. Una consulta nueva debe usar la base correspondiente. `TiendaAgencia::comprobar($agenciaId)` rechaza otra agencia dentro de una tienda; en Zarpi permite consultar agencias distintas.

## Rutas y navegación

`routes/web.php` incluye `routes/agencias.php` dentro del grupo web. El archivo separado no añade un prefijo por sí mismo.

La portada de agencia usa `/agencias/{agencia_slug}`, por ejemplo `/agencias/beachcamp`. `HomeAgencia` recibe `$agencia_slug` y `HomeService::idPorSlug()` lo busca en `agencias.slug`, dentro de la consulta de agencias publicadas y del contexto permitido. El ID resuelto sigue usándose internamente en las relaciones; el slug solo identifica la URL pública. Un slug desconocido o de otra agencia en una tienda devuelve 404. Las antiguas URLs numéricas como `/agencias/1` ya no se resuelven por ID.

Hay una sola ruta de detalle: `/programaciones/{programacion_id}?opcion={oferta_id}`, nombre `programaciones.show`, compartida entre Zarpi y tiendas. La antigua ruta `/agencias/{agencia_id}/programaciones/...` se eliminó y no redirige a la nueva.

En Zarpi, la salida consultada proporciona la agencia. En BeachCamp la consulta exige además que pertenezca a la tienda. `opcion` identifica `programacion_paquetes.id`, no `paquetes.id`: una opción de otra salida o agencia devuelve 404. Los enlaces `route()` se generan con el dominio de la petición web.

## Protección en Livewire

Archivos: [app/Livewire/Concerns/ConTienda.php:12](../../app/Livewire/Concerns/ConTienda.php#L12) y [app/Http/Middleware/VerifyLivewireOrigin.php:14](../../app/Http/Middleware/VerifyLivewireOrigin.php#L14).

- `ResolveAgenciaDomain` resuelve otra vez el dominio en el POST de actualización.
- `mountConTienda()` conserva `$this->tiendaOrigenId` como propiedad `#[Locked]`: null en Zarpi o el ID de la tienda.
- `hydrateConTienda()` compara ese valor con `TiendaAgencia::id()`. Reutilizar el estado de otro contexto devuelve 404.
- `VerifyLivewireOrigin` verifica `$origin`, `$referer`, `$source`, `$requestOrigin` y `$allowedOrigins`. En una tienda solo acepta su propio origen completo, con protocolo y puerto; en Zarpi utiliza `LIVEWIRE_ALLOWED_ORIGINS`.

`PLATFORM_HOSTS` contiene hostnames del catálogo general. `LIVEWIRE_ALLOWED_ORIGINS` contiene orígenes completos permitidos para las acciones de Zarpi. Ninguna sustituye a `agencias.dominio` ni a la autorización por usuario.

## Cuenta y regreso después del login

La cuenta usa el mismo modelo `User` y guard `web`. Zarpi muestra las reservas permitidas del usuario de todas las agencias; la tienda limita sus reservas a esa agencia. Usar las mismas credenciales no comparte automáticamente las cookies: la sesión depende de su configuración y los dominios independientes no comparten cookies.

El detalle guarda su URL con `opcion` en `session('url.intended')`. Login y registro usan `redirectIntended()` para regresar allí, o al home si no hay destino pendiente. Este regreso sí es una redirección; el middleware de dominios no lo es.

El componente `<livewire:auth.cerrar-sesion />` invalida la sesión, renueva el token CSRF y vuelve al home del dominio actual. La ruta POST `/cerrar-sesion` ya no existe.

## Pruebas y límites

`tests/Feature/TiendaAgenciaTest.php` prueba con dos agencias y SQLite en memoria: home, destinos, filtros, ofertas ajenas, hosts desconocidos y bloqueados, propiedad de viajeros y reservas, asociaciones, regreso tras login y registro, estado Livewire entre dominios, cierre de sesión y ruta única del detalle.

Seleccionar ofertas en sesión no crea una reserva ni confirma pagos. El checkout turístico sigue pendiente: ver [detalle de programación](../modulos/viajes/detalle-programacion.md).

## Solicitudes a rutas PHP

Las solicitudes cuya ruta incluye un segmento con extensión `.php` reciben HTTP 303 hacia `/` del mismo dominio. La redirección aplica a cualquier método y descarta los parámetros. Apache verifica la solicitud original en `public/.htaccess`. Laravel aplica el mismo criterio con el middleware global `RedirectPhpRequests`.
