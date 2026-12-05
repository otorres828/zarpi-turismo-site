# Home

La ruta `/`, llamada `home`, renderiza `App\Livewire\Home`, la vista `livewire.home` y el layout `layouts.home`. Es una página pública.

## Secciones en orden

1. [Header y navegación móvil](header.md).
2. [Hero y buscador](hero.md).
3. [Destinos](destinos.md).
4. [Cómo viajar y banner](banner.md).
5. [Agencias](agencias.md).
6. [Footer](footer.md).

La lógica del buscador se documenta en [home-search](../logica/home-search.md).

## Presentación

`resources/css/home.css` concentra los estilos bajo `.rodando-home`. El layout carga Plus Jakarta Sans, Outfit para el título del hero, Material Symbols, Vite y Livewire. El breakpoint móvil es hasta 640px; hasta 1000px existen ajustes intermedios. Se reserva espacio inferior para la barra móvil y el área segura del dispositivo. Las transiciones se desactivan con preferencia de movimiento reducido.

Fuentes: `routes/web.php`, `app/Livewire/Home.php`, `resources/views/livewire/home.blade.php`, `resources/views/layouts/home.blade.php` y `resources/css/home.css`.
