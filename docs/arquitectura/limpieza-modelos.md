# Métodos de modelos utilizados por el sitio

La revisión abarca los 18 archivos de `app/Models`. Se buscaron llamadas en aplicación, Blade, rutas, configuración, factories, seeders y pruebas. Se revisaron también relaciones cargadas con `with()`, propiedades de Eloquent, accesores, scopes, hooks y contratos de autenticación.

Se eliminaron 35 métodos sin consumidores en el sitio y los seis métodos de `TraitGeneral`, que solo aportaba filtros de fecha heredados sin llamadas. Se retiraron sus usos e imports en los modelos. Los modelos y sus tablas se conservan; esta limpieza no altera datos ni esquemas.

| Modelo | Métodos eliminados | Funcionalidad conservada |
| --- | --- | --- |
| Agencia | imageAgencyId, getLogoUrlAttribute | searchHost, colores_sidebar y casts; los logos públicos se preparan con ImagenCatalogo |
| BannerDestacado | oferta | principalDeAgencia y casts; el enlace usa programacion_paquete_id y OfertaPublica |
| CategoriaPreguntaFrecuente | preguntas | Mapeo de tabla y casts |
| Empresa | transportes, viajes | Mapeo y casts para la consulta heredada de políticas |
| Estado | casts vacío | Mapeo de tabla; se hereda el comportamiento de Eloquent |
| ModelHelper | Ninguno | Constantes compartidas y herencia de Eloquent |
| OfertaPublica | Ninguno | publicadas, tarjetas, searchStore, opcionesFiltros, detalle, cuposRetenidos |
| PagoReserva | reserva | tipoCambio y casts utilizados en pagos del comprobante |
| PaqueteCategoria | Ninguno | searchHome |
| Pasaje | viajeroOrigen | reserva, qrComprobante, casts y hook de creación |
| PreguntaFrecuente | categoria | Mapeo y casts |
| Programacion | viaje, transporte, tramoPrecios, reservas, pasajes, origenTramo, destinoTramo | Mapeo y casts; el catálogo actual consulta mediante OfertaPublica |
| ProgramacionPaquete | imageAgencyId, getImagenUrlAttribute, getImagenCardUrlAttribute, getImagenBannerUrlAttribute, programacion, listAgencia, minimoParaReservar, contenido, contrato | Mapeo y casts; imágenes y contenido se preparan con los servicios y recursos del catálogo |
| Reserva | usuario, programacion, reservaOriginal, reservasReprogramadas, reprogramado, pago, searchReserva | etiqueta_estado, unidadesCompradas, tipoCambio, pagos, pasajes y casts |
| ReservaPaquete | Ninguno | total: acceso dinámico desde tabla-oferta mediante el nombre de campo |
| TipoCambio | Ninguno | valorPara |
| User | Ninguno | Viajeros, reservas, JWT, cifrado y hooks; se retiró únicamente el trait de fechas sin uso |
| Viajero | usuario, pasajes | datosDeLista, deTienda, casts y hook de cifrado/hash |

## Llamadas implícitas conservadas

- `casts()` y `booted()` mantienen conversiones, cifrado, hashes y localizadores.
- `getJWTIdentifier()` y `getJWTCustomClaims()` cumplen el contrato JWTSubject usado por JwtClienteService.
- `Reserva::etiqueta_estado` se lee desde el componente de estado.
- `ReservaPaquete::total` se solicita con `$unidad->$campo` dentro del comprobante.
- `Pasaje::reserva` participa en `chaperone('reserva')` y en la decisión de emitir el QR.
- Las relaciones del comprobante siguen cargándose de forma anticipada y cada pago conserva su tipo de cambio.

La prueba del banner comprueba su ID de oferta y el enlace público, sin exigir una relación que no consumía la aplicación. Una prueba de integración del comprobante verifica importe calculado, conversión a bolívares, pago y QR con registros relacionados reales.
