{{-- Comparte el enlace público de la opción seleccionada en esta salida. --}}
@props(['programacion', 'paquete'])
@php
    $url = route('agencias.programaciones.show', [
        'agencia_id' => $programacion['agencia_id'],
        'programacion_id' => $programacion['slug'] ?? $programacion['id'],
        'opcion' => $paquete['id'],
    ]);
    $titulo = $programacion['nombre'].' · '.$paquete['nombre'];
    $enlace = rawurlencode($url);
    $canales = [
        ['WhatsApp', 'chat', 'https://wa.me/?text='.rawurlencode($titulo."\n".$url)],
        ['Facebook', 'f', 'https://www.facebook.com/sharer/sharer.php?u='.$enlace],
        ['X', '𝕏', 'https://twitter.com/intent/tweet?text='.rawurlencode($titulo).'&url='.$enlace],
        ['Correo', 'mail', 'mailto:?subject='.rawurlencode($titulo).'&body='.$enlace],
    ];
@endphp

<div class="package-share" x-data="{ abierto: false, copiado: false, manual: false }"
    @click.outside="abierto = false" @focusout="if (!$el.contains($event.relatedTarget)) abierto = false"
    @keydown.escape="if (abierto) { abierto = false; $refs.boton.focus() }">
    <button type="button" class="package-share-trigger" x-ref="boton"
        aria-label="Compartir el paquete {{ $paquete['nombre'] }}" title="Compartir paquete"
        :aria-expanded="abierto.toString()" aria-controls="compartir-{{ $paquete['id'] }}"
        @click="abierto = !abierto; manual = false; copiado = false">
        <span class="material-symbols-outlined" aria-hidden="true">share</span>
    </button>
    <div class="package-share-panel" id="compartir-{{ $paquete['id'] }}" x-show="abierto" style="display: none">
        <button type="button" @click="(async () => { try {
            await navigator.clipboard.writeText($refs.enlace.value); copiado = true; manual = false
        } catch {
            manual = true; $nextTick(() => { $refs.enlace.focus(); $refs.enlace.select() })
        } })()">
            <span class="material-symbols-outlined" aria-hidden="true">link</span>
            <span role="status" x-text="copiado ? 'Enlace copiado' : 'Copiar enlace'">Copiar enlace</span>
        </button>
        <label x-show="manual" class="package-share-manual">Copia este enlace
            <input x-ref="enlace" type="url" value="{{ $url }}" readonly>
        </label>
        @foreach ($canales as [$nombre, $icono, $destino])
            <a href="{{ $destino }}" @if ($nombre !== 'Correo') target="_blank" rel="noopener noreferrer" @endif>
                <span class="{{ in_array($nombre, ['Facebook', 'X']) ? 'package-share-brand' : 'material-symbols-outlined' }}" aria-hidden="true">{{ $icono }}</span>
                {{ $nombre }}
            </a>
        @endforeach
    </div>
</div>
