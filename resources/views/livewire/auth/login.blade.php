{{--
    LOGIN — SITIO Rodando
    Autentica viajeros con su correo y contraseña.

    Componentes utilizados:
    - <x-login.hero />: Presentación del sitio.
    - <x-login.email-input />: Correo electrónico y errores.
    - <x-login.password-input />: Contraseña y errores.
    - <x-login.card-footer />: Acción de ingreso y enlaces.
    - <x-layout.loader.fullpage />: Indicador de autenticación.
--}}

@section('title', 'Iniciar sesión')

<div x-data="login" class="grid min-h-[calc(100vh-80px)] font-display text-[#091C3B] lg:grid-cols-2">

    <x-login.hero />

    <main class="flex items-center justify-center bg-slate-50 px-5 py-10 sm:px-10">

        <div class="w-full max-w-[480px] rounded-2xl border border-slate-100 bg-white p-6 sm:p-8">

            <nav class="mb-8 flex gap-8 border-b border-slate-200 text-sm font-bold" aria-label="Acceso a la cuenta">
                <span class="border-b-[3px] border-[#0091FF] pb-4 pt-2 text-[#0091FF]" aria-current="page">Iniciar sesión</span>
                <a href="{{ route('register') }}" wire:navigate class="pb-4 pt-2 text-slate-500 hover:text-[#0091FF]">Crear cuenta</a>
            </nav>

            <h1 class="text-2xl font-extrabold">¡Bienvenido de nuevo!</h1>
            <p class="mb-7 mt-2 text-sm text-slate-500">Ingresa tus credenciales para gestionar tus pasajes.</p>

            @if (session('clave-actualizada'))
                <p role="status" class="mb-5 rounded-lg bg-blue-50 p-3 text-sm text-blue-900">{{ session('clave-actualizada') }}</p>
            @endif
            <x-login.form />

        </div>

    </main>

    <x-layout.loader.fullpage
        wire:loading.delay
        wire:target="submit"
    />

</div>

@include('components.login.script')
