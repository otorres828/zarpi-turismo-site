<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class OfertaPublica extends Model
{
    protected $table = 'programacion_paquetes';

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
            ->where('oferta.habilitar_ventas', true);
    }

    public static function tarjetas(): Builder
    {
        return self::publicadas()
            ->select([
                'salida.id', 'salida.nombre', 'salida.salida_at', 'salida.fin_at',
                'destinos.id as destino_id', 'destinos.nombre as destino',
                'destinos.foto_1', 'destinos.foto_2', 'destinos.foto_3', 'destinos.foto_4',
                'destinos.foto_5', 'destinos.foto_6', 'destinos.foto_7', 'destinos.foto_8',
                'agencias.id as agencia_id', 'agencias.nombre as agencia',
                'oferta.id as opcion', 'oferta.precio', 'oferta.imagen', 'oferta.imagen_banner',
                'paquetes.id as paquete_id', 'paquetes.nombre as paquete',
                'paquetes.personas_incluidas', 'paquetes.dias', 'paquetes.noches',
                'categoria.slug as categoria', 'categoria.nombre as categoria_nombre',
            ])
            ->orderBy('salida.salida_at')
            ->orderBy('salida.id')
            ->orderBy('oferta.id');
    }

    public static function detalle(int $agenciaId, int|string $salidaId): Builder
    {
        return self::tarjetas()
            ->where('salida.id', $salidaId)
            ->where('agencias.id', $agenciaId)
            ->addSelect([
                'salida.capacidad_personas', 'salida.encuentro_json', 'salida.instrucciones',
                'oferta.minimo_reserva', 'agencias.politicas as politicas_agencia',
                'paquetes.descripcion', 'paquetes.requisitos', 'paquetes.recomendaciones', 'paquetes.politicas',
                'paquetes.edad_minima_meses', 'paquetes.edad_maxima_meses', 'paquetes.permite_ninos',
                'paquetes.permite_infantes', 'paquetes.permite_infante_gratis',
                'paquetes.edad_maxima_infante_meses', 'paquetes.edad_maxima_nino_meses',
                'paquetes.edad_maxima_gratis_meses', 'paquetes.max_infantes_gratis',
                'paquetes.condiciones_infantes', 'paquetes.extras_json', 'paquetes.duracion_minutos',
            ])
            ->selectSub(self::cuposRetenidos(), 'retenidos');
    }

    public static function filtrar(Builder $query, array $filtros): Builder
    {
        if (! empty($filtros['destino'])) {
            $query->whereIn('destinos.id', $filtros['destino']);
        }
        if (! empty($filtros['agencia'])) {
            $query->whereIn('agencias.id', $filtros['agencia']);
        }
        if (! empty($filtros['categoriasSeleccionadas'])) {
            $query->whereIn('categoria.id', $filtros['categoriasSeleccionadas']);
        }
        if (isset($filtros['precioHasta'])) {
            $query->where('oferta.precio', '<=', $filtros['precioHasta']);
        }
        if (isset($filtros['mes'])) {
            $query->whereMonth('salida.salida_at', $filtros['mes']);
        }
        if (isset($filtros['busqueda'])) {
            $texto = '%'.strtr($filtros['busqueda'], ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $query->where(function ($sub) use ($texto) {
                foreach (['salida.nombre', 'paquetes.nombre', 'destinos.nombre', 'agencias.nombre'] as $campo) {
                    $sub->orWhereRaw("$campo LIKE ? ESCAPE '!'", [$texto]);
                }
            });
        }

        return $query;
    }

    public static function cuposRetenidos(): Builder
    {
        // Pagadas, pendientes y reservas nuevas cuyo plazo sigue vigente.
        return DB::table('reservas')
            ->whereColumn('reservas.programacion_id', 'salida.id')
            ->where(fn ($query) => $query->whereIn('estado_pago', [2, 3])
                ->orWhere(fn ($nueva) => $nueva->where('estado_pago', 1)->where('fecha_expiracion', '>', now())))
            ->selectRaw('COALESCE(SUM(cupos_retenidos), 0)');
    }
}