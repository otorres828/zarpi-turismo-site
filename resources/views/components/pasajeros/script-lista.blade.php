@script
<script>
    Alpine.data('pasajerosLista', (viajerosIniciales = []) => ({
        viajerosLocales: viajerosIniciales,
        formularioLocal: {},
        indiceEdicion: null,
        cargandoModal: false,
        cerrandoModal: false,
        procesando: false,
        validator: null,
        mensaje: '',

        inicializarValidador() {
            this.validator?.destroy();
            this.validator = new JustValidate(this.$refs.form, {
                errorLabelCssClass: ['text-xs', 'text-red-600'],
                errorFieldCssClass: ['border-red-400'],
            });

            const requerido = {rule: 'required', errorMessage: 'Completa este campo.'};
            const longitudNombre = {rule: 'maxLength', value: 120, errorMessage: 'No puede superar 120 caracteres.'};
            this.validator
                .addField('[name="nombre"]', [requerido, longitudNombre, {
                    validator: valor => valor.trim().length > 0,
                    errorMessage: 'Ingresa el nombre.',
                }], {errorsContainer: '#validacion-nombre'})
                .addField('[name="apellido"]', [requerido, longitudNombre, {
                    validator: valor => valor.trim().length > 0,
                    errorMessage: 'Ingresa el apellido.',
                }], {errorsContainer: '#validacion-apellido'})
                .addField('[name="tipo"]', [{
                    validator: valor => ['adulto', 'nino', 'infante'].includes(valor),
                    errorMessage: 'Selecciona un tipo de pasajero.',
                }])
                .addField('[name="fechaNacimiento"]', [requerido, {
                    validator: () => {
                        const fecha = this.formularioLocal.fechaNacimiento;
                        if (!/^\d{4}-\d{2}-\d{2}$/.test(fecha || '')) return false;
                        const instante = Date.parse(fecha + 'T00:00:00');
                        return Number.isFinite(instante) && instante <= Date.now();
                    },
                    errorMessage: 'Ingresa una fecha válida que no sea futura.',
                }], {errorsContainer: '#validacion-fechaNacimiento'})
                .addField('[name="tipoDocumento"]', [{
                    validator: valor => (this.formularioLocal.tipo !== 'adulto' && valor === '') || ['1', '2', '3', '4'].includes(valor),
                    errorMessage: 'Selecciona un tipo de documento.',
                }])
                .addField('[name="documento"]', [{
                    validator: valor => this.formularioLocal.tipo !== 'adulto' || valor.trim().length > 0,
                    errorMessage: 'El documento es obligatorio para adultos.',
                }, {rule: 'maxLength', value: 50, errorMessage: 'El documento no puede superar 50 caracteres.'}])

        },

        async preGuardar() {
            if (this.procesando || this.cargandoModal) return;
            this.procesando = true;

            try {
                if (!this.validator) this.inicializarValidador();
                this.validator.removeField('[name="documento"]');
                this.validator.addField('[name="documento"]', [
                    ...(this.formularioLocal.tipo === 'adulto' ? [{rule: 'required', errorMessage: 'El documento es obligatorio para adultos.'}] : []),
                    {rule: 'maxLength', value: 50, errorMessage: 'El documento no puede superar 50 caracteres.'},
                ], {errorsContainer: '#validacion-documento'});
                if (await this.validator.revalidate()) {
                    const respuesta = await this.$wire.guardarPasajero({...this.formularioLocal}, this.indiceEdicion);
                    if (respuesta?.viajero) {
                        const indice = this.viajerosLocales.findIndex(viajero => viajero.id === respuesta.viajero.id);
                        if (indice < 0) this.viajerosLocales.push(respuesta.viajero);
                        else this.viajerosLocales.splice(indice, 1, respuesta.viajero);
                        this.mensaje = 'Viajero guardado.';
                        await this.cerrarFormulario(true);
                    }
                }
            } finally {
                this.procesando = false;
            }
        },

        destroy() {
            this.validator?.destroy();
        },

        async confirmarEliminar(viajeroId) {
            if (this.procesando || this.cargandoModal || this.cerrandoModal) return;
            this.procesando = true;

            try {
                const dialogo = this.$refs.modalPasajero;
                const persona = dialogo.dataset?.persona ?? 'pasajero';
                const resultado = await Swal.fire({
                    target: dialogo,
                    icon: 'warning',
                    title: '¿Eliminar ' + persona + '?',
                    text: 'Se quitará de tu lista.',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#FF6F00',
                    cancelButtonColor: '#64748b',
                    focusCancel: true,
                });

                if (resultado.isConfirmed) {
                    const respuesta = await this.$wire.eliminarPasajero(viajeroId);
                    if (respuesta?.eliminado) {
                        this.viajerosLocales = this.viajerosLocales.filter(viajero => viajero.id !== respuesta.eliminado);
                        this.mensaje = 'Viajero eliminado.';
                        await this.cerrarFormulario(true);
                    }
                }
            } finally {
                this.procesando = false;
            }
        },

        async cerrarFormulario(forzar = false) {
            if (this.cargandoModal || this.cerrandoModal || (this.procesando && !forzar)) return;
            const dialogo = this.$refs.modalPasajero;
            dialogo.getAnimations().forEach(animacion => animacion.cancel());
            this.cerrandoModal = true;

            try {
                await this.$nextTick();
                const salida = dialogo.animate([
                    { opacity: 1, transform: 'translateY(0) scale(1)' },
                    { opacity: 0, transform: 'translateY(12px) scale(0.97)' },
                ], {
                    duration: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 200,
                    easing: 'ease-in',
                    fill: 'forwards',
                });
                await salida.finished;
                dialogo.close();
                salida.cancel();

                this.validator?.destroy();
                this.validator = null;
                if (this.$wire.modalAbierto) await this.$wire.cerrarModal();
            } finally {
                this.cerrandoModal = false;
            }
        },

        descripcionViajero(viajero) {
            const tipo = {adulto: 'Adulto', nino: 'Niño', infante: 'Infante'}[viajero.tipo] || '';
            if (viajero.tipo !== 'adulto') return tipo + ' · Nacimiento: ' + (viajero.fechaNacimiento || '');
            const prefijo = {1: 'V-', 2: 'E-', 3: 'P-', 4: 'Otro -'}[viajero.tipoDocumento] || '';
            return tipo + (viajero.documento ? ' · ' + prefijo + viajero.documento : '');
        },

        async abrirModal(viajeroId = null) {
            if (this.cerrandoModal || this.procesando || this.$wire.viajeroProcesando !== null) return;
            const viajero = viajeroId === null ? null : this.viajerosLocales.find(item => item.id === viajeroId);
            if (viajeroId !== null && !viajero) return;
            if (viajero && this.$wire.pasajerosReserva.some(item => Number(item.viajero_id) === viajeroId)) {
                await Swal.fire({icon: 'info', title: 'Pasajero seleccionado', text: 'Desmárcalo antes de editarlo y vuelve a seleccionarlo después de guardar.', confirmButtonColor: '#FF6F00'});
                return;
            }

            this.mensaje = '';
            this.indiceEdicion = viajeroId;
            this.formularioLocal = viajero ? {
                nombre: viajero.nombre,
                apellido: viajero.apellido,
                tipo: viajero.tipo,
                tipoDocumento: String(viajero.tipoDocumento ?? ''),
                documento: viajero.documento || '',
                fechaNacimiento: viajero.fechaNacimiento || '',
            } : {nombre: '', apellido: '', tipo: 'adulto', tipoDocumento: '1', documento: '', fechaNacimiento: ''};

            await this.$nextTick();
            if (!this.$refs.modalPasajero.open) this.$refs.modalPasajero.showModal();
            this.inicializarValidador();

        },
    }));
</script>
@endscript