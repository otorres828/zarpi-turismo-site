# Páginas públicas y legales

`App\Livewire\Legales\PaginaLegal` sirve `/sobre-nosotros`, `/terminos-condiciones` y `/politicas-privacidad`, con los nombres de ruta del mismo texto y `layouts.home`.

`mount()` conserva el nombre de ruta en `$pagina` como propiedad `#[Locked]`. `render()` elige el título. En Zarpi consulta `paginas_legales.contenido_publico` por `slug`. En un dominio de agencia, `/terminos-condiciones` lee `agencias.terminos` y `/politicas-privacidad` lee `agencias.politicas`, usando exclusivamente `TiendaAgencia::id()`. `/sobre-nosotros` conserva la consulta general. No se crean rutas ni tablas adicionales.

El contenido HTML se imprime en la vista existente. Si el documento de agencia está vacío o falla su consulta, se muestra un mensaje para solicitarlo a la agencia; no se reemplaza por el documento de Zarpi. Los errores SQL se reportan. `ConTienda` impide reutilizar el estado Livewire entre dominios. Los dos enlaces legales están disponibles en el footer de agencia.

La guía de viajes está en `/como-elegir-tu-viaje`, con `ComoElegirViaje` y su propia vista.

La clase heredada `PoliticasEmpresa` aún existe, pero `/politicas/empresa/{empresa_id}` no está registrada. No debe presentarse ese enlace como página pública disponible del flujo turístico actual.
