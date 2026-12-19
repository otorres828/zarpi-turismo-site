# Documentación de Zarpi Travel

Referencia revisada contra el código el 9 de diciembre de 2026. Describe las rutas y el flujo turístico actuales, diferenciando piezas conectadas de archivos heredados.

- [Dominios, middleware y ejemplo de destinos](logica/dominios.md): recorrido por archivo, línea y variable.
- [Lógica de negocio](logica/README.md): búsqueda, filtros, fechas y contexto de agencia.
- [Home](home/README.md): secciones, datos y presentación.
- [Cuenta del viajero](modulos/perfil/cuenta.md): inicio Livewire, perfil, viajeros y reservas.
- [Login](modulos/auth/login.md), [registro](modulos/auth/register.md) y [detalle de programación](modulos/viajes/detalle-programacion.md).
- [Servicios](servicios/README.md): consultas vigentes y servicios HTTP conservados sin checkout conectado.
- [Arquitectura](arquitectura/soporte-y-entidades.md) e [inventario de clases](arquitectura/clases.md).
- [Páginas legales](modulos/publico/paginas-legales.md) e [identidad visual](identidad-visual.md).

## Estándares de programación

- [Estándar de programación del sitio](estandar-programacion-sitio.md).
- [Convenciones para vistas Blade del sitio](estandar-vistas.md).
- [Estándar de programación del CRM](estandar-programacion-crm/README.md).

## Mantenimiento

Actualizar la documentación con la implementación. Usar `home/` para presentación, `logica/` para reglas y `modulos/` para pantallas. Un método existente sin ruta o consumidor no debe describirse como una función disponible al usuario. Los resultados de pruebas antiguos no acreditan el estado actual.

Las vistas Blade explican su propósito mediante un comentario inicial; las páginas componen secciones. Los controles compartidos están en `resources/views/components/form`. Los formularios mantienen su validación obligatoria en el servidor, aunque haya validación de navegador.

La documentación antigua de checkout por tramos, terminales y pantallas eliminadas fue retirada. El inventario actual señala los servicios y clases heredados que aún existen; no se han borrado código ni datos para hacer esta revisión.
