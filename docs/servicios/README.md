# Servicios del sitio

## Consultas y acciones conectadas

- [HomeService](home.md): catálogo general y home de agencia mediante consultas SQL.
- [Resultados turísticos](servicio-resultados.md): `Resultados` y `OfertaPublica`; no usan el `ResultadosService` heredado.
- [CotizacionService](servicio-cotizacion.md): detalle público de una programación y sus ofertas desde la base.
- [AutenticacionService](../../app/Services/AutenticacionService.php): login local y cierre de sesión.

`TiendaAgencia::id()` aporta el contexto leído de la petición. Cada base de consulta aplica su propia restricción de agencia; ver [Dominios](../logica/dominios.md).

## Integración HTTP conservada

[ReservaService](servicio-reserva.md), `PasajeroService`, [CuponService](servicio-cupon.md), `JwtClienteService` y `ResultadosService` siguen en el código como integración anterior con el CRM. Sus clases existentes no equivalen a un checkout turístico conectado.

Las rutas actuales no registran pasajeros, pago ni confirmación de checkout. Tampoco existe la ruta `trip` que usa parte del código heredado. Antes de conectar esos servicios hay que adaptar y verificar sus contratos a programaciones y ofertas turísticas y a la propiedad por agencia; no se presupone que la integración anterior ya cubra esas reglas.
