<?php

namespace App\Services;

use App\Models\Pasaje;
use App\Models\Reserva;
use Illuminate\Support\Str;
use OpenSSLAsymmetricKey;

// Firma pases turísticos con el mismo localizador que usa el QR del comprobante.
class GoogleWalletService
{
    private ?OpenSSLAsymmetricKey $clave = null;

    private string $correo = '';

    public function __construct()
    {
        $base64 = config('services.google_wallet.credentials_base64');
        $ruta = config('services.google_wallet.service_account_path');
        $json = filled($base64) ? base64_decode($base64, true) : false;

        if (blank($base64) && filled($ruta)) {
            $archivo = Str::startsWith($ruta, ['/', '\\']) || preg_match('~^[a-z]:[/\\\\]~i', $ruta)
                ? $ruta
                : base_path($ruta);

            $json = is_file($archivo) && is_readable($archivo) ? @file_get_contents($archivo) : false;
        }

        $credenciales = is_string($json) ? json_decode($json, true) : null;
        $correo = $credenciales['client_email'] ?? null;
        $clave = $credenciales['private_key'] ?? null;

        if (is_string($correo) && $correo !== '' && is_string($clave) && $clave !== '') {
            $this->correo = $correo;
            $this->clave = @openssl_pkey_get_private($clave) ?: null;
        }
    }

    public function generarUrl(Pasaje $pasaje): ?string
    {
        $reserva = $pasaje->reserva;
        $emisor = (string) config('services.google_wallet.issuer_id');
        $clase = (string) config('services.google_wallet.class_id');

        if ($this->clave === null || $emisor === '' || ! str_starts_with($clase, $emisor.'.')
            || $reserva?->estado_pago !== Reserva::ESTADO_PAGO_PAGADO || blank($pasaje->localizador)) {
            return null;
        }

        $snapshot = $reserva->snapshot_json ?? [];
        $viajero = $pasaje->viajero ?? [];
        $nombre = trim(($viajero['nombre'] ?? '').' '.($viajero['apellido'] ?? ''));
        $objeto = [
            'id' => $emisor.'.zarpi_pasaje_'.$pasaje->id,
            'classId' => $clase,
            'state' => 'ACTIVE',
            'cardTitle' => self::texto(data_get($snapshot, 'agencia.nombre') ?: 'Zarpi Travel'),
            'header' => self::texto(data_get($snapshot, 'programacion.nombre') ?: 'Viaje reservado'),
            'subheader' => self::texto($nombre ?: 'Boleto #'.$pasaje->id),
            'barcode' => ['type' => 'QR_CODE', 'value' => $pasaje->localizador],
        ];

        $payload = [
            'iss' => $this->correo,
            'aud' => 'google',
            'typ' => 'savetowallet',
            'iat' => now()->timestamp,
            'origins' => array_values(array_filter([config('services.google_wallet.origin')])),
            'payload' => ['genericObjects' => [$objeto]],
        ];

        $cabecera = self::base64Url('{"alg":"RS256","typ":"JWT"}');
        $contenido = $cabecera.'.'.self::base64Url(json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        if (! @openssl_sign($contenido, $firma, $this->clave, OPENSSL_ALGO_SHA256)) {
            return null;
        }

        return 'https://pay.google.com/gp/v/save/'.$contenido.'.'.self::base64Url($firma);
    }

    private static function texto(string $valor): array
    {
        return ['defaultValue' => ['language' => 'es', 'value' => Str::limit($valor, 80)]];
    }

    private static function base64Url(string $valor): string
    {
        return rtrim(strtr(base64_encode($valor), '+/', '-_'), '=');
    }
}
