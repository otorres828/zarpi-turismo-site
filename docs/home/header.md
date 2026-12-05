# Header y navegación móvil

En escritorio muestra logo enlazado al inicio, Destinos (`#destinos`), Cómo viajar (`#como-viajar`), Mi reserva (`lookup`), Ayuda (`help`), Iniciar sesión (`login`) y Registrarme (`register`). Las opciones usan peso 700. Hasta 1000px se oculta Iniciar sesión del header.

Hasta 640px el header muestra únicamente el logo centrado. Se ocultan las opciones superiores y la cuenta; aparece una barra fija inferior:

| Opción | Destino |
| --- | --- |
| Inicio | Ruta `home` |
| Destinos | Ancla `#destinos` |
| Mi reserva | Ruta `lookup` |
| Ayuda | Ruta `help` |
| Cuenta | Ruta `login` |

Inicio tiene `aria-current="page"` y color naranja. Este estado es fijo: no cambia al desplazarse a Destinos. Los enlaces a páginas usan `wire:navigate`. La barra respeta el área segura inferior y tiene estilos de foco para teclado.

Fuentes: `resources/views/components/home/header.blade.php` y `resources/css/home.css`.
