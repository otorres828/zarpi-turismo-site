{{--
    AUTH/REGISTER — SITIO Rodando
    Crea una cuenta de viajero y abre su sesión.

    Componentes utilizados:
    - <x-login.hero />: Presentación compartida del sitio.
    - <x-register.form />: Datos personales y credenciales.
    - <x-layout.loader.fullpage />: Indicador de registro.
--}}

@section('title', 'Crear cuenta')

<div x-data="registro" class="grid min-h-[calc(100vh-80px)] font-display text-[#091C3B] lg:grid-cols-2">

    <x-login.hero />

    <main class="flex items-center justify-center bg-slate-50 px-5 py-10 sm:px-10">

        <div class="w-full max-w-[480px] rounded-2xl border border-slate-100 bg-white p-6 sm:p-8">

            <nav class="mb-8 flex gap-8 border-b border-slate-200 text-sm font-bold" aria-label="Acceso a la cuenta">
                <a href="{{ route('login') }}" wire:navigate class="pb-4 pt-2 text-slate-500 hover:text-[#0091FF]">Iniciar sesión</a>
                <span class="border-b-[3px] border-[#0091FF] pb-4 pt-2 text-[#0091FF]" aria-current="page">Crear cuenta</span>
            </nav>

            <h1 class="text-2xl font-extrabold">Empieza tu próximo viaje</h1>
            <p class="mb-7 mt-2 text-sm text-slate-500">Crea tu cuenta para gestionar tus pasajes.</p>

            <x-register.form />

        </div>

    </main>

    <x-layout.loader.fullpage
        wire:loading.delay
        wire:target="submit"
    />

</div>

@include('components.register.script')
