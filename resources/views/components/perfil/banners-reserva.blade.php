{{-- Banners de los paquetes adquiridos, en el orden en que figuran en la reserva. --}}
@props(['banners'])

@if ($banners->isNotEmpty())
    <div class="reserva-banners">
        @foreach ($banners as $banner)
            <figure>
                <img src="{{ $banner['url'] }}" alt="" decoding="async">
                @if ($banner['nombre'])
                    <figcaption>{{ $banner['nombre'] }}</figcaption>
                @endif
            </figure>
        @endforeach
    </div>
@endif
