{{-- Filtro local de las tarjetas ya descargadas; no consulta terminales ni genera peticiones. --}}
@script
    <script>
        Alpine.data('homeTurismo', (programaciones = []) => ({
            programaciones,
            categoria: '',
            busqueda: '',
            desplazarAgencias(direccion) {
                this.desplazarCarrusel('carouselAgencias', direccion);
            },
            desplazarCarrusel(nombre, direccion) {
                const carrusel = this.$refs[nombre];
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
            seleccionarCategoria(valor) {
                this.categoria = valor;
                this.$nextTick(() => {
                    if (this.$refs.carouselProgramaciones) this.$refs.carouselProgramaciones.scrollLeft = 0;
                });
            },
            coincideProgramacion(item) {
                return (!this.categoria || item.categoria === this.categoria)
                    && this.coincide(item.nombre + ' ' + item.destino + ' ' + item.agencia);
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
