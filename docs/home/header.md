# Cabeceras y navegación

`resources/views/layouts/home.blade.php` selecciona el header usando `$agenciaDominio`, preparado por `HomeLayoutComposer` a partir de `TiendaAgencia::datos()`:

- Sin tienda: `<x-home.header />`, con logo Zarpi, enlaces Destinos, Agencias, guía y reservas, y accesos de cuenta.
- Con tienda: `<x-agencias.header :agencia="..." />`, con identidad de agencia y enlaces a salidas, destinos, Cómo elegir tu viaje, reservas y cuenta.

La cabecera se imprime en el layout, no repetida en cada página. Ambas cabeceras usan el mismo componente `<x-home.mobile-nav />`: Inicio, Destinos, Mi reserva/Mis reservas, Ayuda y Cuenta. Comparten diseño, iconos y estado activo. Los enlaces mantienen el dominio de la petición; ya no hay un menú móvil independiente para agencias. Los enlaces usan rutas y `wire:navigate`.

Login y registro utilizan `layouts.auth` y `<x-auth.header />`: una copia independiente solo con el logo y enlace al inicio, sin menú ni botones de cuenta. El logo y nombre se toman del contexto de agencia cuando existe, con respaldo de Zarpi.

Los estilos compartidos están en `resources/css/home.css` y `resources/css/cabecera.css`, importados desde `app.css`. Conservar las clases de tamaño de imagen para no mostrar el archivo a su resolución original.

En autenticación, el contenedor del contenido es una columna flex y la cuadrícula de login o registro usa `flex-1`. Así la imagen llena el espacio restante bajo el header sin restar una altura fija al viewport ni dejar una franja blanca al pie.

Las cabeceras de Zarpi y agencia comparten las reglas de `cabecera.css`: altura de 76 px, navegación alineada a la derecha, estado activo con subrayado naranja y perfil con icono y botón. En tablet, los enlaces pasan a una segunda fila; en móvil se utiliza la barra inferior compartida. El logo de agencia mantiene su proporción con una altura máxima de 64 px (50 px en móvil).
