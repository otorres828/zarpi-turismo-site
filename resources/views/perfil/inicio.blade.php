{{-- Portada privada desde la que el viajero elige un apartado de su cuenta. --}}
@component('layouts.home')
    <x-perfil.pagina titulo="Mi cuenta" seccion="inicio">
        <x-perfil.navegacion seccion="inicio" />
    </x-perfil.pagina>
@endcomponent
