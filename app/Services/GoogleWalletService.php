<?php

namespace App\Services;

use App\Models\Agencia;
use App\Models\Pasaje;
use App\Models\Reserva;
use App\Support\ImagenCatalogo;
use Carbon\Carbon;
use RuntimeException;

class GoogleWalletService
{
    public static function generarUrl(Pasaje $pasaje): string
    {
        self::exigirConfiguracion();

        $reserva = $pasaje->reserva;

        if ($reserva?->estado_pago !== Reserva::ESTADO_PAGO_PAGADO) {
            throw new RuntimeException('Solo los pasajes de reservas pagadas se pueden añadir a Google Wallet.');
        }

        $credenciales = self::credenciales();
        $reserva->loadMissing([
            'agencia:id,nombre,logo,logo_header,logo_footer,sidebar_fondo',
            'programacion:id,destino_id',
            'programacion.destino:id,agencia_id,foto_1,foto_2,foto_3,foto_4,foto_5,foto_6,foto_7,foto_8',
        ]);

        $agencia = $reserva->agencia;
        $destino = $reserva->programacion?->destino;
        $snapshot = $reserva->snapshot_json ?? [];
        $viajero = $pasaje->viajero ?? [];
        $nombre = trim(($viajero['nombre'] ?? '').' '.($viajero['apellido'] ?? '')) ?: 'Boleto #'.$pasaje->id;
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
                    'value' => data_get($snapshot, 'programacion.nombre') ?: 'Viaje reservado',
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

        // El nombre y las fechas se muestran en los detalles de Wallet.
        $detalles = $nombre;
        if ($salida instanceof Carbon && $llegada instanceof Carbon) {
            $detalles .= "\n".'Salida: '.self::formatearFecha($salida)."\n".'Finalización: '.self::formatearFecha($llegada);
            $objeto['validTimeInterval'] = [
                'start' => [
                    'date' => $salida->copy()->utc()->format('Y-m-d\TH:i:s\Z'),
                ],
                'end' => [
                    'date' => $llegada->copy()->utc()->format('Y-m-d\TH:i:s\Z'),
                ],
            ];
        }

        $objeto['textModulesData'] = [
            ['id' => 'viajero', 'header' => 'Viajero', 'body' => $detalles],
        ];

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

        // Conserva las imágenes siempre que el enlace web entre en el límite de Google.
        if (strlen($jwt) > 1800) {
            unset($objeto['barcode']['alternateText']);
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
            throw new RuntimeException(implode(' ', $errores));
        }
    }

    protected static function credenciales(): array
    {
        $base64 = env('GOOGLE_WALLET_CREDENTIALS_BASE64');

        if (blank($base64)) {
            throw new RuntimeException('No se encontró la variable de entorno GOOGLE_WALLET_CREDENTIALS_BASE64.');
        }

        $jsonString = base64_decode($base64);
        $credenciales = json_decode($jsonString, true);

        if (
            ! is_array($credenciales)
            || blank($credenciales['client_email'] ?? null)
            || blank($credenciales['private_key'] ?? null)
        ) {
            throw new RuntimeException('Las credenciales de Google Wallet en Base64 no son válidas.');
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

        if (! openssl_sign($contenido, $firma, $privateKey, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('No se pudo firmar el pase de Google Wallet.');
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
