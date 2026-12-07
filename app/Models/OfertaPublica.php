<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class OfertaPublica extends Model
{
    protected $table = 'programacion_paquetes';

    public function getConnectionName()
    {
        return config('catalogo.conexion');
    }

    public static function publicadas(): Builder
    {
        return self::query()->toBase()->from('programacion_paquetes as oferta')
            ->join('programaciones as salida', 'salida.id', '=', 'oferta.programacion_id')
            ->join('paquetes', 'paquetes.id', '=', 'oferta.paquete_id')
            ->join('paquetes as principal', 'principal.id', '=', 'salida.paquete_id')
            ->join('destinos', 'destinos.id', '=', 'salida.destino_id')
            ->join('agencias', 'agencias.id', '=', 'destinos.agencia_id')
            ->leftJoin('paquete_categorias as categoria', 'categoria.id', '=', 'paquetes.paquete_categoria_id')
            ->whereColumn('principal.agencia_id', 'agencias.id')->whereColumn('paquetes.agencia_id', 'agencias.id')
            ->where('salida.estatus', 1)->where('salida.salida_at', '>', now())
            ->where('agencias.estatus', 1)->whereNull('agencias.bloqueada_por_cobranza_at')
            ->where('destinos.estatus', 1)->where('paquetes.estatus', 1)->where('oferta.estatus', 1)
            ->where('oferta.habilitar_ventas', true);
    }

    public static function cuposRetenidos(): Builder
    {
        // Pagadas, pendientes y reservas nuevas cuyo plazo sigue vigente.
        return DB::connection(config('catalogo.conexion'))->table('reservas')
            ->whereColumn('reservas.programacion_id', 'salida.id')
            ->where(fn ($query) => $query->whereIn('estado_pago', [2, 3])
                ->orWhere(fn ($nueva) => $nueva->where('estado_pago', 1)->where('fecha_expiracion', '>', now())))
            ->selectRaw('COALESCE(SUM(cupos_retenidos), 0)');
    }
}
