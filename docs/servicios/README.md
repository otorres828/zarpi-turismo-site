# Servicios del sitio

Esta carpeta documenta los servicios que utiliza parada-site. Las reglas comerciales y los cálculos de reservas se ejecutan en la API del CRM.

- [Resultados](servicio-resultados.md): búsqueda mediante API y preparación de las tarjetas.
- [Detalle y cotización](servicio-cotizacion.md): consulta pública del viaje y presentación de su cotización.
- [Reservas](servicio-reserva.md): creación, resumen, pasajeros y vaciado mediante API autenticada.
- [Cupones](servicio-cupon.md): aplicación y eliminación mediante API.

La autenticación local utiliza [AutenticacionService](../../app/Services/AutenticacionService.php). [JwtClienteService](../../app/Services/JwtClienteService.php) genera el token que el servidor envía al CRM. [PasajeroService](../../app/Services/PasajeroService.php) agrega y remueve pasajeros de la reserva.

La [arquitectura](../arquitectura/clases.md) describe las clases actuales del sitio. La documentación de servicios internos del CRM pertenece a parada-cms.
