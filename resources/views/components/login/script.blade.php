@script
<script>
Alpine.data(@js($nombreAlpine ?? 'login'), () => ({
    mostrarPassword: false,
    procesando: false,
    validator: null,

    init() {
        this.validator = new JustValidate(this.$refs.form, {
            errorLabelCssClass: ['text-xs', 'text-red-600'],
            errorFieldCssClass: ['border-red-400'],
        });

        this.validator
            .addField('[name="email"]', [
                {rule: 'required', errorMessage: 'Ingresa tu correo electrónico.'},
                {rule: 'email', errorMessage: 'Ingresa un correo electrónico válido.'},
                {rule: 'maxLength', value: 255, errorMessage: 'El correo no puede superar 255 caracteres.'},
            ])
            .addField('[name="password"]', [
                {rule: 'required', errorMessage: 'Ingresa tu contraseña.'},
                {rule: 'maxLength', value: 255, errorMessage: 'La contraseña no puede superar 255 caracteres.'},
            ]);
    },

    async preGuardar() {
        if (this.procesando) return;
        this.procesando = true;

        try {
            if (await this.validator.revalidate()) {
                await this.$wire.submit();
            }
        } finally {
            this.procesando = false;
        }
    },

    destroy() {
        this.validator?.destroy();
    },
}));
</script>
@endscript
