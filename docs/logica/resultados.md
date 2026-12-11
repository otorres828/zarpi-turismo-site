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

Los filtros se combinan en servidor. El texto escapa `%`, `_` y `!` para tratarlos como texto en LIKE. La paginación usa seis ofertas por página y ordena por salida, programación y oferta. Si una página queda fuera del total, `applySearch()` la reajusta. `updated()` limpia precios inválidos y reinicia la página al cambiar un filtro. Las selecciones recibidas por URL se conservan; un ID ajeno no se elimina para ampliar accidentalmente la búsqueda. `limpiarFiltros()` restablece el formulario.

## Opciones e interfaz

`OfertaPublica::opcionesFiltros($categoriasSeleccionadas, $agenciasSeleccionadas)` obtiene los tres niveles desde ofertas publicadas, con este orden:

1. **Categorías**: solo categorías con ofertas publicadas en el contexto actual.
2. **Agencias**: solo agencias con ofertas de las categorías seleccionadas.
3. **Destinos**: solo destinos con ofertas de las categorías y agencias seleccionadas.

Cada nivel permite selección múltiple; no seleccionar un padre equivale a incluir todas sus opciones. Al cambiar `$categoriasSeleccionadas`, se vacían `$agenciasSeleccionadas` y `$destinosSeleccionados`. Al cambiar `$agenciasSeleccionadas`, se vacía `$destinosSeleccionados`. La fecha, el precio y el texto se conservan. Estos filtros adicionales afectan a los resultados, sin modificar las opciones de los tres niveles.

En Zarpi, las etiquetas de destinos muestran `Destino · Agencia`, conservando IDs independientes aunque se repita el nombre. Agencias y destinos tienen búsqueda local por nombre, sin distinguir mayúsculas ni tildes. En dominios de agencia se oculta Agencias, se muestra solo el nombre del destino y todas las consultas mantienen la restricción de `TiendaAgencia::id()`.

Los componentes `results/filtros-catalogo`, `campos-catalogo` y `filtros-catalogo-movil` comparten campos. En móvil Alpine conserva `borrador` y `opciones` locales hasta aplicar. `opcionesBorrador()` usa `#[Renderless]` para recalcular los niveles sin alterar las selecciones ni los resultados aplicados. `aplicarFiltros()` recibe todo el borrador en una sola llamada, reinicia la página y consulta los resultados. Cerrar descarta el borrador al abrir de nuevo; Limpiar dentro del diálogo también requiere Aplicar. Los controles de escritorio usan `wire:model.live` y actualizan Livewire de inmediato. Un error SQL muestra un mensaje recuperable, sin inventar resultados.

Las tarjetas enlazan a `/programaciones/{id-o-slug}?opcion={oferta_id}`. `oferta_id` corresponde a `programacion_paquetes.id`; `paquete_id` del recurso sigue identificando el paquete base. Abrir el detalle no crea una reserva.

## Verificación

`tests/Feature/TiendaAgenciaTest.php` verifica filtros por destino, categoría, mes y precio, aislamiento entre agencias, manipulación del parámetro agencia, navegación al detalle, dependencias y reinicios entre niveles, destinos homónimos, borrador móvil, aplicación conjunta y actualizaciones Livewire. Ver [Dominios](dominios.md).
