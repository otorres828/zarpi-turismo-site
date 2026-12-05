const fs = require('fs');
const assert = require('assert');
const source = fs.readFileSync('resources/views/livewire/viajes/detalle-modal.blade.php', 'utf8');
const expression = source.match(/<div x-data="(\{[\s\S]*?)" x-on:ver-detalle/)[1];
const modal = new Function('return (' + expression + ')')();
let abierto = 0;
modal.$refs = {detalle: {showModal() {abierto++;}}};
modal.$wire = new Proxy({}, {get() {throw Error('Abrir no debe llamar a Livewire');}});
const cotizar = {cupos_disponibles: 32};
modal.abrir({cotizar, url_detalle: 'https://site.test/viaje/1'});
assert.strictEqual(modal.cotizacion, cotizar);
assert.strictEqual(abierto, 1);
console.log('Modal local: abre con cotizar sin peticiones a Livewire.');
(async () => {
    const estados = [];
    modal.$store = {loader: {show() {estados.push(true);}, hide() {estados.push(false);}}};
    modal.$refs.detalle.close = () => {};
    modal.$wire = {async seleccionar() {
        assert.deepStrictEqual(estados, [true]);
        throw Error('Fallo simulado');
    }};
    await assert.rejects(() => modal.seleccionar(1), /Fallo simulado/);
    assert.deepStrictEqual(estados, [true, false]);
    assert.strictEqual(modal.procesando, false);
    console.log('Loader: aparece antes de la petición y se oculta incluso si falla.');
})().catch(error => { console.error(error); process.exitCode = 1; });