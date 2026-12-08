{{-- Estado registrado por el CRM para la reserva del viajero. --}}
@props(['reserva'])
<span class="viajero-estado" data-estado="{{ $reserva->estado_pago }}">{{ $reserva->etiqueta_estado }}</span>
