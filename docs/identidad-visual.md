# Colores de Rodando

Fuente: Manual de Identidad de Marca Rodando, versión 1.0, página 2.
Paleta oficial: marino #091C3B, cian #0091FF, naranja #FF6F00 y blanco #FFFFFF.

La configuración compartida vive en public/css/rodando-theme.css. El include components/layout/admin-lte/styles la carga después de AdminLTE y Flatpickr, antes de los estilos propios. Así se aplica a home, auth de admin, auth de empresas y CRM, sin editar los CSS de terceros.

Blanco y superficies claras predominan en contenido; marino organiza texto y navegación. Naranja identifica acciones principales; cian identifica acentos y foco. Para enlaces pequeños sobre blanco se usa la variante #006BB8; los botones naranjas usan texto blanco por preferencia visual del propietario. Los colores semánticos de éxito, error y advertencia no se sustituyen por colores de marca.

Los ajustes específicos siguen en public/css/home.css, public/css/login-empresa.css y resources/css/custom (layout, botones, navegación, loaders y SweetAlert). Los layouts de autenticación de empresas y admin permanecen separados.

Verificación: compilación Vite y Blade correctas; revisión visual de home y ambos logins en navegador. Los estilos internos del CRM se verificaron mediante sus imports y selectores; no se inició sesión para revisar pantallas privadas.
En el home predominan marino y cian; el naranja se reserva al CTA principal del hero. Los demás botones del home usan marino con texto blanco.
