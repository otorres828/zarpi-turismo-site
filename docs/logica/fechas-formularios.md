# Fechas en formularios

`resources/views/components/form/date-input.blade.php` utiliza Flatpickr mediante `public/js/crm-fechas.js` y el componente Alpine `crmFecha`. Los nombres se conservan por compatibilidad, aunque su consumidor actual sea Zarpi Travel.

## Formatos y enlaces

- Presentación de fecha: `dd/mm/aaaa`.
- Valor interno de fecha: `Y-m-d`.
- `with-time` presenta también la hora y conserva un valor interno con hora.
- `wire:model` enlaza mediante `$wire.entangle`; el modificador `.live` hace ese enlace en vivo.
- `local-model` vincula un borrador Alpine local mediante watchers, sin sincronizar cada edición con el servidor.

`$localModel`, `$property` y `$binding` se calculan en el componente Blade. El catálogo de viajeros usa un formulario local y envía sus valores al guardar; `MisViajeros::guardarPasajero()` valida `fechaNacimiento` con `date_format:Y-m-d` y `before_or_equal:today`.

Los includes `components/layout/header/styles` y `scripts` de los layouts cargan los recursos locales de calendario. El script administra la entrada, los límites y la limpieza del componente al navegar. El calendario complementa la validación del servidor.

El filtro de fecha de `/resultados` es un selector de mes, no este campo Flatpickr. No existe un buscador de terminales conectado que solicite origen, destino y una fecha de viaje.
