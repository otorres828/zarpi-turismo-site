<?php

namespace App\Livewire\Catalogos;

use App\Livewire\Concerns\ConTienda;
use App\Services\HomeService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.home')]
class Destinos extends Component
{
    use ConTienda;

    #[Url(except: '')]
    public string $estado = '';

    public function render(HomeService $catalogo)
    {
        $destinos = $catalogo->destinos(estado: mb_substr(trim($this->estado), 0, 255));

        return view('livewire.catalogos.destinos', [
            'destinos' => $destinos,
            'estados' => $catalogo->estadosDestino(),
            'totalDestinos' => count($destinos),
        ]);
    }
}
