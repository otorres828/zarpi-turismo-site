@script
<script>
    Alpine.data('copiarDatoPago', () => ({
        copiado: false,
        fallo: false,
        temporizador: null,

        async copiar() {
            const texto = this.$refs.dato.textContent.trim();
            this.copiado = false;
            this.fallo = false;
            let correcto = false;
            try {
                if (navigator.clipboard?.writeText) {
                    await navigator.clipboard.writeText(texto);
                    correcto = true;
                }
            } catch {}

            if (!correcto) {
                const campo = document.createElement('textarea');
                const focoAnterior = document.activeElement;
                campo.value = texto;
                campo.readOnly = true;
                campo.style.cssText = 'position:fixed;left:0;top:0;opacity:0;font-size:16px;';
                document.body.appendChild(campo);
                try {
                    campo.focus({preventScroll: true});
                    campo.select();
                    campo.setSelectionRange(0, texto.length);
                    correcto = document.execCommand('copy');
                } catch {} finally {
                    campo.remove();
                    focoAnterior?.focus({preventScroll: true});
                }
            }

            this.copiado = correcto;
            this.fallo = !correcto;
            clearTimeout(this.temporizador);
            if (correcto) this.temporizador = setTimeout(() => this.copiado = false, 1800);
        },

        destroy() {
            clearTimeout(this.temporizador);
        },
    }));

</script>
@endscript
