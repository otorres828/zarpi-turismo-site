<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramacionTramoPrecio extends ModelHelper
{
    protected $table = 'programacion_tramo_precios';

    protected $fillable = [
        'programacion_id',
        'origen_terminal_id',
        'destino_terminal_id',
        'fecha_salida',
        'hora_salida',
        'fecha_llegada',
        'hora_llegada',
        'precio',
        'asientos_maximos_permitidos',
    ];

    protected function casts(): array
    {
        return [
            'fecha_salida' => 'date',
            'fecha_llegada' => 'date',
            'precio' => 'decimal:2',
            'asientos_maximos_permitidos' => 'integer',
        ];
    }

    public function programacion(): BelongsTo
    {
        return $this->belongsTo(Programacion::class, 'programacion_id');
    }

    public function origenTerminal(): BelongsTo
    {
        return $this->belongsTo(Terminal::class, 'origen_terminal_id');
    }

    public function destinoTerminal(): BelongsTo
    {
        return $this->belongsTo(Terminal::class, 'destino_terminal_id');
    }

    public static function searchOrigenHero(string $search): Collection
    {
        $tramos = self::query()->whereHas('origenTerminal', function ($query) use ($search) {
            self::filtrarTerminalHero($query, $search);
        });

        self::filtrarSalidaHero($tramos);

        return Terminal::query()
            ->whereIn('id', $tramos->select('origen_terminal_id'))
            ->with('estado:id,nombre')
            ->orderBy('nombre')->orderBy('id')
            ->limit(8)->get();
    }

    public static function searchDestinoHero(int $origenId, string $search = ''): Collection
    {
        $tramos = self::query()
            ->where('origen_terminal_id', $origenId)
            ->where('destino_terminal_id', '!=', $origenId)
            ->whereHas('destinoTerminal', function ($query) use ($search) {
                self::filtrarTerminalHero($query, $search);
            });

        self::filtrarSalidaHero($tramos);

        return Terminal::query()
            ->whereIn('id', $tramos->select('destino_terminal_id'))
            ->with('estado:id,nombre')
            ->orderBy('nombre')->orderBy('id')
            ->limit(8)->get();
    }

    protected static function filtrarTerminalHero(Builder $query, string $search): void
    {
        $query->where('estatus', Terminal::ESTADO_ACTIVE);

        foreach (preg_split('/\s+/u', trim($search), -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $word).'%';

            $query->where(function ($query) use ($pattern) {
                $query->whereRaw("nombre LIKE ? ESCAPE '!'", [$pattern]);
                $query->orWhereRaw("direccion LIKE ? ESCAPE '!'", [$pattern]);
                $query->orWhereHas('estado', function ($query) use ($pattern) {
                    $query->whereRaw("nombre LIKE ? ESCAPE '!'", [$pattern]);
                });
            });
        }
    }

    protected static function filtrarSalidaHero(Builder $query): void
    {
        $ahora = now();
        $fecha = $ahora->toDateString();
        $hora = $ahora->format('H:i:s');

        $query->whereNotNull('hora_salida')
            ->where(function ($query) use ($fecha, $hora) {
                $query->whereDate('fecha_salida', '>', $fecha);
                $query->orWhere(function ($query) use ($fecha, $hora) {
                    $query->whereDate('fecha_salida', $fecha)
                        ->where('hora_salida', '>', $hora);
                });
            });
    }
}
