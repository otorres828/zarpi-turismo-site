# Footers del layout

`resources/views/layouts/home.blade.php` elige con un `@if / @else` el footer que se muestra después de `<x-layout.content>`:

- Sin agencia: `<x-home.footer />`, en `resources/views/components/home/footer.blade.php`.
- Con agencia: `<x-agencias.footer :agencia="$agenciaDominio" />`, en `resources/views/components/agencias/footer.blade.php`.

Son componentes independientes. El footer de agencias conserva la estructura compartida y utiliza su logo original, nombre y paleta del CRM. Sus ajustes están aislados mediante `data-agencia` en `resources/css/footer.css`.

Las vistas de home, agencia, catálogo, detalle, resultados, legales y perfil no imprimen su propio footer. `layouts.app` mantiene su invocación independiente para las pantallas heredadas; `layouts.auth` no imprime footer.

## Datos de la agencia

`AppServiceProvider::boot()` registra `HomeLayoutComposer` para `layouts.home`. El composer entrega una única variable, `$agenciaDominio`, con el resultado de `TiendaAgencia::datos()`. Cabecera y footer usan exactamente el mismo contexto, sin consultas adicionales ni lógica PHP dentro del layout.

`HomeAgencia::render()` solo devuelve su vista. La ruta no cambia el contexto del dominio: en Zarpi, incluso en `/agencias/{agencia_slug}`, se muestran la cabecera y el footer generales. En el dominio de una agencia se muestran sus componentes y su paleta del CRM en todas las páginas que usan este layout.

El footer de agencias muestra su nombre y teléfono público. Próximas salidas utiliza el ancla del home o un enlace a resultados filtrados en las demás páginas. El footer general muestra los enlaces institucionales y el correo de Zarpi.

## Colores configurados en el CRM

El footer de agencia reutiliza el accesor `Agencia::colores_sidebar`: `sidebar_fondo` determina el fondo; `sidebar_texto`, los textos y enlaces; Los enlaces de agencia mantienen el color de texto y muestran subrayado, sin fondo, al pasar el cursor. El foco de teclado conserva su contorno con `sidebar_activo`. Los títulos utilizan también `sidebar_texto`, como los textos del sidebar. El logo conserva sus colores originales, sin filtros; si falta, se muestra el nombre de la agencia.

`ResolveAgenciaDomain` incluye estos campos en su consulta existente y guarda `colores_sidebar` en el contexto. El composer reutiliza esos datos sin buscar agencias por slug. El Blade solo imprime variables CSS `--footer-*` dentro del footer de agencia. No utiliza el guard del CRM ni necesita Alpine: al cargar o navegar a la página obtiene los colores guardados.

Los colores vacíos o distintos de `#RRGGBB` usan los valores de `Agencia::COLORES_SIDEBAR`. El footer general conserva la paleta de Zarpi mediante los valores predeterminados del CSS. Las pruebas cubren el dominio de agencia, paletas claras y oscuras, valores inválidos y el footer general en Zarpi, incluida la ruta por slug.

## Espacio y estilos

El contenedor principal del layout tiene las clases `zarpi-home home-layout` y organiza cabecera, contenido y footer en una columna. La regla `.home-layout .zarpi-home` quita el padding inferior de los contenedores internos; el espacio reservado al menú móvil se aplica una sola vez al layout, después del footer.

El footer general muestra la identidad de Zarpi y el de agencia muestra su propia identidad. Los footers no crean reservas ni cambian el dominio por sí mismos. `TiendaAgenciaTest` comprueba una sola instancia por página, contacto de agencia y ausencia en login y registro.

La columna Información legal reúne Términos y condiciones y Política de privacidad, con la misma estructura de enlaces del footer general. Visitar Zarpi Travel enlaza a `https://zarpitravel.com` debajo de los enlaces legales.
