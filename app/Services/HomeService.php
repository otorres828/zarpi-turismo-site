<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use UnexpectedValueException;

class HomeService
{
    public function general(): array
    {
        $data = $this->consultar('/v1/home');
        $this->validar($data, [
            'destinos' => ['present', 'array', 'list'],
            'destinos.*.id' => ['required', 'integer', 'min:1'],
            'destinos.*.agencia_id' => ['required', 'integer', 'min:1'],
            'destinos.*.nombre' => ['required', 'string'],
            'agencias' => ['present', 'array', 'list'],
            'agencias.*.id' => ['required', 'integer', 'min:1'],
            'agencias.*.nombre' => ['required', 'string'],
        ]);
        $data['destinos'] = array_map(function (array $destino) {
            $destino['imagen_url'] = $this->imagen($destino['imagen_url'] ?? null);

            return $destino;
        }, $data['destinos']);
        $data['agencias'] = array_map(function (array $agencia) {
            $agencia['logo_url'] = $this->imagen($agencia['logo_url'] ?? null);

            return $agencia;
        }, $data['agencias']);

        return $data;
    }

    public function agencia(int $agenciaId): array
    {
        $data = $this->consultar('/v1/agencias/'.$agenciaId.'/home');
        $this->validar($data, [
            'agencia.id' => ['required', 'integer', 'in:'.$agenciaId],
            'agencia.nombre' => ['required', 'string'],
            'banner_home' => ['present', 'array'],
            'proximos_viajes' => ['present', 'array', 'list'],
            'proximos_viajes.*.id' => ['required', 'integer', 'min:1'],
            'proximos_viajes.*.paquete' => ['required', 'string'],
            'proximos_viajes.*.precio' => ['required', 'numeric', 'min:0'],
            'banner_destacado' => ['present', 'array'],
            'destinos_destacados' => ['present', 'array', 'list'],
            'destinos_destacados.*.id' => ['required', 'integer', 'min:1'],
            'destinos_destacados.*.nombre' => ['required', 'string'],
        ]);
        $data['agencia']['logo_url'] = $this->imagen($data['agencia']['logo_url'] ?? null);
        $data['banner_home']['imagen_url'] = $this->imagen($data['banner_home']['imagen_url'] ?? $data['banner_home']['imagen'] ?? null);
        $data['banner_destacado']['imagen_url'] = $this->imagen($data['banner_destacado']['imagen_url'] ?? null);
        $data['banner_destacado']['link'] = $this->enlace($data['banner_destacado']['link'] ?? null);
        $data['proximos_viajes'] = array_map(function (array $viaje) {
            $viaje['imagen_url'] = $this->imagen($viaje['imagen_url'] ?? null);

            return $viaje;
        }, $data['proximos_viajes']);
        $data['destinos_destacados'] = array_map(function (array $destino) {
            $destino['imagen_url'] = $this->imagen($destino['imagen_url'] ?? null);

            return $destino;
        }, $data['destinos_destacados']);

        return $data;
    }

    private function consultar(string $ruta): array
    {
        $base = rtrim((string) config('services.api.base_url'), '/');
        $response = Http::acceptJson()->connectTimeout(5)->timeout(15)->get($base.$ruta);
        abort_if($response->status() === 404, 404);
        $response->throw();
        $data = $response->json();
        if (! is_array($data)) {
            throw new UnexpectedValueException('La API no devolvió un objeto JSON.');
        }

        return $data;
    }

    private function validar(array $data, array $rules): void
    {
        if (Validator::make($data, $rules)->fails()) {
            throw new UnexpectedValueException('La respuesta del Home no tiene la estructura esperada.');
        }
    }

    private function enlace(?string $value): ?string
    {
        if (! $value || ! filter_var($value, FILTER_VALIDATE_URL) || ! in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return null;
        }

        return $value;
    }

    private function imagen(?string $value): ?string
    {
        if (! $value) {
            return null;
        }
        if ($url = $this->enlace($value)) {
            return $url;
        }
        if (str_starts_with($value, '//') || str_contains($value, ':') || str_contains($value, '..')) {
            return null;
        }
        $root = preg_replace('#/api/?$#', '', rtrim((string) config('services.api.base_url'), '/'));

        return $this->enlace($root.'/'.ltrim($value, '/'));
    }
}
