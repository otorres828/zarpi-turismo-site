{{--
    PESTAÑAS DE PAQUETES
    Permite comparar precios y personas incluidas y consultar una oferta a la vez.
--}}
@props(['slug', 'paquetes', 'duracion', 'indiceInicial'])

<section class="program-offers" aria-labelledby="titulo-paquetes">
    <h2 id="titulo-paquetes">Paquetes disponibles</h2>

    @if ($paquetes)
        <div class="program-package" wire:key="paquetes-{{ $slug }}">
            <div
                class="package-tabs"
                role="tablist"
                aria-labelledby="titulo-paquetes"
                x-ref="pestanas"
                @keydown.right.prevent="$refs.pestanas.children[(activo + 1) % $refs.pestanas.children.length].focus()"
                @keydown.left.prevent="$refs.pestanas.children[(activo + $refs.pestanas.children.length - 1) % $refs.pestanas.children.length].focus()"
                @keydown.home.prevent="$refs.pestanas.firstElementChild.focus()"
                @keydown.end.prevent="$refs.pestanas.lastElementChild.focus()"
            >
                @foreach ($paquetes as $id => $paquete)
                    <button
                        class="package-tab"
                        type="button"
                        role="tab"
                        id="tab-{{ $slug }}-{{ $id }}"
                        aria-controls="panel-{{ $slug }}-{{ $id }}"
                        aria-selected="{{ $loop->index === $indiceInicial ? 'true' : 'false' }}"
                        tabindex="{{ $loop->index === $indiceInicial ? 0 : -1 }}"
                        x-bind:aria-selected="activo === {{ $loop->index }} ? 'true' : 'false'"
                        x-bind:tabindex="activo === {{ $loop->index }} ? 0 : -1"
                        @click="activo = {{ $loop->index }}"
                        @focus="activo = {{ $loop->index }}"
                    >
                        <strong>{{ $paquete['nombre'] }}</strong>
                        <span>{{ trans_choice('1 persona|:count personas', $paquete['personas_incluidas']) }} · USD {{ number_format($paquete['precio'], 2) }}</span>
                    </button>
                @endforeach
            </div>

            @foreach ($paquetes as $id => $paquete)
                <x-programaciones.paquete
                    :id="$id"
                    :slug="$slug"
                    :paquete="$paquete"
                    :duracion="$duracion"
                    :indice="$loop->index"
                    :indice-inicial="$indiceInicial"
                />
            @endforeach
        </div>
    @else
        <p>No hay paquetes disponibles para esta salida.</p>
    @endif
</section>
