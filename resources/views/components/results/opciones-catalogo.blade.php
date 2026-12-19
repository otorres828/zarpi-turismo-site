{{-- Opciones dependientes: Livewire en escritorio y borrador independiente en móvil. --}}
@props(['opciones', 'modelo', 'movil', 'grupo', 'etiqueta', 'buscable' => false])

<div class="home-filter-list"
    @if ($movil) wire:ignore @else wire:key="opciones-{{ $modelo }}-{{ md5(json_encode(array_column($opciones, 'id'))) }}" @endif
    x-data="{
        termino: '',
        normalizar(valor) { return String(valor ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim(); },
        coincide(nombre) { return this.normalizar(nombre).includes(this.normalizar(this.termino)); }
    }">
    @if ($buscable)
        <input class="home-filter-option-search" type="search" x-model="termino" maxlength="100"
            aria-label="Buscar en {{ mb_strtolower($etiqueta) }}" placeholder="Buscar {{ mb_strtolower($etiqueta) }}" autocomplete="off">
    @endif

    <div class="home-filter-list-options">
        @if ($movil)
            <template x-for="opcion in opciones.{{ $grupo }}" :key="'{{ $grupo }}-' + opcion.id">
                <label x-show="coincide(opcion.nombre)">
                    <input type="checkbox" :value="String(opcion.id)" x-model="borrador.{{ $modelo }}"
                        :disabled="cargando || aplicando"
                        @if ($grupo !== 'destinos') x-on:change="$nextTick(() => cambiarNivel('{{ $modelo }}'))" @endif>
                    <span x-text="opcion.nombre"></span>
                </label>
            </template>
            <p class="home-filter-list-empty" x-show="opciones.{{ $grupo }}.length === 0">{{ $grupo === 'origenes' ? 'No hay orígenes disponibles.' : 'No hay '.mb_strtolower($etiqueta).' disponibles.' }}</p>
            @if ($buscable)
                <p class="home-filter-list-empty" x-show="opciones.{{ $grupo }}.length > 0 && !opciones.{{ $grupo }}.some(opcion => coincide(opcion.nombre))">Sin coincidencias.</p>
            @endif
        @else
            @forelse ($opciones as $opcion)
                <label wire:key="opcion-{{ $modelo }}-{{ $opcion['id'] }}" x-show="coincide(@js($opcion['nombre']))">
                    <input type="checkbox" value="{{ $opcion['id'] }}" wire:model.live="{{ $modelo }}"
                        wire:loading.attr="disabled" wire:target="origenesSeleccionados,estadoDestino,categoriasSeleccionadas,agenciasSeleccionadas">
                    <span>{{ $opcion['nombre'] }}</span>
                </label>
            @empty
                <p class="home-filter-list-empty">{{ $grupo === 'origenes' ? 'No hay orígenes disponibles.' : 'No hay '.mb_strtolower($etiqueta).' disponibles.' }}</p>
            @endforelse
            @if ($buscable && $opciones)
                <p class="home-filter-list-empty" x-show="!@js(array_column($opciones, 'nombre')).some(nombre => coincide(nombre))" x-cloak>Sin coincidencias.</p>
            @endif
        @endif
    </div>
</div>
