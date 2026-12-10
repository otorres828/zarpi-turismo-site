<?php

namespace App\Livewire\Perfil;

use App\Models\User;
use App\Services\AutenticacionService;
use App\Support\ActionRateLimiter;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class Credenciales extends Component
{
    public function mount(): void
    {
        $this->usuario();
    }

    public function render(): View
    {
        return view('livewire.perfil.credenciales');
    }

    public function actualizarClave(string $actual, string $nueva, string $confirmacion, AutenticacionService $autenticacion): void
    {
        $usuario = $this->usuario();
        ActionRateLimiter::ensure('perfil-credenciales', 6, 60);
        $this->resetValidation();

        $datos = Validator::make([
            'current_password' => $actual,
            'password' => $nueva,
            'password_confirmation' => $confirmacion,
        ], [
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['bail', 'required', 'string', 'max:255', 'different:current_password', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.required' => 'Escribe tu contraseña actual.',
            'current_password.current_password' => 'La contraseña actual es incorrecta.',
            'password.required' => 'Escribe la nueva contraseña.',
            'password.different' => 'Elige una contraseña distinta de la actual.',
            'password.confirmed' => 'Las contraseñas nuevas deben coincidir.',
            'password.min' => 'Usa al menos 8 caracteres.',
            'password.letters' => 'Incluye al menos una letra.',
            'password.numbers' => 'Incluye al menos un número.',
        ])->validate();

        $usuario->update(['password' => $datos['password']]);
        $autenticacion->salir();

        session()->flash('clave-actualizada', 'Tu contraseña se actualizó. Inicia sesión con tu nueva contraseña.');
        $this->redirectRoute('login');
    }

    private function usuario(): User
    {
        $usuario = Auth::guard('web')->user();
        abort_unless($usuario instanceof User, 403);

        return $usuario;
    }
}
