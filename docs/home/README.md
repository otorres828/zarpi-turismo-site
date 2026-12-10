# Home de Zarpi Travel

La ruta `/` usa `App\Livewire\Home` y `layouts.home`. En el dominio general consulta categorías, ofertas, destinos y agencias reales. En una tienda carga `HomeService::agencia()` y muestra `livewire.agencias.home-agencia`. Ya no existe el alias `/home`.

## Secciones actuales del home general

1. [Header](header.md), servido por el layout.
2. [Hero y autocompletado](hero.md).
3. [Próximas ofertas](programaciones.md), cuando existen.
4. [Categorías](categorias.md).
5. [Destinos](destinos.md).
6. [Orientación para elegir una experiencia](banner.md).
7. [Agencias](agencias.md).
8. [Footer](footer.md), servido una sola vez por el layout.

`Home::mount()` obtiene hasta 12 ofertas, 12 destinos y 20 agencias; prepara las sugerencias del buscador. Las categorías proceden de `PaqueteCategoria::searchHome()`. No utiliza los datos de muestra que permanecen en `config/home-turismo.php` ni llama a un endpoint HTTP general.

## Home de agencia

`/agencias/{agencia_slug}` usa `HomeAgencia`; resuelve el slug guardado en la base y, dentro de una tienda, solo permite esa agencia. El home de su dominio utiliza los mismos datos de identidad, banners, próximas salidas, destinos valorados y un carrusel con las diez mejores valoraciones de esa agencia. El servicio consulta SQL, no `GET /v1/agencias/{id}/home`.

Los enlaces de ofertas apuntan al detalle único `/programaciones/{id-o-slug}?opcion={oferta_id}` en el dominio actual. Abrirlo o añadir una selección no crea una reserva. Ver [Dominios](../logica/dominios.md) y [Detalle de programación](../modulos/viajes/detalle-programacion.md).

La verificación funcional vigente está en `tests/Feature/TiendaAgenciaTest.php`. Los créditos de imágenes estáticas se conservan en [Créditos](creditos.md).
