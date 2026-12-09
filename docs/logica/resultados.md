# Resultados de ofertas turísticas

Ruta `/resultados`, nombre `resultados`, componente `app/Livewire/Viajes/Resultados.php` y vista `resources/views/livewire/viajes/resultados.blade.php`. La página usa `layouts.home` y `ConTienda`.

## Consulta vigente

`mount()` carga las opciones y llama a `applySearch()`. Ese método consulta `OfertaPublica::searchStore()` directamente en la base y transforma los registros con `OfertaCardResource`. No llama a `ResultadosService` ni al endpoint heredado de terminales.

La base `OfertaPublica::publicadas()` une ofertas, programaciones, paquetes, categorías, destinos y agencias. Exige registros publicados, salida futura, agencia sin bloqueo y ventas habilitadas; comprueba coincidencia de agencia de los paquetes con el destino. En una tienda añade el ID del dominio, incluso si se manipula el filtro `agencia` de la URL.

## Propiedades y parámetros exactos

| Propiedad Livewire | Querystring | Filtro SQL |
| --- | --- | --- |
| `$destinosSeleccionados` | `destino[]` | `destinos.id` |
| `$agenciasSeleccionadas` | `agencia[]` | `agencias.id` |
| `$categoriasSeleccionadas` | `categoriasSeleccionadas[]` | `categoria.id` |
| `$precioHasta` | `precioHasta` | Precio máximo de la oferta |
| `$mes` | `mes` | Mes de `salida.salida_at`, sin filtro de año adicional |
| `$busqueda` | `busqueda` | Nombre de salida, paquete, destino o agencia |
| `$pagina` | `pagina` | Página solicitada |

Los filtros se combinan en servidor. El texto escapa `%`, `_` y `!` para tratarlos como texto en LIKE. La paginación usa seis ofertas por página y ordena por salida, programación y oferta. Si una página queda fuera del total, `applySearch()` la reajusta. `updated()` limpia precios inválidos, limita categorías a las opciones y reinicia la página al cambiar un filtro. `limpiarFiltros()` restablece el formulario.

## Opciones e interfaz

`opcionesFiltros()` obtiene destinos y agencias de ofertas publicadas. Las categorías proceden de `PaqueteCategoria::searchHome()`; no se limitan a categorías con ofertas de la tienda. El control Agencias se oculta en tiendas; el servidor mantiene su restricción de dominio.

Los componentes `results/filtros-catalogo`, `campos-catalogo` y `filtros-catalogo-movil` comparten campos. En móvil Alpine conserva un borrador local hasta aplicar. Los controles de escritorio actualizan Livewire. Un error SQL muestra un mensaje recuperable, sin inventar resultados.

Las tarjetas enlazan a `/programaciones/{id-o-slug}?opcion={oferta_id}`. `oferta_id` corresponde a `programacion_paquetes.id`; `paquete_id` del recurso sigue identificando el paquete base. Abrir el detalle no crea una reserva.

## Verificación

`tests/Feature/TiendaAgenciaTest.php` verifica filtros por destino, categoría, mes y precio, aislamiento entre agencias, manipulación del parámetro agencia, navegación al detalle y actualizaciones Livewire. Ver [Dominios](dominios.md).
