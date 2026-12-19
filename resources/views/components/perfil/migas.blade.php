{{-- Ruta desde la portada de cuenta hasta el apartado actual. --}}
@props(['titulo', 'padre' => null])

<nav class="cuenta-migas" aria-label="Ruta de la cuenta">

    <ol>
        <li><a href="{{ route('cuenta.index') }}" wire:navigate>Mi cuenta</a></li>

        @if ($padre)

            <li>
                <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
                <a href="{{ route($padre[0]) }}" wire:navigate>{{ $padre[1] }}</a>
            </li>

        @endif

        <li>
            <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
            <span aria-current="page">{{ $titulo }}</span>
        </li>
    </ol>

</nav>
