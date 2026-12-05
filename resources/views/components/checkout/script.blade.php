@script
<script>
    Alpine.data('resumenCompraMovil', () => ({
        abierto: false,
        tecladoVisible: false,
        alturaInicial: 0,
        revisarTeclado: null,
        fotograma: null,

        init() {
            const panel = this.$el;
            this.alturaInicial = window.visualViewport?.height ?? window.innerHeight;
            this.revisarTeclado = () => {
                cancelAnimationFrame(this.fotograma);
                this.fotograma = requestAnimationFrame(() => {
                    const editando = document.activeElement?.matches('input, textarea, [contenteditable="true"]');
                    const altura = window.visualViewport?.height ?? window.innerHeight;
                    this.tecladoVisible = Boolean(editando && !panel.contains(document.activeElement) && this.alturaInicial - altura > 140);
                    if (!editando) this.alturaInicial = altura;
                });
            };
            window.visualViewport?.addEventListener('resize', this.revisarTeclado);
            document.addEventListener('focusin', this.revisarTeclado);
            document.addEventListener('focusout', this.revisarTeclado);
        },

        destroy() {
            cancelAnimationFrame(this.fotograma);
            window.visualViewport?.removeEventListener('resize', this.revisarTeclado);
            document.removeEventListener('focusin', this.revisarTeclado);
            document.removeEventListener('focusout', this.revisarTeclado);
        },
    }));

    Alpine.data('pasajerosReserva', () => ({
        continuando: false,
        ahora: Math.floor(Date.now() / 1000),
        get esperaPago() { return Math.max(0, (this.$wire.reintentarHasta ?? 0) - this.ahora); },
        detenerError: null,
        detenerCupon: null,
        intervaloExpiracion: null,
        tiempoExpiracion: '',
        expiracionNotificada: false,

        init() {
            this.actualizarContador();
            this.intervaloExpiracion = setInterval(() => this.actualizarContador(), 1000);

            this.detenerCupon = Livewire.on('cupon-aplicado', () => {
                if (this.expiracionNotificada) return;
                this.$store.loader.hide();
                Swal.fire({
                    icon: 'success',
                    iconColor: '#0091FF',
                    title: '¡Cupón aplicado correctamente!',
                    text: 'Tu resumen de pago ya refleja el descuento.',
                    confirmButtonText: 'Genial',
                    confirmButtonColor: '#FF6F00',
                    color: '#091C3B',
                    customClass: {popup: 'rounded-2xl', confirmButton: 'rounded-xl'},
                });
            });

            this.detenerError = Livewire.on('error', ({mensaje}) => {
                if (this.expiracionNotificada) return;
                this.$store.loader.hide();
                Swal.fire({
                    icon: 'error',
                    title: 'No pudimos completar la operación',
                    text: mensaje,
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#FF6F00',
                });
            });
        },

        async continuarCompra() {
            if (this.continuando || this.expiracionNotificada) return;
            this.continuando = true;
            this.$store.loader.show();
            try {
                await this.$wire.continuar();
            } finally {
                this.continuando = false;
                this.$store.loader.hide();
            }
        },

        actualizarContador() {
            this.ahora = Math.floor(Date.now() / 1000);
            if (this.$wire.$get('pagoReportado') === true) {
                clearInterval(this.intervaloExpiracion);
                this.tiempoExpiracion = '';
                return;
            }
            const fecha = this.$wire.reserva.fecha_expiracion;
            const limite = fecha ? Date.parse(fecha) : NaN;

            if (!Number.isFinite(limite)) {
                this.tiempoExpiracion = '';
                return;
            }

            const segundos = Math.max(0, Math.ceil((limite - Date.now()) / 1000));
            if (segundos === 0) {
                if (this.continuando) return;
                this.tiempoExpiracion = 'Tiempo agotado';
                this.notificarExpiracion();
                return;
            }

            const horas = Math.floor(segundos / 3600);
            const minutos = Math.floor((segundos % 3600) / 60);
            const resto = segundos % 60;
            const formato = valor => String(valor).padStart(2, '0');
            this.tiempoExpiracion = 'Expira en ' + (horas ? formato(horas) + ':' : '') + formato(minutos) + ':' + formato(resto);
        },

        notificarExpiracion() {
            if (this.expiracionNotificada) return;
            this.expiracionNotificada = true;
            this.$store.loader.hide();
            document.querySelectorAll('dialog[open]').forEach(dialogo => dialogo.close());

            Swal.fire({
                icon: 'info',
                iconColor: '#0091FF',
                title: 'El tiempo de tu reserva ha terminado',
                text: 'Para continuar, vuelve a consultar la disponibilidad del viaje.',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#FF6F00',
                color: '#091C3B',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showCloseButton: false,
                showCancelButton: false,
                customClass: {popup: 'rounded-2xl', confirmButton: 'rounded-xl'},
            }).then(resultado => {
                if (resultado.isConfirmed) window.location.reload();
            });
        },

        destroy() {
            clearInterval(this.intervaloExpiracion);
            this.detenerError?.();
            this.detenerCupon?.();
        },
    }));
</script>
@endscript
