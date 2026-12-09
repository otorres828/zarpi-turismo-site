<?php

namespace App\Livewire\Auth;

use App\Services\AutenticacionService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.auth')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    // Redirige al inicio cuando el visitante ya tiene una sesión.
    public function mount(): void
    {
        if (Auth::guard('web')->check()) {
            $this->redirectIntended(route('home'), navigate: true);
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }

    // Autentica desde la página de acceso y vuelve al inicio.
    public function submit(): void
    {
        $this->email = mb_strtolower(trim($this->email));
        $this->resetValidation();
        $errores = app(AutenticacionService::class)->ingresar($this->email, $this->password);
        $this->reset('password');

        foreach ($errores as $campo => $mensaje) {
            $this->addError($campo, $mensaje);
        }

        if ($errores === []) {
            $this->redirectIntended(route('home'), navigate: true);
        }
    }
}
