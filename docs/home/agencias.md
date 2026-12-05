# Agencias asociadas

home.agencies muestra un carrusel de logotipos enlazados a /agencias/{id}, sin las tarjetas de descripción anteriores. La maqueta contiene 20 agencias y 20 logos SVG de ejemplo en config/home-turismo.php y public/assets/img/home/agencias. No representan marcas ni acuerdos comerciales confirmados.

En escritorio muestra cinco logos, tres en tablet y una tarjeta con la siguiente parcialmente visible en móvil. El desplazamiento es nativo con scroll-snap, gestos táctiles, teclado y flechas con etiquetas accesibles. Las flechas avanzan casi una vista completa y vuelven al extremo contrario al llegar al final. Se respeta la preferencia de movimiento reducido y no hay reproducción automática.

Alpine conserva el filtro por nombre y los estados vacíos. Cada logo tiene texto alternativo y el enlace identifica la agencia. No se consulta la API del Home general.
