<?php

namespace App\Models;

use App\Support\ImagenCatalogo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BannerTop extends ModelHelper
{
    public const IMAGEN_DEFAULT = 'assets/img/banners/default.png';

    protected $table = 'banner_tops';

    public string $disk = 'banners';

    protected $fillable = [
        'agencia_id',
        'imagen',
        'titulo',
        'subtitulo',
        'principal',
        'estatus',
    ];

    protected $hidden = ['agencia_id', 'created_at', 'updated_at'];

    protected $appends = ['imagen_url'];

    protected function casts(): array
    {
        return [
            'agencia_id' => 'integer',
            'principal' => 'integer',
            'estatus' => 'integer',
        ];
    }

    public function agencia(): BelongsTo
    {
        return $this->belongsTo(Agencia::class);
    }

    public function getImagenUrlAttribute(): string
    {
        if (! $this->imagen || $this->imagen === self::IMAGEN_DEFAULT) {
            return self::forDefault()['imagen_url'];
        }

        return ImagenCatalogo::url('banners', (int) $this->agencia_id, $this->imagen)
            ?? self::forDefault()['imagen_url'];
    }

    public static function forDefault(): array
    {
        return [
            'imagen' => self::IMAGEN_DEFAULT,
            'imagen_url' => asset('assets/img/home/hero-turismo.png'),
            'titulo' => 'Descubre la Magia de Venezuela',
            'subtitulo' => 'Experiencias premium en el Caribe. Tu aventura comienza aquí.',
        ];
    }

    // Se consulta en cada carga para reflejar lo publicado en el CRM sin caché de otra aplicación.
    public static function searchPrincipalAgency(int $agency_id): array
    {
        $banner = self::select(['id', 'agencia_id', 'titulo', 'subtitulo', 'imagen'])
            ->where('agencia_id', $agency_id)
            ->where('principal', self::ESTADO_ACTIVE)
            ->where('estatus', self::ESTADO_ACTIVE)
            ->orderBy('id')
            ->first();

        return $banner ? $banner->only(['titulo', 'subtitulo', 'imagen_url']) : self::forDefault();
    }

    public static function searchAgencia(int $agenciaId, int $id): self
    {
        return self::where('agencia_id', $agenciaId)->whereKey($id)->firstOrFail();
    }

    public static function searchAdmin(string $search = '', array $filters = []): Builder
    {
        $query = self::query();

        if (isset($filters['agencia_id'])) {
            $query->where('agencia_id', $filters['agencia_id']);
        }

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('titulo', 'like', '%'.$search.'%')
                    ->orWhere('subtitulo', 'like', '%'.$search.'%');
            });
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('estatus', $filters['status']);
        }

        return $query;
    }
}
