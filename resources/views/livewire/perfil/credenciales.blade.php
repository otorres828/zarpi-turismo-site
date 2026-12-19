{{-- Formulario Livewire para actualizar la contraseña del viajero. --}}

<x-perfil.pagina
    titulo="Cambiar contraseña"
    seccion="perfil"
    :padre="['perfil', 'Datos de tu cuenta']"
>

    <form class="cuenta-ficha" method="POST" x-data
        x-on:submit.prevent="$wire.actualizarClave($el.elements.current_password.value, $el.elements.password.value, $el.elements.password_confirmation.value)"
    >

        <p class="cuenta-instruccion">Al guardar la nueva contraseña, cerraremos esta sesión.</p>

        <div class="viajero-fields cuenta-credenciales">

            <x-perfil.campo-clave
                nombre="current_password"
                etiqueta="Contraseña actual"
                autocomplete="current-password"
            />

            <x-perfil.campo-clave
                nombre="password"
                etiqueta="Nueva contraseña"
                autocomplete="new-password"
                ayuda="Usa al menos 8 caracteres, con letras y números."
            />

            <x-perfil.campo-clave
                nombre="password_confirmation"
                etiqueta="Confirmar nueva contraseña"
                autocomplete="new-password"
            />

        </div>

        <div class="cuenta-botones">

            <button type="submit" class="home-button home-button-small" wire:loading.attr="disabled">Actualizar contraseña</button>

            <a href="{{ route('perfil') }}" class="cuenta-secundario" wire:navigate>Cancelar</a>

        </div>

    </form>

</x-perfil.pagina>
