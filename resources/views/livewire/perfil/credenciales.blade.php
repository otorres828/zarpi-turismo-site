{{-- Formularios Livewire para actualizar las credenciales del viajero. --}}
<x-perfil.pagina :titulo="$correo ? 'Cambiar correo electrónico' : 'Cambiar contraseña'" seccion="perfil"
    :padre="['perfil', 'Datos de tu cuenta']">
    <form class="cuenta-ficha" method="POST" x-data
        @if ($correo)
            x-on:submit.prevent="$wire.actualizarCorreo($el.elements.current_password.value)"
        @else
            x-on:submit.prevent="$wire.actualizarClave($el.elements.current_password.value, $el.elements.password.value, $el.elements.password_confirmation.value)"
        @endif
    >
        <p class="cuenta-instruccion">
            {{ $correo ? 'Usarás el nuevo correo para iniciar sesión.' : 'Al guardar la nueva contraseña, cerraremos esta sesión.' }}
        </p>

        <div class="viajero-fields cuenta-credenciales">
            @if ($correo)
                <div>
                    <label for="email">Nuevo correo electrónico</label>
                    <input id="email" name="email" type="email" autocomplete="email" maxlength="255"
                        wire:model="email" required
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
            <button type="submit" class="home-button home-button-small" wire:loading.attr="disabled">
                {{ $correo ? 'Actualizar correo' : 'Actualizar contraseña' }}
            </button>
            <a href="{{ route('perfil') }}" class="cuenta-secundario" wire:navigate>Cancelar</a>
        </div>
    </form>
</x-perfil.pagina>
