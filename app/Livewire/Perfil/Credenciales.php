<?php

namespace App\Livewire\Perfil;

use App\Models\User;
use App\Services\AutenticacionService;
use App\Support\ActionRateLimiter;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class Credenciales extends Component
{
    #[Locked]
    public bool $correo = false;

    public string $email = '';

    public function mount(): void
    {
        $usuario = $this->usuario();
        $this->correo = request()->routeIs('perfil.correo');

        if ($this->correo) {
            $this->email = $usuario->email;
        }
    }

    public function render(): View
    {
        return view('livewire.perfil.credenciales');
    }

    public function actualizarCorreo(string $actual): void
    {
        $usuario = $this->usuario();
        ActionRateLimiter::ensure('perfil-credenciales', 6, 60);
        $this->email = mb_strtolower(trim($this->email));
        $this->resetValidation();

        $datos = Validator::make(['current_password' => $actual, 'email' => $this->email], [
            'current_password' => ['required', 'string', 'current_password:web'],
            'email' => ['bail', 'required', 'string', 'max:255', 'email:rfc', Rule::unique(User::class, 'email')->ignore($usuario)],
        ], [
            'current_password.required' => 'Escribe tu contraseña actual.',
            'current_password.current_password' => 'La contraseña actual es incorrecta.',
            'email.required' => 'Escribe el nuevo correo electrónico.',
            'email.email' => 'Escribe un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
        ])->validate();

        try {
            $usuario->update(['email' => $datos['email']]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Este correo electrónico ya está registrado.']);
        }

        session()->flash('perfil-guardado', 'Tu correo electrónico se actualizó.');
        $this->redirectRoute('perfil');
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
