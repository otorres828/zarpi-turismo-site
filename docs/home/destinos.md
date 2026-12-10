# Destinos

El catálogo real se consulta mediante `HomeService::destinos()`, que une `destinos` con `agenciasPublicas()`, exige destino activo y prepara la imagen con `ImagenCatalogo`. La restricción por dominio está en esa base: [recorrido completo](../logica/dominios.md).

- `home.destinos-carrusel` se comparte entre Zarpi y los homes de agencias: mismo título, tarjetas cuadradas, estado, nombre de agencia y flechas de desplazamiento.
- Zarpi muestra hasta 12 destinos del catálogo general.
- El home de agencia conserva hasta cuatro destinos mejor valorados, preparados por `HomeService::agencia()`, con el formato que espera el carrusel compartido.
- `livewire.catalogos.destinos` muestra el listado de `/destinos`.

Los enlaces de las tarjetas llevan a `resultados` con el ID de destino. En los homes de agencia, la propiedad `filtros` añade su ID tanto a las tarjetas como al enlace Ver más; así también desde `/agencias/{slug}` se conserva su catálogo. El dominio de agencia mantiene además la restricción del servidor.

Las imágenes proceden del catálogo y tienen respaldo cuando falta una portada. El carrusel conserva su estado vacío. Igual que en Zarpi, escribir en la búsqueda no oculta tarjetas de destinos. La antigua cuadrícula `home.destinations` se eliminó.
