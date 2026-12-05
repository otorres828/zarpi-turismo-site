const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
let factory, llamadas = 0, terminar, intervalos = 0, limpiezas = 0;
const script = fs.readFileSync('resources/views/components/viaje/script-consultar.blade.php', 'utf8').match(/<script>([\s\S]*?)<\/script>/)[1];
vm.runInNewContext(script, {
    Alpine: {data(nombre, valor) {factory = valor;}},
    setInterval() {intervalos++; return 1;}, clearInterval() {limpiezas++;},
});
(async () => {
    const estado = factory();
    estado.$wire = {codigoReferencia: '  web-abc1234567  ', reintentarHasta: 0, consultar() {llamadas++; return new Promise(resolve => terminar = resolve);}};
    assert.equal(llamadas, 0);
    const pendiente = estado.consultar();
    assert.equal(estado.consultando, true);
    assert.equal(estado.consultaTerminada, false);
    assert.equal(estado.$wire.codigoReferencia, 'WEB-ABC1234567');
    await estado.consultar();
    assert.equal(llamadas, 1);
    terminar();
    await pendiente;
    assert.equal(estado.consultando, false);
    assert.equal(estado.consultaTerminada, true);
    assert.equal(intervalos, 0);
    estado.$wire.consultar = async () => {throw new Error('network');};
    await estado.consultar();
    assert.equal(estado.consultaTerminada, false);
    assert.equal(estado.consultando, false);
    assert.equal(estado.$wire.codigoReferencia, 'WEB-ABC1234567');
    estado.$wire.reintentarHasta = Math.floor(Date.now() / 1000) + 60;
    estado.actualizarEspera();
    assert.ok(estado.espera > 0);
    await estado.consultar();
    assert.equal(llamadas, 1);
    estado.destroy();
    assert.ok(limpiezas > 0);
    console.log('Consulta: carga inmediata, sin doble envío ni consultas automáticas, normalización, bloqueo Retry-After y descarte visual ante fallo.');
})().catch(error => {console.error(error); process.exitCode = 1;});
