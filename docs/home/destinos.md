# Destinos

home.destinations recibe destinos y agenciaId opcional. El Home general entrega datos de muestra definidos en config/home-turismo.php; el Home de agencia entrega destinos_destacados de su endpoint existente.

Las tarjetas usan portadas cuadradas y muestran destino, región y agencia. Una imagen ausente se representa con un icono de paisaje. No se inventan puntuaciones: únicamente se muestran cuando la API las entrega.

Los enlaces mantienen la ruta /agencias/{agencia_id} y el ancla de próximas salidas. En la maqueta general esos IDs son de muestra. Se incluyen estados vacíos del catálogo y de la búsqueda.
