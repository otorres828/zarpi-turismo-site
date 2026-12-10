# Zarpi Travel — sitio turístico

Aplicación Laravel y Livewire para el catálogo general de Zarpi y las tiendas de agencias. Una misma ruta muestra datos de todas las agencias o de una agencia concreta según el dominio recibido. El recorrido con archivos, variables y líneas está en [Dominios](docs/logica/dominios.md).

## Tecnologías y requisitos

`composer.json` requiere PHP `^8.5`, Laravel `^13.17` y Livewire `^4.0`; los lockfiles fijan las versiones instaladas. El frontend usa Tailwind 3, Alpine incluido en Livewire y Vite 7. No cargar una segunda instancia de Alpine. Usar una versión de Node compatible con los engines de Vite en `package-lock.json`.

## Preparación

```sh
composer install
cp .env.example .env
php artisan key:generate
npm ci
npm run build
```

Configurar la conexión a una base con el esquema turístico existente: agencias, destinos, paquetes, programaciones, ofertas, usuarios, viajeros y reservas. La migración de este repositorio crea `agencia_viajero`; **no crea todo el catálogo desde una base vacía**.

```sh
php artisan migrate
php artisan serve
```

`npm run dev` permite recompilar recursos durante el desarrollo. El directorio público del servidor es `public/`, no la raíz del proyecto. No regenerar `APP_KEY` ni cambiar la clave de datos personales en una base existente: hay columnas cifradas y hashes dependientes de esas claves.

## Dominios y entorno

- `APP_URL`: URL principal del sitio general.
- `PLATFORM_HOSTS`: aliases adicionales del catálogo general, separados por comas y sin protocolo.
- `agencias.dominio`: hostname exacto de cada tienda, por ejemplo `beachcamp.zarpitravel.com`.
- `LIVEWIRE_ALLOWED_ORIGINS`: orígenes completos permitidos para las acciones Livewire del sitio general.
- `CATALOGO_MEDIA_URL`: base de las imágenes del catálogo.
- `CMS_URL`: configuración conservada para recursos y servicios HTTP heredados; home, resultados y detalle turístico consultan la base de datos.

El DNS y el dominio conectado en Cloud deben coincidir con el hostname guardado en la base del entorno. Los cambios locales no se transfieren a la base de producción mediante un despliegue de código.

## Rutas principales

| URL | Nombre | Componente |
| --- | --- | --- |
| `/` | `home` | `Home` |
| `/destinos` | `destinos.index` | `Catalogos\Destinos` |
| `/resultados` | `resultados` | `Viajes\Resultados` |
| `/programaciones/{programacion_id}?opcion={oferta_id}` | `programaciones.show` | `Viajes\DetalleViaje` |
| `/agencias` | `agencias.index` | `Catalogos\Agencias` |
| `/agencias/{agencia_slug}` | `agencias.show` | `Agencias\HomeAgencia` |
| `/iniciar-sesion` y `/registrarse` | `login` y `register` | `Auth\Login` y `Auth\Register` |
| `/cuenta` | `cuenta.index` | `Perfil\Inicio` |
| `/cuenta/mi-perfil` | `perfil` | `Perfil\Perfil` |
| `/cuenta/mi-perfil/correo` y `/cuenta/mi-perfil/clave` | `perfil.correo` y `perfil.clave` | `Perfil\Credenciales` |
| `/cuenta/mis-viajeros` | `mis-viajeros.index` | `Perfil\MisViajeros` |
| `/cuenta/mis-reservas` | `mis-reservas.index` | `Perfil\MisReservas` |
| `/cuenta/mis-reservas/{reserva}` | `mis-reservas.show` | `Perfil\DetalleReserva` |

Las rutas están en `routes/web.php` y `routes/agencias.php`. Cuenta requiere `auth:web`. El cierre de sesión usa `Auth\CerrarSesion`, sin una ruta POST propia. Las páginas informativas y legales se enumeran en [Arquitectura](docs/arquitectura/clases.md).

## Alcance actual

El sitio consulta ofertas publicadas, filtra resultados, permite seleccionar ofertas provisionalmente en sesión, autentica usuarios, mantiene viajeros y permite consultar reservas existentes. La tienda limita los datos a la agencia del dominio y al usuario cuando son privados.

El checkout turístico de creación de reservas y reporte de pagos no está conectado a las rutas actuales. Permanecen servicios y vistas de una implementación anterior; su presencia no demuestra que se pueda completar una compra. Ver [Detalle de programación](docs/modulos/viajes/detalle-programacion.md) y [servicios conservados](docs/servicios/README.md).

## Verificación

```sh
php vendor/phpunit/phpunit/phpunit tests/Feature/TiendaAgenciaTest.php
```

La suite usa SQLite en memoria y prueba dominios, filtros, aislamiento, autenticación, cuenta y la ruta única de detalle. No modifica datos reales ni prueba una compra completa. `npm run build` verifica recursos cuando se modifican estilos o JavaScript. No se presenta la compilación de todas las vistas heredadas como validación del checkout.

[Índice de documentación](docs/README.md).
