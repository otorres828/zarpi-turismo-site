@props(['rutaRegistro' => null])

<form id="loginForm" x-ref="form" x-on:submit.prevent="preGuardar" novalidate class="space-y-5">

    <x-login.email-input
        wire:model="email"
        :has-error="$errors->has('email')"
        :error-message="$errors->first('email')"
    />

    <x-login.password-input
        wire:model="password"
        :has-error="$errors->has('password')"
        :error-message="$errors->first('password')"
    />

    <div class="flex flex-wrap items-center justify-between gap-3 text-sm">

        <x-form.switch x-model="mostrarPassword">
            Mostrar contraseña
        </x-form.switch>

    </div>

    <x-login.card-footer :ruta-registro="$rutaRegistro" />

</form>
