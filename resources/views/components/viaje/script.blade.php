@script
<script>
Alpine.data('detalleViaje', () => ({
    detenerError: null,

    init() {
        this.detenerError = Livewire.on('error', ({mensaje}) => {
            Swal.fire({
                icon: 'error',
                title: 'No pudimos aplicar la reserva',
                text: mensaje,
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#FF6F00',
            });
        });
    },

    destroy() {
        this.detenerError?.();
    },
}));

Alpine.data('mapaViaje', () => ({
    mapa: null,
    observador: null,

    async init() {
        const {inicializarMapa} = await import(@js(\Illuminate\Support\Facades\Vite::asset('resources/js/viaje.js')));
        if (!this.$el.isConnected) return;
        const iniciar = () => {
            if (!this.mapa && this.$el.getBoundingClientRect().width > 0) {
                this.mapa = inicializarMapa(this.$el);
            }
            this.mapa?.invalidateSize();
        };
        this.observador = new ResizeObserver(iniciar);
        this.observador.observe(this.$el);
        iniciar();
    },

    destroy() {
        this.observador?.disconnect();
        this.mapa?.remove();
    },
}));
</script>
@endscript
