@props(['hasError' => false, 'errorMessage' => ''])

<div class="space-y-2">

    <label for="login-password" class="block text-sm font-semibold">Contraseña</label>

    <div class="relative">

        <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg text-slate-400" aria-hidden="true">lock</span>

    <input
        {{ $attributes }}
        id="login-password"
        name="password"
        type="password"
        x-bind:type="mostrarPassword ? 'text' : 'password'"
        autocomplete="current-password"
        maxlength="255"
        placeholder="••••••••"
        aria-invalid="{{ $hasError ? 'true' : 'false' }}"
        @if ($hasError) aria-describedby="login-password-error" @endif
        class="h-12 w-full rounded-xl border pl-12 pr-4 text-sm outline-none focus:border-[#0091FF] focus:ring-2 focus:ring-[#0091FF]/10 {{ $hasError ? 'border-red-400' : 'border-slate-200' }}"
    >

    </div>

    @if ($hasError)

        <p id="login-password-error" class="text-xs text-red-600" role="alert">{{ $errorMessage }}</p>

    @endif

</div>
