{{--
    FILTROS MÓVILES DEL CATÁLOGO
    Abre un diálogo desde el contador y envía el borrador al confirmar la selección.
--}}
@props(['origenes', 'estadoOrigen', 'estadosDestino', 'estadoDestino', 'destinos', 'agencias', 'categorias'])

<div
    class="catalog-filter-mobile"
    x-data="{
        vacios() {
            return { estadoOrigen: '', estadoDestino: '', categoriasSeleccionadas: [], agenciasSeleccionadas: [], destinosSeleccionados: [], mes: '', precioHasta: '', busqueda: '' };
        },
        borrador: {},
        opciones: { estadosDestino: [], categorias: [], agencias: [], destinos: [] },
        cargando: false,
        aplicando: false,
        errorOpciones: '',
        solicitud: 0,
        init() { this.borrador = this.vacios(); },
        abrir() {
            this.solicitud++;
            this.cargando = false;
            this.errorOpciones = '';
            const filtros = this.vacios();
            for (const campo of Object.keys(filtros)) {
                const valor = this.$wire.$get(campo);
                filtros[campo] = Array.isArray(filtros[campo]) ? Object.values(valor ?? {}).map(String) : valor;
            }
            this.borrador = filtros;
            this.opciones = {
                estadosDestino: Object.values(this.$wire.$get('estadosDestino') ?? {}),
                categorias: Object.values(this.$wire.$get('categorias') ?? {}),
                agencias: Object.values(this.$wire.$get('agencias') ?? {}),
                destinos: Object.values(this.$wire.$get('destinos') ?? {})
            };
            this.$refs.dialogo.showModal();
            this.$refs.campos.scrollTop = 0;
        },
        cambiarNivel(campo) {
            if (['estadoOrigen', 'estadoDestino', 'categoriasSeleccionadas'].includes(campo)) {
                this.borrador.agenciasSeleccionadas = [];
                this.borrador.destinosSeleccionados = [];
                this.opciones.agencias = [];
            } else if (campo === 'agenciasSeleccionadas') {
                this.borrador.destinosSeleccionados = [];
            }
            this.opciones.destinos = [];
            this.actualizarOpciones(campo === 'estadoOrigen');
        },
        async actualizarOpciones(ajustarEstadoDestino = false) {
            const solicitud = ++this.solicitud;
            this.cargando = true;
            this.errorOpciones = '';
            try {
                const opciones = await this.$wire.opcionesBorrador(
                    this.borrador.categoriasSeleccionadas,
                    this.borrador.agenciasSeleccionadas,
                    this.borrador.estadoOrigen,
                    this.borrador.estadoDestino,
                    ajustarEstadoDestino
                );
                if (solicitud !== this.solicitud) return;
                this.opciones = opciones;
                this.borrador.estadoDestino = opciones.estadoDestino ?? this.borrador.estadoDestino;
                this.errorOpciones = opciones.error ?? '';
            } catch (error) {
                if (solicitud === this.solicitud) this.errorOpciones = 'No pudimos actualizar las opciones. Intenta de nuevo.';
            } finally {
                if (solicitud === this.solicitud) this.cargando = false;
            }
        },
        limpiar() {
            this.borrador = this.vacios();
            this.actualizarOpciones();
        },
        async aplicar() {
            if (this.cargando || this.aplicando || this.errorOpciones) return;
            this.aplicando = true;
            try {
                await this.$wire.aplicarFiltros(this.borrador);
                this.$refs.dialogo.close();
            } finally {
                this.aplicando = false;
            }
        }
    }"
    x-on:abrir-filtros-catalogo.window="abrir()"
    x-on:resize.window="if ($refs.dialogo.open && !window.matchMedia('(max-width: 640px)').matches) $refs.dialogo.close()"
>

    <button type="button" class="catalog-filter-trigger" aria-haspopup="dialog" aria-controls="filtros-catalogo-movil" x-on:click="abrir()">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M3 7h9m5 0h4M3 17h3m5 0h10" stroke-linecap="round"/>
            <circle cx="14.5" cy="7" r="2.5"/><circle cx="8.5" cy="17" r="2.5"/>
        </svg>
        Filtros
    </button>

    <dialog id="filtros-catalogo-movil" x-ref="dialogo" wire:ignore.self aria-labelledby="titulo-filtros-movil">

        <form x-on:submit.prevent="aplicar()">

            <header class="catalog-filter-heading">

                <h2 id="titulo-filtros-movil" tabindex="-1" autofocus>Filtros</h2>

                <button type="button" aria-label="Cerrar filtros" x-on:click="$refs.dialogo.close()">
                    <span aria-hidden="true">×</span>
                </button>

            </header>

            <div class="home-filter-fields" x-ref="campos">

                <p class="home-filter-list-empty" role="status" x-show="cargando" x-cloak>Actualizando opciones…</p>
                <p class="home-filter-list-error" role="alert" x-show="errorOpciones" x-text="errorOpciones" x-cloak></p>

                <x-results.campos-catalogo
                    :$origenes
                    :$estadoOrigen
                    :$estadosDestino
                    :$estadoDestino
                    :$destinos
                    :$agencias
                    :$categorias
                    :movil="true"
                />

            </div>

            <footer class="catalog-filter-actions">

                <button type="button" x-on:click="limpiar()" :disabled="aplicando">Limpiar</button>

                <button type="submit" class="home-button" :disabled="cargando || aplicando || !!errorOpciones">Aplicar filtros</button>

            </footer>

        </form>

    </dialog>

</div>
