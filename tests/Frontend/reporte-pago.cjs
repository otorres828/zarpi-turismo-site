const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const factories = {};
const shared = fs.readFileSync('resources/views/components/checkout/script.blade.php', 'utf8').match(/<script>([\s\S]*?)<\/script>/)[1];
const bank = fs.readFileSync('resources/views/components/pago/script.blade.php', 'utf8').match(/<script>([\s\S]*?)<\/script>/)[1];
let cleared = 0, scrolled = 0;
vm.runInNewContext(shared + '\n' + bank, {
    Alpine: {data(name, value) {factories[name] = value;}},
    clearInterval() {cleared++;},
    window: {scrollTo() {scrolled++;}},
});
(async () => {
    const form = factories.pagoCuentas([{id: 12, tipo: 1, banco: 'Banco', numero_cuenta_telefono: '04120000000'}]);
    form.init();
    form.continuando = false;
    form.expiracionNotificada = false;
    form.esperaPago = 0;
    let visible = false, calls = 0, args, finish;
    form.$store = {loader: {show() {visible = true;}, hide() {visible = false;}}};
    form.$wire = {pagoReportado: false, reportarPago(...params) {calls++; args = params; return new Promise(resolve => finish = resolve);}};
    await form.reportar();
    assert.equal(calls, 0);
    assert.ok(form.errores.referencia_pago);
    form.referencia = '001234567890';
    const pending = form.reportar();
    assert.equal(visible, true);
    assert.equal(form.continuando, true);
    await form.reportar();
    assert.equal(calls, 1);
    assert.deepEqual(args, [12, form.fechaActual, '001234567890']);
    finish();
    await pending;
    assert.equal(visible, false);
    assert.equal(form.cuentaId, 12);
    assert.equal(form.referencia, '001234567890');
    form.$wire.reportarPago = async () => {throw new Error('network');};
    await form.reportar();
    assert.equal(visible, false);
    assert.ok(form.errores.pago);
    assert.equal(form.referencia, '001234567890');
    form.$wire.reportarPago = async () => {form.$wire.pagoReportado = true;};
    await form.reportar();
    assert.equal(cleared, 1);
    assert.equal(scrolled, 1);
    const root = factories.pasajerosReserva();
    root.$wire = {$get: () => true, reserva: {fecha_expiracion: '2000-01-01'}};
    root.actualizarContador();
    assert.equal(root.tiempoExpiracion, '');
    assert.equal(root.expiracionNotificada, false);
    assert.equal(cleared, 2);
    for (const reportado of [undefined, false]) {
        root.$wire = {
            pagoReportado: () => {},
            $get: () => reportado,
            reserva: {fecha_expiracion: new Date(Date.now() + 600000).toISOString()},
        };
        root.actualizarContador();
        assert.match(root.tiempoExpiracion, /^Expira en /);
    }
    console.log('Reporte y contador: envío único, errores, pago pendiente y expiración visible en pasajeros y pago.');
})().catch(error => {console.error(error); process.exitCode = 1;});
