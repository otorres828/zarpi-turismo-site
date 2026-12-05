const fs = require('fs');
const vm = require('vm');
const assert = require('node:assert/strict');
const script = fs.readFileSync('resources/views/components/checkout/script.blade.php', 'utf8').match(/<script>([\s\S]*?)<\/script>/)[1];
let factory, opciones, confirmar;
let alertas = 0, recargas = 0;
vm.runInNewContext(script, {
    Alpine: {data(nombre, valor) {if (nombre === 'pasajerosReserva') factory = valor;}},
    Swal: {fire(config) {alertas++; opciones = config; return new Promise(resolve => confirmar = resolve);}},
    document: {querySelectorAll() {return [];}},
    window: {location: {reload() {recargas++;}}},
});
(async () => {
    const estado = factory();
    estado.$store = {loader: {hide() {}}};
    estado.$wire = {reserva: {fecha_expiracion: new Date(Date.now() + 60000).toISOString()}};
    estado.actualizarContador();
    assert.match(estado.tiempoExpiracion, /^Expira en/);
    assert.equal(alertas, 0);
    estado.$wire.reserva.fecha_expiracion = new Date(Date.now() - 1000).toISOString();
    estado.actualizarContador(); estado.actualizarContador();
    assert.equal(estado.tiempoExpiracion, 'Tiempo agotado');
    assert.equal(alertas, 1);
    assert.equal(opciones.allowOutsideClick, false);
    assert.equal(opciones.allowEscapeKey, false);
    assert.equal(recargas, 0);
    confirmar({isConfirmed: true});
    await Promise.resolve();
    assert.equal(recargas, 1);
    console.log('Expiración: conserva contador, alerta única bloqueada y recarga solo al confirmar.');
})().catch(error => {console.error(error); process.exitCode = 1;});