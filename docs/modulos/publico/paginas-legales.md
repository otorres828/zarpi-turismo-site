# Páginas públicas y legales

`App\Livewire\Legales\PaginaLegal` sirve `/sobre-nosotros`, `/terminos-condiciones` y `/politicas-privacidad`, con los nombres de ruta del mismo texto y `layouts.home`.

`mount()` conserva el nombre de ruta en `$pagina` como propiedad `#[Locked]`. `render()` elige el título y consulta `paginas_legales.contenido_publico` por `slug`. Los errores SQL se reportan y dejan contenido nulo para que la vista trate la ausencia. Estas páginas no utilizan una tabla distinta por agencia ni añaden un filtro por agencia al contenido legal.

La guía de viajes está en `/como-elegir-tu-viaje`, con `ComoElegirViaje` y su propia vista.

La clase heredada `PoliticasEmpresa` aún existe, pero `/politicas/empresa/{empresa_id}` no está registrada. No debe presentarse ese enlace como página pública disponible del flujo turístico actual.
