<?php

namespace App\Livewire\Perfil;

use App\Livewire\Concerns\ConTienda;
use App\Models\User;
use App\Models\Viajero;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class MisViajeros extends Component
{
    use ConTienda;

    #[Locked]
    public array $viajeros = [];

    public function mount(): void
    {
        $this->viajeros = $this->usuario()->viajeros()
            ->deTienda()
            ->where('estatus', 1)
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get()
            ->map(fn (Viajero $viajero) => $viajero->datosDeLista())
            ->all();
    }

    public function render(): View
    {
        return view('livewire.perfil.mis-viajeros');
    }

    public function guardarPasajero(array $formulario, ?int $viajeroId = null): array
    {
        $usuario = $this->usuario();
        $this->limpiarValidacion();

        foreach (['nombre', 'apellido', 'documento'] as $campo) {
            if (is_string($formulario[$campo] ?? null)) {
                $formulario[$campo] = trim($formulario[$campo]);
            }
        }

        $datos = Validator::make(['formulario' => $formulario], [
            'formulario.nombre' => 'required|string|max:120',
            'formulario.apellido' => 'required|string|max:120',
            'formulario.tipo' => 'required|in:adulto,nino,infante',
            'formulario.fechaNacimiento' => 'required|date_format:Y-m-d|before_or_equal:today',
            'formulario.tipoDocumento' => 'required_if:formulario.tipo,adulto|nullable|in:1,2,3,4',
            'formulario.documento' => 'required_if:formulario.tipo,adulto|nullable|string|max:50',
        ], [
            'required' => 'Completa este campo.',
            'required_if' => 'Completa este campo.',
            'max' => 'El valor supera la longitud permitida.',
            'before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
            'date_format' => 'Ingresa una fecha válida.',
            'in' => 'Selecciona una opción válida.',
        ])->validate()['formulario'];

        $documento = $datos['documento'] ?? '';
        $atributos = [
            'nombre' => $datos['nombre'],
            'apellido' => $datos['apellido'],
            'tipo_documento' => ($datos['tipoDocumento'] ?? '') ?: null,
            'documento_identidad' => $documento === '' ? null : $documento,
            'fecha_nacimiento' => $datos['fechaNacimiento'],
            'tipo_pasajero' => $datos['tipo'],
        ];

        if ($viajeroId === null) {
            $viajero = DB::transaction(function () use ($usuario, $atributos) {
                $viajero = $usuario->viajeros()->create($atributos + ['estatus' => 1]);
                $viajero->asociarTienda();

                return $viajero;
            });
        } else {
            $viajero = $usuario->viajeros()->deTienda()->whereKey($viajeroId)->where('estatus', 1)->first();
            abort_if($viajero === null, 404);
            $viajero->update($atributos);
        }

        $ficha = $viajero->datosDeLista();
        $indice = array_search($viajero->id, array_column($this->viajeros, 'id'), true);
        if ($indice === false) {
            $this->viajeros[] = $ficha;
        } else {
            $this->viajeros[$indice] = $ficha;
        }

        return ['viajero' => $ficha];
    }

    public function limpiarValidacion(): void
    {
        $this->resetValidation();
    }

    private function usuario(): User
    {
        $usuario = Auth::guard('web')->user();
        abort_unless($usuario instanceof User, 403);

        return $usuario;
    }
}
