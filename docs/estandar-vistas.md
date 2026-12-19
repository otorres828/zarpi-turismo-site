# Formato de vistas Blade del sitio

Usa [la vista de Resultados](../resources/views/livewire/viajes/resultados.blade.php) y el [resumen de selección del viaje](../resources/views/components/programaciones/resumen.blade.php) como referencia.

## Formato del código

- Deja una línea en blanco después de abrir y antes de cerrar los contenedores de bloque, como `div`, `aside`, `header`, `section` y `form`. Separa también los bloques hermanos y usa cuatro espacios por nivel.
- Deja una línea en blanco antes y después de cada componente y de los controles de formulario, incluidos `input`, `button`, `select`, `label` y `textarea`. Aplica la misma separación a las directivas de control de flujo de Blade cuando estén en su propia línea.
- Escribe los componentes Blade y Livewire con cero o un atributo en una sola línea.
- Cuando un componente tenga dos o más atributos, escribe un atributo por línea y alinea el cierre con la etiqueta de apertura.

## Componentes y presentación

- Reutilizar los componentes del sitio. El modal de pasajeros es el punto de partida para gestionar los viajeros guardados. La paginación de resultados y reservas comparte el componente correspondiente. [Modal de pasajeros](../resources/views/components/pasajeros/modal.blade.php) · [Paginación](../resources/views/components/paginacion.blade.php)
- Usar el CSS propio de la pantalla para los ajustes locales y comprobar el resultado en escritorio y móvil. En Resultados, la separación entre «Estado de destino» y «Categorías» pertenece al CSS de esa página. [Estilos de Resultados](../resources/css/resultados.css)
- En Resultados, colocar primero el buscador para que quede visible el texto que llega desde el home. Luego van los selectores de origen y destino, cada uno con una sola selección. El origen acota los estados de destino disponibles. Categorías parte colapsada. [Campos de filtros](../resources/views/components/results/campos-catalogo.blade.php)

Para las reglas de acceso, consultas y persistencia, consultar el [estándar de programación del sitio](estandar-programacion-sitio.md).
