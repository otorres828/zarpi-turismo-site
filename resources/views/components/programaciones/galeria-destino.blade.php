{{-- GALERÍA DEL DESTINO — Fotos de la salida con navegación manual y créditos. --}}
@props(['programacion'])

<section class="destination-gallery" aria-label="Fotos de {{ $programacion['destino'] }}" x-data="{ foto: 0 }">

    <header class="program-banner">

        @foreach ($programacion['galeria'] as $foto)

            <img src="{{ asset($foto['imagen']) }}" alt="{{ $foto['alt'] }}"
                x-show="foto === {{ $loop->index }}" @unless ($loop->first) style="display: none" @endunless>

        @endforeach

        <div>

            <p>{{ $programacion['destino'] }} · {{ $programacion['fecha'] }}</p>
            <h1>{{ $programacion['nombre'] }}</h1>
            <a href="{{ route('resultados', \App\Support\TiendaAgencia::id() === null ? ['agencia' => $programacion['agencia_id']] : []) }}" wire:navigate>{{ $programacion['agencia'] }} ↗</a>

        </div>

    </header>

    @if (count($programacion['galeria']) > 1)

        <div class="gallery-toolbar">

            <div class="gallery-credits">

                @foreach ($programacion['galeria'] as $foto)

                    @isset($foto['autor'])

                        <small x-show="foto === {{ $loop->index }}" @unless ($loop->first) style="display:none" @endunless>
                            Foto de <a href="{{ $foto['fuente'] }}">{{ $foto['autor'] }}</a> · <a href="{{ $foto['licencia_url'] }}">{{ $foto['licencia'] }}</a>
                        </small>

                    @endisset

                @endforeach

            </div>

            <button type="button" aria-label="Foto anterior" @click="foto = (foto + {{ count($programacion['galeria']) - 1 }}) % {{ count($programacion['galeria']) }}">‹</button>

            <span aria-live="polite"><span x-text="foto + 1">1</span> / {{ count($programacion['galeria']) }}</span>

            <button type="button" aria-label="Foto siguiente" @click="foto = (foto + 1) % {{ count($programacion['galeria']) }}">›</button>

        </div>

    @endif

</section>
