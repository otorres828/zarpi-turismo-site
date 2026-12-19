# Estándar de programación del CRM

El CRM de Zarpi Travel usa Laravel, Livewire, Blade, Alpine y AdminLTE. Esta guía se aplica al panel Admin y al panel de Agencias. Las rutas de código de esta guía son relativas al repositorio `zarpi-turismo-crm`. El sitio tiene su propio [estándar de programación](../estandar-programacion-sitio.md).

## Referencias

- [Backend, módulos y permisos](references/backend-y-modulos.md).
- [Vistas y componentes](references/vistas-y-componentes.md).
- [Alpine y formularios](references/alpine-y-formularios.md).

## Forma de trabajo

- Revisar el módulo equivalente, su vista, su modelo y sus permisos antes de editar. Usar `List*`, `Save*` y `Detail*` según las pantallas que realmente existen. Las clases están en `app/Livewire/{Panel}/{Modulo}`, las vistas en `resources/views/livewire/{panel}/{modulo}` y los componentes en la carpeta del módulo.
- Ordenar los métodos con `mount` seguido de `render`. En `Save*` ubicar `save` tras `render` y dejar `editar`, hooks y auxiliares debajo. En edición, `mount` carga el modelo dentro del ámbito autorizado y `editar(Modelo $modelo)` carga sus valores en el formulario.
- Mantener las consultas reutilizables en el modelo y las operaciones de negocio en el servicio correspondiente. Reutilizar las constantes de estado de `ModelHelper` para catálogos y las del modelo para pagos, reservas y programaciones.
- Mantener menú, rutas, imports y permisos agrupados en el mismo orden. En el panel de Agencias, derivar la agencia de la sesión autorizada y aplicar ese alcance a consultas, acciones y exportaciones. Adaptar el guard, middleware y permisos del panel. Los permisos de entrada y las acciones de escritura o descarga se comprueban en el servidor.
- Usar cuatro espacios, UTF-8, finales LF y salto final conforme a `.editorconfig`. Separar claves y valores de arrays de validación por línea. En consultas largas del CRM se usan closures explícitas con `function ($query) { ... }` según la convención de ese código.
- Mantener el formato de las vistas con líneas en blanco entre bloques, componentes, controles y directivas. Los componentes con cero o un atributo van en una línea. Con varios atributos, aplicar la [regla y excepciones del CRM](references/vistas-y-componentes.md#espaciado-e-indentación).
- Para columnas y relaciones nuevas se edita la migración original durante el desarrollo actual. Las bases existentes se actualizan con SQL incremental. Mantener compatibilidad al abrir registros antiguos y verificar la carga de la demo cuando cambie su esquema.

## Documentación y verificación

- Documentar módulos Livewire en `docs/modulos/{panel}/{modulo}` y servicios en `docs/servicios`. Usar los archivos vigentes del módulo como referencia y enlazar la documentación desde su índice.
- Describir permisos, entradas, acciones y validaciones con ejemplos del CRM. Actualizar el documento del módulo cuando cambien sus reglas.
- Verificar desde la ruta normal del módulo. En listados revisar filtros, orden, paginación y estados vacíos. En operaciones revisar permisos, validación y guardado. En widgets Alpine comprobar que funcionen al entrar, salir y volver por navegación Livewire.
- Seguir el protocolo de objetivo, trabajo y revisión de las [instrucciones del repositorio](../../.agents/AGENTS.md).
