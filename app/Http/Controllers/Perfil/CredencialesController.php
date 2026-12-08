<?php

namespace App\Http\Controllers\Perfil;

use App\Models\User;
use App\Services\AutenticacionService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class CredencialesController
{
    public function actualizarCorreo(Request $request): RedirectResponse
    {
        $usuario = $request->user('web');
        if (is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower(trim($request->input('email')))]);
        }

        $datos = $request->validate([
            'current_password' => ['required', 'string', 'current_password:web'],
            'email' => ['bail', 'required', 'string', 'max:255', 'email:rfc', Rule::unique(User::class, 'email')->ignore($usuario)],
        ], [
            'current_password.required' => 'Escribe tu contraseña actual.',
            'current_password.current_password' => 'La contraseña actual es incorrecta.',
            'email.required' => 'Escribe el nuevo correo electrónico.',
            'email.email' => 'Escribe un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
        ]);

        try {
            $usuario->update(['email' => $datos['email']]);
        } catch (UniqueConstraintViolationException $exception) {
            throw ValidationException::withMessages(['email' => 'Este correo electrónico ya está registrado.']);
        }

        return to_route('perfil')->with('perfil-guardado', 'Tu correo electrónico se actualizó.');
    }

    public function actualizarClave(Request $request, AutenticacionService $autenticacion): RedirectResponse
    {
        $datos = $request->validate([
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
        ]);

        $request->user('web')->update(['password' => $datos['password']]);
        $autenticacion->salir();

        return to_route('login')->with('clave-actualizada', 'Tu contraseña se actualizó. Inicia sesión con tu nueva contraseña.');
    }
}
