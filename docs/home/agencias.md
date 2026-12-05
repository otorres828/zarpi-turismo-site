# Agencias asociadas

home.agencies muestra un carrusel de logotipos enlazados a /agencias/{id}, sin las tarjetas de descripción anteriores. La maqueta contiene 20 agencias y 20 logos SVG de ejemplo en config/home-turismo.php y public/assets/img/home/agencias. No representan marcas ni acuerdos comerciales confirmados.

En escritorio muestra cuatro logos, dos en tablet y una tarjeta con la siguiente parcialmente visible en móvil. El desplazamiento es nativo con scroll-snap, gestos táctiles, teclado y flechas con etiquetas accesibles. Las flechas avanzan casi una vista completa y vuelven al extremo contrario al llegar al final. Se respeta la preferencia de movimiento reducido y no hay reproducción automática.

Alpine conserva el filtro por nombre y los estados vacíos. Cada logo tiene texto alternativo y el enlace identifica la agencia. No se consulta la API del Home general.

Actualización: el Home general presenta un hero editorial con fotografías separadas, búsqueda por texto y selección de categoría. Las siete categorías son Playa, Montaña, Cultural, Gastronómico, De negocios, Deportivo y Urbano. El carrusel de próximas programaciones sustituye las tarjetas estáticas de destinos: ocho salidas de muestra con fecha, duración, agencia, precio por paquete y personas incluidas. Ambos carruseles muestran cuatro elementos en escritorio, dos en tablet y uno con avance parcial en móvil. Los filtros se combinan localmente; no se añadió una API ni una reserva real.
