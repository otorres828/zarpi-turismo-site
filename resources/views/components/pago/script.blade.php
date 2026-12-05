@script
<script>
    Alpine.data('pagoCuentas', (cuentas) => ({
        cuentas,
        metodo: 0,
        cuentaId: null,
        selecciones: {},
        fechaPago: '',
        fechaActual: '',
        fechaMinima: '',
        referencia: '',
        errores: {},

        init() {
            const hoy = new Date();
            const inicio = new Date(hoy);
            inicio.setDate(inicio.getDate() - 7);
            this.fechaMinima = inicio.getFullYear() + '-' + String(inicio.getMonth() + 1).padStart(2, '0') + '-' + String(inicio.getDate()).padStart(2, '0');
            this.fechaActual = hoy.getFullYear() + '-' + String(hoy.getMonth() + 1).padStart(2, '0') + '-' + String(hoy.getDate()).padStart(2, '0');
            this.fechaPago = this.fechaActual;
            if (this.metodos.length) this.cambiarMetodo(this.metodos[0]);
        },

        async reportar() {
            if (this.continuando || this.expiracionNotificada || this.esperaPago > 0) return;
            this.errores = {};
            if (!this.cuenta) this.errores.metodo_pago_id = 'Selecciona una cuenta disponible.';
            const fecha = new Date(this.fechaPago + 'T12:00:00Z');
            if (!/^\d{4}-\d{2}-\d{2}$/.test(this.fechaPago) || Number.isNaN(fecha.getTime()) || fecha.toISOString().slice(0, 10) !== this.fechaPago) {
                this.errores.fecha_pago = 'Selecciona una fecha válida.';
            } else if (this.fechaPago > this.fechaActual || this.fechaPago < this.fechaMinima) {
                this.errores.fecha_pago = 'Selecciona una fecha de los últimos siete días, hasta hoy.';
            }
            if (!this.referencia.trim()) this.errores.referencia_pago = 'Ingresa la referencia del pago.';
            else if (this.referencia.length > 255) this.errores.referencia_pago = 'La referencia no puede superar los 255 caracteres.';
            if (Object.keys(this.errores).length) return;

            this.continuando = true;
            this.$store.loader.show();
            try {
                await this.$wire.reportarPago(this.cuentaId, this.fechaPago, this.referencia);
                if (this.$wire.pagoReportado) {
                    clearInterval(this.intervaloExpiracion);
                    this.tiempoExpiracion = '';
                    window.scrollTo({top: 0, behavior: 'smooth'});
                }
            } catch (error) {
                this.errores.pago = 'No pudimos completar la solicitud. Revisa los datos o reintenta con la misma referencia.';
            } finally {
                this.continuando = false;
                this.$store.loader.hide();
            }
        },

        get metodos() {
            return [...new Set(this.cuentas.map(cuenta => Number(cuenta.tipo)))];
        },

        get cuentasMetodo() {
            return this.cuentas.filter(cuenta => Number(cuenta.tipo) === this.metodo);
        },

        get cuenta() {
            return this.cuentas.find(cuenta => Number(cuenta.id) === this.cuentaId) ?? null;
        },

        cambiarMetodo(tipo) {
            const primera = this.cuentas.find(cuenta => Number(cuenta.tipo) === Number(tipo));
            if (primera) this.seleccionarCuenta(this.selecciones[tipo] ?? primera.id);
        },

        seleccionarCuenta(id) {
            const cuenta = this.cuentas.find(cuenta => Number(cuenta.id) === Number(id));
            if (!cuenta) return;
            this.metodo = Number(cuenta.tipo);
            this.cuentaId = Number(cuenta.id);
            this.selecciones[this.metodo] = this.cuentaId;
        },

        campos(monto) {
            if (!this.cuenta) return [];
            const cuenta = this.cuenta;
            const campos = [
                {etiqueta: 'Banco', valor: cuenta.banco},
                {etiqueta: 'Titular', valor: cuenta.nombre_titular},
                {etiqueta: 'Documento', valor: cuenta.tipo_documento + '-' + cuenta.numero_documento},
                {etiqueta: this.metodo === 1 ? 'Teléfono' : 'Número de cuenta', valor: cuenta.numero_cuenta_telefono},
            ];
            if (this.metodo === 2 && cuenta.tipo_cuenta) campos.push({etiqueta: 'Tipo de cuenta', valor: cuenta.tipo_cuenta});
            campos.push({etiqueta: 'Monto a pagar (Bs)', valor: monto, monto: true});
            return campos;
        },
    }));
</script>
@endscript
