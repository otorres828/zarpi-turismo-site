# Parada — Laravel 13 + Livewire 4

Aplicación migrada desde el proyecto React Router original situado en la carpeta superior. El original y sus cambios locales se conservan intactos. Todas las páginas web son componentes de página completa de Livewire 4; no se usa React, Next.js ni Inertia en esta aplicación.

Versiones instaladas: Laravel **13.31.0**, Livewire **4.4.4**, Tailwind **3.4.19**. Los archivos de bloqueo fijan las dependencias. Tailwind conserva la paleta, clases, imágenes y estilos del original.

## Inicio en este equipo

Desde esta carpeta, ejecutar en PowerShell:

```powershell
.\start.ps1
```

Abrir http://127.0.0.1:8093. El script usa el PHP 8.3 instalado en Laragon, habilita SQLite para ese proceso y prepara las tablas sin modificar la configuración global de PHP. Puede elegirse otro puerto con `-Port 8094` o un ejecutable PHP con `-PhpBinary`.

En Laragon, el directorio público del sitio debe apuntar a **laravel-app/public**, con PHP 8.3 o superior. Habilitar `pdo_sqlite` en ese PHP, o configurar MySQL en `.env` y ejecutar las migraciones. Nunca servir la raíz de Laravel.

## Instalación en otro equipo

Requisitos: PHP >= 8.3 con las extensiones habituales de Laravel y PDO SQLite, Composer 2, Node.js 22.12 o superior (o Node 20.19).

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm ci
npm run build
php artisan serve
```

Crear `database/database.sqlite` si no existe antes de migrar. En desarrollo, ejecutar `npm run dev` en otra terminal si se desea recompilación automática. El Node 21 que trae este equipo no cumple el rango oficial de Vite; se recomienda cambiarlo a Node 22 LTS.

## Rutas preservadas

| URL | Componente Livewire |
| --- | --- |
| `/` | Home |
| `/resultados` | Results |
| `/viaje` | TripDetail |
| `/consultar-viaje` | Lookup |
| `/checkout/exito` | Ticket |
| `/checkout/pasajeros` | Passengers |
| `/checkout/pagar` | Checkout |
| `/checkout/por-confirmar` | Pending |
| `/iniciar-sesion` | Login |
| `/registrarse` | Register |
| `/promociones` | Promotions |
| `/ayuda` | Help |
| `/ayuda/categorias` | Categories |
| `/ayuda/categoria` | Category |
| `/ayuda/articulo/{id}` | Article |
| `/ayuda2` | HelpAlternative |

Las rutas están en `routes/web.php`, los componentes en `app/Livewire` y las vistas en `resources/views/livewire`. Los encabezados y el pie conservan las variantes originales. Livewire incluye Alpine; no debe cargarse una segunda instancia.

## Funcionamiento y alcance

- Búsqueda con origen/destino dependientes y validación de fecha. Los filtros por precio, horario, tipo de bus y orden actualizan los resultados mediante Livewire y conservan sus parámetros en la URL.
- Selección de viaje, mapa Leaflet, datos de hasta cinco pasajeros, validación y persistencia en sesión. La tarifa se obtiene del catálogo del servidor, nunca de un importe enviado por el navegador.
- Registro, inicio y cierre de sesión mediante la autenticación de Laravel. Contraseñas cifradas por hash y limitación de intentos de acceso y consulta de reservas.
- Reservas de demostración almacenadas en SQLite; los datos de pasajeros se cifran en la base de datos. Una referencia de seis dígitos guarda una reserva pendiente y un código aleatorio. Repetir el envío no duplica la reserva. La consulta exige código y fecha.
- No hay conexión bancaria, inventario real, confirmación automática, correo transaccional, emisión de QR ni PDF válido. No realizar transferencias a los datos de ejemplo. `/checkout/exito` requiere una reserva confirmada; una pendiente vuelve a `/checkout/por-confirmar`.
- El catálogo, precios, equivalencias en bolívares, promociones y artículos provienen de las maquetas originales. Son datos de ejemplo; las promociones no se aplican a una compra real. Google, cupones y otras funciones sin servicio conectado muestran un mensaje de disponibilidad. Algunos enlaces institucionales siguen siendo marcadores del original porque no tienen rutas ni contenido suministrados.
- Se conservan los recursos gráficos externos originales y Google Fonts; el mapa usa OpenStreetMap. Requieren conexión a Internet.

## Verificación

```sh
php vendor/phpunit/phpunit/phpunit --testdox
npm run build
php artisan view:cache
```

En este equipo, para las pruebas con SQLite:

```powershell
& C:\laragon\bin\php\php-8.3.0-nts-Win32-vs16-x64\php.exe -d extension=pdo_sqlite vendor/phpunit/phpunit/phpunit --testdox
```

La batería prueba las 16 páginas, fechas y destinos inválidos, filtros, pasajeros, registro y acceso, consultas, estado pendiente e idempotencia de la reserva. Usa una base SQLite en memoria y no altera las reservas locales.

Referencias oficiales: [Laravel 13](https://laravel.com/docs/13.x/releases), [Livewire 4](https://livewire.laravel.com/docs/4.x/installation).
