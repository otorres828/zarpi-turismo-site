<?php

namespace App\Services;

use App\Exceptions\GoogleWalletException;
use App\Models\Agencia;
use App\Models\Pasaje;
use App\Models\Reserva;
use App\Support\ImagenCatalogo;
use Carbon\Carbon;

class GoogleWalletService
{
    public static function generarUrl(Pasaje $pasaje): string
    {
        self::exigirConfiguracion();

        $reserva = $pasaje->reserva;

        if ($reserva?->estado_pago !== Reserva::ESTADO_PAGO_PAGADO) {
            throw new GoogleWalletException('Solo los pasajes de reservas pagadas se pueden añadir a Google Wallet.');
        }

        $credenciales = self::credenciales();
        $reserva->loadMissing([
            'agencia:id,nombre,logo,logo_header,logo_footer,sidebar_fondo',
            'programacion:id,nombre,destino_id',
            'programacion.destino:id,agencia_id,foto_1,foto_2,foto_3,foto_4,foto_5,foto_6,foto_7,foto_8',
        ]);

        $agencia = $reserva->agencia;
        $destino = $reserva->programacion?->destino;
        $snapshot = $reserva->snapshot_json ?? [];
        $nombreProgramacion = data_get($snapshot, 'programacion.nombre') ?: ($reserva->programacion?->nombre ?: 'Viaje reservado');
        $viajero = $pasaje->viajero ?? [];
        $nombre = trim(($viajero['nombre'] ?? '').' '.($viajero['apellido'] ?? '')) ?: 'Boleto #'.$pasaje->id;
        $documento = $viajero['documento_identidad'] ?? 'Documento no registrado';
        $salida = Carbon::make(data_get($snapshot, 'programacion.salida_at'))?->setTimezone('America/Caracas');
        $llegada = Carbon::make(data_get($snapshot, 'programacion.fin_at'))?->setTimezone('America/Caracas');

        $objeto = [
            'id' => config('services.google_wallet.issuer_id').'.zarpi_pasaje_'.$pasaje->id,
            'classId' => config('services.google_wallet.class_id'),
            'state' => 'ACTIVE',
            'hexBackgroundColor' => $agencia?->colores_sidebar['fondo'] ?? Agencia::COLORES_SIDEBAR['fondo'],
            'cardTitle' => [
                'defaultValue' => [
                    'language' => 'es',
                    'value' => $agencia?->nombre ?: (data_get($snapshot, 'agencia.nombre') ?: 'Zarpi Travel'),
                ],
            ],
            'header' => [
                'defaultValue' => [
                    'language' => 'es',
                    'value' => $nombreProgramacion,
                ],
            ],
            'barcode' => [
                'type' => 'QR_CODE',
                'value' => $pasaje->localizador,
                'alternateText' => $pasaje->localizador,
            ],
        ];

        if ($agencia !== null) {
            $logo = self::imagenPublica('logos', $agencia->id, [$agencia->logo, $agencia->logo_header, $agencia->logo_footer]);
            if ($logo !== null) {
                $objeto['logo'] = $logo;
            }
        }

        if ($destino !== null) {
            $fotos = array_map(fn (int $n) => $destino->{'foto_'.$n}, [...range(2, 8), 1]);
            $banner = self::imagenPublica('destinos', $destino->agencia_id, $fotos);
            if ($banner !== null) {
                $objeto['heroImage'] = $banner;
            }
        }

        // Cada módulo aparece por separado en los detalles de Wallet.
        $objeto['textModulesData'] = [
            [
                'id' => 'destino',
                'header' => 'Destino',
                'body' => $nombreProgramacion,
            ],
            [
                'id' => 'salida',
                'header' => 'Salida',
                'body' => 'Inicio: '.self::formatearFecha($salida)."\n".'Fin: '.self::formatearFecha($llegada),
            ],
            [
                'id' => 'viajero',
                'header' => 'Viajero',
                'body' => $nombre."\n".$documento,
            ],
        ];

        if ($salida instanceof Carbon && $llegada instanceof Carbon) {
            $objeto['validTimeInterval'] = [
                'start' => [
                    'date' => $salida->copy()->utc()->format('Y-m-d\TH:i:s\Z'),
                ],
                'end' => [
                    'date' => $llegada->copy()->utc()->format('Y-m-d\TH:i:s\Z'),
                ],
            ];
        }

        $payload = [
            'iss' => $credenciales['client_email'],
            'aud' => 'google',
            'typ' => 'savetowallet',
            'iat' => now()->timestamp,
            'origins' => array_filter([
                config('services.google_wallet.origin'),
            ]),
            'payload' => [
                'genericObjects' => [
                    $objeto,
                ],
            ],
        ];

        $jwt = self::firmarJwt($payload, $credenciales['private_key']);

        // Acorta campos opcionales antes de omitir el banner.
        if (strlen($jwt) > 1800) {
            unset($objeto['barcode']['alternateText'], $objeto['state']);
            $objeto['textModulesData'] = array_map(
                fn (array $modulo) => ['header' => $modulo['header'], 'body' => $modulo['body']],
                $objeto['textModulesData'],
            );
            $payload['payload']['genericObjects'] = [$objeto];
            $jwt = self::firmarJwt($payload, $credenciales['private_key']);
        }

        if (strlen($jwt) > 1800 && isset($objeto['heroImage'])) {
            unset($objeto['heroImage']);
            $payload['payload']['genericObjects'] = [$objeto];
            $jwt = self::firmarJwt($payload, $credenciales['private_key']);
        }

        return 'https://pay.google.com/gp/v/save/'.$jwt;
    }

