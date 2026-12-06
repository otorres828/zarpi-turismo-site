# Documentación de Zarpi Travel — sitio turístico

- [Home](home/README.md): secciones y presentación de la página de inicio.
- [Lógica de negocio](logica/README.md): consultas, estados y validaciones.
- [Identidad visual](identidad-visual.md): referencia existente.
- [Reglas del backend](servicios/README.md): selección de documentación del CRM; los servicios permanecen en `parada-cms` y el sitio consumirá su API.
- [Arquitectura](arquitectura/soporte-y-entidades.md): documentación existente pendiente de revisar contra el código del sitio.

Actualizar los documentos junto con cada cambio de implementación. Mantener la presentación en `home/` y las reglas funcionales en `logica/`. Distinguir siempre lo implementado de lo pendiente; los textos promocionales no demuestran que un flujo esté disponible.

- [Login de pasajeros](modulos/auth/login.md)

- [Registro de viajeros](modulos/auth/register.md)

- [Home de turismo: maqueta general y API de agencia](home/README.md)
- [Servicio del Home de agencia](servicios/home.md)

## Convenciones de las vistas Blade

Cada vista y componente comienza con un comentario Blade que identifica su propósito. La vista de página compone las secciones y conserva la estructura general. Usa cuatro espacios por nivel y coloca las directivas de bucles y condicionales en líneas propias.

Antes de crear un componente, revisa los existentes. Los controles de formulario compartidos van en `resources/views/components/form`. Los listados, tablas y acordeones propios de una sección van en la carpeta de esa sección. Declara los datos de entrada con `@props` y conserva las acciones y validaciones en el componente Livewire que gestiona el formulario.
