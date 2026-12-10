# Buscador del home turístico

## Datos y archivos

`app/Livewire/Home.php` construye `$sugerencias` mediante `armarSugerencias()`. Los datos proceden de `HomeService::destinos(12)`, `HomeService::agencias(20)` y las primeras 12 ofertas de `OfertaPublica::searchStore()`. Son consultas de la base, no terminales de autobús ni datos de muestra de `config/home-turismo.php`.

Cada sugerencia contiene `tipo`, `nombre`, `detalle` y `url`:

| Tipo | Destino del enlace |
| --- | --- |
| Destino | `resultados` con `destino[]` |
| Próxima salida | `programaciones.show` con ID o slug y `opcion = oferta_id` |
| Agencia | `agencias.show` con `agencia_slug`, tomado de `agencias.slug` |

## Interacción en Zarpi

`resources/views/components/home/hero.blade.php` recibe `$sugerencias` mediante el estado `homeTurismo` de `components/home/filtro-script.blade.php`. `sugerenciasDisponibles()` normaliza texto, quita acentos, compara nombre y detalle y devuelve hasta seis coincidencias. Escribir no hace una consulta SQL ni oculta las secciones del home.

Elegir un enlace navega con Livewire. Enviar el formulario hace GET a `/resultados?busqueda=...`, donde la búsqueda se vuelve a ejecutar en servidor sobre las ofertas publicadas. Las sugerencias son una selección limitada del home, no una búsqueda exhaustiva de toda la base.

## Interacción en el home de agencia

La variante de agencia usa su banner y la propiedad Alpine `busqueda`. `coincide()` y `hayCoincidencias()` filtran localmente sus tarjetas y el formulario desplaza a `#proximos-viajes`; no utiliza el formulario de terminales ni crea una reserva.

El dominio fija el catálogo permitido antes de preparar los datos. Ver [Dominios](dominios.md) y [Home](../home/README.md).
