<?php

namespace App\Livewire;

use App\Services\HomeService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use UnexpectedValueException;

#[Layout('layouts.home')]
class Home extends Component
{
    #[Locked]
    public array $destinos = [];

    #[Locked]
    public array $agencias = [];

    #[Locked]
    public string $errorCarga = '';

    public function mount(): void
    {
        $this->cargar();
    }

    public function render()
    {
        return view('livewire.home');
    }

    public function reintentar(): void
    {
        $this->cargar();
    }

    protected function cargar(): void
    {
        $this->errorCarga = '';
        try {
            $data = app(HomeService::class)->general();
            $this->destinos = $data['destinos'];
            $this->agencias = $data['agencias'];
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            $this->errorCarga = 'No pudimos cargar los destinos y agencias. Intenta nuevamente.';
        }
    }
}
