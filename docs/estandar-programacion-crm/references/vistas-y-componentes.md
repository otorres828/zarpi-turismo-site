# Vistas, componentes y presentación

## Espaciado e indentación

Aplicar `.editorconfig` con cuatro espacios, UTF-8 y LF.

- Dejar una línea en blanco después de abrir y antes de cerrar contenedores como `div`, `aside`, `header`, `section` y `form`. Separar también los bloques hermanos.
- Dejar una línea en blanco antes y después de los componentes, los controles de formulario y las directivas de control de flujo Blade que estén en su propia línea. Esto incluye `input`, `button`, `select`, `label`, `textarea`, `@if`, `@else`, `@endif` y bucles.
- Los componentes Blade y Livewire con cero o un atributo van en una sola línea. Con dos o más, escribir un atributo por línea, indentar cuatro espacios adicionales y alinear `/>` o `>` con la etiqueta de apertura. Los atributos sin valor, como `wire:loading.delay.short`, también cuentan.
- En el CRM, las aperturas de `x-form.text-input` y `x-form.*button` pueden mantenerse en una línea. Dentro de tablas, las aperturas de componentes también pueden mantenerse en una línea. En `<th>` conservar juntos el texto, el componente de ordenación y el cierre. El resto de la vista conserva la separación entre bloques.

Ejemplo de composición de un detalle de reserva.

```blade
<div class="card-body">

    @if ($reserva)

        <x-reservas.paquetes
            :$reserva
            :mostrar-condiciones="false"
        />

    @endif

</div>
```

## Estructura de una pantalla

1. Comentario Blade en español con el propósito de la pantalla y los componentes directos que utiliza.
2. `@section('title', ...)` y un elemento raíz.
3. `x-list.heading` para el título. En alta, edición y detalle, integrar «Volver al listado» en el slot de botones.
4. Filtros, formulario o detalle. Extraer las tablas y bloques descriptivos grandes a componentes del módulo con `@props` explícitos.
5. Paginación y loader cuando correspondan. Usar `@script` si hay interacción Alpine local.

Generar URLs con `route()` y conservar el uso de `wire:navigate` para la navegación interna. Pasar los datos y permisos desde la clase al componente. Las acciones visibles se deciden con los permisos ya calculados en el backend.

## Listados y tablas

- Usar `x-list.actions` para colocar el buscador y «Nuevo» en la misma fila. Si hay un solo select, va en el slot `group`. Con varios filtros, usar el grid del CRM y apilarlo en móvil. Excel queda a la derecha, alineado con los controles.
- Reutilizar `x-list.table`, `x-list.sortable-button` y los botones de acciones existentes. Usar `wire:key` estable y `@forelse` con `colspan` correcto en el estado vacío. Alinear acciones e importes según el patrón del módulo.
- Paginar con `WithPagination` y el paginador de Laravel. Mantener los filtros y nombres de paginador independientes en detalles con más de una tabla.
- En el detalle de una reserva, los importes provienen de los datos contratados y del servicio o modelo responsable. Reutilizar los componentes monetarios y de QR del módulo.

## Formularios

- Reutilizar los controles del proyecto. Para fechas, `x-form.date-input` muestra `dd/mm/aaaa` y conserva `Y-m-d` en Livewire. Mantener valores y límites `min` y `max` en ISO para el servidor.
- Mantener la separación entre etiquetas, controles, componentes y bloques de validación. «Volver al listado» se muestra en las vistas de alta y edición.

## Referencias del CRM

- Listado, búsqueda, permisos y paginación en `resources/views/livewire/agencias/paquetes/list-paquete.blade.php`.
- Alta y edición con campos de plantilla y validación en `resources/views/livewire/agencias/paquetes/save-paquete.blade.php`.
- Detalle por secciones y componentes compartidos en `resources/views/livewire/agencias/reservas/detail-reserva.blade.php` y `resources/views/components/reservas/paquetes.blade.php`.
- Controles de ordenación y acciones en `resources/views/components/list`.
