{{-- Consulta y edición de los datos personales del viajero. --}}

<x-perfil.pagina
    titulo="Datos de tu cuenta"
    seccion="perfil"
>

    <div class="cuenta-ficha">

        @if ($editando)

            <form wire:submit="guardar">

                <div class="viajero-fields">

                    <label>Nombres

                        <input wire:model="nombre" autocomplete="given-name" maxlength="120" required>

                        @error('nombre') <small>{{ $message }}</small> @enderror

                    </label>

                    <label>Apellidos

                        <input wire:model="apellido" autocomplete="family-name" maxlength="120" required>

                        @error('apellido') <small>{{ $message }}</small> @enderror

                    </label>

                </div>

                <div class="cuenta-botones">

                    <button class="home-button home-button-small" type="submit" wire:loading.attr="disabled">Guardar cambios</button>

                    <button type="button" class="cuenta-secundario" wire:click="cancelar">Cancelar</button>

                </div>

            </form>

        @else

            <div class="cuenta-ficha-head">

                <h2>Información personal</h2>

                <button type="button" class="cuenta-editar" wire:click="$set('editando', true)">
                    <span class="material-symbols-outlined" aria-hidden="true">edit</span>Editar datos
                </button>

            </div>

            <dl class="cuenta-filas">

                <x-perfil.dato
                    etiqueta="Nombres"
                    icono="person"
                    :valor="$nombre"
                />

                <x-perfil.dato
                    etiqueta="Apellidos"
                    icono="badge"
                    :valor="$apellido"
                />

                <x-perfil.dato
                    etiqueta="Correo electrónico"
                    icono="mail"
                    :valor="auth('web')->user()->email"
                />

                <x-perfil.dato
                    etiqueta="Contraseña"
                    icono="lock"
                    valor="••••••••"
                    :url="route('perfil.clave')"
                />

            </dl>

        @endif

    </div>

    @if (session('perfil-guardado'))

        <p role="status" class="cuenta-confirmacion">{{ session('perfil-guardado') }}</p>

    @endif

</x-perfil.pagina>
