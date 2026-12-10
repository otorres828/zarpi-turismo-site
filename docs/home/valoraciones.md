# Valoraciones de agencia

`home.valoraciones` aparece debajo de destinos en el home de agencia, tanto en `/agencias/{agencia_slug}` como en la raíz de su dominio. El home general no lo muestra. Sin valoraciones, la sección no se imprime.

`HomeService::mejoresValoraciones()` consulta `valoraciones` mediante su programación y destino, limita por la agencia solicitada y admite únicamente puntuaciones generales entre 3 y 5 (ambos incluidos), mediante `valoraciones.puntuacion`; no utiliza las puntuaciones de guías. Ordena por `puntuacion` descendente, luego `created_at` y finalmente ID descendente. Devuelve como máximo diez registros.

Cada tarjeta muestra puntuación, `comentario_general`, nombre de la programación y primer nombre del autor, o Viajero si no existe. Los comentarios se imprimen escapados; no se publican correo, apellido, datos de reserva ni los campos `incomodidades` y `mejoras`. Si falta comentario, se indica que solo dejó puntuación.

El carrusel utiliza `desplazarCarrusel` del Alpine compartido, con flechas, desplazamiento táctil y teclado. Presenta tres tarjetas en escritorio, dos en tablet y una en móvil. Los comentarios largos tienen desplazamiento dentro de la tarjeta. No utiliza avance automático.

Las tarjetas usan fondo suave, cinco estrellas con relleno proporcional a la puntuación, nota numérica y avatar con la inicial del autor. El diseño se comparte en escritorio y móvil.
