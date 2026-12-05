# Cómo viajar y banner

La sección `#como-viajar` explica tres pasos: Encuentra tu ruta, Prepara tu reserva y Reporta tu pago. Menciona datos de pasajeros, pago móvil y pasajes disponibles al confirmar el pago. Son textos explicativos estáticos; esta sección no ejecuta esas operaciones ni define sus reglas de negocio.

Al final hay un banner oscuro: «Venezuela te espera» y «Las mejores historias empiezan en el camino.». Planear mi viaje conduce a `#buscar-viaje`.

En móvil los pasos se apilan y el banner coloca el botón debajo del texto. El banner pertenece a `journey.blade.php`; no tiene un componente separado.

Fuentes: `resources/views/components/home/journey.blade.php` y `resources/css/home.css`.
