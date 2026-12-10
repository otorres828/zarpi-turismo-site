<?php

namespace App\Services;

use App\Http\Resources\OfertaCardResource;
use App\Models\BannerDestacado;
use App\Models\OfertaPublica;
use App\Support\ImagenCatalogo;
use App\Support\TiendaAgencia;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

        $destacado = $this->bannerDestacado($agenciaId);

        $valorados = DB::table('destinos')
            ->join('programaciones', 'programaciones.destino_id', '=', 'destinos.id')
            ->join('valoraciones', 'valoraciones.programacion_id', '=', 'programaciones.id')
            ->where(['destinos.agencia_id' => $agenciaId, 'destinos.estatus' => 1])
            ->groupBy('destinos.id', 'destinos.nombre', 'destinos.estado', 'destinos.foto_1')
            ->select('destinos.id', 'destinos.nombre', 'destinos.estado', 'destinos.foto_1')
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
            'valoraciones' => $this->mejoresValoraciones($agenciaId),
            'destinos_destacados' => $valorados->map(fn ($d) => [
                'id' => $d->id,
                'nombre' => $d->nombre,
                'estado' => $d->estado,
                'agencia' => $agencia->nombre,
                'puntuacion' => round($d->puntuacion, 1),
                'imagen_url' => ImagenCatalogo::url('destinos', $agenciaId, $d->foto_1) ?? asset('assets/img/misc/placeholder-image.png'),
            ])->all(),
        ];
    }

    // Puntuación general de esta agencia (3 a 5), sin utilizar puntuaciones de guías.
    // Primero las mejor puntuadas y, en empates, las más recientes.
    private function mejoresValoraciones(int $agenciaId): array
    {
        return DB::table('valoraciones')
            ->join('programaciones', 'programaciones.id', '=', 'valoraciones.programacion_id')
            ->join('destinos', 'destinos.id', '=', 'programaciones.destino_id')
            ->leftJoin('users', 'users.id', '=', 'valoraciones.usuario_id')
            ->where('destinos.agencia_id', $agenciaId)
            ->whereBetween('valoraciones.puntuacion', [3, 5])
            ->orderByDesc('valoraciones.puntuacion')
            ->orderByDesc('valoraciones.created_at')
            ->orderByDesc('valoraciones.id')
            ->limit(10)
            ->get(['valoraciones.id', 'valoraciones.puntuacion', 'valoraciones.comentario_general', 'programaciones.nombre as programacion', 'users.name as autor'])
            ->map(fn ($valoracion) => [
                'id' => (int) $valoracion->id,
                'puntuacion' => (float) $valoracion->puntuacion,
                'comentario' => $valoracion->comentario_general,
                'programacion' => $valoracion->programacion,
                // Solo el primer nombre; no publicamos apellido, correo ni datos de la reserva.
                'autor' => Str::before(trim($valoracion->autor ?? ''), ' ') ?: 'Viajero',
            ])->all();
    }

    private function bannerDestacado(int $agenciaId): array
    {
        $banner = BannerDestacado::principalDeAgencia($agenciaId)
            ->where(fn ($query) => $query->whereNull('programacion_paquete_id')
                ->orWhereIn('programacion_paquete_id', OfertaPublica::publicadas()->where('agencias.id', $agenciaId)->select('oferta.id')))
            ->orderBy('id')
            ->first(['titulo_resaltado', 'color_titulo_resaltado', 'titulo', 'subtitulo', 'precio', 'titulo_boton', 'link', 'programacion_paquete_id', 'imagen']);

        if ($banner === null) {
            return [];
        }

        $destacado = $banner->toArray();
        $destacado['imagen_url'] = ImagenCatalogo::url('banners_destacados', $agenciaId, $banner->imagen);
        $destacado['enlace_interno'] = false;

        // Solo se interpolan colores hexadecimales, nunca CSS arbitrario guardado en el registro.
        $color = $banner->color_titulo_resaltado ?? '';
        $destacado['color_titulo_resaltado'] = preg_match('/\A#(?:[0-9a-f]{3}|[0-9a-f]{6})\z/i', $color) ? $color : null;

        if ($banner->programacion_paquete_id !== null) {
            // Volvemos a comprobar publicación y agencia antes de generar un enlace a una oferta.
            $oferta = OfertaPublica::tarjetas()->where('agencias.id', $agenciaId)
                ->where('oferta.id', $banner->programacion_paquete_id)->first();
            if ($oferta === null) {
                return [];
            }

            $tarjeta = OfertaCardResource::make($oferta)->resolve();
            $destacado['titulo'] = $tarjeta['nombre'];
            $destacado['link'] = route('programaciones.show', ['programacion_id' => $tarjeta['slug'], 'opcion' => $tarjeta['oferta_id']]);
            $destacado['enlace_interno'] = true;
        } else {
            // Un banner independiente conserva su enlace configurado si utiliza HTTP o HTTPS.
            $link = $banner->link;
            $destacado['link'] = $link && filter_var($link, FILTER_VALIDATE_URL)
                && in_array(parse_url($link, PHP_URL_SCHEME), ['http', 'https'], true) ? $link : null;
        }

        return $destacado;
    }

    private function proximosViajes(int $agenciaId): array
    {
        $cupos = OfertaPublica::cuposRetenidos();
        $consulta = OfertaPublica::tarjetas()->where('agencias.id', $agenciaId)
            ->whereRaw('paquetes.personas_incluidas <= salida.capacidad_personas - ('.$cupos->toSql().')', $cupos->getBindings())
            ->orderBy('salida.salida_at')->orderBy('salida.id');

        // La selección es de tres salidas distintas, no de tres ofertas de una misma salida.
        $salidas = (clone $consulta)->select('salida.salida_at', 'salida.id')
            ->distinct()->limit(3)->get()->pluck('id');
        $ofertas = $consulta->whereIn('salida.id', $salidas)->orderBy('oferta.id')->get();

        // El mismo recurso alimenta la misma tarjeta del home general de Zarpi.
        return OfertaCardResource::collection($ofertas)->resolve();
    }
}
