# Categorías de experiencias

`PaqueteCategoria::searchHome()` consulta `paquete_categorias`, selecciona ID, nombre e icono y ordena por `orden`. El home recibe ese catálogo en `$categorias`; no tiene una lista fija de siete categorías tomada de la maqueta.

`resources/views/components/home/categorias.blade.php` genera cada enlace a `resultados` con `categoriasSeleccionadas[] = id`. La categoría filtra las ofertas en servidor al abrir resultados; no altera localmente el carrusel del home.

La clase heredada `CategoriaExperiencias` y su vista permanecen, pero `/categorias/{categoria}` no está registrada. El catálogo de categorías usado por filtros no se limita por sí mismo a categorías con ofertas de la tienda; las ofertas consultadas sí respetan el dominio.
