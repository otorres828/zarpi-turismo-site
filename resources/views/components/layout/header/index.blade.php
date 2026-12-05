{{--
    CABECERA DEL SITIO
    Componentes utilizados:
    - <x-results.header />: Cabecera y edición de búsqueda en resultados.
    - <x-layout.header.mobile />: Menú móvil compartido con el home.
    - <livewire:components.navigation />: Navegación de las demás pantallas.
--}}

@if (request()->routeIs('results', 'trip'))
    <x-results.header
        :origen="is_string(request('origen')) ? request('origen') : ''"
        :destino="is_string(request('destino')) ? request('destino') : ''"
        :fecha="is_string(request('fecha')) ? request('fecha') : today()->toDateString()"
    />
    @if (request()->routeIs('results'))
        <x-layout.header.mobile />
    @endif
@else
    <livewire:components.navigation />
@endif
