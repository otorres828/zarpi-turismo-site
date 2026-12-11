<?php

namespace App\Livewire\Perfil;

use App\Livewire\Concerns\ConTienda;
use App\Models\Reserva;
use App\Models\User;
use App\Models\Valoracion;
use App\Services\ReservaService;
use App\Support\ImagenCatalogo;
use App\Support\TiendaAgencia;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class DetalleReserva extends Component
{
    use ConTienda;

    #[Locked]
    public int $reservaId;

    public string $puntuacion = '';

    public string $comentarioGeneral = '';

    public string $incomodidades = '';

    public string $mejoras = '';

    public array $guias = [];

    public function mount(int $reserva): void
    {
        $this->reservaId = $reserva;
    }

    public function guardarCalificacion(): void
    {
        $usuario = Auth::guard('web')->user();
        abort_unless($usuario?->status === User::ESTADO_ACTIVE, 403);

        $limiteComentario = 'max:'.Valoracion::MAX_CARACTERES_COMENTARIO;
        $datos = $this->validate([
            'puntuacion' => ['required', 'integer', 'between:1,5'],
            'comentarioGeneral' => ['nullable', 'string', $limiteComentario],
            'incomodidades' => ['nullable', 'string', $limiteComentario],
            'mejoras' => ['nullable', 'string', $limiteComentario],
            'guias' => ['array'],
            'guias.*' => ['array:puntuacion,sentimiento,comentario'],
            'guias.*.puntuacion' => ['nullable', 'integer', 'between:1,5'],
            'guias.*.sentimiento' => ['nullable', 'required_with:guias.*.puntuacion,guias.*.comentario', 'in:positivo,negativo'],
            'guias.*.comentario' => ['nullable', 'required_with:guias.*.sentimiento,guias.*.puntuacion', 'string', $limiteComentario],
        ], [
            'puntuacion' => 'Elige una puntuación de 1 a 5 estrellas.',
            'guias.*.puntuacion' => 'Elige una puntuación de 1 a 5 estrellas.',
            'guias.*.sentimiento' => 'Indica si tu opinión es positiva o negativa.',
            'guias.*.comentario.required_with' => 'Escribe un comentario para este guía.',
            'max' => 'Usa un máximo de :max caracteres.',
        ]);

        $guias = array_filter($datos['guias'], fn (array $guia) => collect($guia)->contains(fn ($valor) => filled($valor)));

        DB::transaction(function () use ($datos, $guias) {
            $reserva = $this->reservasVisibles()->lockForUpdate()->findOrFail($this->reservaId);
            $reserva->setRelation('programacion', $reserva->programacion()->lockForUpdate()->first());
            if (! $reserva->puedeCalificarse()) {
                throw ValidationException::withMessages([
                    'valoracion' => 'Esta reserva ya no está disponible para calificar.',
                ]);
            }

            if ($guias && array_diff(array_keys($guias), $this->guiasDeLaReserva($reserva)->pluck('usuarios_agencia.id')->all())) {
                throw ValidationException::withMessages([
                    'guias' => 'Solo puedes calificar a los guías asignados a esta salida.',
                ]);
            }

            $valoracion = $reserva->valoracion()->create([
                'programacion_id' => $reserva->programacion_id,
                'usuario_id' => $reserva->usuario_id,
                'puntuacion' => $datos['puntuacion'],
                'comentario_general' => filled($datos['comentarioGeneral']) ? trim($datos['comentarioGeneral']) : null,
                'incomodidades' => filled($datos['incomodidades']) ? trim($datos['incomodidades']) : null,
                'mejoras' => filled($datos['mejoras']) ? trim($datos['mejoras']) : null,
            ]);

            foreach ($guias as $guiaId => $guia) {
                $valoracion->guias()->create([
                    'usuario_agencia_id' => $guiaId,
                    'puntuacion' => $guia['puntuacion'] ?? null,
                    'sentimiento' => $guia['sentimiento'],
                    'comentario' => trim($guia['comentario']),
                ]);
            }
        }, 3);

        $this->reset('puntuacion', 'comentarioGeneral', 'incomodidades', 'mejoras', 'guias');
        session()->flash('calificacion-guardada-'.$this->reservaId, true);
    }

    public function render()
    {
        $reserva = $this->reservasVisibles()
            ->with([
                'unidadesCompradas',
                'pasajes' => fn ($query) => $query->orderBy('id'),
                'tipoCambio',
                'programacion:id,estatus,habilitar_comentarios',
            ])->findOrFail($this->reservaId);

        $paquetes = collect($reserva->snapshot_json['paquetes_comprados'] ?? []);
        $resumen = app(ReservaService::class)->datosResumen($reserva, ['pasajeros' => true, 'qr' => true]);
        $pagos = $reserva->pagos()
            ->with('tipoCambio')
            ->leftJoin('datos_bancarios', 'datos_bancarios.id', '=', 'pagos_reservas.dato_bancario_id')
            ->select('pagos_reservas.tipos_cambios_id', 'pagos_reservas.tipo_pago', 'pagos_reservas.referencia_pago', 'pagos_reservas.fecha_pago',
                'pagos_reservas.monto_usd', 'pagos_reservas.estatus', 'datos_bancarios.banco')
            ->orderByDesc('pagos_reservas.id')->get();

        $puedeCalificar = Auth::guard('web')->user()->status === User::ESTADO_ACTIVE && $reserva->puedeCalificarse();

        return view('livewire.perfil.detalle-reserva', [
            'reserva' => $reserva,
            'puedeCalificar' => $puedeCalificar,
            'guiasDeLaReserva' => $puedeCalificar
                ? $this->guiasDeLaReserva($reserva)->orderBy('usuarios_agencia.nombre')->get(['usuarios_agencia.id', 'usuarios_agencia.nombre'])
                : collect(),
            'viaje' => $reserva->snapshot_json['programacion'] ?? [],
            'banners' => $this->bannersComprados($reserva, $paquetes),
            'paquetes' => $paquetes,
            'contenidos' => $paquetes->keyBy('programacion_paquete_id'),
            'unidades' => $reserva->unidadesCompradas->keyBy('id'),
            'pasajeros' => $resumen['pasajeros'],
            'cambio' => $resumen['tipo_cambio']['valor_usd'],
            'fuente' => $resumen['tipo_cambio']['fuente'],
            'pagos' => $pagos,
        ]);
    }

    private function reservasVisibles(): HasMany
    {
        return Auth::guard('web')->user()->reservas()
            ->when(TiendaAgencia::id() !== null, fn ($query) => $query->where('agencia_id', TiendaAgencia::id()))
            ->where('estado_pago', '!=', Reserva::ESTADO_PAGO_CANCELADO);
    }

    private function guiasDeLaReserva(Reserva $reserva): BelongsToMany
    {
        return $reserva->programacion->guias()->where('usuarios_agencia.agencia_id', $reserva->agencia_id);
    }

    private function bannersComprados(Reserva $reserva, Collection $paquetes): Collection
    {
        $ofertas = $reserva->unidadesCompradas->pluck('programacion_paquete_id')
            ->concat($paquetes->pluck('programacion_paquete_id'))->filter()->unique();

        if ($ofertas->isEmpty() || ! $reserva->programacion_id || ! $reserva->agencia_id) {
            return collect();
        }

        return $reserva->getConnection()->table('programacion_paquetes')
            ->where('programacion_id', $reserva->programacion_id)
            ->whereIn('id', $ofertas)
            ->whereNotNull('imagen_banner')
            ->pluck('imagen_banner', 'id')
            ->map(fn ($archivo) => ImagenCatalogo::url('programaciones', $reserva->agencia_id, $archivo))
            ->filter();
    }
}
