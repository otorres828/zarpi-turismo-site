<?php

namespace App\Services;

use Tymon\JWTAuth\Contracts\JWTSubject;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtClienteService
{
    // Emite el JWT con jwt-auth; el modelo aporta solamente el identificador del usuario.
    public function generar(JWTSubject $usuario): string
    {
        if (strlen((string) config('jwt.secret')) < 32) {
            throw new \LogicException('La firma JWT del CRM requiere una clave de al menos 32 bytes.');
        }

        JWTAuth::factory()->setTTL(5);

        return JWTAuth::fromUser($usuario);
    }
}
