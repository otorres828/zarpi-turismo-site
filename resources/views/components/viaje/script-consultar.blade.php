@script
<script>
    Alpine.data('consultarViaje', () => ({
        consultando: false,
        consultaTerminada: false,
        espera: 0,
        intervalo: null,
        errorLocal: '',

        async consultar() {
            if (this.consultando || this.espera > 0) return;
            this.errorLocal = '';
            this.$wire.codigoReferencia = this.$wire.codigoReferencia.trim().toUpperCase();
            if (!this.$wire.codigoReferencia || this.$wire.codigoReferencia.length > 255) {
                this.errorLocal = 'Ingresa un localizador de reserva de hasta 255 caracteres.';
                return;
            }
            this.consultando = true;
            this.consultaTerminada = false;
            try {
                await this.$wire.consultar();
                this.consultaTerminada = true;
            } catch {
                this.errorLocal = 'No pudimos completar la consulta. Puedes reintentar.';
            } finally {
                this.consultando = false;
                this.actualizarEspera();
                clearInterval(this.intervalo);
                if (this.espera > 0) this.intervalo = setInterval(() => this.actualizarEspera(), 1000);
            }
        },

        actualizarEspera() {
            this.espera = Math.max(0, (this.$wire.reintentarHasta || 0) - Math.floor(Date.now() / 1000));
            if (this.espera === 0) clearInterval(this.intervalo);
        },

        destroy() {
            clearInterval(this.intervalo);
        },
    }));
</script>
@endscript
