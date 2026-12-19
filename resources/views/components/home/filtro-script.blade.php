{{-- Autocompletado y desplazamiento de carruseles; los resultados del Home no se filtran al escribir. --}}
@script
    <script>
        Alpine.data('homeTurismo', (programaciones = [], destinos = [], agencias = [], sugerencias = []) => ({
            programaciones,
            busqueda: '',
            origenHome: '',
            estadoDestinoHome: '',
            sugerencias,
            mostrarSugerencias: false,
            sugerenciasDisponibles() {
                const termino = this.normalizar(this.busqueda);
                if (!termino) return [];

                return this.sugerencias
                    .filter(sugerencia => this.normalizar(sugerencia.nombre + ' ' + sugerencia.detalle).includes(termino))
                    .slice(0, 6);
            },
            iconoSugerencia(tipo) {
                return ({ Destino: 'landscape', 'Próxima salida': 'event_available', Agencia: 'storefront' })[tipo] ?? 'search';
            },
            cerrarSugerencias() {
                this.mostrarSugerencias = false;
            },
            desplazarAgencias(direccion) {
                this.desplazarCarrusel('carouselAgencias', direccion);
            },
            desplazarCarrusel(nombre, direccion) {
                const carrusel = this.$refs[nombre];
                if (!carrusel) return;
                const maximo = Math.max(0, carrusel.scrollWidth - carrusel.clientWidth);
                if (maximo <= 2) return;
                const primerSlide = Array.from(carrusel.children).find(slide => slide.getBoundingClientRect().width > 0);
                const espacio = parseFloat(getComputedStyle(carrusel).columnGap) || 0;
                const paso = (primerSlide?.getBoundingClientRect().width || carrusel.clientWidth) + espacio;
                const destino = direccion > 0 && carrusel.scrollLeft >= maximo - 2
                    ? 0
                    : (direccion < 0 && carrusel.scrollLeft <= 2 ? maximo : carrusel.scrollLeft + paso * direccion);
                carrusel.scrollTo({
                    left: destino,
                    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                });
            },
            normalizar(valor) {
                return String(valor ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
            },
            coincide(texto) {
                return this.normalizar(texto).includes(this.normalizar(this.busqueda));
            },
            hayCoincidencias(textos) {
                return textos.some(texto => this.coincide(texto));
            },
        }));
    </script>
@endscript

