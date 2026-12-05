# Buscador del home

## Alcance y origen de datos

`App\Livewire\Components\SearchForm` administra origen, destino y fecha. Consulta directamente la base de datos mediante `ProgramacionTramoPrecio` y `Terminal`. El autocompletado actual no utiliza una API HTTP del CMS.

Las sugerencias proceden de `programacion_tramo_precios`: el terminal debe aparecer como origen o destino de un tramo elegible. No se ofrece todo el catálogo de terminales activos. Las consultas devuelven terminales únicos, con la relación de estado, ordenados por nombre e ID y limitados a ocho.

## Condiciones comunes

- El terminal buscado tiene `estatus = Terminal::ESTADO_ACTIVE`.
- El tramo tiene hora de salida no nula y sale estrictamente después de `now()`: fecha posterior a hoy, o fecha de hoy con hora mayor a la actual. Una salida igual al instante actual o sin fecha/hora suficiente no se ofrece.
- La comparación utiliza el reloj y la zona horaria configurados en Laravel.
- Cada palabra del texto debe coincidir con nombre, dirección o nombre del estado. Para cada palabra basta cualquiera de esos campos; todas las palabras deben satisfacer la condición.
- `!`, `%` y `_` se escapan para no interpretar el texto del usuario como comodines del patrón SQL `LIKE`.

Las sugerencias no se filtran por la fecha seleccionada en el formulario. Estas consultas tampoco comprueban cupos, monto de precio ni estatus de programación, viaje, empresa o transporte. Una sugerencia no garantiza disponibilidad de asientos ni posibilidad de comprar.

## Estado del formulario

| Propiedad | Uso |
| --- | --- |
| `origen`, `destino` | Texto escrito o nombre seleccionado |
| `fecha` | Fecha solicitada; inicialmente toma el parámetro `fecha` si es una cadena, o queda vacía |
| `origenTerminalId`, `destinoTerminalId` | IDs seleccionados |
| `origenOptions`, `destinoOptions` | Listas actuales de sugerencias |

Los IDs y las listas usan `#[Locked]`, que impide sincronizarlos directamente desde el cliente como propiedades Livewire. Los métodos solo aceptan IDs presentes en la lista actual. Escribir el nombre de un terminal no equivale a seleccionarlo.

`opcionesTerminales()` transforma cada terminal a `id`, `nombre` y `estado.nombre`; sin relación de estado, su nombre queda vacío.

## Orígenes

1. El campo usa `wire:model="origen"` y llama a `selectTerminalOrigen()` al escribir, con debounce de 400 ms.
2. Sin ID, el método invalida el origen seleccionado y limpia ID, texto y opciones del destino. Reinicia los errores de selección de ambos campos.
3. Recorta el texto. Con 2 a 100 caracteres consulta `ProgramacionTramoPrecio::searchOrigenHero($texto)`; fuera de ese rango deja las opciones vacías.
4. El modelo obtiene terminales que aparecen como `origen_terminal_id` de tramos que cumplen las condiciones comunes.
5. El evento `origen-options` abre el desplegable, donde se muestran nombre y estado.
6. Seleccionar una opción llama a `selectTerminalOrigen($id)`. Un ID ajeno a la lista se ignora. Si es válido, guarda ID y nombre, vacía las opciones de origen y carga inmediatamente `searchDestinoHero($id)` sin texto de filtro.

Editar o cambiar el origen obliga a seleccionar nuevamente el destino. Un terminal que solo figura como destino de un tramo no se ofrece por ese hecho como origen.

## Destinos

El campo permanece deshabilitado mientras `origenTerminalId` sea nulo. El método `selectTerminalDestino()` también retorna sin consultar cuando no hay origen seleccionado.

`searchDestinoHero($origenId, $texto)` busca tramos con ese `origen_terminal_id` y un `destino_terminal_id` diferente. Aplica las condiciones comunes al terminal de destino y a la salida. No calcula conexiones indirectas ni rutas alternativas.

Al escribir se llama a `selectTerminalDestino()` con debounce de 400 ms. Invalida el ID del destino y limpia sus errores. Texto vacío permite consultar hasta ocho destinos del origen; entre 2 y 100 caracteres filtra; un carácter o más de 100 deja las opciones vacías. El evento `destino-options` abre la lista.

Al seleccionar, `selectTerminalDestino($id)` verifica que el ID esté en las opciones actuales y sea distinto del origen. Guarda ID y nombre y vacía las opciones. Un ID inválido se ignora.

## Interacción

Al enfocar un campo se abre la lista; al escribir se oculta hasta recibir opciones. Clic fuera o Escape cierran el desplegable. Las flechas permiten entrar a las opciones y recorrerlas; Escape devuelve el foco al campo. Hay mensajes de carga y listas vacías. Ambos campos limitan la entrada a 100 caracteres en el navegador.

## Fecha y envío

`search()` exige:

- Origen y destino obligatorios, enteros y mayores o iguales a 1.
- Destino distinto del origen.
- Fecha obligatoria, formato `Y-m-d`, igual o posterior a hoy.

El campo de fecha tiene además `min` igual a hoy. El parámetro inicial `fecha` se valida al enviar, no al cargarlo.

Los errores se muestran en el formulario. Con datos válidos redirige a results con los nombres de los terminales, fecha, minUsd=10, maxUsd=100, sort=barato y transporte=todos. Resultados consulta los tramos para esa fecha; no crea reservas. El botón se deshabilita hasta seleccionar ambos terminales y durante las solicitudes.

El envío no vuelve a consultar los tramos para comprobar que la salida siga siendo futura: esa condición se comprueba al obtener sugerencias. La integración con resultados deberá definir su comprobación de disponibilidad.

## Ejemplo

Si existe un tramo futuro Caracas → Valencia con terminales activos, escribir Caracas puede ofrecer su terminal como origen. Seleccionarlo carga Valencia como destino. Varios tramos para el mismo par no duplican el terminal en la lista. Editar el origen borra la selección del destino. Enviar con una fecha válida abre los resultados de esa búsqueda.

## Fuentes y pruebas existentes

- `app/Livewire/SearchForm.php`.
- `app/Models/ProgramacionTramoPrecio.php`: `searchOrigenHero`, `searchDestinoHero`, `filtrarTerminalHero` y `filtrarSalidaHero`.
- `resources/views/livewire/search-form.blade.php`.
- `resources/views/components/home/terminal-origen.blade.php`.
- `resources/views/components/home/terminal-destino.blade.php`.
- `tests/Feature/TerminalSearchTest.php`: selección, IDs ajenos, texto sin seleccionar, relación de tramos y salidas estrictamente futuras, incluido el cambio de día. Se revisó su contenido; esta tarea de documentación no ejecutó la suite.

`Terminal::searchSitio()` contiene una búsqueda general de catálogo, pero el formulario actual utiliza los métodos de `ProgramacionTramoPrecio` descritos arriba.
