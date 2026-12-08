{{-- Edición de credenciales desde los datos de la cuenta del viajero. --}}
@component('layouts.home')
    <x-perfil.pagina :titulo="$correo ? 'Cambiar correo electrónico' : 'Cambiar contraseña'" seccion="perfil" :padre="['perfil', 'Datos de tu cuenta']">
        <form class="cuenta-ficha" method="POST"
            action="{{ route($correo ? 'perfil.correo.actualizar' : 'perfil.clave.actualizar') }}">
            @csrf
            @method('PATCH')

            <p class="cuenta-instruccion">
                {{ $correo ? 'Usarás el nuevo correo para iniciar sesión.' : 'Al guardar la nueva contraseña, cerraremos esta sesión.' }}
            </p>
            <div class="viajero-fields cuenta-credenciales">
                @if ($correo)
                    <div>
                        <label for="email">Nuevo correo electrónico</label>
                        <input id="email" name="email" type="email" autocomplete="email" maxlength="255"
                            value="{{ old('email', auth('web')->user()->email) }}" required
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email') <small id="email-error">{{ $message }}</small> @enderror
                    </div>
                @endif
                <x-perfil.campo-clave nombre="current_password" etiqueta="Contraseña actual" autocomplete="current-password" />
                @unless ($correo)
                    <x-perfil.campo-clave nombre="password" etiqueta="Nueva contraseña" autocomplete="new-password"
                        ayuda="Usa al menos 8 caracteres, con letras y números." />
                    <x-perfil.campo-clave nombre="password_confirmation" etiqueta="Confirmar nueva contraseña" autocomplete="new-password" />
                @endunless
            </div>
            <div class="cuenta-botones">
                <button type="submit" class="home-button home-button-small">{{ $correo ? 'Actualizar correo' : 'Actualizar contraseña' }}</button>
                <a href="{{ route('perfil') }}" class="cuenta-secundario">Cancelar</a>
            </div>
        </form>
    </x-perfil.pagina>
@endcomponent
