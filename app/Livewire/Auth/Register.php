<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.auth')]
class Register extends Component
{
    public string $name = '';

    public string $lastname = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $terms = false;

    #[Locked]
    public ?int $tarifaId = null;

    public function mount(): void
    {
        $tarifaId = filter_var(request()->query('tarifa'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $this->tarifaId = $tarifaId !== false ? $tarifaId : null;

        if (Auth::guard('web')->check()) {
            $this->redirigir();
        }
    }

    public function render()
    {
        return view('livewire.auth.register');
    }

    // Crea una cuenta activa y autentica al nuevo viajero.
    public function submit(): void
    {
        $this->name = trim($this->name);
        $this->lastname = trim($this->lastname);
        $this->email = mb_strtolower(trim($this->email));
        $this->resetValidation();
        $clave = 'sitio-registro:'.hash('sha256', (string) request()->ip());

        if (RateLimiter::tooManyAttempts($clave, 5)) {
            $this->addError('email', 'Demasiados intentos. Intenta nuevamente en un minuto.');

            return;
        }

        RateLimiter::hit($clave, 60);

        $datos = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'lastname' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique(User::class, 'email')],
            'password' => ['required', 'string', 'max:255', 'confirmed', Password::min(8)->letters()->numbers()],
            'password_confirmation' => ['required', 'string', 'max:255'],
            'terms' => ['accepted'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'email' => 'Ingresa un correo electrónico válido.',
            'unique' => 'Este correo electrónico ya está registrado.',
            'max' => 'El campo :attribute no puede superar :max caracteres.',
            'confirmed' => 'La confirmación de contraseña no coincide.',
            'accepted' => 'Debes aceptar los términos y condiciones.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.letters' => 'La contraseña debe contener letras.',
            'password.numbers' => 'La contraseña debe contener números.',
        ], [
            'name' => 'nombres',
            'lastname' => 'apellidos',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
            'password_confirmation' => 'confirmación de contraseña',
            'terms' => 'términos y condiciones',
        ]);

        try {
            $usuario = User::create([
                'name' => $datos['name'],
                'lastname' => $datos['lastname'],
                'email' => $datos['email'],
                'password' => $datos['password'],
                'status' => User::ESTADO_ACTIVE,
            ]);
        } catch (UniqueConstraintViolationException $excepcion) {
            $this->addError('email', 'Este correo electrónico ya está registrado.');

            return;
        }

        Auth::guard('web')->login($usuario);
        session()->regenerate();
        $this->reset('password', 'password_confirmation');
        $this->redirigir();
    }

    // Regresa al viaje de origen si el registro empezó desde su modal; en otro caso, al home.
    protected function redirigir(): void
    {
        if ($this->tarifaId !== null && \Illuminate\Support\Facades\Route::has('trip')) {
            $this->redirectRoute('trip', ['programacion_tramo_id' => $this->tarifaId]);

            return;
        }

        $this->redirectIntended(route('home'));
    }
}
