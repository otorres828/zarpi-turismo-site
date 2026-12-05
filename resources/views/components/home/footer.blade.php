<footer class="rodando-home home-footer">

    <div class="home-container home-footer-top">

        <div>

            <a class="home-brand" href="{{ route('home') }}" wire:navigate>
                <img class="home-logo" src="{{ asset('assets/img/logo/icon-header.png') }}" alt="Rodando" width="2172" height="724" loading="lazy">
            </a>
            <p>Conectamos caminos.<br>Acercamos historias.</p>

        </div>

        <nav aria-label="Explorar Rodando">
            <h2>Tu próximo viaje</h2>
            <a href="{{ route('home') }}#buscar-viaje">Buscar pasajes</a>
            <a href="{{ route('home') }}#destinos">Descubrir destinos</a>
            <a href="{{ route('lookup') }}" wire:navigate>Consultar mi reserva</a>
        </nav>

        <nav aria-label="Ayuda y cuenta">
            <h2>Estamos contigo</h2>
            <a href="{{ route('help') }}" wire:navigate>Centro de ayuda</a>
            <a href="{{ route('login') }}" wire:navigate>Iniciar sesión</a>
            <a href="{{ route('register') }}" wire:navigate>Crear mi cuenta</a>
        </nav>

        <p class="home-footer-motto">Venezuela,<br><span>siempre en movimiento.</span></p>

    </div>

    <div class="home-container home-footer-bottom">

        <span>© {{ now()->year }} Rodando. Todos los derechos reservados.</span>
        <span>Hecho para seguir rodando <span aria-hidden="true">↗</span></span>

    </div>

</footer>
