{{-- MODAL DE CALIFICACIÓN DE LA EXPERIENCIA Y DE LOS GUÍAS DE LA RESERVA. --}}
@props(['guias', 'viaje' => null])

<div class="calificacion-accion" x-data>

    <button type="button" class="home-button home-button-small" aria-haspopup="dialog" aria-controls="calificacion-reserva"
        x-on:click="$refs.calificacion.showModal()">
        <span class="material-symbols-outlined" aria-hidden="true">star</span>
        Calificar viaje
    </button>

    <dialog id="calificacion-reserva" x-ref="calificacion" wire:ignore.self aria-labelledby="calificacion-titulo"
        class="calificacion-dialog" x-on:close="$refs.contenidoCalificacion.scrollTop = 0">

        <form wire:submit="guardarCalificacion">

            <header class="calificacion-cabecera">

                <div>

                    <h2 id="calificacion-titulo" tabindex="-1" autofocus>¿Cómo estuvo tu viaje?</h2>

                    @if ($viaje)

                        <p>{{ $viaje }}</p>

                    @endif

                </div>

                <button type="button" class="calificacion-cerrar" aria-label="Cerrar calificación" x-on:click="$refs.calificacion.close()">
                    <span class="material-symbols-outlined" aria-hidden="true">close</span>
                </button>

            </header>

            <div class="calificacion-contenido" x-ref="contenidoCalificacion">

                <div class="calificacion-general">

                    <x-perfil.calificacion-estrellas
                        campo="puntuacion"
                        etiqueta="Puntuación general"
                        obligatorio
                    />

                </div>

                <div class="calificacion-comentarios">

                    <x-perfil.calificacion-comentario
                        campo="comentarioGeneral"
                        etiqueta="Comentario general"
                    />

                    <x-perfil.calificacion-comentario
                        campo="incomodidades"
                        etiqueta="Incomodidades"
                    />

                    <x-perfil.calificacion-comentario
                        campo="mejoras"
                        etiqueta="Qué podemos mejorar"
                    />

                </div>

                @error('guias')

                    <p role="alert" class="calificacion-error">{{ $message }}</p>

                @enderror

                @if ($guias->isNotEmpty())

                    <section class="calificacion-guias" aria-labelledby="calificacion-guias-titulo">

                        <h3 id="calificacion-guias-titulo">Guías del viaje</h3>
                        <p>Puedes dejar una opinión sobre cada guía.</p>

                        @foreach ($guias as $guia)

                            <x-perfil.calificacion-guia
                                :$guia
                                wire:key="calificacion-guia-{{ $guia->id }}"
                            />

                        @endforeach

                    </section>

                @endif

            </div>

            <footer class="calificacion-acciones">

                <button type="button" class="calificacion-secundario" x-on:click="$refs.calificacion.close()">Cerrar</button>

                <button type="submit" class="home-button home-button-small" wire:loading.attr="disabled" wire:target="guardarCalificacion">
                    Enviar calificación
                </button>

            </footer>

        </form>

    </dialog>

</div>
