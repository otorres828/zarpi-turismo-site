<?php

namespace App\Livewire\Agencias;

use App\Livewire\Concerns\ConTienda;
use App\Services\HomeService;
use App\Support\TiendaAgencia;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class HomeAgencia extends Component
{
    use ConTienda;

    #[Locked]
    public int $agencia_id;

    #[Locked]
    public array $agencia = [];

    #[Locked]
    public array $banner = [];

    #[Locked]
    public array $viajes = [];

    #[Locked]
    public array $destacado = [];

    #[Locked]
    public array $destinos = [];

    #[Locked]
    public string $errorCarga = '';

    public function mount(?int $agencia_id = null): void
    {
        $agencia_id ??= TiendaAgencia::id();
        abort_unless($agencia_id, 404);
        TiendaAgencia::comprobar($agencia_id);
        $this->agencia_id = $agencia_id;
        $this->cargar();
    }

    public function render()
    {
        return view('livewire.agencias.home-agencia');
    }

    public function hydrate(): void
    {
        TiendaAgencia::comprobar($this->agencia_id);
    }

    public function reintentar(): void
    {
        $this->cargar();
    }

    protected function cargar(): void
    {
        $this->errorCarga = '';
        try {
            $data = app(HomeService::class)->agencia($this->agencia_id);
            $this->agencia = $data['agencia'];
            $this->banner = $data['banner_home'];
            $this->viajes = $data['proximos_viajes'];
            $this->destacado = $data['banner_destacado'];
            $this->destinos = $data['destinos_destacados'];
        } catch (QueryException $exception) {
            report($exception);
            $this->errorCarga = 'No pudimos cargar la información de esta agencia. Intenta nuevamente.';
        }
    }
}
