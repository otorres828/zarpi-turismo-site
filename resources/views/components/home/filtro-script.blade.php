{{-- Filtro local de las tarjetas ya descargadas; no consulta terminales ni genera peticiones. --}}
@script
    <script>
        Alpine.data('homeTurismo', () => ({
            busqueda: '',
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
