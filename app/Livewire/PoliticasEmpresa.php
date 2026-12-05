<?php

namespace App\Livewire;

use App\Models\Empresa;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class PoliticasEmpresa extends Component
{
    #[Locked]
    public string $nombreEmpresa = '';

    #[Locked]
    public string $politicas = '';

    public function mount(int $empresa_id): void
    {
        $empresa = Empresa::select(['id', 'nombre', 'politicas'])->findOrFail($empresa_id);
        $this->nombreEmpresa = $empresa->nombre;
        $this->politicas = $this->prepararPoliticas($empresa->politicas ?? '');
    }

    public function render()
    {
        return view('livewire.politicas-empresa');
    }

    // Conserva el formato editorial sin ejecutar HTML activo de terceros.
    private function prepararPoliticas(string $contenido): string
    {
        if (trim($contenido) === '') {
            return '';
        }

        $documento = new \DOMDocument;
        $erroresAnteriores = libxml_use_internal_errors(true);
        try {
            $documento->loadHTML('<html><head><meta charset="UTF-8"></head><body>'.$contenido.'</body></html>');
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($erroresAnteriores);
        }
        $cuerpo = $documento->getElementsByTagName('body')->item(0);
        $permitidos = ['p', 'br', 'strong', 'em', 'b', 'i', 'u', 's', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'li', 'a', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'blockquote', 'span', 'div', 'hr'];
        foreach (array_reverse(iterator_to_array($cuerpo->getElementsByTagName('*'))) as $elemento) {
            if (in_array(strtolower($elemento->tagName), ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'input', 'button'], true)) {
                $elemento->parentNode?->removeChild($elemento);
                continue;
            }
            if (! in_array(strtolower($elemento->tagName), $permitidos, true)) {
                while ($elemento->firstChild) {
                    $elemento->parentNode->insertBefore($elemento->firstChild, $elemento);
                }
                $elemento->parentNode->removeChild($elemento);
                continue;
            }
            $href = $elemento->getAttribute('href');
            foreach (iterator_to_array($elemento->attributes) as $atributo) {
                $elemento->removeAttribute($atributo->name);
            }
            if (strtolower($elemento->tagName) === 'a' && filter_var($href, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($href, PHP_URL_SCHEME)), ['http', 'https'], true)) {
                $elemento->setAttribute('href', $href);
                $elemento->setAttribute('rel', 'noopener noreferrer');
            }
        }

        return implode('', array_map(function ($nodo) use ($documento) {
            return $documento->saveHTML($nodo);
        }, iterator_to_array($cuerpo->childNodes)));
    }
}
