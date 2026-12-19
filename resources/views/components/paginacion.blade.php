{{-- Paginación compartida de los listados de Zarpi. --}}
@props(['paginaActual', 'totalPaginas', 'ruta', 'etiqueta', 'parametro' => 'pagina', 'filtros' => []])

@php
    $inicio = max(1, min($paginaActual - 2, $totalPaginas - 4));
    $fin = min($totalPaginas, $inicio + 4);
    $urlPagina = fn (int $pagina) => route($ruta, array_merge($filtros, [$parametro => $pagina]));
@endphp

@if ($totalPaginas > 1)

    <nav class="home-results-pagination" aria-label="{{ $etiqueta }}">

        @if ($paginaActual > 1)

            <a class="home-results-page-arrow" href="{{ $urlPagina($paginaActual - 1) }}" wire:navigate rel="prev" aria-label="Página anterior">
                <span class="material-symbols-outlined" aria-hidden="true">chevron_left</span>
                <span>Anterior</span>
            </a>

        @else

            <span class="home-results-page-arrow is-disabled" aria-disabled="true">
                <span class="material-symbols-outlined" aria-hidden="true">chevron_left</span>
                <span>Anterior</span>
            </span>

        @endif

        <div class="home-results-page-numbers">

            @if ($inicio > 1)

                <a href="{{ $urlPagina(1) }}" wire:navigate>1</a>

                @if ($inicio > 2)

                    <span class="home-results-page-ellipsis" aria-hidden="true">…</span>

                @endif

            @endif

            @for ($numeroPagina = $inicio; $numeroPagina <= $fin; $numeroPagina++)

                <a href="{{ $urlPagina($numeroPagina) }}" wire:navigate @class(['is-active' => $numeroPagina === $paginaActual]) @if ($numeroPagina === $paginaActual) aria-current="page" @endif>
                    {{ $numeroPagina }}
                </a>

            @endfor

            @if ($fin < $totalPaginas)

                @if ($fin < $totalPaginas - 1)

                    <span class="home-results-page-ellipsis" aria-hidden="true">…</span>

                @endif

                <a href="{{ $urlPagina($totalPaginas) }}" wire:navigate>{{ $totalPaginas }}</a>

            @endif

        </div>

        @if ($paginaActual < $totalPaginas)

            <a class="home-results-page-arrow" href="{{ $urlPagina($paginaActual + 1) }}" wire:navigate rel="next" aria-label="Página siguiente">
                <span>Siguiente</span>
                <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
            </a>

        @else

            <span class="home-results-page-arrow is-disabled" aria-disabled="true">
                <span>Siguiente</span>
                <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
            </span>

        @endif

    </nav>

@endif
