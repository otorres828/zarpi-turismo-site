<?php

namespace App\Livewire\Legales;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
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
            'sobre-nosotros' => 'Sobre nosotros',
            'terminos-condiciones' => 'Términos y condiciones',
            'politicas-privacidad' => 'Política de privacidad',
            default => abort(404),
        };

        try {
            $contenido = DB::connection(config('catalogo.conexion'))->table('paginas_legales')
                ->where('slug', $this->pagina)
                ->value('contenido_publico');
        } catch (QueryException $exception) {
            report($exception);
            $contenido = null;
        }

        return view('livewire.legales.pagina', [
            'titulo' => $titulo,
            'contenido' => $contenido,
        ]);
    }
}
