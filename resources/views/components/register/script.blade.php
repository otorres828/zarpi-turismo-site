@script
<script>
Alpine.data('registro', () => ({
    mostrarPassword: false,
    procesando: false,
    validator: null,

    init() {
        this.validator = new JustValidate(this.$refs.form, {
            errorLabelCssClass: ['text-xs', 'text-red-600'],
            errorFieldCssClass: ['border-red-400'],
        });

        this.validator
            .addField('[name="name"]', [{rule: 'required', errorMessage: 'Ingresa tus nombres.'}, {rule: 'maxLength', value: 120, errorMessage: 'Máximo 120 caracteres.'}])
            .addField('[name="lastname"]', [{rule: 'required', errorMessage: 'Ingresa tus apellidos.'}, {rule: 'maxLength', value: 120, errorMessage: 'Máximo 120 caracteres.'}])
            .addField('[name="email"]', [{rule: 'required', errorMessage: 'Ingresa tu correo.'}, {rule: 'email', errorMessage: 'Ingresa un correo válido.'}])
            .addField('[name="password"]', [
                {rule: 'required', errorMessage: 'Ingresa tu contraseña.'},
                {validator: value => value.length >= 8 && value.length <= 255 && /[a-z]/i.test(value) && /[0-9]/.test(value), errorMessage: 'Usa entre 8 y 255 caracteres, con letras y números.'},
            ])
            .addField('[name="password_confirmation"]', [
                {rule: 'required', errorMessage: 'Confirma tu contraseña.'},
                {validator: value => value === this.$refs.form.querySelector('[name="password"]').value, errorMessage: 'Las contraseñas no coinciden.'},
            ])
            .addField('[name="terms"]', [{validator: () => this.$refs.form.querySelector('[name="terms"]').checked, errorMessage: 'Debes aceptar los términos y condiciones.'}]);
    },

    async preGuardar() {
        if (this.procesando) return;
        this.procesando = true;

        try {
            if (await this.validator.revalidate()) await this.$wire.submit();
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
