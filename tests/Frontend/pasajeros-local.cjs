const fs = require('fs');
const path = require('path');
const assert = require('assert');
const source = fs.readFileSync(path.resolve(__dirname, '../../resources/views/components/pasajeros/script-lista.blade.php'), 'utf8').replace(/@script|@endscript|<\/?script>/g, '');
let factory;
class Validador {
    addField() { return this; }
    removeField() {}
    destroy() {}
    async revalidate() { return true; }
}
new Function('Alpine', 'window', 'JustValidate', source)(
    {data: (_, definition) => factory = definition},
    {matchMedia: () => ({matches: false})},
    Validador,
);
const original = {id: 12, nombre: 'Ana', apellido: 'Perez', tipo: 'adulto', tipoDocumento: 1, documento: '123', fechaNacimiento: '1990-01-01'};
const estado = factory([original]);
const dialogo = {
    open: false,
    getAnimations: () => [],
    animate: () => ({finished: Promise.resolve(), cancel() {}}),
    close() {this.open = false},
    showModal() {this.open = true},
    querySelector: () => ({focus() {}}),
};
let guardados = 0;
let validacionesLimpiadas = 0;
let rechazarGuardado = false;
estado.$refs = {modalPasajero: dialogo, form: {}};
estado.$nextTick = () => Promise.resolve();
estado.$wire = {
    async guardarPasajero(formulario, id) {
        guardados++;
        if (rechazarGuardado) return;
        return {viajero: {...original, ...formulario, id: id ?? 13}};
    },
    async limpiarValidacion() { validacionesLimpiadas++; },
};
(async () => {
    await estado.abrirModal(12);
    assert.strictEqual(estado.formularioLocal.nombre, 'Ana');
    estado.formularioLocal.nombre = 'Ana Maria';
    assert.strictEqual(original.nombre, 'Ana');
    await estado.cerrarFormulario();
    assert.strictEqual(guardados, 0);
    assert.strictEqual(validacionesLimpiadas, 0);
    await estado.abrirModal();
    assert.strictEqual(estado.formularioLocal.tipoDocumento, '1');
    await estado.preGuardar();
    assert.strictEqual(guardados, 1);
    assert.strictEqual(estado.viajerosLocales.length, 2);
    await estado.abrirModal(12);
    estado.formularioLocal.nombre = 'Ana Maria';
    await estado.preGuardar();
    assert.strictEqual(estado.viajerosLocales[0].nombre, 'Ana Maria');
    assert.strictEqual(estado.viajerosLocales.length, 2);
    await estado.abrirModal(12);
    rechazarGuardado = true;
    await estado.preGuardar();
    assert.strictEqual(dialogo.open, true);
    await estado.cerrarFormulario();
    assert.strictEqual(validacionesLimpiadas, 1);
    assert.strictEqual(dialogo.open, false);
    assert.deepStrictEqual(estado.viajerosLocales.map(item => item.id), [12, 13]);
    console.log('Alta, edición y cancelación del formulario verificadas.');
})().catch(error => {console.error(error); process.exitCode = 1});