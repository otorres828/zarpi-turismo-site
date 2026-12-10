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

  
    public function getColoresSidebarAttribute(): array
    {
        // Solo colores hexadecimales del CRM; valores vacíos o inválidos usan la paleta base.
        $colores = [];
        foreach (self::COLORES_SIDEBAR as $nombre => $predeterminado) {
            $valor = $this->getAttribute('sidebar_'.$nombre);
            $colores[$nombre] = is_string($valor) && preg_match('/^#[0-9a-fA-F]{6}$/D', $valor)
                ? $valor : $predeterminado;
        }

        $fondo = $colores['fondo'];
        $rgb = sscanf($fondo, '#%02x%02x%02x');
        $luminancia = 0;

        foreach ([0.2126, 0.7152, 0.0722] as $indice => $peso) {
            $canal = $rgb[$indice] / 255;
            $luminancia += $peso * ($canal <= 0.04045 ? $canal / 12.92 : (($canal + 0.055) / 1.055) ** 2.4);
        }

        return [
            'fondo' => $fondo,
            'texto' => $colores['texto'],
            'activo' => $colores['activo'],
            'texto_activo' => $colores['texto_activo'],
            'contraste_fondo' => $luminancia > 0.179 ? '#000000' : '#FFFFFF',
        ];
    }

    public static function searchHost(string $host): ?self
    {
        return self::query()->where('dominio', $host)
            ->where('estatus', 1)
            ->whereNull('bloqueada_por_cobranza_at')
            ->first(['id', 'nombre', 'logo', 'logo_header', 'logo_footer', 'telefono_publico', 'sidebar_fondo', 'sidebar_texto', 'sidebar_activo', 'sidebar_texto_activo']);
    }
}
