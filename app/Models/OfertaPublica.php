<?php

namespace App\Models;

use App\Support\TiendaAgencia;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class OfertaPublica extends Model
{
    protected $table = 'programacion_paquetes';

    // Catálogo publicado común a home, resultados y detalle. El filtro de dominio se aplica en esta base.
    // Las comparaciones de agencia entre paquetes y destino evitan mezclar ofertas de distintas agencias.
    public static function publicadas(): Builder
    {
        return self::query()->toBase()->from('programacion_paquetes as oferta')
            ->join('programaciones as salida', 'salida.id', '=', 'oferta.programacion_id')
            ->join('paquetes', 'paquetes.id', '=', 'oferta.paquete_id')
            ->join('paquetes as principal', 'principal.id', '=', 'salida.paquete_id')
            ->join('destinos', 'destinos.id', '=', 'salida.destino_id')
            ->join('agencias', 'agencias.id', '=', 'destinos.agencia_id')
            ->leftJoin('paquete_categorias as categoria', 'categoria.id', '=', 'paquetes.paquete_categoria_id')
            ->whereColumn('principal.agencia_id', 'agencias.id')
            ->whereColumn('paquetes.agencia_id', 'agencias.id')
            ->where('salida.estatus', 1)
            ->where('salida.salida_at', '>', now())
            ->where('agencias.estatus', 1)
            ->whereNull('agencias.bloqueada_por_cobranza_at')
            ->where('destinos.estatus', 1)
            ->where('paquetes.estatus', 1)
            ->where('oferta.estatus', 1)
            ->when(TiendaAgencia::id() !== null, fn ($query) => $query->where('agencias.id', TiendaAgencia::id()))
            ->where('oferta.habilitar_ventas', true);
    }

    // Campos compartidos por tarjetas de home, agencia y resultados; el recurso formatea una sola vez.
    public static function tarjetas(): Builder
    {
        return self::publicadas()
            ->select([
                'salida.id',
                'salida.nombre',
                'salida.salida_at',
                'salida.fin_at',
                'destinos.id as destino_id',
                'destinos.nombre as destino',
                'destinos.foto_1',
                'destinos.foto_2',
                'destinos.foto_3',
                'destinos.foto_4',
                'destinos.foto_5',
                'destinos.foto_6',
                'destinos.foto_7',
                'destinos.foto_8',
                'agencias.id as agencia_id',
                'agencias.nombre as agencia',
                'oferta.id as opcion',
                'oferta.precio',
                'oferta.imagen',
                'oferta.imagen_banner',
                'paquetes.id as paquete_id',
                'paquetes.nombre as paquete',
                'paquetes.personas_incluidas',
                'paquetes.dias', 'paquetes.noches',
                'categoria.slug as categoria',
                'categoria.nombre as categoria_nombre',
            ]);
    }

    public static function searchStore(string $search = '', array $filters = [], int $perPage = 6, int $page = 1): LengthAwarePaginator
    {
        $query = self::tarjetas();

        if (trim($search) !== '') {
            $texto = '%'.strtr(trim($search), ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $query->where(function ($sub) use ($texto) {
                foreach (['salida.nombre', 'paquetes.nombre', 'destinos.nombre', 'agencias.nombre'] as $campo) {
                    $sub->orWhereRaw("$campo LIKE ? ESCAPE '!'", [$texto]);
                }
            });
        }

        if (TiendaAgencia::id() === null && ! empty($filters['origen'])) {
            $query->where('paquetes.estado_origen_id', $filters['origen']);
        }

        if (! empty($filters['estado_destino'])) {
            $query->where('destinos.estado', $filters['estado_destino']);
        }

        if (! empty($filters['destino'])) {
            $query->whereIn('destinos.id', (array) $filters['destino']);
        }

        if (TiendaAgencia::id() === null && ! empty($filters['agencia'])) {
            $query->whereIn('agencias.id', (array) $filters['agencia']);
        }

        if (! empty($filters['categorias'])) {
            $query->whereIn('categoria.id', (array) $filters['categorias']);
        }

        if (isset($filters['precio_hasta']) && $filters['precio_hasta'] !== '') {
            $query->where('oferta.precio', '<=', (float) $filters['precio_hasta']);
        }

        if (! empty($filters['mes'])) {
            $query->whereMonth('salida.salida_at', (int) $filters['mes']);
        }

        return $query
            ->orderBy('salida.salida_at')
            ->orderBy('salida.id')
            ->orderBy('oferta.id')
            ->paginate($perPage, ['*'], 'pagina', $page);
    }

    public static function origenes(): array
    {
        if (TiendaAgencia::id() !== null) {
            return [];
        }

        return self::publicadas()->join('estados as origen', 'origen.id', '=', 'paquetes.estado_origen_id')
            ->select('origen.id', 'origen.nombre')->distinct()
            ->orderBy('origen.nombre')->orderBy('origen.id')->get()
            ->map(fn ($fila) => [
                'id' => $fila->id,
                'nombre' => $fila->nombre === 'Distrito Capital' ? 'Distrito Capital (Caracas)' : $fila->nombre,
            ])->all();
    }

    // Origen, estado de destino y categorías acotan las agencias y los destinos.
    public static function opcionesFiltros(
        array $categoriasSeleccionadas = [],
        array $agenciasSeleccionadas = [],
        string $estadoOrigen = '',
        string $estadoDestino = '',
        bool $ajustarEstadoDestino = false,
    ): array {
        $base = self::publicadas();
        $origenes = self::origenes();
        $porOrigen = (clone $base)
            ->when(TiendaAgencia::id() === null && $estadoOrigen !== '', fn ($query) => $query->where('paquetes.estado_origen_id', $estadoOrigen));

        $estadosDestino = Destino::estadosDisponibles(clone $porOrigen);
        if ($ajustarEstadoDestino && ! in_array($estadoDestino, $estadosDestino, true)) {
            $estadoDestino = '';
        }

        $categorias = (clone $base)->whereNotNull('categoria.id')
            ->select('categoria.id', 'categoria.nombre')->distinct()
            ->orderBy('categoria.nombre')->orderBy('categoria.id')->get()
            ->map(fn ($fila) => (array) $fila)->all();

        $porFiltros = $porOrigen
            ->when($estadoDestino !== '', fn ($query) => $query->where('destinos.estado', $estadoDestino))
            ->when($categoriasSeleccionadas !== [], fn ($query) => $query->whereIn('categoria.id', $categoriasSeleccionadas));
        $agencias = (clone $porFiltros)->select('agencias.id', 'agencias.nombre')->distinct()
            ->orderBy('agencias.nombre')->orderBy('agencias.id')->get()
            ->map(fn ($fila) => (array) $fila)->all();

        $destinos = (clone $porFiltros)
            ->when(TiendaAgencia::id() === null && $agenciasSeleccionadas !== [], fn ($query) => $query->whereIn('agencias.id', $agenciasSeleccionadas))
            ->select('destinos.id', 'destinos.nombre', 'agencias.nombre as agencia')->distinct()
            ->orderBy('destinos.nombre')->orderBy('agencias.nombre')->orderBy('destinos.id')->get()
            ->map(fn ($fila) => [
                'id' => $fila->id,
                'nombre' => TiendaAgencia::id() === null ? $fila->nombre.' · '.$fila->agencia : $fila->nombre,
            ])->all();

        return compact('origenes', 'estadosDestino', 'estadoDestino', 'categorias', 'agencias', 'destinos');
    }

    public static function detalle(int|string $salidaId): Builder
    {
        return self::publicadas()
            ->where('salida.id', $salidaId)
            ->select([
                'salida.id', 'salida.nombre', 'salida.salida_at', 'salida.fin_at',
                'salida.capacidad_personas', 'salida.encuentro_json', 'salida.instrucciones', 'salida.habilitar_ventas',
                'salida.descripcion as descripcion_salida', 'salida.itinerario',
                'destinos.id as destino_id', 'destinos.nombre as destino',
                'destinos.foto_1', 'destinos.foto_2', 'destinos.foto_3', 'destinos.foto_4',
                'destinos.foto_5', 'destinos.foto_6', 'destinos.foto_7', 'destinos.foto_8',
                'agencias.id as agencia_id', 'agencias.nombre as agencia', 'agencias.politicas as politicas_agencia',
                'agencias.tipo_cambio as tipo_cambio_agencia',
                'oferta.id as opcion', 'oferta.precio', 'oferta.imagen', 'oferta.imagen_banner', 'oferta.minimo_reserva',
                'paquetes.id as paquete_id', 'paquetes.nombre as paquete', 'paquetes.personas_incluidas',
                'paquetes.dias', 'paquetes.noches', 'paquetes.descripcion',
                'paquetes.recomendaciones', 'paquetes.politicas', 'paquetes.edad_minima_meses',
                'paquetes.edad_maxima_meses', 'paquetes.permite_ninos', 'paquetes.permite_infantes',
                'paquetes.permite_infante_gratis', 'paquetes.edad_maxima_infante_meses',
                'paquetes.edad_maxima_nino_meses', 'paquetes.edad_maxima_gratis_meses',
                'paquetes.max_infantes_gratis', 'paquetes.condiciones_infantes',
                'paquetes.duracion_minutos',
                'categoria.slug as categoria', 'categoria.nombre as categoria_nombre',
            ])
            ->selectSub(self::cuposRetenidos(), 'retenidos')
            ->orderBy('oferta.id');
    }

    public static function cuposRetenidos(): Builder
    {
        return DB::table('reservas')
            ->whereColumn('reservas.programacion_id', 'salida.id')
            ->where(fn ($query) => $query->whereIn('estado_pago', [2, 3])
                ->orWhere(fn ($nueva) => $nueva->where('estado_pago', 1)->where('fecha_expiracion', '>', now())))
            ->selectRaw('COALESCE(SUM(cupos_retenidos), 0)');
    }
}
