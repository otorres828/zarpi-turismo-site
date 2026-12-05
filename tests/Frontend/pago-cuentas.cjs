const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const script = fs.readFileSync('resources/views/components/pago/script.blade.php', 'utf8').match(/<script>([\s\S]*?)<\/script>/)[1];
let factory;
vm.runInNewContext(script, {Alpine: {data(name, value) {factory = value;}}});
const cuentas = [
    {id: 10, tipo: 1, banco: 'Uno', numero_cuenta_telefono: '04120000001'},
    {id: 11, tipo: 1, banco: 'Dos', numero_cuenta_telefono: '04120000002'},
    {id: 12, tipo: 2, banco: 'Tres', numero_cuenta_telefono: '01050000000000000000', tipo_cuenta: 'corriente'},
    {id: 13, tipo: 2, banco: 'Cuatro', numero_cuenta_telefono: '01050000000000000001', tipo_cuenta: 'ahorro'},
];
const estado = factory(cuentas);
estado.init();
const hoy = new Date();
const fechaHoy = hoy.getFullYear() + '-' + String(hoy.getMonth() + 1).padStart(2, '0') + '-' + String(hoy.getDate()).padStart(2, '0');
assert.equal(estado.fechaPago, fechaHoy);
assert.equal(estado.fechaActual, fechaHoy);
assert.equal(estado.cuentaId, 10);
estado.seleccionarCuenta(11);
estado.fechaPago = '2026-10-15';
estado.referencia = '00001234567890';
estado.cambiarMetodo(2);
assert.equal(estado.cuentaId, 12);
estado.seleccionarCuenta(13);
estado.cambiarMetodo(1);
assert.equal(estado.cuentaId, 11);
estado.cambiarMetodo(2);
assert.equal(estado.cuentaId, 13);
estado.seleccionarCuenta(999);
assert.equal(estado.cuentaId, 13);
assert.equal(estado.campos('19050.58').find(campo => campo.etiqueta === 'Número de cuenta').valor, '01050000000000000001');
assert.equal(estado.campos('19050.58').at(-1).valor, '19050.58');
assert.equal(estado.fechaPago, '2026-10-15');
assert.equal(estado.referencia, '00001234567890');
for (const tipo of [1, 2]) {
    const unico = factory(cuentas.filter(cuenta => cuenta.tipo === tipo).slice(0, 1));
    unico.init();
    assert.equal(unico.metodos.length, 1);
    assert.equal(unico.cuentasMetodo.length, 1);
    assert.ok(unico.cuenta);
}
const vacio = factory([]);
vacio.init();
assert.equal(vacio.cuenta, null);
assert.equal(vacio.metodos.length, 0);
const plantilla = fs.readFileSync('resources/views/components/pago/cuentas.blade.php', 'utf8');
assert.doesNotMatch(plantilla, /wire:click|\$wire|fetch\(/);
assert.doesNotMatch(script.slice(script.indexOf('cambiarMetodo(tipo)'), script.indexOf('campos(monto)')), /\$wire|fetch\(/);
console.log('Pago: selección local sin peticiones, memoria por método, datos sin conversiones y campos conservados.');
