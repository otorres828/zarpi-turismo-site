const {test} = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');

const root = path.resolve(__dirname, '../..');
const script = fs.readFileSync(path.join(root, 'resources/views/components/results/script.blade.php'), 'utf8').match(/<script>([\s\S]*?)<\/script>/)[1];
function prepararViaje(viaje) {
    const hora = viaje.originTime.match(/^(\d{1,2}):(\d{2})\s*(AM|PM)$/i);
    const minutos = (Number(hora[1]) % 12 + (hora[3] === 'PM' ? 12 : 0)) * 60 + Number(hora[2]);
    const duracion = viaje.duration.match(/(\d+)h(?:\s*(\d+)m)?/);
    return {...viaje, salida_minutos: minutos, duracion_minutos: Number(duracion[1]) * 60 + Number(duracion[2] || 0), horario_salida: minutos >= 180 && minutos < 720 ? 'manana' : minutos >= 720 && minutos < 1080 ? 'tarde' : 'noche'};
}
const rawTrips = JSON.parse(fs.readFileSync(path.join(root, 'resources/data/trips.json'), 'utf8'));
const clavesResultados = {"operator":"empresa","service":"servicio","service_id":"tipo_asiento","transport":"tipo_transporte","transportIcon":"icono_transporte","originLabel":"origen","destinationLabel":"destino","originTime":"hora_salida","destinationTime":"hora_llegada","departureDate":"fecha_salida","arrivalDate":"fecha_llegada","duration":"duracion","duracionMinutos":"duracion_minutos","salidaMinutos":"salida_minutos","horarioSalida":"horario_salida","priceUsd":"precio_usd","precioFormateado":"precio_formateado","priceVes":"precio_bs","seatsLeft":"asientos_disponibles","soldOut":"agotado","departureType":"tipo_salida","amenities":"amenidades","baggage":"equipaje"};
function setup(query = '') {
    let factory;
    const eventos = {};
    const alertas = [];
    const Livewire = {on(nombre, callback) {eventos[nombre] = callback; return () => delete eventos[nombre];}};
    const Swal = {fire(opciones) {alertas.push(opciones);}};
    const window = {location: {href: 'http://localhost/resultados?origen=Caracas&destino=Valencia&' + query}};
    window.history = {state: {existing: true}, replaceState(state, title, url) { window.location.href = url.toString(); this.state = state; }};
    const params = new URL(window.location.href).searchParams;
    const values = {
        fecha: params.get('fecha') || '2026-09-26',
        minUsd: params.get('minUsd') === '' || (params.has('minUsd') && Number.isFinite(Number(params.get('minUsd'))) && Number(params.get('minUsd')) >= 0) ? params.get('minUsd') : '10',
        maxUsd: params.get('maxUsd') === '' || (params.has('maxUsd') && Number.isFinite(Number(params.get('maxUsd'))) && Number(params.get('maxUsd')) >= 0) ? params.get('maxUsd') : '100',
        sort: ['barato', 'rapido', 'temprano'].includes(params.get('sort')) ? params.get('sort') : 'barato',
        transporte: ['todos', 'autobus', 'carro'].includes(params.get('transporte')) ? params.get('transporte') : 'todos',
    };
    const $wire = {entangle(field) {if (['minUsd', 'maxUsd'].includes(field)) throw new Error('Los precios deben ser locales'); return ['fecha', 'sort'].includes(field) ? values[field] : {live: values[field]};}};
    vm.runInNewContext(script, {Alpine: {data(name, value) {factory = value;}}, $wire, window, URL, URLSearchParams, Livewire, Swal});
    const config = {trips: rawTrips.map(trip => ({soldOut: false, transport: 'autobus', ...trip, service_id: trip.transport === 'carro' ? (trip.id === 'carro-demo-1' ? 'Carro' : 'Camioneta') : ({1:'Ejecutivo', 2:'Buscama', 3:'Estandar'}[trip.service_id] || trip.service_id)})).map(prepararViaje).map(viaje => Object.fromEntries(Object.entries(viaje).map(([clave, valor]) => [clavesResultados[clave] || clave, valor]))), services: {autobus:{Estandar:'Asiento estándar', Ejecutivo:'Asiento ejecutivo', Buscama:'Asiento buscama'}, carro:{Carro:'Carro', Camioneta:'Camioneta'}}, transports: {todos:{label:'Todos'}, autobus:{label:'Autobús'}, carro:{label:'Carro por puesto'}}, date:'2026-09-26', today:'2026-09-26', origin:'Caracas', destination:'Valencia', tripPath:'/viaje'};
    Object.assign($wire, {trips: config.trips, transports: config.transports, services: config.services, today: config.today, transporte: values.transporte, resultadosCargados: true, async cargarResultados() {}});
    const state = factory();
    state.$wire = $wire;
    for (const field of Object.keys(values)) {
        Object.defineProperty(state, field, {
            get() {return values[field];},
            set(value) {
                values[field] = value;
                const url = new URL(window.location.href);
                url.searchParams.set(field, value);
                window.history.replaceState(window.history.state, '', url);
            },
            configurable: true,
        });
    }
    const watchers = {};
    state.$watch = (field, callback) => {watchers[field] = callback;};
    state.init();
    return {state, window, eventos, alertas, watchers};
}
const ids = state => Array.from(state.viajesVisibles, trip => trip.id);

