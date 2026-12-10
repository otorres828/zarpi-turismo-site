<?php

namespace App\Services;

use App\Models\OfertaPublica;
use App\Support\ImagenCatalogo;
use App\Support\TiendaAgencia;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class HomeService
{
    // Base común de agencias y destinos: Zarpi consulta todas las publicadas; una tienda solo su agencia.
    // TiendaAgencia::id() lee la petición y no realiza otra consulta SQL.
    private function agenciasPublicas(): Builder
    {
        return DB::table('agencias')
            ->when(TiendaAgencia::id() !== null, fn ($query) => $query->where('agencias.id', TiendaAgencia::id()))
            ->where('agencias.estatus', 1)->whereNull('agencias.bloqueada_por_cobranza_at');
    }

    public function agencias(?int $limite = null): array
    {
        $consulta = $this->agenciasPublicas()->orderBy('nombre')->orderBy('id');
        if ($limite !== null) {
            $consulta->limit($limite);
        }

        return $consulta->get(['id', 'nombre', 'slug', 'logo'])->map(fn ($a) => [
            'id' => $a->id, 'nombre' => $a->nombre, 'slug' => $a->slug, 'logo_url' => ImagenCatalogo::url('logos', $a->id, $a->logo),
        ])->all();
    }

    public function destinos(?int $limite = null): array
    {
        // El join traslada la restricción de agencias.id a destinos.agencia_id; además exigimos destino activo.
        $consulta = $this->agenciasPublicas()->join('destinos', 'destinos.agencia_id', '=', 'agencias.id')
            ->where('destinos.estatus', 1)->orderBy('destinos.nombre')->orderBy('destinos.id');
        if ($limite !== null) {
            $consulta->limit($limite);
        }

        return $consulta->get(['destinos.id', 'destinos.nombre', 'destinos.estado', 'destinos.foto_1', 'destinos.agencia_id', 'agencias.nombre as agencia'])
            ->map(fn ($d) => [
                'id' => $d->id, 'nombre' => $d->nombre, 'estado' => $d->estado, 'agencia' => $d->agencia,
                'imagen_url' => ImagenCatalogo::url('destinos', $d->agencia_id, $d->foto_1) ?? asset('assets/img/misc/placeholder-image.png'),
            ])->all();
    }

    // La URL pública usa el slug persistido; las relaciones internas conservan el ID.
    // agenciasPublicas() limita también esta búsqueda al dominio actual si estamos en una tienda.
    public function idPorSlug(string $slug): int
    {
        $id = $this->agenciasPublicas()->where('slug', $slug)->value('id');
        abort_if($id === null, 404);

        return (int) $id;
    }

    public function agencia(int $agenciaId): array
    {
        TiendaAgencia::comprobar($agenciaId);
        $agencia = $this->agenciasPublicas()->where('id', $agenciaId)->first(['id', 'nombre', 'logo', 'telefono_publico']);
        abort_unless($agencia, 404);

        $banner = DB::table('banner_tops')
            ->where(['agencia_id' => $agenciaId, 'principal' => 1, 'estatus' => 1])
            ->first(['titulo', 'subtitulo', 'imagen']);

        $destacado = (array) DB::table('banners_destacados')
            ->where(['agencia_id' => $agenciaId, 'principal' => 1, 'estatus' => 1])
            ->where(fn ($query) => $query->whereNull('programacion_paquete_id')
                ->orWhereIn('programacion_paquete_id', OfertaPublica::publicadas()->where('agencias.id', $agenciaId)->select('oferta.id')))
            ->first(['titulo_resaltado', 'color_titulo_resaltado', 'titulo', 'subtitulo', 'precio', 'titulo_boton', 'link', 'programacion_paquete_id', 'imagen']);

        if ($destacado) {
            $destacado['imagen_url'] = ImagenCatalogo::url('banners_destacados', $agenciaId, $destacado['imagen']);
            $link = $destacado['link'];
            $destacado['link'] = $link && filter_var($link, FILTER_VALIDATE_URL) && in_array(parse_url($link, PHP_URL_SCHEME), ['http', 'https'], true) ? $link : null;
        }

        $valorados = DB::table('destinos')
            ->join('programaciones', 'programaciones.destino_id', '=', 'destinos.id')
            ->join('valoraciones', 'valoraciones.programacion_id', '=', 'programaciones.id')
            ->where(['destinos.agencia_id' => $agenciaId, 'destinos.estatus' => 1])
            ->groupBy('destinos.id', 'destinos.nombre', 'destinos.foto_1')
            ->select('destinos.id', 'destinos.nombre', 'destinos.foto_1')
            ->selectRaw('AVG(valoraciones.puntuacion) as puntuacion')
            ->orderByDesc('puntuacion')
            ->orderByRaw('COUNT(*) DESC')
            ->orderBy('destinos.id')
            ->limit(4)
            ->get();

        return [
            'agencia' => [
                'id' => $agenciaId,
                'nombre' => $agencia->nombre,
                'telefono_publico' => $agencia->telefono_publico,
                'logo_url' => ImagenCatalogo::url('logos', $agenciaId, $agencia->logo),
            ],
            'banner_home' => [
                'titulo' => $banner->titulo ?? 'Descubre la Magia de Venezuela',
                'subtitulo' => $banner->subtitulo ?? 'Experiencias premium en el Caribe. Tu aventura comienza aquí.',
                'imagen_url' => ImagenCatalogo::url('banners', $agenciaId, $banner->imagen ?? null)
                    ?? preg_replace('~/api/?$~', '', rtrim(config('services.api.base_url'), '/')).'/assets/img/banners/default.png',
            ],
            'proximos_viajes' => $this->proximosViajes($agenciaId),
            'banner_destacado' => $destacado,
            'destinos_destacados' => $valorados->map(fn ($d) => [
                'id' => $d->id,
                'nombre' => $d->nombre,
                'puntuacion' => round($d->puntuacion, 1),
                'imagen_url' => ImagenCatalogo::url('destinos', $agenciaId, $d->foto_1),
            ])->all(),
        ];
    }

    private function proximosViajes(int $agenciaId): array
    {
        $cupos = OfertaPublica::cuposRetenidos();
        $consulta = OfertaPublica::publicadas()->where('agencias.id', $agenciaId)
            ->whereRaw('paquetes.personas_incluidas <= salida.capacidad_personas - ('.$cupos->toSql().')', $cupos->getBindings())
            ->orderBy('salida.salida_at')->orderBy('salida.id');
        $salidas = (clone $consulta)->distinct()->limit(3)->get(['salida.salida_at', 'salida.id'])->pluck('id');

        return $consulta->whereIn('salida.id', $salidas)->orderBy('oferta.id')->get([
            'oferta.id', 'oferta.precio', 'oferta.imagen', 'destinos.foto_1', 'destinos.foto_2', 'destinos.foto_3', 'destinos.foto_4',
            'destinos.foto_5', 'destinos.foto_6', 'destinos.foto_7', 'destinos.foto_8', 'paquetes.nombre as paquete',
            'paquetes.descripcion', 'paquetes.personas_incluidas', 'salida.id as programacion_id', 'salida.nombre as programacion', 'salida.salida_at', 'salida.fin_at',
        ])->map(fn ($v) => [
            'id' => $v->id, 'programacion_id' => $v->programacion_id, 'programacion' => $v->programacion,
            'paquete' => $v->paquete, 'descripcion' => $v->descripcion, 'precio' => $v->precio, 'personas_incluidas' => $v->personas_incluidas,
            'salida_at' => Carbon::parse($v->salida_at)->format('d-m-Y'), 'fin_at' => Carbon::parse($v->fin_at)->format('d-m-Y'),
            'imagen_url' => ImagenCatalogo::url('programaciones', $agenciaId, $v->imagen) ?? ImagenCatalogo::url('destinos', $agenciaId, array_values(array_filter([
                $v->foto_1, $v->foto_2, $v->foto_3, $v->foto_4, $v->foto_5, $v->foto_6, $v->foto_7, $v->foto_8,
            ]))[1] ?? null),
        ])->all();
    }
}
