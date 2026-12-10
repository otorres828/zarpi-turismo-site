<?php

namespace App\Models;

use App\Traits\TraitGeneral;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Agencia extends ModelHelper
{
    use TraitGeneral;

    public string $disk = 'agencia_logos';

    public const CONTRATO_ELLOS_RECIBEN = 1;

    public const CONTRATO_NOSOTROS_RECIBIMOS = 2;

    public const COLORES_SIDEBAR = [
        'fondo' => '#142F54',
        'texto' => '#DCE8F8',
        'activo' => '#2D4768',
        'texto_activo' => '#FFFFFF',
    ];

    protected $table = 'agencias';

    protected $attributes = [
        'tipo_cambio' => 'bcv_usd',
    ];

    protected $fillable = [
        'nombre',
        'slug',
        'dominio',
        'logo',
        'descripcion',
        'instagram',
        'telefono_publico',
        'sidebar_fondo',
        'sidebar_texto',
        'sidebar_activo',
        'sidebar_texto_activo',
        'rif',
        'telefono',
        'email',
        'politicas',
        'tipo_cambio',
        'tipo_contrato',
        'dia_corte',
        'hora_corte',
        'dia_vencimiento',
        'hora_vencimiento',
        'bloqueada_por_cobranza_at',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'tipo_contrato' => 'integer',
            'dia_corte' => 'integer',
            'dia_vencimiento' => 'integer',
            'bloqueada_por_cobranza_at' => 'datetime',
            'estatus' => 'integer',
        ];
    }

    public function imageAgencyId(): int
    {
        return (int) $this->id;
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        $logoUrl = $this->getFileStorage('logo', $this->disk);

        return str_starts_with($logoUrl, '//')
            ? request()->getScheme().':'.$logoUrl
            : url($logoUrl);
    }

    public function logoParaCorreo(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        $storage = Storage::disk($this->disk);
        $path = $this->imagePath($this->logo);
        if (! $storage->exists($path)) {
            return null;
        }

        // PNG mantiene la transparencia y permite incrustar los logos WebP en correo y PDF.
        $image = @imagecreatefromstring($storage->get($path));
        if ($image === false) {
            return null;
        }

        $thumbnail = imagecreatetruecolor(240, 180);
        try {
            imagealphablending($thumbnail, false);
            imagesavealpha($thumbnail, true);
            imagefill($thumbnail, 0, 0, imagecolorallocatealpha($thumbnail, 0, 0, 0, 127));
            $scale = min(240 / imagesx($image), 180 / imagesy($image));
            $width = max(1, (int) round(imagesx($image) * $scale));
            $height = max(1, (int) round(imagesy($image) * $scale));
            imagecopyresampled($thumbnail, $image, (int) ((240 - $width) / 2), (int) ((180 - $height) / 2), 0, 0, $width, $height, imagesx($image), imagesy($image));
            ob_start();
            $converted = imagepng($thumbnail);
            $png = ob_get_clean();

            return $converted && is_string($png) && $png !== '' ? $png : null;
        } finally {
            imagedestroy($thumbnail);
            imagedestroy($image);
        }
    }

    public function getColoresSidebarAttribute(): array
    {
        $fondo = $this->sidebar_fondo ?? self::COLORES_SIDEBAR['fondo'];
        $rgb = sscanf($fondo, '#%02x%02x%02x');
        $luminancia = 0;

        foreach ([0.2126, 0.7152, 0.0722] as $indice => $peso) {
            $canal = $rgb[$indice] / 255;
            $luminancia += $peso * ($canal <= 0.04045 ? $canal / 12.92 : (($canal + 0.055) / 1.055) ** 2.4);
        }

        return [
            'fondo' => $fondo,
            'texto' => $this->sidebar_texto ?? self::COLORES_SIDEBAR['texto'],
            'activo' => $this->sidebar_activo ?? self::COLORES_SIDEBAR['activo'],
            'texto_activo' => $this->sidebar_texto_activo ?? self::COLORES_SIDEBAR['texto_activo'],
            'contraste_fondo' => $luminancia > 0.179 ? '#000000' : '#FFFFFF',
        ];
    }

    public function usuariosAgencia(): HasMany
    {
        return $this->hasMany(UsuarioAgencia::class, 'agencia_id');
    }

    public static function resumenOperacion(): array
    {
        $agencias = self::where('estatus', '!=', self::ESTADO_DELETE)
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN estatus = 1 THEN 1 ELSE 0 END) as activas')->first();

        return [
            'agencias' => (int) $agencias->total,
            'activas' => (int) $agencias->activas,
            'salidas' => Programacion::upcomingForDashboard(today()->toDateString(), today()->addDays(7)->toDateString())->count(),
        ];
    }

    public function paquetes(): HasMany
    {
        return $this->hasMany(Paquete::class, 'agencia_id');
    }

    public function configuracionCupones(): HasMany
    {
        return $this->hasMany(ConfiguracionCupon::class, 'agencia_id');
    }

    public function datosBancarios(): HasMany
    {
        return $this->hasMany(DatoBancario::class, 'agencia_id');
    }

    public static function pendientesCorte(?Carbon $fecha = null): Builder
    {
        $fecha ??= now();
        return self::query()
            ->where('tipo_contrato', self::CONTRATO_ELLOS_RECIBEN)
            ->where('dia_corte', $fecha->dayOfWeekIso)
            ->whereNotNull('hora_corte')
            ->where('hora_corte', '<=', $fecha->format('H:i:s'))
            ->whereNotNull('dia_vencimiento')
            ->whereNotNull('hora_vencimiento')
            ->where('estatus', self::ESTADO_ACTIVE);
    }

    public function ordenesCobro(): HasMany
    {
        return $this->hasMany(OrdenCobro::class, 'agencia_id');
    }

    public function exoneracionesTasaServicio(): HasMany
    {
        return $this->hasMany(ExoneracionTasaServicio::class, 'agencia_id');
    }

    public function documentosLegales(): HasMany
    {
        return $this->hasMany(DocumentoLegal::class, 'agencia_id');
    }

    public function estaBloqueadaPorCobranza(): bool
    {
        return $this->bloqueada_por_cobranza_at !== null;
    }

    public function getTipoContrato(): string
    {
        return match ($this->tipo_contrato) {
            self::CONTRATO_ELLOS_RECIBEN => 'La agencia recibe los pagos',
            self::CONTRATO_NOSOTROS_RECIBIMOS => 'La plataforma recibe los pagos',
            default => 'Sin configurar',
        };
    }

    public static function findAdminDetail(int $agenciaId): self
    {
        return self::query()
            ->with([
                'datosBancarios' => function ($query) {
                    $query->where('estatus', '!=', DatoBancario::ELIMINADO)
                        ->orderByDesc('estatus')
                        ->orderBy('tipo')
                        ->orderBy('id');
                },
            ])
            ->findOrFail($agenciaId);
    }

    public static function searchAdmin(string $search = '', array $filters = []): Builder
    {
        $query = self::query();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('agencias.id', ctype_digit($search) ? $search : -1);
                $query->orWhere('agencias.nombre', 'like', '%'.$search.'%');
                $query->orWhere('agencias.email', 'like', '%'.$search.'%');
                $query->orWhere('agencias.rif', 'like', '%'.$search.'%');
            });
        }

        $status = $filters['status'] ?? $filters['estatus'] ?? $filters['estado_pago'] ?? null;

        if ($status !== null && $status !== '') {
            $query->where('agencias.estatus', $status);
        } else {
            $query->where('agencias.estatus', '!=', self::ESTADO_DELETE);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('agencias.created_at', '>=', self::date($filters['date_from']));
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('agencias.created_at', '<=', self::date($filters['date_to'], 'date_to'));
        }

        if (! empty($filters['con_legales'])) {
            $query->withCount('documentosLegales');
        }

        if (! empty($filters['tipo_contrato'])) {
            $query->where('agencias.tipo_contrato', $filters['tipo_contrato']);
        }

        return $query;
    }

    public static function dashboardSummary(): self
    {
        return self::searchAdmin()
            ->selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN estatus = 1 THEN 1 ELSE 0 END), 0) as activas')
            ->first();
    }

    public function viewTasaServicio(): bool
    {
        return $this->tipo_contrato === self::CONTRATO_ELLOS_RECIBEN;
    }

}