test('all modes, minimum prices and availability derive from the same local catalog', () => {
    const {state} = setup();
    assert.equal(state.viajesVisibles.length, 8);
    assert.equal(state.opcionesTransporte.find(item => item.mode === 'carro').minPrice, 22);
    state.seleccionarTransporte('carro');
    assert.deepEqual(ids(state), ['carro-demo-2', 'carro-demo-1']);
    state.seleccionarTransporte('autobus');
    assert.equal(state.viajesVisibles.length, 6);
});
test('price, schedule and bus service combine and reset without changing route date', () => {
    const {state} = setup('fecha=2026-10-01&types=Buscama');
    assert.deepEqual(ids(state), ['trip-1']);
    state.minUsd = '24'; state.seleccionarTransporte('carro');
    assert.equal(state.types.length, 0);
    assert.deepEqual(ids(state), ['carro-demo-1']);
    state.alternarHorario('tarde'); assert.equal(state.viajesVisibles.length, 0);
    state.restablecerFiltros(); assert.equal(state.viajesVisibles.length, 8);
    assert.equal(state.fecha, '2026-10-01');
});
test('sorting works by price, duration and 12-hour departure times', () => {
    const {state} = setup();
    assert.equal(ids(state)[0], 'trip-6');
    state.sort = 'rapido'; assert.equal(ids(state)[0], 'trip-7');
    state.sort = 'temprano'; assert.equal(ids(state)[0], 'carro-demo-1');
});
test('URL state survives reload and supplies the current date and mode to detail links', () => {
    const {state, window} = setup('transporte=carro&types=2&fecha=2026-10-01');
    assert.equal(state.types.length, 0);
    state.cambiarDia(1); state.minUsd = '24'; state.sincronizarUrl();
    assert.equal(new URL(window.location.href).searchParams.get('fecha'), '2026-10-02');
    assert.equal(window.history.state.existing, true);
    const restored = setup(new URL(window.location.href).searchParams.toString()).state;
    assert.deepEqual(ids(restored), ['carro-demo-1']);
});
test('invalid URL filters fall back safely and past or impossible dates show no results', () => {
    const {state} = setup('transporte=avion&sort=bad&minUsd=bad&slot=bad&types=99');
    assert.equal(state.transporte, 'todos'); assert.equal(state.sort, 'barato');
    assert.equal(state.minUsd, '10'); assert.equal(state.types.length, 0);
    state.fecha = '2026-09-25'; assert.equal(state.viajesVisibles.length, 0);
    state.fecha = '2026-02-30'; assert.equal(state.viajesVisibles.length, 0);
    state.seleccionarFecha('2026-10-01'); assert.equal(state.viajesVisibles.length, 8);
});
test('empty catalog and sold out inventory do not advertise starting prices', () => {
    const {state} = setup();
    state.minUsd = '150'; state.maxUsd = '';
    assert.equal(state.viajesVisibles.length, 1);
    assert.equal(state.opcionesTransporte[0].minPrice, null);
    state.$wire.trips = []; assert.equal(state.viajesVisibles.length, 0);
});

test('car vehicle types and mixed service types filter using model keys', () => {
    const car = setup('transporte=carro&types=Camioneta').state;
    assert.deepEqual(ids(car), ['carro-demo-2']);

    const all = setup('transporte=todos&types=Buscama,Camioneta').state;
    assert.deepEqual(ids(all), ['carro-demo-2', 'trip-1']);

    all.seleccionarTransporte('autobus');
    assert.equal(all.types.length, 0);
});

test('errors display SweetAlert messages and navigation removes the listener', () => {
    const {state, eventos, alertas} = setup();
    eventos.error({mensaje: 'No se pudo procesar la solicitud.'});
    assert.equal(alertas.length, 1);
    assert.equal(alertas[0].icon, 'error');
    assert.equal(alertas[0].text, 'No se pudo procesar la solicitud.');
    state.destroy();
    assert.equal(eventos.error, undefined);
});

test('date selection explicitly queries once and reads the new Livewire trips', async () => {
    const {state, watchers} = setup();
    assert.equal(watchers.fecha, undefined);
    state.$wire.resultadosCargados = false;
    assert.equal(state.cargando, true);
    state.$wire.resultadosCargados = true;
    assert.equal(state.cargando, false);
    let finish, llamadas = 0;
    state.$wire.cargarResultados = () => {llamadas++; return new Promise(resolve => finish = resolve);};
    const pending = state.seleccionarFecha('2026-09-27');
    assert.equal(state.fecha, '2026-09-27');
    assert.equal(state.cargando, true);
    await state.seleccionarFecha('2026-09-28');
    assert.equal(llamadas, 1);
    state.$wire.trips = [];
    finish();
    await pending;
    assert.equal(state.cargando, false);
    assert.equal(state.trips.length, 0);
    await state.seleccionarFecha('2026-09-27');
    assert.equal(llamadas, 1);
    state.$wire.cargarResultados = async () => {throw new Error('network');};
    await assert.rejects(state.seleccionarFecha('2026-09-28'));
    assert.equal(state.cargando, false);
});
