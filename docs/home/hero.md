# Hero y autocompletado

`resources/views/components/home/hero.blade.php` tiene dos variantes según `$agencia`.

En Zarpi muestra la presentación editorial y las fotografías estáticas, con un formulario GET a `resultados` que envía `busqueda`. `Home::armarSugerencias()` entrega destinos, ofertas y agencias reales ya consultados; Alpine normaliza el texto y muestra hasta seis coincidencias sin consultar en cada pulsación. Los destinos enlazan a resultados, las ofertas al detalle y las agencias a su home.

En una agencia utiliza `$banner` y `$agencia`, preparados por `HomeService`. El texto de búsqueda filtra sus tarjetas localmente y el formulario desplaza a `#proximos-viajes`. No busca terminales, fecha ni asientos de autobús.

Los métodos de Alpine están en `components/home/filtro-script.blade.php`. Ver [Lógica del buscador](../logica/home-search.md) y [Créditos](creditos.md).
