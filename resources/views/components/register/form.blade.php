<form x-ref="form" x-on:submit.prevent="preGuardar" novalidate class="space-y-5">

    <x-register.campo
        nombre="name"
        etiqueta="Nombres"
        autocomplete="given-name"
    />

    <x-register.campo
        nombre="lastname"
        etiqueta="Apellidos"
        autocomplete="family-name"
    />

    <x-register.campo
        nombre="email"
        etiqueta="Correo electrónico"
        tipo="email"
        autocomplete="email"
    />

    <x-register.campo
        nombre="password"
        etiqueta="Contraseña"
        tipo="password"
        autocomplete="new-password"
    />

    <p class="text-xs text-slate-500">Usa al menos 8 caracteres, con letras y números.</p>

    <x-register.campo
        nombre="password_confirmation"
        etiqueta="Confirmar contraseña"
        tipo="password"
        autocomplete="new-password"
    />

    <x-form.switch x-model="mostrarPassword">
        Mostrar contraseñas
    </x-form.switch>

    <div class="space-y-2">

        <label class="flex cursor-pointer items-start gap-2 text-sm text-slate-600">

            <input name="terms" type="checkbox" wire:model="terms" class="mt-1 accent-[#0091FF]">

            <span>Acepto los términos y condiciones de Zarpi Travel.</span>
        </label>

        <p class="text-sm text-slate-600">
            <a class="underline" href="{{ route('terminos-condiciones') }}" target="_blank" rel="noopener">Leer términos y condiciones</a>
            · <a class="underline" href="{{ route('politicas-privacidad') }}" target="_blank" rel="noopener">Consultar política de privacidad</a>
        </p>

        @error('terms')

            <p class="text-xs text-red-600" role="alert">{{ $message }}</p>

        @enderror

    </div>

    <button type="submit" x-bind:disabled="procesando" wire:loading.attr="disabled" wire:target="submit" class="boton-naranja w-full rounded-xl px-5 py-3.5 font-bold disabled:cursor-not-allowed disabled:opacity-50">
        <span x-text="procesando ? 'Creando cuenta…' : 'Crear cuenta'">Crear cuenta</span>
    </button>

</form>
