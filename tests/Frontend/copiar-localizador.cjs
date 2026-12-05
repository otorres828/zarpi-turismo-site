const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const script = fs.readFileSync('resources/views/components/pago/script-copiar.blade.php', 'utf8').match(/<script>([\s\S]*?)<\/script>/)[1];
async function comprobar(clipboard, respaldo, texto = '  WEB-001234  ') {
    let factory, campo, eliminado = false, restaurado = false, ejecuciones = 0;
    vm.runInNewContext(script, {
        Alpine: {data(nombre, valor) {if (nombre === 'copiarDatoPago') factory = valor;}},
        navigator: {clipboard},
        document: {
            activeElement: {focus() {restaurado = true;}},
            body: {appendChild(elemento) {campo = elemento;}},
            createElement() {return {style: {}, focus() {}, select() {}, setSelectionRange() {}, remove() {eliminado = true;}};},
            execCommand(accion) {assert.equal(accion, 'copy'); ejecuciones++; return respaldo;},
        },
        setTimeout() {return 1;}, clearTimeout() {},
    });
    const estado = factory();
    estado.$refs = {dato: {textContent: texto}};
    await estado.copiar();
    return {estado, campo, eliminado, restaurado, ejecuciones};
}
(async () => {
    let copiado;
    const moderno = await comprobar({async writeText(texto) {copiado = texto;}}, false);
    assert.equal(copiado, 'WEB-001234');
    assert.equal(moderno.estado.copiado, true);
    assert.equal(moderno.ejecuciones, 0);
    for (const clipboard of [undefined, {async writeText() {throw new Error('denegado');}}]) {
        const alternativo = await comprobar(clipboard, true);
        assert.equal(alternativo.estado.copiado, true);
        assert.equal(alternativo.campo.value, 'WEB-001234');
        assert.equal(alternativo.eliminado, true);
        assert.equal(alternativo.restaurado, true);
    }
    for (const texto of ['04121234567', '01050000000000000000', 'J-001234', '19050.58']) {
        const resultado = await comprobar(undefined, true, texto);
        assert.equal(resultado.campo.value, texto);
        assert.equal(resultado.estado.copiado, true);
    }
    const fallo = await comprobar(undefined, false);
    assert.equal(fallo.estado.copiado, false);
    assert.equal(fallo.estado.fallo, true);
    console.log('Localizador: copia moderna, respaldo sin permisos y aviso real si ambas opciones fallan.');
})().catch(error => {console.error(error); process.exitCode = 1;});
