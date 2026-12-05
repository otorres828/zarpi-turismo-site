{{-- Filtro local de las tarjetas ya descargadas; no consulta terminales ni genera peticiones. --}}
@script
    <script>
        Alpine.data('homeTurismo', () => ({
            busqueda: '',
            desplazarAgencias(direccion) {
                const carrusel = this.$refs.carouselAgencias;
                if (!carrusel) return;
                const maximo = carrusel.scrollWidth - carrusel.clientWidth;
                const paso = carrusel.clientWidth * 0.85;
                const destino = direccion > 0 && carrusel.scrollLeft >= maximo - 2
                    ? 0
                    : (direccion < 0 && carrusel.scrollLeft <= 2 ? maximo : carrusel.scrollLeft + paso * direccion);
                carrusel.scrollTo({
                    left: destino,
                    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
                });
            },
            coincide(texto) {
                const normalizar = valor => String(valor ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
                return normalizar(texto).includes(normalizar(this.busqueda));
            },
            hayCoincidencias(textos) {
                return textos.some(texto => this.coincide(texto));
            },
        }));
    </script>
@endscript
