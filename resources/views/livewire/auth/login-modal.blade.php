<div x-data="loginModal" class="font-display text-[#091C3B]">

    <x-login.form :ruta-registro="route('register', ['tarifa' => $tarifaId])" />

</div>

@include('components.login.script', ['nombreAlpine' => 'loginModal'])
