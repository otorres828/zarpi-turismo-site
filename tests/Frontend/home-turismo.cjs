const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const source = fs.readFileSync('resources/views/components/home/filtro-script.blade.php', 'utf8').match(/<script>([\s\S]*?)<\/script>/)[1];
let factory;
vm.runInNewContext(source, {
    window: { matchMedia() { return { matches: false }; } },
    Alpine: { data(name, callback) { assert.equal(name, 'homeTurismo'); factory = callback; } },
});
const home = factory();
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
assert.equal(factory().busqueda, '');
console.log('Home turismo: búsqueda local, acentos, mayúsculas, estados vacíos y reinicio correctos.');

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

home.busqueda = '';
home.categoria = 'playa';
const beach = {nombre:'Escapada', destino:'Mochima', agencia:'BeachCamp', categoria:'playa'};
const mountain = {nombre:'Senderismo', destino:'Mérida', agencia:'Andes Travel', categoria:'montana'};
assert.equal(home.coincideProgramacion(beach), true);
assert.equal(home.coincideProgramacion(mountain), false);
home.busqueda = 'Andes';
assert.equal(home.coincideProgramacion(beach), false);
home.categoria = '';
assert.equal(home.coincideProgramacion(mountain), true);
home.$nextTick = callback => callback();
home.$refs.carouselProgramaciones = {scrollLeft:400};
home.seleccionarCategoria('montana');
assert.equal(home.$refs.carouselProgramaciones.scrollLeft,0);
assert.equal(home.categoria,'montana');
console.log('Categorías: selección, búsqueda combinada y reinicio del carrusel correctos.');
