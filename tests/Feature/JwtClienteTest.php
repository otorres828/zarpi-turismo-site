<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\JwtClienteService;
use Tests\TestCase;

class JwtClienteTest extends TestCase
{
    public function test_signature_and_identity_claims_are_correct_and_exclude_personal_data(): void
    {
        config([
            'jwt.secret' => str_repeat('k', 32),
            'services.api.jwt_issuer' => 'rodando-site',
            'services.api.jwt_audience' => 'rodando-cms',
        ]);
        $usuario = new User;
        $usuario->id = 99;
        $usuario->email = 'privado@example.com';
        $usuario->password = 'no-incluir';

        $token = app(JwtClienteService::class)->generar($usuario);
        [$cabecera, $contenido, $firma] = explode('.', $token);
        $decodificar = function (string $valor): string {
            return base64_decode(strtr($valor, '-_', '+/'));
        };
        $claims = json_decode($decodificar($contenido), true);

        $this->assertSame('HS256', json_decode($decodificar($cabecera), true)['alg']);
        $this->assertSame('99', $claims['sub']);
        $this->assertSame('parada-site', $claims['iss']);
        $this->assertSame('parada-cms', $claims['aud']);
        $this->assertSame(300, $claims['exp'] - $claims['iat']);
        $this->assertSame($claims['iat'], $claims['nbf']);
        $this->assertSame(hash_hmac('sha256', $cabecera.'.'.$contenido, str_repeat('k', 32), true), $decodificar($firma));
        $this->assertArrayNotHasKey('email', $claims);
        $this->assertArrayNotHasKey('password', $claims);
    }

    public function test_missing_signing_key_is_rejected(): void
    {
        config(['jwt.secret' => null]);
        $this->expectException(\LogicException::class);
        app(JwtClienteService::class)->generar(new User);
    }

    public function test_jwt_generation_and_verification_do_not_decrypt_user_attributes(): void
    {
        config(['jwt.secret' => str_repeat('k', 32)]);
        $cifradorAjeno = new \Illuminate\Encryption\Encrypter(str_repeat('z', 32), 'AES-256-CBC');
        $usuario = new User;
        $usuario->setRawAttributes([
            'id' => 1,
            'telefono' => $cifradorAjeno->encryptString('00000000'),
        ]);

        $token = app(JwtClienteService::class)->generar($usuario);
        $payload = \Tymon\JWTAuth\Facades\JWTAuth::setToken($token)->getPayload();
        $this->assertSame('1', $payload->get('sub'));

        // La serialización del usuario falla por la clave de sus datos, no por el JWT.
        $this->expectException(\Illuminate\Contracts\Encryption\DecryptException::class);
        $usuario->toArray();
    }
}
