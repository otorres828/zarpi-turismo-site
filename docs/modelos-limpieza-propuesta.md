# Limpieza de modelos de parada-site

Estado: ejecutada con aprobación explícita del usuario el 15/10/2026.
Se eliminaron los 23 modelos de la lista y se conservaron los 16 indicados.
Respaldo previo privado: storage/modelos-antes-limpieza-20261015.zip.
La revisión de consultas en Livewire, servicios, traits, soporte, configuración,
rutas y factories no encontró usos de los 23 modelos propuestos fuera de las
relaciones y métodos de los propios modelos copiados del CRM.
La limpieza no incluye tablas, migraciones ni archivos de parada-cms.

## Eliminados: 23 modelos

- Admin
- Auditoria
- ConfiguracionCupon
- Cupon
- DatoBancario
- DocumentoLegal
- ExoneracionTasaServicio
- GroupAdmin
- GroupEmpresa
- OrdenCobro
- PermissionAdmin
- PermissionAdminAdmin
- PermissionEmpresa
- PermisoUsuarioEmpresa
- Reembolso
- SectionAdmin
- SectionEmpresa
- SolicitudEmpresa
- TasaServicio
- UsuarioEmpresa
- Amenidad
- AmenidadTransporte
- ViajeTramo

Estos modelos no tienen referencias de clase en las pantallas, servicios,
traits, configuración, rutas o pruebas actuales. Las referencias encontradas
están en otros modelos copiados del CRM; se retirarán junto con sus métodos
dependientes antes de verificar el sitio.

## Conservados: 16 modelos

- User y Viajero: autenticación, registro y catálogo de pasajeros.
- Reserva y Pasaje: reserva, propiedad y relaciones de pasajeros.
- PagoReserva: modelo reservado para implementar el paso de pago.
- ProgramacionTramoPrecio, Programacion, Viaje, Empresa y Transporte:
  buscador local de terminales, relaciones y catálogos utilizados por el sitio.
- Terminal y Estado: buscador de origen/destino.
- TipoCambio se retiró posteriormente por autorización del usuario; la API entrega los importes y el tipo de cambio.
- PreguntaFrecuente y CategoriaPreguntaFrecuente: contenido del sitio que se conserva por solicitud.
- ModelHelper: clase base de los modelos conservados.

## Dependencias retiradas

- User: relación cupones.
- Reserva: relaciones vendedor y cupon.
- PagoReserva: datoBancario, reembolsos y consultas administrativas dependientes.
- Empresa: relaciones de usuarios de empresa, configuración de cupones,
  datos bancarios, órdenes de cobro, exoneraciones, reembolsos y documentos;
  consultas administrativas dependientes de esas relaciones.
- Transporte: relaciones de amenidades y conversión de iconos del modelo.
  Los iconos del sitio proceden del servicio de resultados y de la API.
- Viaje: tramos y utilidades de cálculo del recorrido sin consumidores locales.
- Programacion: método bloquear del CRM, que carga viaje.tramos y no tiene usos en el sitio.
- Pasaje: consultarDisponibilidad, sin consumidores locales y dependiente de viaje.tramos.

## Verificación posterior

1. Buscar referencias rotas a los modelos y relaciones retiradas.
2. Comprobar sintaxis de los modelos conservados y compilar vistas.
3. Ejecutar pruebas de autenticación, registro, buscador, resultados,
   JWT, reservas, pasajeros y cupones acordes al flujo vigente.
4. Documentar la lista final; no ejecutar migraciones ni borrar datos.

Resultado: 48 pruebas aprobadas del flujo vigente y de relaciones Eloquent.
La prueba ModelosSitioTest construye las relaciones de los modelos conservados
y verifica que sus modelos relacionados existen, sin ejecutar operaciones de negocio.
Todos los modelos restantes pasan comprobación de sintaxis; las vistas compilan.

Se detectaron tres expectativas antiguas fallidas en CotizacionTest y JwtClienteTest:
texto de login, ruta antigua de cotización e issuer del JWT. Se ejecutaron esas
pruebas cargando las clases del ZIP anterior a la limpieza y fallan exactamente
las mismas tres, confirmando que son anteriores a esta tarea. No se modificó
la autenticación ni su contrato para adaptar estas pruebas.

Nota de revisión: Checkout, Lookup y Ticket ya importan Booking, que no existe
en app/Models. Es una dependencia previa del flujo de demostración y no se
introduce por esta limpieza; no se modificará como parte de este alcance.

## Revisiones posteriores

Se revisaron los 16 modelos y se retiraron 62 funciones sin consumidores:
consultas de administración y taquilla, cálculos locales de cupos e importes,
generación de QR y getters sin uso. Se conservaron casts, hooks, JWT,
relaciones Eloquent y consultas del buscador y propiedad de reservas.
Las 48 pruebas del flujo vigente pasaron después de esa limpieza.

Se eliminaron también TipoCambio, Support/ConversorMoneda y Reserva::tipoCambio,
sin consumidores activos. Quedan 15 modelos. Los importes USD/Bs y el tipo
de cambio se reciben del CRM. No se eliminaron tablas ni datos.
Tras este último cambio pasaron 26 pruebas relacionadas (191 aserciones).