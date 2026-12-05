# Hero y buscador

Presenta «Explora. Descubre. Vive Venezuela.» y «Tu destino, tu viaje, tu próxima historia.». La última línea del título es naranja.

La imagen local `public/assets/img/home/hero-coast-bus.png` cubre el fondo y tiene prioridad de carga alta. Su texto alternativo la identifica como ilustrativa. Un degradado facilita la lectura y permite ver el paisaje a la derecha.

El panel `#buscar-viaje` contiene «¿A dónde vamos?» y `livewire:components.search-form`: origen, destino, fecha de salida y Buscar pasajes. Los campos incluyen iconos y bordes redondeados. Consultas y validación: [home-search](../logica/home-search.md).

En escritorio aparecen Reserva fácil, Pasaje digital y Viaja por Venezuela. Hasta 640px esa lista y su separador se ocultan; el formulario pasa a una columna y la imagen se adapta a la zona superior. Los beneficios son contenido promocional: el envío todavía no inicia una reserva.

Fuentes: `resources/views/components/home/hero.blade.php`, `resources/views/livewire/search-form.blade.php` y `resources/css/home.css`.
