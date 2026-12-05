@script
<script>
Alpine.data('tripResults', (config) => ({
    trips: config.trips,
    transports: config.transports,
    today: config.today,
    fecha: config.date,
    minUsd: '10',
    maxUsd: '100',
    slot: '',
    sort: 'barato',
    types: [],
    transporte: 'todos',
    showFilters: false,

    init() {
        this.readUrl();
        for (const field of ['fecha', 'minUsd', 'maxUsd', 'slot', 'sort', 'types', 'transporte']) {
            this.$watch(field, () => this.syncUrl());
        }
    },
    readUrl() {
        const params = new URL(window.location.href).searchParams;
        this.fecha = params.get('fecha') || config.date;
        this.minUsd = this.priceParam(params.get('minUsd'), '10');
        this.maxUsd = this.priceParam(params.get('maxUsd'), '100');
        this.slot = ['manana', 'tarde', 'noche'].includes(params.get('slot')) ? params.get('slot') : '';
        this.sort = ['barato', 'rapido', 'temprano'].includes(params.get('sort')) ? params.get('sort') : 'barato';
        this.transporte = Object.hasOwn(this.transports, params.get('transporte')) ? params.get('transporte') : 'todos';
        this.types = this.transporte === 'carro' ? [] : [...new Set((params.get('types') || '').split(',').filter(type => ['1', '2', '3'].includes(type)))];
    },
    priceParam(value, fallback) {
        return value === null ? fallback : value === '' || (Number.isFinite(Number(value)) && Number(value) >= 0) ? value : fallback;
    },
    syncUrl() {
        const url = new URL(window.location.href);
        const values = {fecha: this.fecha, minUsd: this.minUsd, maxUsd: this.maxUsd, slot: this.slot, sort: this.sort, types: this.types.join(','), transporte: this.transporte};
        for (const [key, value] of Object.entries(values)) {
            if (['slot', 'types'].includes(key) && !value) url.searchParams.delete(key);
            else url.searchParams.set(key, value);
        }
        window.history.replaceState(window.history.state, '', url);
    },
    selectTransport(mode) {
        if (!Object.hasOwn(this.transports, mode)) return;
        this.transporte = mode;
        this.types = [];
    },
    toggleSlot(value) {
        this.slot = this.slot === value ? '' : value;
    },
    resetFilters() {
        Object.assign(this, {minUsd: '10', maxUsd: '100', slot: '', sort: 'barato', types: [], transporte: 'todos'});
    },
    validDate(value) {
        if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return false;
        const date = new Date(value + 'T12:00:00Z');
        return !Number.isNaN(date.getTime()) && date.toISOString().slice(0, 10) === value;
    },
    shiftDate(value, days) {
        const date = new Date(value + 'T12:00:00Z');
        date.setUTCDate(date.getUTCDate() + days);
        return date.toISOString().slice(0, 10);
    },
    selectDate(value) {
        if (this.validDate(value) && value >= this.today) this.fecha = value;
    },
    changeDay(offset) {
        this.selectDate(this.shiftDate(this.validDate(this.fecha) ? this.fecha : this.today, offset));
    },
    get windowDates() {
        const date = this.validDate(this.fecha) ? this.fecha : this.today;
        return [-2, -1, 0, 1, 2].map(offset => this.shiftDate(date, offset));
    },
    dateLabel(date, compact = false) {
        return new Date(date + 'T12:00:00Z').toLocaleDateString('es', {timeZone: 'UTC', ...(compact ? {} : {weekday: 'long'}), day: '2-digit', month: 'short'});
    },
    timeMinutes(value) {
        const match = value.match(/^(\d{1,2}):(\d{2})\s*(AM|PM)$/i);
        if (!match) return 0;
        return (Number(match[1]) % 12 + (match[3].toUpperCase() === 'PM' ? 12 : 0)) * 60 + Number(match[2]);
    },
    durationMinutes(value) {
        const match = value.match(/(\d+)h(?:\s*(\d+)m)?/);
        return match ? Number(match[1]) * 60 + Number(match[2] || 0) : 0;
    },
    get matchingTrips() {
        if (!this.validDate(this.fecha) || this.fecha < this.today) return [];
        return this.trips.filter(trip => {
            const hour = this.timeMinutes(trip.originTime) / 60;
            const slot = hour >= 3 && hour < 12 ? 'manana' : hour >= 12 && hour < 18 ? 'tarde' : 'noche';
            return trip.priceUsd >= Number(this.minUsd || 0)
                && (this.maxUsd === '' || trip.priceUsd <= Number(this.maxUsd))
                && (!this.slot || slot === this.slot)
                && (this.transporte === 'carro' || !this.types.length || trip.transport !== 'autobus' || this.types.includes(String(trip.service_id)));
        });
    },
    get displayTrips() {
        const key = trip => this.sort === 'rapido' ? this.durationMinutes(trip.duration) : this.sort === 'temprano' ? this.timeMinutes(trip.originTime) : trip.priceUsd;
        return this.matchingTrips.filter(trip => this.transporte === 'todos' || trip.transport === this.transporte).sort((a, b) => key(a) - key(b));
    },
    get transportOptions() {
        return Object.entries(this.transports).map(([mode, details]) => {
            const available = this.matchingTrips.filter(trip => !trip.soldOut && (mode === 'todos' || trip.transport === mode));
            return {...details, mode, count: available.length, minPrice: available.length ? Math.min(...available.map(trip => trip.priceUsd)) : null};
        });
    },
    money(value) {
        return '$' + Number(value).toFixed(2);
    },
    tripUrl(trip) {
        const params = new URLSearchParams({id: trip.id, origen: config.origin, destino: config.destination, fecha: this.fecha, transporte: this.transporte});
        return config.tripPath + '?' + params.toString();
    },
}));
</script>
@endscript
