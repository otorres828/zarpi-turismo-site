# Fechas en formularios del sitio Rodando

Los campos de parada-site muestran dd/mm/aaaa, independientemente del idioma
del navegador. Livewire, parámetros de búsqueda y validaciones PHP conservan
Y-m-d. Los valores iniciales en mount permanecen en ese formato interno.

## Componente y recursos

`x-form.date-input` utiliza Flatpickr en español y vincula la propiedad con
`$wire.entangle`. Respeta wire:model.live; sin ese modificador, el valor se
sincroniza al ejecutar una acción Livewire. El buscador lo usa para fecha.

Los layouts app y home incluyen components.layout.header.styles para los estilos
de Flatpickr y Toastify, y components.layout.header.scripts para Flatpickr,
su traducción es, crm-fechas.js y Toastify, en ese orden.

Los recursos se sirven localmente con asset(). data-navigate-once evita
duplicar registros al navegar con Livewire. El archivo crm-fechas.js y el
objeto Alpine crmFecha conservan sus nombres por compatibilidad; su
consumidor en este proyecto es el sitio público.

## Calendario y entrada manual

El calendario mantiene el formato español también en móvil. Permite elegir
o escribir una fecha, completa separadores y acepta pegar los dígitos.
12/11/2026 representa el 12 de noviembre y se sincroniza como 2026-11-12.

Una entrada parcial, imposible o fuera de min/max limpia el valor interno;
no conserva la fecha válida anterior. Los límites se reciben en ISO.
El buscador usa today() como mínimo y valida también en PHP. El calendario
no sustituye la validación del servidor.

Los cambios de Livewire actualizan el calendario y vaciar la propiedad limpia
el campo. morph.updated refresca los límites. Al retirar el componente se
destruye Flatpickr y se eliminan sus listeners.

El componente admite with-time para mostrar dd/mm/aaaa hh:mm en 24 horas,
con valor interno Y-m-dTH:i. El buscador solo solicita fecha.

La fecha elegida no reemplaza el horario completo de salida del tramo:
los selectores de terminales requieren una salida posterior a now(), con
fecha y hora completas, incluyendo cruces de medianoche.
