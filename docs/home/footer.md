# Footer compartido del layout

`resources/views/layouts/home.blade.php` renderiza `<x-home.footer />` una sola vez después de `<x-layout.content>`. Las vistas de home, agencia, catálogo, detalle, resultados, legales y el contenedor de perfil ya no imprimen su propio footer. `layouts.app` mantiene su invocación independiente para las pantallas heredadas; `layouts.auth` no imprime footer.

La vista compartida es `resources/views/components/home/footer.blade.php`; sus estilos están en `resources/css/footer.css`.

## Datos de la agencia

El layout pasa el arreglo `$agenciaFooter` cuando existe o, como respaldo, `TiendaAgencia::datos()`. Si no hay agencia, utiliza un arreglo vacío y muestra el contacto general de Zarpi.

`HomeAgencia::render()` usa `layoutData(['agenciaFooter' => $this->agencia])` para conservar el contacto de la agencia al visitar `/agencias/{agencia_slug}` desde Zarpi. En el dominio propio de una agencia, el contexto del middleware aporta los datos también en destinos, resultados y cuenta.

El componente muestra el nombre y teléfono público de la agencia cuando corresponde. El acceso Próximas salidas utiliza el ancla del home o un enlace a resultados filtrados en las demás páginas. Las páginas generales conservan los enlaces institucionales y el correo de Zarpi.

## Espacio y estilos

El contenedor principal del layout tiene las clases `zarpi-home home-layout` y organiza cabecera, contenido y footer en una columna. La regla `.home-layout .zarpi-home` quita el padding inferior de los contenedores internos; el espacio reservado al menú móvil se aplica una sola vez al layout, después del footer.

La identidad general del componente sigue siendo Zarpi Travel. El footer no crea reservas ni cambia el dominio por sí mismo. `TiendaAgenciaTest` comprueba una sola instancia por página, contacto de agencia y ausencia en login y registro.
