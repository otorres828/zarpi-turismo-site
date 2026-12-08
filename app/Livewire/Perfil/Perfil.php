<?php

namespace App\Livewire\Perfil;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class Perfil extends Component
{
    public string $nombre = '';
    public string $apellido = '';

    public bool $editando = false;

    public function mount(): void
    {
        $this->cargarDatos();
    }

    private function cargarDatos(): void
    {
        $usuario = Auth::guard('web')->user();
        $this->nombre = $usuario->name;
        $this->apellido = $usuario->lastname;
    }

    public function guardar(): void
    {
        $this->nombre = trim($this->nombre);
        $this->apellido = trim($this->apellido);
        $this->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'apellido' => ['required', 'string', 'max:120'],
        ], [
            'required' => 'Completa este campo.',
            'max' => 'Usa un máximo de 120 caracteres.',
        ]);

        Auth::guard('web')->user()->update(['name' => $this->nombre, 'lastname' => $this->apellido]);
        $this->editando = false;
        session()->flash('perfil-guardado', 'Tus datos se actualizaron.');
    }

    public function cancelar(): void
    {
        $this->cargarDatos();
        $this->resetValidation();
        $this->editando = false;
    }

    public function render()
    {
        return view('livewire.perfil.perfil');
    }
}
