const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const source = fs.readFileSync('resources/views/components/home/filtro-script.blade.php', 'utf8').match(/<script>([\s\S]*?)<\/script>/)[1];
let factory;
vm.runInNewContext(source, {
    window: { matchMedia() { return { matches: false }; } },
    Alpine: { data(name, callback) { assert.equal(name, 'homeTurismo'); factory = callback; } },
});
const sugerencias = [
    { nombre: 'Mérida', detalle: 'Los Andes', tipo: 'Destino', url: '/#destino-merida' },
    { nombre: 'Un respiro en los Andes', detalle: 'Mérida · 15 ene. 2027', tipo: 'Próxima salida', url: '/#programacion-un-respiro-en-los-andes' },
    { nombre: 'Andes Travel', detalle: 'Conoce sus experiencias', tipo: 'Agencia', url: '/agencias/2' },
    { nombre: 'Mochima', detalle: 'Sucre', tipo: 'Destino', url: '/#destino-mochima' },
];
const home = factory([], [], [], sugerencias);
for (const [search, text, expected] of [
    ['', 'Mochima', true],
    ['  merida  ', 'Mérida Andes Travel', true],
    ['BEACHCAMP', 'Mochima BeachCamp', true],
    ['montaña', 'Montana', true],
    ['canaima', 'Mochima', false],
    ['<script>', 'Mochima', false],
]) {
    home.busqueda = search;
    assert.equal(home.coincide(text), expected);
}
home.busqueda = 'Mérida';
assert.equal(home.hayCoincidencias(['Mochima', 'Merida']), true);
assert.equal(home.hayCoincidencias(['Mochima', 'Canaima']), false);
assert.equal(home.hayCoincidencias([]), false);
home.busqueda = 'merida';
assert.deepEqual(home.sugerenciasDisponibles().map(sugerencia => sugerencia.nombre), ['Mérida', 'Un respiro en los Andes']);
home.busqueda = 'playa sin resultados';
assert.deepEqual(home.sugerenciasDisponibles(), []);
home.cerrarSugerencias();
assert.equal(home.mostrarSugerencias, false);
assert.equal(factory().busqueda, '');
console.log('Home turismo: autocompletado local, acentos, mayúsculas y cierre de sugerencias correctos.');

const scrolls = [];
home.$refs = { carouselAgencias: { scrollWidth: 2000, clientWidth: 500, scrollLeft: 0, scrollTo(value) { scrolls.push(value); } } };
home.desplazarAgencias(1);
assert.equal(scrolls.at(-1).left, 425);
home.desplazarAgencias(-1);
assert.equal(scrolls.at(-1).left, 1500);
home.$refs.carouselAgencias.scrollLeft = 1500;
home.desplazarAgencias(1);
assert.equal(scrolls.at(-1).left, 0);
assert.equal(scrolls.at(-1).behavior, 'smooth');
console.log('Carrusel: avance, retroceso y vuelta al inicio correctos.');

home.busqueda = 'Andes';
assert.equal(home.sugerenciasDisponibles().length, 3);
assert.deepEqual(Array.from(home.sugerenciasDisponibles(), item => item.tipo).sort(), ['Agencia', 'Destino', 'Próxima salida']);
console.log('Sugerencias: destinos, salidas y agencias disponibles sin filtrar las tarjetas del Home.');
