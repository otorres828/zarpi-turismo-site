@props(['hasError' => false, 'errorMessage' => ''])

<div class="space-y-2">

    <label for="login-email" class="block text-sm font-semibold">Correo electrónico</label>

    <div class="relative">

        <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg text-slate-400" aria-hidden="true">mail</span>

    <input
        {{ $attributes }}
        id="login-email"
        name="email"
        type="email"
        autocomplete="username"
        maxlength="255"
        placeholder="ejemplo@correo.com"
        aria-invalid="{{ $hasError ? 'true' : 'false' }}"
        @if ($hasError) aria-describedby="login-email-error" @endif
        class="h-12 w-full rounded-xl border pl-12 pr-4 text-sm outline-none focus:border-[#0091FF] focus:ring-2 focus:ring-[#0091FF]/10 {{ $hasError ? 'border-red-400' : 'border-slate-200' }}"
    >

    </div>

    @if ($hasError)

        <p id="login-email-error" class="text-xs text-red-600" role="alert">{{ $errorMessage }}</p>

    @endif

</div>
