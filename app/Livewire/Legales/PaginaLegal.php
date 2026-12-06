<?php

namespace App\Livewire\Legales;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class PaginaLegal extends Component
{
    #[Locked]
    public string $pagina;

    public function mount(): void
    {
        $this->pagina = request()->route()->getName();
    }

    public function render()
    {
        $titulo = match ($this->pagina) {
            'terminos-condiciones' => 'Términos y condiciones',
            'politicas-privacidad' => 'Política de privacidad',
            default => abort(404),
        };

        try {
            $url = rtrim(config('services.api.base_url'), '/').'/v1/legales/'.$this->pagina;
            $respuesta = Http::acceptJson()->connectTimeout(3)->timeout(8)->get($url);
            $contenido = $respuesta->successful() ? $respuesta->json('contenido') : null;
        } catch (ConnectionException $exception) {
            report($exception);
            $contenido = null;
        }

        return view('livewire.legales.pagina', [
            'titulo' => $titulo,
            'contenido' => is_string($contenido) ? $contenido : null,
        ]);
    }
}
