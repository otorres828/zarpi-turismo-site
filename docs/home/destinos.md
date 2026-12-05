# Destinos

`home.destinos-carrusel` presenta en el Home general los destinos de muestra definidos en `config/home-turismo.php`. `home.destinations` mantiene la cuadrícula de destinos mejor valorados del Home de agencia y recibe `destinos_destacados` del endpoint existente.

El carrusel general muestra portadas cuadradas, destino, región y agencia. Las flechas quedan a los lados y se puede deslizar en pantallas táctiles. Los enlaces llevan a `/agencias/{agencia_id}#proximos-viajes`; en la maqueta general esos identificadores son de muestra.

La búsqueda del Home no filtra este carrusel.
