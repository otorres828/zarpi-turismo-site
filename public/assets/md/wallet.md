1. Entra      a [Google Cloud Console](https://console.cloud.google.com/).
2. Crea      un proyecto, por ejemplo:

## Rodando Google Wallet

3. En      ese proyecto, habilita **Google Wallet API**:
   - Ve       a **APIs y servicios** → **Biblioteca**.
   - Busca       Google Wallet API.
   - Pulsa       **Habilitar**.
4. Crea      la cuenta de servicio:
   - Ve       a **IAM y administración** → **Cuentas de servicio**.
   - Pulsa       **Crear cuenta de servicio**.
   - Nombre       sugerido: paramount-picture

- Crea      la cuenta sin asignarle roles adicionales de Google Cloud.
- Entra      en esa cuenta, pestaña **Claves**.
- **Agregar      clave** → **Crear clave nueva** → formato **JSON**.
- Descarga      el archivo.

Ese archivo tendrá una estructura similar a esta:

```json
{
  "type": "service_account",
  "project_id": "paramount-google-wallet",
  "private_key_id": "xxxxxxxx",
  "private_key": "-----BEGIN PRIVATE KEY-----\n...\n-----END PRIVATE KEY-----\n",
  "client_email": "rodando-google-wallet\@rodando-google-wallet.iam.gserviceaccount.com",
  "client_id": "1234567890",
  "auth_uri": "https\://accounts.google.com/o/oauth2/auth",
  "token_uri": "https\://oauth2.googleapis.com/token",
  "auth_provider_x509_cert_url": "https\://www\.googleapis.com/oauth2/v1/certs",
  "client_x509_cert_url": "https\://www\.googleapis.com/robot/v1/metadata/x509/..."
}
```

5. Ahora en el listado de cuentas de servicio nos copiamos el correo y lo guardamos

6. Entra a [Google Pay & Wallet Business Console](https://pay.google.com/business/console/).

7. En las opciones del menú izquierdo selecciona Api de Google Wallet

8. Ahora arriba aparece el id del emisor copialo y guárdalo: ejemplo.

**API de Google Wallet ID del emisor:** 3388000000023200566

9. En la misma pantalla sae hace click en crear una clase y se selecciona la ultima opción “Generica”

10. Colocamos un id de categoría ejemplo: paramout_picture

11. Modulo de texto y modulo de imagen lo eliminamos, luego le damos crear

12. una vez creada la clase nos regresamos [Google Pay & Wallet Business Console](https://pay.google.com/business/console/).

13. En el menú damos click en usuarios

14. Damos clic en invitar usuarios y el correo que habíamos reservado anteriormente lo pegamos con permisos de desarrollador

15. Ahora en el .env colocamos las credenciales



```env
GOOGLE_WALLET_ISSUER_ID=ID_DEL_EMISOR
GOOGLE_WALLET_CLASS_ID= ID_DEL_EMISOR.paramount_picture
GOOGLE_WALLET_SERVICE_ACCOUNT_PATH=base64deljson
GOOGLE_WALLET_ORIGIN=https\://tudominio.com
```

15.1 Lo que recomiendo es convertir
el json a base64, solamente mete el json en una carpeta y corre el comman en la
terminal

```bash
base64 -w 0 service-account.json
```

15.2 referente al GOOGLE_WALLET_CLASS_ID
es el id del emisor punto id  de la categoría
de la clase genérica que creamos

16. Agregas el la configuracion del service
```php
    'google_wallet' => [
        'issuer_id' => env('GOOGLE_WALLET_ISSUER_ID'),
        'class_id' => env('GOOGLE_WALLET_CLASS_ID'),
        'service_account_path' => env('GOOGLE_WALLET_SERVICE_ACCOUNT_PATH'),
        'origin' => env('GOOGLE_WALLET_ORIGIN'),
    ],
```

17. creamos el servicio
## Cree el servicio

```php
<?php
namespace App\Services;
use App\Models\Pasaje;
use App\Models\Reserva;
use Carbon\Carbon;
use RuntimeException;
class GoogleWalletService
{
    public static function generarUrl(Pasaje $pasaje): string
    {
        self::exigirConfiguracion();
        $pasaje->loadMissing([
            'reserva.origenTerminal',
            'reserva.destinoTerminal',
            'reserva.tramoPrecio',
            'reserva.programacion.transporte',
            'reserva.programacion.viaje.empresa',
            ]);
            $reserva = $pasaje->reserva;
            if ($reserva->estado_pago !== Reserva::ESTADO_PAGO_PAGADO) {
                throw new RuntimeException('Solo
                los pasajes de reservas pagadas se pueden añadir a Google Wallet.');
            }
            $credenciales = self::credenciales();
            $salida = $reserva->tramoPrecio->getSalida();
            $llegada = $reserva->tramoPrecio->getLlegada();
            $empresa = $reserva->programacion->viaje->empresa;
            $transporte = $reserva->programacion->transporte;
            $versionUnica = $pasaje->updated_at?->timestamp ??
            now()->timestamp;
            // URL pública estática para pruebas (puedes usar la misma para logo y
            banner)
            $urlImagenPublica =
            'https\://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=800&auto=format&fit=crop&q=60';
            $objeto = [
                'id' =>
                config('services.google_wallet.issuer_id').'.pasaje\_'.$pasaje->id.'\_'.$versionUnica,
                'classId' =>
                config('services.google_wallet.class_id'),
                'state' => 'ACTIVE',
                // Color de fondo corporativo
                'hexBackgroundColor' =>
                '#f38b15',
                // Logotipo superior izquierdo
                (usando la misma imagen pública estática)
                'logo' => [
                    'sourceUri' => [
                        'uri' =>
                        $urlImagenPublica,
                    ],
                    'contentDescription' => [
                        'defaultValue' => [
                            'language' => 'es',
                            'value' => 'Logo
                            Rodando',
                        ],
                    ],
                ],
                // Banner inferior (Hero Image)
                'heroImage' => [
                    'sourceUri' => [
                        'uri' =>
                        $urlImagenPublica,
                    ],
                    'contentDescription' => [
                        'defaultValue' => [
                            'language' => 'es',
                            'value' => 'Banner
                            Rodando',
                        ],
                    ],
                ],
                'cardTitle' => [
                    'defaultValue' => [
                        'language' => 'es',
                        'value' => 'RODANDO',
                    ],
                ],
                'header' => [
                    'defaultValue' => [
                        'language' => 'es',
                        'value' =>
                        $reserva->origenTerminal->nombre.' →
                        '.$reserva->destinoTerminal->nombre,
                    ],
                ],
                'subheader' => [
                    'defaultValue' => [
                        'language' => 'es',
                        'value' =>
                        $pasaje->viajero_nombre_completo . ' — Reserva #' .
                        ($reserva->codigo_referencia ?? $reserva->id),
                    ],
                ],
                'barcode' => [
                    'type' => 'QR_CODE',
                    'value' =>
                    $pasaje->localizador,
                    'alternateText' =>
                    $pasaje->localizador,
                ],
                'textModulesData' => [
                    [
                        'id' => 'horarios',
                        'header' =>
                        'Itinerario',
                        'body' => 'Salida:
                        '.self::formatearFecha($salida)."\n".'Llegada:
                        '.self::formatearFecha($llegada),
                    ],
                    [
                        'id' => 'asiento',
                        'header' => 'Asiento',
                        'body' =>
                        $pasaje->numero_asiento ?? 'Sin asiento',
                    ],
                    [
                        'id' => 'empresa',
                        'header' => 'Empresa',
                        'body' =>
                        $empresa->nombre,
                    ],
                    [
                        'id' => 'transporte',
                        'header' =>
                        'Transporte',
                        'body' =>
                        trim($transporte->modelo.' '.$transporte->placa),
                    ],
                ],
            ];
            if ($salida instanceof Carbon && $llegada instanceof Carbon) {
                $objeto['validTimeInterval'] = [
                    'start' => [
                        'date' =>
                        $salida->copy()->utc()->format('Y-m-d\TH\:i:s\Z'),
                    ],
                    'end' => [
                        'date' =>
                        $llegada->copy()->utc()->format('Y-m-d\TH\:i:s\Z'),
                    ],
                ];
            }
            $payload = [
                'iss' =>
                $credenciales['client_email'],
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
                return 'https\://pay.google.com/gp/v/save/'.$jwt;
            }
            public static function estaConfigurado(): bool
            {
                return self::erroresConfiguracion() === [];
            }
            public static function erroresConfiguracion(): array
            {
                $errores = [];
                foreach (['issuer_id', 'class_id'] as $campo) {
                    if
                    (blank(config('services.google_wallet.'.$campo))) {
                        $errores[] = 'Falta
                        GOOGLE_WALLET\_'.strtoupper($campo).'.';
                    }
                }
                if (blank(env('GOOGLE_WALLET_CREDENTIALS_BASE64'))) {
                    $errores[] = 'Falta la variable de
                    entorno GOOGLE_WALLET_CREDENTIALS_BASE64.';
                }
                return $errores;
            }
            protected static function exigirConfiguracion(): void
            {
                $errores = self::erroresConfiguracion();
                if ($errores !== []) {
                    throw new
                    RuntimeException(implode(' ', $errores));
                }
            }
            protected static function credenciales(): array
            {
                $base64 = env('GOOGLE_WALLET_CREDENTIALS_BASE64');
                if (blank($base64)) {
                    throw new RuntimeException('No se
                    encontró la variable de entorno GOOGLE_WALLET_CREDENTIALS_BASE64.');
                }
                $jsonString = base64_decode($base64);
                $credenciales = json_decode($jsonString, true);
                if (
                ! is_array($credenciales)
                ||
                blank($credenciales['client_email'] ?? null)
                ||
                blank($credenciales['private_key'] ?? null)
            ) {
                throw new RuntimeException('Las
                credenciales de Google Wallet en Base64 no son válidas.');
            }
            return $credenciales;
        }
        protected static function firmarJwt(array $payload, string $privateKey):
        string
        {
            $header = self::base64Url(json_encode([
                'alg' => 'RS256',
                'typ' => 'JWT',
            ], JSON_THROW_ON_ERROR));
            $body = self::base64Url(json_encode($payload, JSON_THROW_ON_ERROR));
            $contenido = $header.'.'.$body;
            if (! openssl_sign($contenido, $firma, $privateKey,
            OPENSSL_ALGO_SHA256)) {
                throw new RuntimeException('No se
                pudo firmar el pase de Google Wallet.');
            }
            return $contenido.'.'.self::base64Url($firma);
        }
        protected static function base64Url(string $valor): string
        {
            return rtrim(strtr(base64_encode($valor), '+/', '-\_'), '=');
        }
        protected static function formatearFecha(?Carbon $fecha): string
        {
            return $fecha?->format('d/m/Y H\:i') ?? 'Pendiente de configurar';
        }
    }
```

18. Luego en el controlador llamamos al servicio

```php
try {


    $this->walletUrl = GoogleWalletService::generarUrl($this->pasaje);

}
catch (RuntimeException $exception) {

    $this->walletError = $exception->getMessage();

}
```

19. Despues en la vista tenemos disponible el botón de añadir a Google wallet

```blade
@if ($walletUrl)

    \<a
        href="{{ $walletUrl }}"
        target="\_blank"
        rel="noopener noreferrer"
        class="btn btn-dark w-100"
    >
        \<i class="bi bi-google me-2">\</i>

        Añadir a Google Wallet

    \</a>

@else

    \<div
        class="alert alert-warning mb-0"
        role="alert"
    >
        {{
            $walletError ?? 'No fue posible generar el pase para Google Wallet.'
        }}
    \</div>

@endif
```
