# Destinos

El catálogo real se consulta mediante `HomeService::destinos()`, que une `destinos` con `agenciasPublicas()`, exige destino activo y prepara la imagen con `ImagenCatalogo`. La restricción por dominio está en esa base: [recorrido completo](../logica/dominios.md).

- `home.destinos-carrusel` muestra hasta 12 destinos del home general.
- `livewire.catalogos.destinos` muestra el listado de `/destinos`.
- `home.destinations` muestra los destinos mejor valorados de una agencia, preparados por `HomeService::agencia()`.

Los enlaces llevan a `resultados` con el ID de destino. No son IDs de muestra ni enlaces a un ancla de una agencia ficticia. Las imágenes proceden del catálogo y los componentes mantienen sus estados vacíos y respaldos.

La búsqueda de sugerencias del home general no vuelve a consultar ni filtra ese carrusel al escribir. La variante de agencia sí dispone del filtro local `coincide()` en sus tarjetas.
