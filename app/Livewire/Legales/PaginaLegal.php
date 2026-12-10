<?php

namespace App\Livewire\Legales;

use App\Livewire\Concerns\ConTienda;
use App\Models\Agencia;
use App\Support\TiendaAgencia;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class PaginaLegal extends Component
{
    use ConTienda;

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

        $campoAgencia = match ($this->pagina) {
            'terminos-condiciones' => 'terminos',
            'politicas-privacidad' => 'politicas',
            default => null,
        };
        $esDocumentoAgencia = TiendaAgencia::id() !== null && $campoAgencia !== null;

        try {
            // La tienda publica sus propios documentos; Zarpi conserva su consulta por slug.
            // Un documento vacío de agencia no se sustituye por el de la plataforma.
            $contenido = $esDocumentoAgencia
                ? Agencia::query()->whereKey(TiendaAgencia::id())->value($campoAgencia)
                : DB::table('paginas_legales')->where('slug', $this->pagina)->value('contenido_publico');
        } catch (QueryException $exception) {
            report($exception);
            $contenido = null;
        }

        return view('livewire.legales.pagina', [
            'titulo' => $titulo,
            'contenido' => $contenido,
            'esDocumentoAgencia' => $esDocumentoAgencia,
        ]);
    }
}