    public static function estaConfigurado(): bool
    {
        return self::erroresConfiguracion() === [];
    }

    public static function erroresConfiguracion(): array
    {
        $errores = [];

        foreach (['issuer_id', 'class_id'] as $campo) {
            if (blank(config('services.google_wallet.'.$campo))) {
                $errores[] = 'Falta GOOGLE_WALLET_'.strtoupper($campo).'.';
            }
        }

        if (blank(env('GOOGLE_WALLET_CREDENTIALS_BASE64'))) {
            $errores[] = 'Falta la variable de entorno GOOGLE_WALLET_CREDENTIALS_BASE64.';
        }

        return $errores;
    }

    protected static function exigirConfiguracion(): void
    {
        $errores = self::erroresConfiguracion();

        if ($errores !== []) {
            throw new GoogleWalletException(implode(' ', $errores));
        }
    }

    protected static function credenciales(): array
    {
        $base64 = env('GOOGLE_WALLET_CREDENTIALS_BASE64');

        if (blank($base64)) {
            throw new GoogleWalletException('No se encontró la variable de entorno GOOGLE_WALLET_CREDENTIALS_BASE64.');
        }

        $jsonString = is_string($base64) ? base64_decode($base64, true) : false;
        $credenciales = $jsonString === false ? null : json_decode($jsonString, true);

        if (
            ! is_array($credenciales)
            || ! is_string($credenciales['client_email'] ?? null)
            || ! is_string($credenciales['private_key'] ?? null)
            || blank($credenciales['client_email'])
            || blank($credenciales['private_key'])
        ) {
            throw new GoogleWalletException('Las credenciales de Google Wallet en Base64 no son válidas.');
        }

        return $credenciales;
    }

    protected static function firmarJwt(array $payload, string $privateKey): string
    {
        $header = self::base64Url(json_encode([
            'alg' => 'RS256',
            'typ' => 'JWT',
        ], JSON_THROW_ON_ERROR));

        $body = self::base64Url(json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        $contenido = $header.'.'.$body;

        $clave = @openssl_pkey_get_private($privateKey);
        if ($clave === false || (openssl_pkey_get_details($clave)['type'] ?? null) !== OPENSSL_KEYTYPE_RSA) {
            throw new GoogleWalletException('La clave privada de Google Wallet no es válida para firmar el pase.');
        }

        if (! openssl_sign($contenido, $firma, $clave, OPENSSL_ALGO_SHA256)) {
            throw new GoogleWalletException('No se pudo firmar el pase de Google Wallet.');
        }

        return $contenido.'.'.self::base64Url($firma);
    }

    protected static function base64Url(string $valor): string
    {
        return rtrim(strtr(base64_encode($valor), '+/', '-_'), '=');
    }

    protected static function imagenPublica(string $carpeta, int $agencia, array $archivos): ?array
    {
        foreach ($archivos as $archivo) {
            $url = ImagenCatalogo::url($carpeta, $agencia, $archivo);
            if ($url !== null && parse_url($url, PHP_URL_SCHEME) === 'https') {
                return ['sourceUri' => ['uri' => $url]];
            }
        }

        return null;
    }

    protected static function formatearFecha(?Carbon $fecha): string
    {
        return $fecha?->format('d/m/Y H:i') ?? 'Pendiente de configurar';
    }
}
