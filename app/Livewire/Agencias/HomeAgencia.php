<?php

namespace App\Livewire\Agencias;

use App\Services\HomeService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use UnexpectedValueException;

#[Layout('layouts.home')]
class HomeAgencia extends Component
{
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

    public function mount(int $agencia_id): void
    {
        $this->agencia_id = $agencia_id;
        $this->cargar();
    }

    public function render()
    {
        return view('livewire.agencias.home-agencia');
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
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            $this->errorCarga = 'No pudimos cargar la información de esta agencia. Intenta nuevamente.';
        }
    }
}
