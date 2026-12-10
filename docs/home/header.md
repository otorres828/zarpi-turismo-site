# Cabeceras y navegación

`resources/views/layouts/home.blade.php` selecciona el header usando `TiendaAgencia::datos()`:

- Sin tienda: `<x-home.header />`, con logo Zarpi, enlaces Destinos, Agencias, guía y reservas, y accesos de cuenta.
- Con tienda: `<x-agencias.header :agencia="..." />`, con identidad de agencia y enlaces a salidas, destinos, reservas y cuenta.

La cabecera se imprime en el layout, no repetida en cada página. Las variantes conservan sus menús móviles: el general incluye Inicio, Destinos, reservas, Ayuda y Cuenta; el de agencia incluye Inicio, Salidas, Destinos y Mis reservas. Los enlaces usan rutas y `wire:navigate`.

Login y registro utilizan `layouts.auth` y `<x-auth.header />`: una copia independiente solo con el logo y enlace al inicio, sin menú ni botones de cuenta. El logo y nombre se toman del contexto de agencia cuando existe, con respaldo de Zarpi.

Los estilos compartidos están en `resources/css/home.css` y `resources/css/cabecera.css`, importados desde `app.css`. Conservar las clases de tamaño de imagen para no mostrar el archivo a su resolución original.

En autenticación, el contenedor del contenido es una columna flex y la cuadrícula de login o registro usa `flex-1`. Así la imagen llena el espacio restante bajo el header sin restar una altura fija al viewport ni dejar una franja blanca al pie.
