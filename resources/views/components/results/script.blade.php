@script
<script>
Alpine.data('resultadosViajes', () => ({
    consultando: false,
    get trips() { return this.$wire.trips; },
    get cargando() { return this.consultando || !this.$wire.resultadosCargados; },
    get transports() { return this.$wire.transports; },
    get services() { return this.$wire.services; },
    get today() { return this.$wire.today; },
    fecha: $wire.entangle('fecha'),
    minUsd: '10',
    maxUsd: '100',
    slot: '',
    sort: $wire.entangle('sort'),
    types: [],
    transporte: $wire.transporte || 'todos',
    showFilters: false,
    detenerEscuchaError: null,

    init() {
        this.detenerEscuchaError = Livewire.on('error', ({mensaje}) => {
            Swal.fire({
                icon: 'error',
                title: 'No pudimos continuar',
                text: mensaje,
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#FF6F00',
            });
        });
        this.leerUrl();
        this.$watch('transporte', () => { this.types = []; });
        for (const field of ['slot', 'types', 'sort', 'minUsd', 'maxUsd', 'transporte']) {
            this.$watch(field, () => this.sincronizarUrl());
        }
    },
    destroy() {
        this.detenerEscuchaError?.();
    },
    leerUrl() {
        const params = new URL(window.location.href).searchParams;
        const minimo = params.get('minUsd');
        const maximo = params.get('maxUsd');
        this.minUsd = minimo !== null && (minimo === '' || (Number.isFinite(Number(minimo)) && Number(minimo) >= 0)) ? minimo : '10';
        this.maxUsd = maximo !== null && (maximo === '' || (Number.isFinite(Number(maximo)) && Number(maximo) >= 0)) ? maximo : '100';
        this.sort = ['barato', 'rapido', 'temprano'].includes(params.get('sort')) ? params.get('sort') : 'barato';
        this.slot = ['manana', 'tarde', 'noche'].includes(params.get('slot')) ? params.get('slot') : '';
        const transporte = params.get('transporte');
        if (transporte !== null) this.transporte = Object.hasOwn(this.transports, transporte) ? transporte : 'todos';
        const options = this.transporte === 'todos'
            ? {...this.services.autobus, ...this.services.carro}
            : this.services[this.transporte];
        this.types = [...new Set((params.get('types') || '').split(',').filter(type => Object.hasOwn(options, type)))];
    },
    sincronizarUrl() {
        const url = new URL(window.location.href);
        const values = {slot: this.slot, types: this.types.join(','), sort: this.sort, minUsd: this.minUsd, maxUsd: this.maxUsd, transporte: this.transporte};
        for (const [key, value] of Object.entries(values)) {
            if (['slot', 'types'].includes(key) && !value) url.searchParams.delete(key);
            else url.searchParams.set(key, value);
        }
        window.history.replaceState(window.history.state, '', url);
    },
    seleccionarTransporte(mode) {
        if (!Object.hasOwn(this.transports, mode)) return;
        this.transporte = mode;
        this.types = [];
    },
    alternarHorario(value) {
        this.slot = this.slot === value ? '' : value;
    },
    restablecerFiltros() {
        Object.assign(this, {minUsd: '10', maxUsd: '100', slot: '', sort: 'barato', types: [], transporte: 'todos'});
    },
    fechaValida(value) {
        if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return false;
        const date = new Date(value + 'T12:00:00Z');
        return !Number.isNaN(date.getTime()) && date.toISOString().slice(0, 10) === value;
    },
    desplazarFecha(value, days) {
        const date = new Date(value + 'T12:00:00Z');
        date.setUTCDate(date.getUTCDate() + days);
        return date.toISOString().slice(0, 10);
    },
    async cargarViajes() {
        if (this.consultando) return;
        this.consultando = true;
        try {
            await this.$wire.cargarResultados();
        } finally {
            this.consultando = false;
        }
    },
    async seleccionarFecha(value) {
        if (this.cargando || !this.fechaValida(value) || value < this.today || value === this.fecha) return;
        this.fecha = value;
        await this.cargarViajes();
    },
    cambiarDia(offset) {
        return this.seleccionarFecha(this.desplazarFecha(this.fechaValida(this.fecha) ? this.fecha : this.today, offset));
    },
    get fechasVisibles() {
        const date = this.fechaValida(this.fecha) ? this.fecha : this.today;
        return [-2, -1, 0, 1, 2].map(offset => this.desplazarFecha(date, offset));
    },
    etiquetaFecha(date, compact = false) {
        return new Date(date + 'T12:00:00Z').toLocaleDateString('es', {timeZone: 'UTC', ...(compact ? {} : {weekday: 'long'}), day: '2-digit', month: 'short'});
    },
    get viajesCoincidentes() {
        if (!this.fechaValida(this.fecha) || this.fecha < this.today) return [];
        return this.trips.filter(trip => {
            return trip.precio_usd >= Number(this.minUsd || 0)
                && (this.maxUsd === '' || trip.precio_usd <= Number(this.maxUsd))
                && (!this.slot || trip.horario_salida === this.slot)
                && (!this.types.length || this.types.includes(String(trip.tipo_asiento)));
        });
    },
    get viajesVisibles() {
        const key = trip => this.sort === 'rapido' ? trip.duracion_minutos : this.sort === 'temprano' ? trip.salida_minutos : trip.precio_usd;
        return this.viajesCoincidentes.filter(trip => this.transporte === 'todos' || trip.tipo_transporte === this.transporte).sort((a, b) => key(a) - key(b));
    },
    get opcionesTransporte() {
        return Object.entries(this.transports).map(([mode, details]) => {
            const available = this.viajesCoincidentes.filter(trip => !trip.agotado && (mode === 'todos' || trip.tipo_transporte === mode));
            return {...details, mode, count: available.length, minPrice: available.length ? Math.min(...available.map(trip => trip.precio_usd)) : null};
        });
    },
}));
</script>
@endscript
