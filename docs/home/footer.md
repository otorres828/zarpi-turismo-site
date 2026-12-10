# Footers del layout

`resources/views/layouts/home.blade.php` elige con un `@if / @else` el footer que se muestra después de `<x-layout.content>`:

- Sin agencia: `<x-home.footer />`, en `resources/views/components/home/footer.blade.php`.
- Con agencia: `<x-agencias.footer :agencia="$agenciaFooter" />`, en `resources/views/components/agencias/footer.blade.php`.

Son componentes independientes. El footer de agencias duplica por ahora el diseño de Zarpi y usa las mismas clases de `resources/css/footer.css`, para poder modificar su contenido por separado.

Las vistas de home, agencia, catálogo, detalle, resultados, legales y perfil no imprimen su propio footer. `layouts.app` mantiene su invocación independiente para las pantallas heredadas; `layouts.auth` no imprime footer.

## Datos de la agencia

`AppServiceProvider::boot()` registra `HomeLayoutComposer` para `layouts.home`. El composer está en `app/View/Composers/HomeLayoutComposer.php` y entrega `$agenciaDominio` para la cabecera y `$agenciaFooter` para el pie. El layout solo usa estas variables en sus condiciones y componentes, sin bloques `@php` ni llamadas a `TiendaAgencia`. El composer lee el contexto de la petición; no realiza consultas adicionales.

`HomeAgencia::render()` usa `layoutData(['agenciaFooter' => $this->agencia])` para conservar los datos al visitar `/agencias/{agencia_slug}` desde Zarpi. Si `$agenciaFooter` está vacío, `HomeLayoutComposer::compose()` lo obtiene de `TiendaAgencia::datos()`: en el dominio propio, el middleware aporta el contexto también en destinos, resultados y cuenta.

El footer de agencias muestra su nombre y teléfono público. Próximas salidas utiliza el ancla del home o un enlace a resultados filtrados en las demás páginas. El footer general muestra los enlaces institucionales y el correo de Zarpi.

## Espacio y estilos

El contenedor principal del layout tiene las clases `zarpi-home home-layout` y organiza cabecera, contenido y footer en una columna. La regla `.home-layout .zarpi-home` quita el padding inferior de los contenedores internos; el espacio reservado al menú móvil se aplica una sola vez al layout, después del footer.

La identidad visual de ambos componentes sigue siendo Zarpi Travel. Los footers no crean reservas ni cambian el dominio por sí mismos. `TiendaAgenciaTest` comprueba una sola instancia por página, contacto de agencia y ausencia en login y registro.
