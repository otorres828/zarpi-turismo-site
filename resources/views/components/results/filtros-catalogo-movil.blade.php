{{--
    FILTROS MÓVILES DEL CATÁLOGO
    Abre un diálogo desde el contador y envía el borrador al confirmar la selección.
--}}
@props(['destinos', 'agencias', 'categorias'])

<div
    class="catalog-filter-mobile"
    x-data="{
        vacios() {
            return { destinosSeleccionados: [], agenciasSeleccionadas: [], categoriasSeleccionadas: [], mes: '', precioHasta: '', busqueda: '' };
        },
        borrador: {},
        init() {
            this.borrador = this.vacios();
        },
        abrir() {
            const filtros = this.vacios();
            for (const campo of Object.keys(filtros)) {
                const valor = this.$wire.$get(campo);
                filtros[campo] = Array.isArray(filtros[campo]) ? Object.values(valor ?? {}).map(String) : valor;
            }
            this.borrador = filtros;
            this.$refs.dialogo.showModal();
            this.$refs.campos.scrollTop = 0;
        },
        aplicar() {
            for (const [campo, valor] of Object.entries(this.borrador)) {
                this.$wire.$set(campo, valor, false);
            }
            this.$refs.dialogo.close();
            this.$wire.$refresh();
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
                <x-results.campos-catalogo :destinos="$destinos" :agencias="$agencias" :categorias="$categorias" :movil="true" />
            </div>

            <footer class="catalog-filter-actions">
                <button type="button" x-on:click="borrador = vacios()">Limpiar</button>
                <button type="submit" class="home-button">Aplicar filtros</button>
            </footer>
        </form>
    </dialog>
</div>
