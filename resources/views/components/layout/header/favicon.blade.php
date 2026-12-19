{{-- ICONO DE PESTAÑA DEL DOMINIO DE LA AGENCIA O DE ZARPI TRAVEL. --}}
@php($favicon = \App\Support\TiendaAgencia::datos()['favicon_url'] ?? null)

@if ($favicon)

    <link rel="icon" href="{{ $favicon }}">

@else

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="64x64">

@endif
