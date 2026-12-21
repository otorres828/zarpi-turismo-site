<?php

namespace Tests\Feature;

use App\Livewire\Auth\CerrarSesion;
use App\Livewire\Perfil\Inicio;
use App\Models\BannerDestacado;
use App\Models\OfertaPublica;
use App\Models\Pasaje;
use App\Models\Programacion;
use App\Models\Reserva;
use App\Models\User;
use App\Models\Viajero;
use App\Services\HomeService;
use App\Services\ReservaService;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Livewire\Exceptions\MethodNotFoundException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TiendaAgenciaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['tiendas.platform_hosts' => ['localhost'], 'session.driver' => 'array']);
        foreach ([
            'agencias' => 'nombre slug dominio logo logo_header logo_footer favicon telefono_publico tipo_cambio sidebar_fondo sidebar_texto sidebar_activo sidebar_texto_activo estatus bloqueada_por_cobranza_at politicas terminos',
            'destinos' => 'agencia_id nombre estado estatus foto_1 foto_2 foto_3 foto_4 foto_5 foto_6 foto_7 foto_8',
            'estados' => 'nombre',
            'tab_ips' => 'ip bloqueada',
            'paquete_categorias' => 'nombre slug icono orden',
            'paquetes' => 'agencia_id nombre paquete_categoria_id estado_origen_id estatus personas_incluidas dias noches descripcion recomendaciones politicas edad_minima_meses edad_maxima_meses permite_ninos permite_infantes permite_infante_gratis edad_maxima_infante_meses edad_maxima_nino_meses edad_maxima_gratis_meses max_infantes_gratis condiciones_infantes duracion_minutos',
            'programaciones' => 'nombre descripcion itinerario destino_id paquete_id estatus salida_at fin_at capacidad_personas encuentro_json instrucciones habilitar_comentarios',
            'programacion_paquetes' => 'programacion_id paquete_id precio imagen imagen_banner estatus habilitar_ventas minimo_reserva',
            'paquete_servicios' => 'paquete_id nombre orden',
            'reservas' => 'usuario_id agencia_id programacion_id codigo_referencia snapshot_json estado_pago fecha_compra monto_paquete descuento_aplicado tasa_servicio monto_total fecha_expiracion cupos_retenidos tipos_cambios_id tipo_cambio comprador_json fecha_pagado personas_incluidas',
            'users' => 'name lastname email password status remember_token',
            'viajeros' => 'usuario_id agencia_id nombre apellido tipo_documento documento_identidad documento_identidad_hash fecha_nacimiento tipo_pasajero estatus',
            'pasajes' => 'viajero_id reserva_id reserva_paquete_id viajero viajero_documento_hash localizador',
            'reserva_paquetes' => 'reserva_id numero programacion_paquete_id personas_incluidas precio descuento tasa_servicio',
            'pagos_reservas' => 'reserva_id tipos_cambios_id dato_bancario_id tipo_pago referencia_pago fecha_pago monto_usd estatus',
            'datos_bancarios' => 'banco',
            'tipos_cambios' => 'valor_usd valor_eur valor_bnb timestamp',
            'banner_tops' => 'agencia_id principal estatus titulo subtitulo imagen',
            'banners_destacados' => 'agencia_id principal estatus programacion_paquete_id titulo_resaltado color_titulo_resaltado titulo subtitulo precio titulo_boton link imagen',
            'valoraciones' => 'programacion_id reserva_id usuario_id puntuacion comentario_general incomodidades mejoras',
            'usuarios_agencia' => 'agencia_id nombre',
            'programacion_guias' => 'programacion_id usuario_agencia_id',
            'valoraciones_guias' => 'valoracion_id usuario_agencia_id puntuacion sentimiento comentario',
            'paginas_legales' => 'slug contenido',
        ] as $name => $columns) {
            Schema::create($name, function (Blueprint $table) use ($columns, $name) {
                $table->id();
                foreach (explode(' ', $columns) as $column) {
                    $table->text($column)->nullable();
                }
                if ($name === 'programaciones') {
                    $table->boolean('habilitar_ventas')->default(true);
                }
                $table->timestamps();
            });
        }
        foreach ([1 => ['BeachCamp', 'beachcamp.zarpitravel.com'], 2 => ['Montaña', 'montana.com']] as $id => [$name, $host]) {
            DB::table('agencias')->insert(['id' => $id, 'nombre' => $name, 'slug' => Str::slug($name), 'dominio' => $host, 'estatus' => 1]);
            DB::table('destinos')->insert(['id' => $id, 'agencia_id' => $id, 'nombre' => 'Destino '.$name, 'estatus' => 1]);
            DB::table('paquete_categorias')->insert(['id' => $id, 'nombre' => 'Categoría '.$name, 'slug' => 'categoria-'.$id]);
            DB::table('paquetes')->insert(['id' => 100 + $id, 'agencia_id' => $id, 'nombre' => 'Paquete '.$name, 'paquete_categoria_id' => $id, 'estatus' => 1, 'personas_incluidas' => 1]);
            DB::table('programaciones')->insert(['id' => 200 + $id, 'nombre' => 'Salida '.$name, 'destino_id' => $id, 'paquete_id' => 100 + $id, 'estatus' => 1, 'salida_at' => now()->addMonth(), 'fin_at' => now()->addMonth()->addDay(), 'capacidad_personas' => 50]);
            DB::table('programacion_paquetes')->insert(['id' => 300 + $id, 'programacion_id' => 200 + $id, 'paquete_id' => 100 + $id, 'precio' => 50 * $id, 'estatus' => 1, 'habilitar_ventas' => 1]);
        }
    }

    private function destacado(array $atributos = []): BannerDestacado
    {
        return BannerDestacado::create(array_replace([
            'agencia_id' => 1, 'principal' => 1, 'estatus' => 1,
            'titulo_resaltado' => 'OFERTA EXCLUSIVA', 'color_titulo_resaltado' => '#FFD43B',
            'titulo' => 'Destino destacado de prueba', 'subtitulo' => 'Una experiencia especial.',
            'precio' => 150, 'titulo_boton' => 'Conocer destino', 'link' => 'https://example.com/destino',
            'imagen' => 'destacado.webp',
        ], $atributos));
    }

    private function usuario(int $id = 1): User
    {
        return User::firstOrCreate(['id' => $id], ['name' => 'Usuario '.$id, 'email' => 'usuario'.$id.'@example.com', 'password' => Hash::make('Password123'), 'status' => 1]);
    }

    private function reserva(int $id, int $usuario, int $agencia): void
    {
        DB::table('reservas')->insert(['id' => $id, 'usuario_id' => $usuario, 'agencia_id' => $agencia, 'codigo_referencia' => 'RESERVA-'.$id, 'estado_pago' => 2, 'fecha_compra' => now(), 'monto_total' => 50, 'snapshot_json' => '{}']);
    }

    private function update(TestResponse $page, array $calls = [], array $updates = [], string $host = 'beachcamp.zarpitravel.com', ?string $componentName = null): TestResponse
    {
        if (str_contains($page->headers->get('Content-Type', ''), 'application/json')) {
            $snapshots = array_column($page->json('components'), 'snapshot');
        } else {
            preg_match_all('/wire:snapshot="([^"]+)"/', $page->getContent(), $matches);
            $snapshots = array_map(fn ($snapshot) => html_entity_decode($snapshot, ENT_QUOTES), $matches[1]);
        }
        $snapshot = collect($snapshots)->first(fn ($snapshot) => $componentName === null || json_decode($snapshot, true)['memo']['name'] === $componentName);
        $this->assertNotNull($snapshot);

        return $this->postJson('http://'.$host.app('livewire')->getUpdateUri(), ['components' => [[
            'snapshot' => $snapshot, 'calls' => $calls, 'updates' => $updates,
        ]]], ['Origin' => 'http://'.$host, 'X-Livewire' => 'true']);
    }

    public function test_invitado_consulta_su_reserva_solo_por_codigo(): void
    {
        config(['security.livewire_allowed_origins' => 'http://localhost']);
        $this->reserva(1, 1, 1);
        DB::table('tipos_cambios')->insert(['id' => 1, 'valor_usd' => 100]);
        Reserva::findOrFail(1)->forceFill([
            'comprador_json' => ['email' => 'Compra@example.test', 'nombre' => 'Nombre privado'],
            'tipos_cambios_id' => 1, 'monto_paquete' => 60, 'descuento_aplicado' => 15, 'tasa_servicio' => 5,
            'snapshot_json' => [
                'agencia' => ['nombre' => 'BeachCamp'],
                'destino' => ['nombre' => 'Mochima'],
                'programacion' => [
                    'nombre' => 'Viaje reservado de prueba',
                    'salida_at' => '2030-01-08T12:00:00-04:00',
                    'fin_at' => '2030-01-09T18:00:00-04:00',
                    'encuentro' => ['nombre' => 'Terminal de prueba', 'direccion' => 'Entrada principal'],
                    'instrucciones' => 'Llegar 30 minutos antes.',
                ],
                'paquetes_comprados' => [['programacion_paquete_id' => 301, 'nombre' => 'Paquete familiar', 'cantidad' => 2]],
            ],
        ])->save();

        foreach ([['Ana', 'Viaje', 'V123456', 'adulto'], ['Luis', 'Viaje', 'V987654', 'nino']] as [$nombre, $apellido, $documento, $tipo]) {
            Pasaje::create([
                'reserva_id' => 1,
                'viajero' => ['nombre' => $nombre, 'apellido' => $apellido, 'documento_identidad' => $documento, 'tipo_pasajero' => $tipo],
            ]);
        }

        $agencia = 'beachcamp.zarpitravel.com';
        $zarpi = 'localhost';
        foreach ([$agencia, $zarpi] as $host) {
            $this->get('http://'.$host.'/')->assertOk()
                ->assertSee('href="http://'.$host.'/consultar-viaje"', false)->assertSee('Mi reserva');

            $pagina = $this->get('http://'.$host.'/consultar-viaje')->assertOk()
                ->assertSee('Consulta tu viaje')->assertSee('Localizador de reserva')->assertDontSee('id="consulta-correo"', false);
            $this->assertTrue($pagina->headers->hasCacheControlDirective('no-store'));

            $respuesta = $this->update($pagina, [['method' => 'consultar', 'params' => []]], [
                'codigoReferencia' => ' reserva-1 ',
            ], $host)->assertOk();
            $this->assertTrue($respuesta->headers->hasCacheControlDirective('no-store'));
            $detalle = $respuesta->json('components.0.effects.html');
            $this->assertStringContainsString('Viaje reservado de prueba', $detalle);
            $this->assertStringContainsString('08/01/2030', $detalle);
            $this->assertStringContainsString('Pagada', $detalle);
            $this->assertStringContainsString('50.00 <span class="text-sm">USD</span>', $detalle);
            $this->assertStringContainsString('¡Tu viaje está confirmado!', $detalle);
            $this->assertStringContainsString('12:00 PM', $detalle);
            $this->assertStringContainsString('06:00 PM', $detalle);
            $this->assertStringContainsString('Descargar QR', $detalle);
            $this->assertLessThan(strpos($detalle, 'Paquetes de la reserva'), strpos($detalle, 'Tus boletos'));
            $this->assertStringContainsString('wire:dirty.class="hidden" wire:target="codigoReferencia" class="mx-auto mt-6 w-full max-w-6xl"', $detalle);
            $this->assertStringContainsString('Resumen de compra', $detalle);
            $this->assertStringContainsString('09/01/2030', $detalle);
            $this->assertStringContainsString('Paquete familiar', $detalle);
            $this->assertStringContainsString('2 paquetes', $detalle);
            $this->assertStringContainsString('Bs. 5.000,00', $detalle);
            $this->assertStringContainsString('Terminal de prueba · Entrada principal', $detalle);
            $this->assertStringContainsString('Llegar 30 minutos antes.', $detalle);
            $this->assertStringContainsString('Boleto QR de Ana Viaje', $detalle);
            $this->assertStringContainsString('Boleto QR de Luis Viaje', $detalle);
            $this->assertSame(2, substr_count($detalle, 'src="data:image/svg+xml;base64,'));
            $this->assertStringNotContainsString('/cuenta/mis-reservas/1', $detalle);
            $this->assertStringNotContainsString('Nombre privado', $respuesta->getContent());
            $this->assertStringContainsString('V123456', $detalle);
            $this->assertStringContainsString('V987654', $detalle);

            $incorrecta = $this->update($respuesta, [['method' => 'consultar', 'params' => []]], [
                'codigoReferencia' => 'CODIGO-INCORRECTO',
            ], $host)->assertOk();
            $this->assertStringContainsString('No encontramos una reserva con ese código', $incorrecta->json('components.0.effects.html'));
            $this->assertStringNotContainsString('Viaje reservado de prueba', $incorrecta->getContent());
            $this->assertStringNotContainsString('Boleto QR', $incorrecta->getContent());
        }

        $otraAgencia = 'montana.com';
        $paginaAjena = $this->get('http://'.$otraAgencia.'/consultar-viaje')->assertOk();
        $ajena = $this->update($paginaAjena, [['method' => 'consultar', 'params' => []]], [
            'codigoReferencia' => 'RESERVA-1',
        ], $otraAgencia)->assertOk();
        $this->assertStringContainsString('No encontramos una reserva con ese código', $ajena->json('components.0.effects.html'));
        $this->assertStringNotContainsString('Viaje reservado de prueba', $ajena->getContent());
        $this->assertStringNotContainsString('Boleto QR', $ajena->getContent());
        $this->assertStringNotContainsString('V123456', $ajena->getContent());
    }

    public function test_consulta_publica_maneja_pasajeros_cifrados_con_otra_clave(): void
    {
        Exceptions::fake();
        $this->reserva(1, 1, 1);

        $viajero = ['nombre' => 'Ana', 'apellido' => 'Prueba', 'tipo_pasajero' => 'adulto'];
        $pasaje = Pasaje::create(['reserva_id' => 1, 'viajero' => $viajero]);
        $claveAnterior = random_bytes(32);
        $cifradorAnterior = new Encrypter($claveAnterior, config('app.cipher'));
        DB::table('pasajes')->where('id', $pasaje->id)->update([
            'viajero' => $cifradorAnterior->encryptString(json_encode($viajero, JSON_THROW_ON_ERROR)),
        ]);

        $pagina = $this->get('http://beachcamp.zarpitravel.com/consultar-viaje')->assertOk();
        $acciones = [['method' => 'consultar', 'params' => []]];
        $respuesta = $this->update($pagina, $acciones, ['codigoReferencia' => 'RESERVA-1'])->assertOk();

        $html = $respuesta->json('components.0.effects.html');
        $this->assertStringContainsString('No pudimos consultar la reserva. Puedes reintentar.', $html);
        $this->assertStringNotContainsString('The MAC is invalid.', $html);
        $this->assertStringNotContainsString('Boleto QR', $html);
        $this->assertTrue($respuesta->headers->hasCacheControlDirective('no-store'));
        Exceptions::assertReported(DecryptException::class);

        app('encrypter')->previousKeys([$claveAnterior]);
        $recuperada = $this->update($respuesta, $acciones)->assertOk();
        $this->assertStringContainsString('Boleto QR de Ana Prueba', $recuperada->json('components.0.effects.html'));
    }

    public function test_consulta_publica_explica_por_que_wallet_esta_deshabilitado(): void
    {
        config(['services.google_wallet.issuer_id' => null, 'services.google_wallet.class_id' => null]);
        $this->reserva(1, 1, 1);
        Pasaje::create(['reserva_id' => 1, 'viajero' => ['nombre' => 'Ana', 'apellido' => 'Prueba']]);

        $pagina = $this->get('http://beachcamp.zarpitravel.com/consultar-viaje')->assertOk();
        $respuesta = $this->update($pagina, [['method' => 'consultar', 'params' => []]], [
            'codigoReferencia' => 'RESERVA-1',
        ])->assertOk();

        $html = $respuesta->json('components.0.effects.html');
        $this->assertStringContainsString('Falta GOOGLE_WALLET_ISSUER_ID.', $html);
        $this->assertStringContainsString('Falta GOOGLE_WALLET_CLASS_ID.', $html);
        $this->assertStringContainsString('Boleto QR de Ana Prueba', $html);
        $this->assertStringContainsString('Descargar QR', $html);
        $this->assertStringNotContainsString('https://pay.google.com/gp/v/save/', $html);
    }

    public function test_consulta_publica_muestra_el_estado_de_los_boletos(): void
    {
        $host = 'beachcamp.zarpitravel.com';
        $this->reserva(1, 1, 1);

        Pasaje::create([
            'reserva_id' => 1,
            'viajero' => ['nombre' => 'Pasajero', 'apellido' => 'De prueba', 'tipo_pasajero' => 'adulto'],
        ]);

        foreach ([
            Reserva::ESTADO_PAGO_PENDIENTE => ['Estamos verificando tu pago', 'Pendiente de verificación', 'Los códigos QR estarán disponibles', 'bg-amber-50'],
            Reserva::ESTADO_PAGO_CANCELADO => ['La reserva no está disponible', 'Cancelada', 'No hay boletos disponibles', 'bg-red-50'],
        ] as $estado => [$titulo, $etiqueta, $boletos, $fondo]) {
            DB::table('reservas')->where('id', 1)->update(['estado_pago' => $estado]);
            $pagina = $this->get('http://'.$host.'/consultar-viaje')->assertOk();
            $respuesta = $this->update($pagina, [['method' => 'consultar', 'params' => []]], [
                'codigoReferencia' => 'RESERVA-1',
            ], $host)->assertOk();

            $html = $respuesta->json('components.0.effects.html');
            foreach ([$titulo, $etiqueta, 'Tus boletos', $boletos, $fondo, 'Total de la reserva'] as $texto) {
                $this->assertStringContainsString($texto, $html);
            }
            $this->assertStringNotContainsString('Total pagado', $html);
            $this->assertStringNotContainsString('/cuenta/mis-reservas/1', $html);
            $this->assertStringNotContainsString('src="data:image/svg+xml;base64,', $html);
            $this->assertStringNotContainsString('Añadir a Google Wallet', $html);
            $this->assertSame($estado === Reserva::ESTADO_PAGO_PENDIENTE, str_contains($html, 'Pasajero De prueba'));
        }
    }

    public function test_consulta_publica_limita_intentos_y_mantiene_el_acceso_de_usuarios(): void
    {
        config(['security.livewire_allowed_origins' => 'http://localhost']);
        $host = 'localhost';
        $pagina = $this->get('http://'.$host.'/consultar-viaje')->assertOk();
        $pagina = $this->update($pagina, [['method' => 'consultar', 'params' => []]], [], $host)->assertOk();
        $formulario = $pagina->json('components.0.effects.html');
        $this->assertStringContainsString('Ingresa el localizador de reserva.', $formulario);
        $this->assertStringNotContainsString('Revisa el localizador de la reserva.', $formulario);

        for ($intento = 1; $intento <= 7; $intento++) {
            $pagina = $this->update($pagina, [['method' => 'consultar', 'params' => []]], [
                'codigoReferencia' => 'WEB0PRUEBA0',
            ], $host)->assertOk();
        }
        $this->assertStringContainsString('Has realizado demasiadas consultas', $pagina->json('components.0.effects.html'));
        $enEspera = $this->update($pagina, [['method' => 'consultar', 'params' => []]], [], $host)->assertOk();
        $this->assertStringContainsString('segundos antes de reintentar', $enEspera->json('components.0.effects.html'));

        $validador = app(ReservaService::class)->consultarViaje('');
        $this->assertSame(422, $validador['estado']);
        $this->assertSame([], $validador['datos']);
        $this->assertSame(['Ingresa el localizador de reserva.'], $validador['errores']);

        $this->actingAs($this->usuario());
        $this->get('http://'.$host.'/')->assertOk()->assertSee('href="http://'.$host.'/cuenta/mis-reservas"', false);
        $this->get('http://'.$host.'/consultar-viaje')->assertRedirect('http://'.$host.'/cuenta/mis-reservas');
    }

    public function test_titular_califica_su_reserva_pagada_una_sola_vez(): void
    {
        $this->actingAs($this->usuario());
        $this->reserva(1, 1, 1);
        DB::table('reservas')->where('id', 1)->update(['programacion_id' => 201]);
        DB::table('programaciones')->where('id', 201)->update([
            'estatus' => Programacion::ESTADO_FINALIZADO, 'habilitar_comentarios' => 1,
        ]);

        DB::table('usuarios_agencia')->insert([
            ['id' => 11, 'agencia_id' => 1, 'nombre' => 'Daniela Rivas'],
            ['id' => 12, 'agencia_id' => 1, 'nombre' => 'José Salcedo'],
            ['id' => 13, 'agencia_id' => 1, 'nombre' => 'Guía no asignado'],
            ['id' => 14, 'agencia_id' => 2, 'nombre' => 'Guía de otra agencia'],
        ]);
        DB::table('programacion_guias')->insert([
            ['programacion_id' => 201, 'usuario_agencia_id' => 11],
            ['programacion_id' => 201, 'usuario_agencia_id' => 12],
            ['programacion_id' => 201, 'usuario_agencia_id' => 14],
        ]);

        $url = 'http://beachcamp.zarpitravel.com/cuenta/mis-reservas/1';
        $pagina = $this->get($url)->assertOk()->assertSee('Calificar viaje')
            ->assertSee('<dialog id="calificacion-reserva"', false)
            ->assertSee('Comentario general')->assertSee('Incomodidades')->assertSee('Qué podemos mejorar')
            ->assertSee('Daniela Rivas')->assertSee('José Salcedo')->assertDontSee('Guía no asignado')
            ->assertDontSee('Guía de otra agencia');
        $this->assertSame(5, substr_count($pagina->getContent(), 'maxlength="100"'));

        $accion = [['method' => 'guardarCalificacion', 'params' => []]];
        $invalida = $this->update($pagina, $accion, ['puntuacion' => '6'], componentName: 'perfil.detalle-reserva')->assertOk();
        $this->assertStringContainsString('Elige una puntuación', $invalida->json('components.0.effects.html'));
        $this->assertDatabaseCount('valoraciones', 0);

        $guiaInvalido = $this->update($pagina, $accion, [
            'puntuacion' => '5',
            'guias.11.puntuacion' => '4',
        ], componentName: 'perfil.detalle-reserva')->assertOk();
        $htmlInvalido = $guiaInvalido->json('components.0.effects.html');
        $this->assertStringContainsString('Indica si tu opinión es positiva o negativa.', $htmlInvalido);
        $this->assertStringContainsString('Escribe un comentario para este guía.', $htmlInvalido);

        foreach ([13, 14] as $guiaId) {
            $ajeno = $this->update($pagina, $accion, [
                'puntuacion' => '5',
                'guias' => [$guiaId => ['puntuacion' => '2', 'sentimiento' => 'negativo', 'comentario' => 'Guía ajeno.']],
            ], componentName: 'perfil.detalle-reserva')->assertOk();
            $this->assertStringContainsString('Solo puedes calificar a los guías asignados', $ajeno->json('components.0.effects.html'));
        }
        $this->assertDatabaseCount('valoraciones', 0);
        $this->assertDatabaseCount('valoraciones_guias', 0);

        $textoExcedido = str_repeat('á', 101);
        foreach ([
            ['comentarioGeneral' => $textoExcedido],
            ['incomodidades' => $textoExcedido],
            ['mejoras' => $textoExcedido],
            ['guias' => [11 => ['sentimiento' => 'positivo', 'comentario' => $textoExcedido]]],
        ] as $campos) {
            $excedida = $this->update($pagina, $accion, ['puntuacion' => '5'] + $campos, componentName: 'perfil.detalle-reserva')->assertOk();
            $this->assertStringContainsString('Usa un máximo de 100 caracteres.', $excedida->json('components.0.effects.html'));
        }
        $this->assertDatabaseCount('valoraciones', 0);
        $this->assertDatabaseCount('valoraciones_guias', 0);

        $textoLimite = str_repeat('á', 100);
        $respuesta = $this->update($pagina, $accion, [
            'puntuacion' => '5',
            'comentarioGeneral' => $textoLimite,
            'incomodidades' => 'Poco tiempo en la parada.',
            'mejoras' => 'Una pausa más larga.',
            'guias' => [
                11 => ['puntuacion' => '4', 'sentimiento' => 'positivo', 'comentario' => 'Buena orientación.'],
                12 => ['sentimiento' => 'negativo', 'comentario' => 'Faltó explicar los horarios.'],
            ],
        ], componentName: 'perfil.detalle-reserva')->assertOk();
        $this->assertStringContainsString('Gracias por calificar tu viaje.', $respuesta->json('components.0.effects.html'));
        $this->assertDatabaseHas('valoraciones', [
            'reserva_id' => 1, 'usuario_id' => 1, 'programacion_id' => 201, 'puntuacion' => 5,
            'comentario_general' => $textoLimite, 'incomodidades' => 'Poco tiempo en la parada.', 'mejoras' => 'Una pausa más larga.',
        ]);
        $valoracionId = DB::table('valoraciones')->where('reserva_id', 1)->value('id');
        $this->assertDatabaseCount('valoraciones_guias', 2);
        $this->assertDatabaseHas('valoraciones_guias', [
            'valoracion_id' => $valoracionId, 'usuario_agencia_id' => 11, 'puntuacion' => 4,
            'sentimiento' => 'positivo', 'comentario' => 'Buena orientación.',
        ]);
        $this->assertDatabaseHas('valoraciones_guias', [
            'valoracion_id' => $valoracionId, 'usuario_agencia_id' => 12, 'puntuacion' => null,
            'sentimiento' => 'negativo', 'comentario' => 'Faltó explicar los horarios.',
        ]);
        $this->get($url)->assertOk()->assertDontSee('Calificar viaje');

        $repetida = $this->update($pagina, $accion, ['puntuacion' => '1'], componentName: 'perfil.detalle-reserva')->assertOk();
        $this->assertStringContainsString('ya no está disponible para calificar', $repetida->json('components.0.effects.html'));
        $this->assertDatabaseCount('valoraciones', 1);
        $this->assertDatabaseHas('valoraciones', ['reserva_id' => 1, 'puntuacion' => 5]);
    }

    public function test_calificacion_respeta_estado_de_reserva_programacion_y_tienda(): void
    {
        $this->actingAs($this->usuario());
        $this->reserva(1, 1, 1);
        DB::table('reservas')->where('id', 1)->update(['programacion_id' => 201]);
        $programacion = DB::table('programaciones')->where('id', 201);
        $programacion->update(['habilitar_comentarios' => 1]);

        $url = 'http://beachcamp.zarpitravel.com/cuenta/mis-reservas/1';
        $this->get($url)->assertOk()->assertDontSee('Calificar viaje');
        $programacion->update(['estatus' => Programacion::ESTADO_FINALIZADO]);

        $reserva = DB::table('reservas')->where('id', 1);
        $reserva->update(['estado_pago' => Reserva::ESTADO_PAGO_PENDIENTE]);
        $this->get($url)->assertOk()->assertDontSee('Calificar viaje');
        $reserva->update(['estado_pago' => Reserva::ESTADO_PAGO_PAGADO]);

        $pagina = $this->get($url)->assertSee('Calificar viaje');
        $accion = [['method' => 'guardarCalificacion', 'params' => []]];
        $this->update($pagina, $accion, ['puntuacion' => '5'], 'montana.com', 'perfil.detalle-reserva')->assertNotFound();
        $this->actingAs($this->usuario(2));
        $this->update($pagina, $accion, ['puntuacion' => '5'], componentName: 'perfil.detalle-reserva')->assertNotFound();
        $this->actingAs($this->usuario());

        $programacion->update(['habilitar_comentarios' => 0]);
        $this->get($url)->assertOk()->assertDontSee('Calificar viaje');
        $respuesta = $this->update($pagina, $accion, ['puntuacion' => '5'], componentName: 'perfil.detalle-reserva')->assertOk();
        $this->assertStringContainsString('ya no está disponible para calificar', $respuesta->json('components.0.effects.html'));
        $this->assertDatabaseCount('valoraciones', 0);
    }

    public function test_home_del_dominio_es_la_agencia(): void
    {
        $this->get('http://beachcamp.zarpitravel.com/')->assertOk()->assertSee('BeachCamp')->assertSee('Salida BeachCamp')->assertDontSee('Salida Montaña')->assertSee('/programaciones/salida-beachcamp-201?opcion=301', false);
    }

    public function test_destinos_y_resultados_no_mezclan_agencias(): void
    {
        $this->get('http://beachcamp.zarpitravel.com/destinos')->assertOk()->assertSee('Destino BeachCamp')->assertDontSee('Destino Montaña');
        $this->get('http://beachcamp.zarpitravel.com/resultados')->assertOk()->assertSee('Salida BeachCamp')->assertDontSee('Salida Montaña')->assertSee('opcion=301')->assertDontSee('aria-label="Agencias"', false);
    }

    public function test_parametro_agencia_no_elude_el_dominio(): void
    {
        $pagina = $this->get('http://beachcamp.zarpitravel.com/resultados?agencia[]=2')->assertOk()
            ->assertSee('Salida BeachCamp')->assertDontSee('Salida Montaña');
        $this->assertSame([], $this->datosResultados($pagina)['agenciasSeleccionadas'][0]);

        $this->get('http://localhost/resultados?agencia[]=2')->assertOk()
            ->assertSee('Salida Montaña')->assertDontSee('Salida BeachCamp');
    }

    public function test_filtros_siguen_operando_en_la_tienda(): void
    {
        foreach (['destino[]=2', 'categoriasSeleccionadas[]=2', 'precioHasta=49', 'mes='.(now()->addMonths(2)->month)] as $filter) {
            $this->get('http://beachcamp.zarpitravel.com/resultados?'.$filter)->assertOk()->assertDontSee('class="offer-card"', false);
        }
        $this->get('http://beachcamp.zarpitravel.com/resultados?destino[]=1&categoriasSeleccionadas[]=1&precioHasta=50&mes='.now()->addMonth()->month)->assertOk()->assertSee('class="offer-card"', false);
    }

    public function test_detalle_selecciona_la_oferta_y_no_el_id_del_paquete(): void
    {
        DB::table('paquetes')->where('id', 101)->update(['recomendaciones' => "Presentar identificación.\nLlevar agua."]);
        $this->get('http://beachcamp.zarpitravel.com/programaciones/201?opcion=301')->assertOk()
            ->assertSee('Paquete BeachCamp')
            ->assertSeeInOrder(['Cupos disponibles', 'class="package-availability"', '50 cupos disponibles'], false)
            ->assertSeeInOrder(['Requisitos y Recomendaciones', 'Presentar identificación.', 'Llevar agua.'])
            ->assertSessionHas('url.intended', 'http://beachcamp.zarpitravel.com/programaciones/201?opcion=301');
        $this->get('http://beachcamp.zarpitravel.com/programaciones/201?opcion=101')->assertNotFound();

        DB::table('programaciones')->where('id', 201)->update(['capacidad_personas' => 0]);
        $this->get('http://beachcamp.zarpitravel.com/programaciones/201?opcion=301')->assertOk()
            ->assertSeeInOrder(['Cupos disponibles', 'class="package-availability package-availability--empty"', 'Sin cupos disponibles'], false);
    }

    public function test_descripcion_e_itinerario_de_la_salida_se_comparten_entre_paquetes(): void
    {
        $salida = DB::table('programaciones')->where('id', 201);
        $salida->update([
            'descripcion' => 'Dos días de navegación por Mochima.',
            'salida_at' => '2030-01-08 15:30:00',
            'fin_at' => '2030-01-09 16:15:00',
            'itinerario' => "Día 1: traslado a la costa.\n08:30 salida.\nDía 2: paseo por las islas <con guía>.",
        ]);
        DB::table('paquetes')->where('id', 101)->update(['descripcion' => 'Descripción del paquete individual.']);
        DB::table('paquetes')->insert([
            'id' => 103, 'agencia_id' => 1, 'nombre' => 'Paquete Pareja', 'paquete_categoria_id' => 2,
            'estatus' => 1, 'personas_incluidas' => 2, 'descripcion' => 'Descripción del paquete pareja.',
        ]);
        DB::table('programacion_paquetes')->insert([
            'id' => 303, 'programacion_id' => 201, 'paquete_id' => 103, 'precio' => 80, 'estatus' => 1, 'habilitar_ventas' => 1,
        ]);

        $url = 'http://beachcamp.zarpitravel.com/programaciones/201?opcion=';
        foreach ([301 => 'Categoría BeachCamp', 303 => 'Categoría Montaña'] as $opcion => $categoria) {
            $this->get($url.$opcion)->assertOk()->assertSeeInOrder([
                'aria-label="Paquetes de esta salida"', 'Paquete BeachCamp', 'Paquete Pareja',
                $categoria.' · Destino BeachCamp, Venezuela', 'Sobre esta salida', 'Dos días de navegación por Mochima.',
                '<strong>Día 1:</strong> traslado a la costa.', '08:30 salida.',
                '<strong>Día 2:</strong> paseo por las islas &lt;con guía&gt;.',
                'Fecha de inicio', '<dd>08/01/2030</dd>', 'Fecha de finalización', '<dd>09/01/2030</dd>', 'Duración',
            ], false)->assertDontSee('Descripción del paquete individual.')->assertDontSee('Descripción del paquete pareja.');
        }

        $salida->update(['itinerario' => "Días\tZona\tEnfoque principal\n1\tMochima\tLlegada"]);
        $this->get($url.'301')->assertOk()
            ->assertSeeInOrder(["<strong>Días\tZona\tEnfoque principal</strong>", "1\tMochima\tLlegada"], false)
            ->assertDontSee('<strong>1', false);

        $salida->update(['descripcion' => null, 'itinerario' => null]);
        $this->get($url.'301')->assertOk()
            ->assertSeeInOrder(['Sobre esta salida', 'Fecha de inicio', 'Descripción del paquete individual.'])
            ->assertDontSee('class="program-itinerary"', false);
    }

    public function test_panel_muestra_precios_en_bolivares_con_el_cambio_de_la_agencia(): void
    {
        config(['security.livewire_allowed_origins' => 'http://localhost']);
        DB::table('agencias')->where('id', 1)->update(['tipo_cambio' => 'bcv_eur']);
        DB::table('agencias')->where('id', 2)->update(['tipo_cambio' => 'binance']);
        DB::table('tipos_cambios')->insert([
            ['id' => 1, 'timestamp' => now(), 'valor_usd' => '700.00', 'valor_eur' => '400.13', 'valor_bnb' => null],
            ['id' => 2, 'timestamp' => now()->subDay(), 'valor_usd' => '500.00', 'valor_eur' => '300.00', 'valor_bnb' => '900.00'],
        ]);
        DB::table('programacion_paquetes')->where('id', 301)->update(['precio' => '50.13']);
        DB::table('paquetes')->insert(['id' => 103, 'agencia_id' => 1, 'nombre' => 'Pareja', 'paquete_categoria_id' => 1, 'estatus' => 1, 'personas_incluidas' => 2]);
        DB::table('programacion_paquetes')->insert(['id' => 303, 'programacion_id' => 201, 'paquete_id' => 103, 'precio' => '80.27', 'estatus' => 1, 'habilitar_ventas' => 1]);

        $pagina = $this->get('http://localhost/programaciones/201?opcion=301')->assertOk()
            ->assertSee('Tasa BCV EUR · 1 USD = Bs. 400,13')
            ->assertSee('USD 50.13')->assertSee('Bs. 20.058,51');
        $familia = $this->update($pagina, [['method' => 'agregar', 'params' => []]], ['cantidad' => 2], 'localhost', 'viajes.detalle-viaje')->assertOk();
        $this->assertStringContainsString('USD 100.26', $familia->json('components.0.effects.html'));
        $this->assertStringContainsString('Bs. 40.117,03', $familia->json('components.0.effects.html'));
        $pareja = $this->update($familia, [['method' => 'seleccionarPaquete', 'params' => ['303']]], [], 'localhost')->assertOk();
        $total = $this->update($pareja, [['method' => 'agregar', 'params' => []]], [], 'localhost')->assertOk();
        $this->assertStringContainsString('USD 180.53', $total->json('components.0.effects.html'));
        $this->assertStringContainsString('Bs. 72.235,46', $total->json('components.0.effects.html'));
        $this->get('http://beachcamp.zarpitravel.com/programaciones/201?opcion=303')->assertOk()
            ->assertSee('Tasa BCV EUR')->assertSee('USD 80.27')->assertSee('Bs. 32.118,43');
        $this->get('http://montana.com/programaciones/202?opcion=302')->assertOk()
            ->assertSee('USD 100.00')->assertSee('Equivalente en bolívares no disponible.')
            ->assertDontSee('Bs. 90.000,00');
    }

    public function test_ventas_web_cerradas_conservan_el_precio_y_bloquean_la_seleccion(): void
    {
        $host = 'beachcamp.zarpitravel.com';
        $url = 'http://'.$host.'/programaciones/201?opcion=301';
        $salida = DB::table('programaciones')->where('id', 201);
        $abierta = $this->get($url)->assertOk()->assertSee('Añadir a mi selección');

        $salida->update(['habilitar_ventas' => false]);
        $this->get('http://'.$host.'/resultados')->assertOk()->assertSee('Salida BeachCamp');
        $this->get($url)->assertOk()
            ->assertSee('USD 50.00')
            ->assertSee('Ventas web no disponibles para esta salida.')
            ->assertDontSee('Ver selección')
            ->assertDontSee('Añadir a mi selección');

        // Las acciones también comprueban el estado con la página abierta antes del cambio.
        $agregar = [['method' => 'agregar', 'params' => []]];
        $bloqueada = $this->update($abierta, $agregar, [], $host, 'viajes.detalle-viaje')->assertOk()
            ->assertSessionMissing('turismo.selecciones.201');
        $this->assertStringContainsString('Ventas web no disponibles', $bloqueada->json('components.0.effects.html'));
        $continuar = [['method' => 'continuar', 'params' => []]];
        $respuesta = $this->update($abierta, $continuar, [], $host, 'viajes.detalle-viaje')->assertOk();
        $this->assertFalse(json_decode($respuesta->json('components.0.snapshot'), true)['data']['mostrarLogin']);

        $salida->update(['habilitar_ventas' => true]);
        $reabierta = $this->get($url)->assertOk()->assertSee('Añadir a mi selección')->assertDontSee('Ventas web no disponibles');
        $this->update($reabierta, $agregar, [], $host, 'viajes.detalle-viaje')->assertOk()
            ->assertSessionMissing('turismo.selecciones.201');
    }

    public function test_seleccion_del_detalle_solo_vive_en_la_instancia_de_livewire(): void
    {
        $url = 'http://beachcamp.zarpitravel.com/programaciones/201?opcion=301';
        // Una selección de sesión antigua no se recupera al abrir esta pantalla.
        $this->withSession(['turismo.selecciones.201' => [301 => 8]]);
        $pagina = $this->get($url)->assertOk()->assertDontSee('Tu selección');
        $agregada = $this->update($pagina, [['method' => 'agregar', 'params' => []]], ['cantidad' => 3], 'beachcamp.zarpitravel.com', 'viajes.detalle-viaje')
            ->assertOk()->assertSessionHas('turismo.selecciones.201.301', 8)->assertSessionMissing('carrito_mensaje');
        $this->assertSame([301 => 3], json_decode($agregada->json('components.0.snapshot'), true)['data']['seleccion'][0]);
        $this->get($url)->assertOk()->assertDontSee('Tu selección');
        $quitada = $this->update($agregada, [['method' => 'quitar', 'params' => ['301']]])->assertOk();
        $this->assertSame([], json_decode($quitada->json('components.0.snapshot'), true)['data']['seleccion'][0]);
        $quitada->assertSessionHas('turismo.selecciones.201.301', 8);
    }

    public function test_seleccion_no_supera_39_cupos_entre_familias_y_parejas(): void
    {
        $host = 'beachcamp.zarpitravel.com';
        DB::table('programaciones')->where('id', 201)->update(['capacidad_personas' => 39]);
        DB::table('paquetes')->where('id', 101)->update(['personas_incluidas' => 4]);
        DB::table('paquetes')->insert(['id' => 103, 'agencia_id' => 1, 'nombre' => 'Pareja', 'paquete_categoria_id' => 1, 'estatus' => 1, 'personas_incluidas' => 2]);
        DB::table('programacion_paquetes')->insert(['id' => 303, 'programacion_id' => 201, 'paquete_id' => 103, 'precio' => 80, 'estatus' => 1, 'habilitar_ventas' => 1]);
        $pagina = $this->get('http://'.$host.'/programaciones/201?opcion=301')->assertOk();
        $agregar = [['method' => 'agregar', 'params' => []]];
        $rechazo = $this->update($pagina, $agregar, ['cantidad' => 10], $host, 'viajes.detalle-viaje')
            ->assertOk()->assertSessionMissing('turismo.selecciones.201');
        $this->assertStringContainsString('La selección supera los cupos disponibles', $rechazo->json('components.0.effects.html'));
        $familias = $this->update($rechazo, $agregar, ['cantidad' => 9], $host)->assertOk()->assertSessionMissing('turismo.selecciones.201');
        $this->assertSame([301 => 9], json_decode($familias->json('components.0.snapshot'), true)['data']['seleccion'][0]);
        $extra = $this->update($familias, $agregar, ['cantidad' => 1], $host)->assertOk()->assertSessionMissing('turismo.selecciones.201');
        $this->assertSame([301 => 9], json_decode($extra->json('components.0.snapshot'), true)['data']['seleccion'][0]);
        $pareja = $this->update($familias, [['method' => 'seleccionarPaquete', 'params' => ['303']]], [], $host)->assertOk();
        $dos = $this->update($pareja, $agregar, ['cantidad' => 2], $host)->assertOk()->assertSessionMissing('turismo.selecciones.201.303');
        $this->assertStringContainsString('La selección supera los cupos disponibles', $dos->json('components.0.effects.html'));
        $una = $this->update($dos, $agregar, ['cantidad' => 1], $host)->assertOk()->assertSessionMissing('turismo.selecciones.201');
        $this->assertSame([301 => 9, 303 => 1], json_decode($una->json('components.0.snapshot'), true)['data']['seleccion'][0]);
        $extra = $this->update($una, $agregar, ['cantidad' => 1], $host)->assertOk()->assertSessionMissing('turismo.selecciones.201');
        $this->assertSame([301 => 9, 303 => 1], json_decode($extra->json('components.0.snapshot'), true)['data']['seleccion'][0]);
    }

    public function test_salidas_ofertas_y_agencias_ajenas_devuelven_404(): void
    {
        foreach (['/programaciones/202?opcion=302', '/programaciones/201?opcion=302', '/agencias/montana', '/agencias/2/programaciones/202?opcion=302'] as $path) {
            $this->get('http://beachcamp.zarpitravel.com'.$path)->assertNotFound();
        }
    }

    public function test_dominio_desconocido_o_agencia_bloqueada_no_abre_catalogo_global(): void
    {
        $this->get('http://desconocido.com/resultados')->assertNotFound();
        DB::table('agencias')->where('id', 1)->update(['bloqueada_por_cobranza_at' => now()]);
        $this->get('http://beachcamp.zarpitravel.com/')->assertStatus(503)->assertSee('Estamos en mantenimiento')->assertDontSee('Salida BeachCamp');
    }

    public function test_agencia_inactiva_o_bloqueada_muestra_mantenimiento_en_toda_la_tienda(): void
    {
        $host = 'http://beachcamp.zarpitravel.com';
        $paginaActiva = $this->get($host.'/resultados')->assertOk();
        foreach ([
            ['estatus' => 2, 'bloqueada_por_cobranza_at' => null],
            ['estatus' => 1, 'bloqueada_por_cobranza_at' => now()],
        ] as $estado) {
            DB::table('agencias')->where('id', 1)->update($estado + ['logo_header' => 'header.webp']);
            foreach (['/', '/destinos', '/resultados', '/iniciar-sesion', '/cuenta/mis-reservas', '/programaciones/201?opcion=301'] as $ruta) {
                $this->get($host.$ruta)->assertStatus(503)
                    ->assertHeader('Retry-After', '300')
                    ->assertSee('Estamos en mantenimiento')->assertSee('BeachCamp')
                    ->assertSee('/logos/1/header.webp')->assertDontSee('cobranza')
                    ->assertDontSee('Salida BeachCamp')->assertDontSee('wire:snapshot', false);
            }
            // Una pestaña abierta antes del bloqueo tampoco puede actualizar el catálogo.
            $this->update($paginaActiva, [], ['busqueda' => 'Salida'])->assertStatus(503);
            $this->get('http://localhost/')->assertOk()->assertDontSee('Estamos en mantenimiento');
        }
        DB::table('agencias')->where('id', 1)->update(['estatus' => 1, 'bloqueada_por_cobranza_at' => null]);
        $this->get($host.'/resultados')->assertOk()->assertSee('Salida BeachCamp')->assertDontSee('Estamos en mantenimiento');
    }

    public function test_catalogo_general_conserva_ambas_agencias(): void
    {
        $this->get('http://localhost/resultados')->assertOk()->assertSee('Salida BeachCamp')->assertSee('Salida Montaña');
    }

    public function test_reservas_exigen_usuario_y_agencia(): void
    {
        $this->actingAs($this->usuario());
        $this->reserva(1, 1, 1);
        $this->reserva(2, 1, 2);
        $this->reserva(3, 2, 1);
        $this->get('http://beachcamp.zarpitravel.com/cuenta/mis-reservas')->assertOk()->assertSee('RESERVA-1')->assertDontSee('RESERVA-2')->assertDontSee('RESERVA-3');
        $this->get('http://beachcamp.zarpitravel.com/cuenta/mis-reservas/1')->assertOk()->assertSee('RESERVA-1');
        $this->get('http://beachcamp.zarpitravel.com/cuenta/mis-reservas/2')->assertNotFound();
        $this->get('http://beachcamp.zarpitravel.com/cuenta/mis-reservas/3')->assertNotFound();
    }

    public function test_viajeros_exigen_usuario_y_agencia_de_origen(): void
    {
        $this->actingAs($this->usuario());
        foreach ([1 => [1, 1], 2 => [1, 2], 3 => [2, 1]] as $id => [$user, $agency]) {
            Viajero::create(['id' => $id, 'usuario_id' => $user, 'agencia_id' => $agency, 'nombre' => 'Viajero'.$id, 'apellido' => 'Prueba', 'estatus' => 1]);
        }
        $page = $this->get('http://beachcamp.zarpitravel.com/cuenta/mis-viajeros')->assertOk()->assertSee('Viajero1')->assertDontSee('Viajero2')->assertDontSee('Viajero3');
        $this->update($page, [['method' => 'guardarPasajero', 'params' => [['nombre' => 'Intruso', 'apellido' => 'Prueba', 'tipo' => 'nino', 'fechaNacimiento' => '2020-01-01'], 2]]])->assertNotFound();
        $this->assertDatabaseHas('viajeros', ['id' => 2, 'nombre' => 'Viajero2']);
    }

    public function test_nuevo_viajero_queda_asociado_a_la_tienda(): void
    {
        $this->actingAs($this->usuario());
        $page = $this->get('http://beachcamp.zarpitravel.com/cuenta/mis-viajeros')->assertOk();
        $this->update($page, [['method' => 'guardarPasajero', 'params' => [['nombre' => 'Nuevo', 'apellido' => 'Viajero', 'tipo' => 'nino', 'fechaNacimiento' => '2020-01-01']]]])->assertOk();
        $this->assertDatabaseHas('viajeros', ['agencia_id' => 1, 'nombre' => 'Nuevo', 'usuario_id' => 1]);
    }

    public function test_una_reserva_no_cambia_el_origen_del_viajero(): void
    {
        $this->actingAs($this->usuario());
        $viajero = Viajero::create(['usuario_id' => 1, 'nombre' => 'Historico', 'apellido' => 'Prueba', 'estatus' => 1]);
        $this->reserva(1, 1, 1);
        DB::table('pasajes')->insert(['viajero_id' => $viajero->id, 'reserva_id' => 1]);
        $this->get('http://beachcamp.zarpitravel.com/cuenta/mis-viajeros')->assertOk()->assertDontSee('Historico');
        $this->get('http://localhost/cuenta/mis-viajeros')->assertOk()->assertSee('Historico');
    }

    public function test_login_retorna_a_la_salida_y_oferta_de_origen(): void
    {
        $this->usuario();
        $this->get('http://beachcamp.zarpitravel.com/programaciones/201?opcion=301')->assertOk();
        $page = $this->get('http://beachcamp.zarpitravel.com/iniciar-sesion')->assertOk()->assertSee('BeachCamp')->assertDontSee('Navegación de la agencia');
        $this->update($page, [['method' => 'submit', 'params' => []]], ['email' => 'usuario1@example.com', 'password' => 'Password123'])
            ->assertOk()->assertJsonPath('components.0.effects.redirect', 'http://beachcamp.zarpitravel.com/programaciones/201?opcion=301');
        $this->assertAuthenticatedAs(User::find(1));
    }

    public function test_registro_retorna_a_la_salida_y_oferta_de_origen(): void
    {
        $this->get('http://beachcamp.zarpitravel.com/programaciones/201?opcion=301')->assertOk();
        $page = $this->get('http://beachcamp.zarpitravel.com/registrarse')->assertOk();
        $this->update($page, [['method' => 'submit', 'params' => []]], ['name' => 'Nuevo', 'lastname' => 'Usuario', 'email' => 'nuevo@example.com', 'password' => 'Password123', 'password_confirmation' => 'Password123', 'terms' => true])
            ->assertOk()->assertJsonPath('components.0.effects.redirect', 'http://beachcamp.zarpitravel.com/programaciones/201?opcion=301');
        $this->assertAuthenticated();
    }

    public function test_livewire_mantiene_filtros_y_no_admite_reutilizar_componentes_en_otro_dominio(): void
    {
        $page = $this->get('http://beachcamp.zarpitravel.com/resultados')->assertOk();
        $response = $this->update($page, [], ['destinosSeleccionados' => [2]])->assertOk();
        $this->assertStringNotContainsString('class="offer-card"', $response->json('components.0.effects.html'));
        $this->update($page, [], [], 'montana.com')->assertNotFound();
        $this->postJson('http://beachcamp.zarpitravel.com'.app('livewire')->getUpdateUri(), [], ['Origin' => 'http://montana.com'])->assertForbidden();
    }

    #[DataProvider('limitesLivewire')]
    public function test_livewire_bloquea_por_24_horas_sin_extender_el_plazo(string $configuracion): void
    {
        config([
            'security.livewire_burst_limit' => 20,
            'security.livewire_ip_limit' => 20,
            'security.livewire_identity_limit' => 20,
            $configuracion => 1,
        ]);

        $this->freezeTime();
        $url = 'http://beachcamp.zarpitravel.com/resultados';
        $pagina = $this->get($url)->assertOk();

        $this->update($pagina)->assertOk();
        $this->update($pagina)->assertStatus(429)->assertHeader('Retry-After', '86400');

        $this->travel(60)->seconds();
        $this->get($url)->assertOk();
        $this->update($pagina)->assertStatus(429)->assertHeader('Retry-After', '86340');
        $this->assertDatabaseCount('tab_ips', 0);

        $this->travel(86339)->seconds();
        $this->update($pagina)->assertStatus(429)->assertHeader('Retry-After', '1');

        $this->travel(1)->second();
        $this->update($pagina)->assertOk();
    }

    public static function limitesLivewire(): array
    {
        return [
            '10 segundos por IP' => ['security.livewire_burst_limit'],
            '1 minuto por IP' => ['security.livewire_ip_limit'],
            '1 minuto por identidad' => ['security.livewire_identity_limit'],
        ];
    }

    public function test_cierre_de_sesion_livewire_invalida_la_sesion_y_regresa_al_home_del_dominio(): void
    {
        config(['security.livewire_allowed_origins' => 'http://localhost']);

        foreach (['localhost', 'beachcamp.zarpitravel.com'] as $host) {
            $this->actingAs($this->usuario());
            $this->withSession(['dato_privado' => 'seleccion-anterior']);
            $page = $this->get('http://'.$host.'/cuenta')->assertOk()->assertSee('wire:submit="salir"', false);
            $tokenAnterior = session()->token();
            $this->update($page, [['method' => 'salir', 'params' => []]], [], $host, 'auth.cerrar-sesion')
                ->assertOk()->assertJsonPath('components.0.effects.redirect', 'http://'.$host)
                ->assertSessionMissing('dato_privado');
            $this->assertGuest('web');
            $this->assertNotSame($tokenAnterior, session()->token());
            $this->get('http://'.$host.'/cuenta')->assertRedirect('http://'.$host.'/iniciar-sesion');
        }
    }

    public function test_ruta_unica_de_detalle_en_zarpi_y_tienda(): void
    {
        $this->get('http://localhost/programaciones/201?opcion=301')->assertOk()->assertSee('Paquete BeachCamp')->assertDontSee('Paquete Montaña');
        $this->get('http://localhost/programaciones/202?opcion=302')->assertOk()->assertSee('Paquete Montaña');
        $this->get('http://localhost/programaciones/201?opcion=302')->assertNotFound();
        $this->get('http://localhost/programaciones/999?opcion=301')->assertNotFound();
        $this->get('http://localhost/programaciones/nombre-incorrecto-201?opcion=301')->assertNotFound();
        $this->get('http://localhost/resultados')->assertOk()->assertSee('/programaciones/salida-beachcamp-201?opcion=301', false)->assertSee('/programaciones/salida-montana-202?opcion=302', false)->assertDontSee('/agencias/1/programaciones/', false);
        $this->get('http://localhost/')->assertOk()->assertDontSee('/agencias/1/programaciones/', false);
        $this->get('http://beachcamp.zarpitravel.com/programaciones/201?opcion=301')->assertOk();
        $this->get('http://beachcamp.zarpitravel.com/programaciones/202?opcion=302')->assertNotFound();
        $this->get('http://localhost/agencias/1/programaciones/201?opcion=301')->assertNotFound();
    }

    public function test_inicio_de_cuenta_es_livewire_en_zarpi_y_tienda(): void
    {
        foreach (['localhost', 'beachcamp.zarpitravel.com'] as $host) {
            $this->get('http://'.$host.'/cuenta')->assertRedirect('http://'.$host.'/iniciar-sesion');
        }
        $this->actingAs($this->usuario());
        foreach (['localhost', 'beachcamp.zarpitravel.com'] as $host) {
            $this->get('http://'.$host.'/cuenta')->assertOk()
                ->assertSeeLivewire(Inicio::class)
                ->assertSeeLivewire(CerrarSesion::class)
                ->assertSee('Mi cuenta')->assertSee('Mis viajeros')->assertSee('Mis reservas');
        }
    }

    public function test_agencias_usan_el_slug_guardado_en_sus_enlaces_y_portadas(): void
    {
        DB::table('agencias')->where('id', 2)->update(['slug' => 'rutas-de-montana']);
        $this->get('http://localhost/agencias')->assertOk()->assertSee('/agencias/beachcamp', false)->assertSee('/agencias/rutas-de-montana', false);
        $this->get('http://localhost/')->assertOk()->assertSee('/agencias/beachcamp', false)->assertSee('/agencias/rutas-de-montana', false);
        $this->get('http://localhost/agencias/beachcamp')->assertOk()->assertSee('Salida BeachCamp');
        $this->get('http://localhost/agencias/rutas-de-montana')->assertOk()->assertSee('Salida Montaña');
        $this->get('http://localhost/agencias/montana')->assertNotFound();
        $this->get('http://localhost/agencias/inexistente')->assertNotFound();
        $this->get('http://localhost/agencias/1')->assertNotFound();
        $this->get('http://beachcamp.zarpitravel.com/agencias/beachcamp')->assertOk();
        $this->get('http://beachcamp.zarpitravel.com/agencias/rutas-de-montana')->assertNotFound();
        DB::table('agencias')->where('id', 1)->update(['estatus' => 2]);
        $this->get('http://localhost/agencias/beachcamp')->assertNotFound();
        DB::table('agencias')->where('id', 1)->update(['estatus' => 1, 'bloqueada_por_cobranza_at' => now()]);
        $this->get('http://localhost/agencias/beachcamp')->assertNotFound();
    }

    public function test_los_homes_comparten_carrusel_y_tarjetas_de_ofertas(): void
    {
        foreach (['http://localhost/', 'http://localhost/agencias/beachcamp', 'http://beachcamp.zarpitravel.com/'] as $url) {
            $this->get($url)->assertOk()->assertSee('class="home-programacion-carousel"', false)
                ->assertSee('class="offer-card"', false)->assertSee('Ver programaciones siguientes')
                ->assertSee('/programaciones/salida-beachcamp-201?opcion=301', false)
                ->assertDontSee('class="home-trip-grid"', false);
        }
        $this->get('http://localhost/agencias/beachcamp')->assertOk()->assertDontSee('Salida Montaña')
            ->assertSee('id="proximos-viajes"', false)->assertSee('agencia%5B0%5D=1', false)
            ->assertSee('No encontramos paquetes o salidas con ese nombre.');
    }

    public function test_proximas_salidas_conserva_tres_programaciones_distintas_con_cupos(): void
    {
        DB::table('paquetes')->insert(['id' => 103, 'agencia_id' => 1, 'nombre' => 'Otra opción', 'paquete_categoria_id' => 1, 'estatus' => 1, 'personas_incluidas' => 2]);
        DB::table('programacion_paquetes')->insert(['id' => 313, 'programacion_id' => 201, 'paquete_id' => 103, 'precio' => 80, 'estatus' => 1, 'habilitar_ventas' => 1]);
        foreach ([203, 204, 205, 206] as $id) {
            DB::table('programaciones')->insert(['id' => $id, 'nombre' => 'Salida '.$id, 'destino_id' => 1, 'paquete_id' => 101, 'estatus' => 1, 'salida_at' => now()->addMonth()->addDays($id - 200), 'fin_at' => now()->addMonth()->addDays($id - 199), 'capacidad_personas' => $id === 203 ? 0 : 50]);
            DB::table('programacion_paquetes')->insert(['id' => $id + 100, 'programacion_id' => $id, 'paquete_id' => 101, 'precio' => 50, 'estatus' => 1, 'habilitar_ventas' => 1]);
        }
        $ofertas = app(HomeService::class)->agencia(1)['proximos_viajes'];
        $this->assertSame([201, 201, 204, 205], array_column($ofertas, 'id'));
        $this->assertSame([301, 313, 304, 305], array_column($ofertas, 'oferta_id'));
        $this->assertSame('Otra opción', $ofertas[1]['nombre_paquete']);
    }

    public function test_banner_destacado_muestra_los_atributos_sobre_la_imagen_despues_de_salidas(): void
    {
        $this->destacado();
        $this->get('http://localhost/agencias/beachcamp')->assertOk()
            ->assertSeeInOrder(['id="proximos-viajes"', 'class="home-featured-banner"', 'Destino destacado de prueba', 'id="destinos"'], false)
            ->assertSee('OFERTA EXCLUSIVA')->assertSee('Una experiencia especial.')->assertSee('USD 150.00')
            ->assertSee('color: #FFD43B;', false)->assertSee('Conocer destino')
            ->assertSee('/banners_destacados/1/destacado.webp', false)
            ->assertSee('href="https://example.com/destino"', false);
        $this->get('http://beachcamp.zarpitravel.com/')->assertOk()->assertSee('class="home-featured-banner"', false);
        $this->get('http://localhost/')->assertOk()->assertDontSee('class="home-featured-banner"', false);
    }

    public function test_banner_con_oferta_usa_nombre_de_programacion_y_enlace_a_su_opcion(): void
    {
        $banner = $this->destacado(['titulo' => null, 'programacion_paquete_id' => 301]);
        $this->assertSame(301, $banner->programacion_paquete_id);
        $this->get('http://beachcamp.zarpitravel.com/')->assertOk()
            ->assertSeeInOrder(['class="home-featured-banner"', '<h2>Salida BeachCamp</h2>', 'id="destinos"'], false)
            ->assertSee('href="http://beachcamp.zarpitravel.com/programaciones/salida-beachcamp-201?opcion=301"', false)
            ->assertDontSee('https://example.com/destino');
    }

    public function test_banner_no_publica_una_oferta_ajena_o_desactivada(): void
    {
        $banner = $this->destacado(['programacion_paquete_id' => 302]);
        $this->get('http://localhost/agencias/beachcamp')->assertOk()->assertDontSee('class="home-featured-banner"', false);
        $banner->update(['programacion_paquete_id' => 301]);
        DB::table('programacion_paquetes')->where('id', 301)->update(['habilitar_ventas' => 0]);
        $this->get('http://localhost/agencias/beachcamp')->assertOk()->assertDontSee('class="home-featured-banner"', false);
    }

    public function test_banner_exige_agencia_principal_y_estado_activo(): void
    {
        $banner = $this->destacado();
        foreach ([['agencia_id' => 2, 'principal' => 1, 'estatus' => 1], ['agencia_id' => 1, 'principal' => 0, 'estatus' => 1], ['agencia_id' => 1, 'principal' => 1, 'estatus' => 2]] as $estado) {
            $banner->update($estado);
            $this->get('http://localhost/agencias/beachcamp')->assertOk()->assertDontSee('class="home-featured-banner"', false);
        }
    }

    public function test_banner_descarta_enlaces_y_colores_inseguros_y_escapa_sus_textos(): void
    {
        $this->destacado(['link' => 'javascript:alert(1)', 'color_titulo_resaltado' => 'red; background: url(https://example.com)', 'titulo' => '<script>alert(1)</script>']);
        $page = $this->get('http://localhost/agencias/beachcamp')->assertOk()->assertSee('class="home-featured-banner"', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('href="javascript:', false)
            ->assertDontSee('style="color: red;', false);
    }

    public function test_layout_home_renderiza_un_footer_y_conserva_el_contacto_de_agencia(): void
    {
        DB::table('agencias')->where('id', 1)->update(['telefono_publico' => '+58 412 555 0100']);
        foreach (['http://localhost/', 'http://localhost/destinos', 'http://localhost/resultados', 'http://localhost/agencias', 'http://localhost/agencias/beachcamp', 'http://beachcamp.zarpitravel.com/', 'http://beachcamp.zarpitravel.com/destinos', 'http://beachcamp.zarpitravel.com/resultados'] as $url) {
            $page = $this->get($url)->assertOk();
            $this->assertSame(1, substr_count($page->getContent(), '<footer id="contacto" class="home-footer"'), $url);
            if (parse_url($url, PHP_URL_HOST) === 'beachcamp.zarpitravel.com') {
                $page->assertSee('Información de la agencia')->assertSee('href="tel:+584125550100"', false);
            } else {
                $page->assertSee('mailto:contacto@zarpitravel.com')->assertDontSee('Información de la agencia');
            }
        }
        foreach (['/iniciar-sesion', '/registrarse'] as $path) {
            $this->get('http://localhost'.$path)->assertOk()->assertDontSee('class="home-footer"', false);
        }
        $this->actingAs($this->usuario());
        $page = $this->get('http://beachcamp.zarpitravel.com/cuenta')->assertOk();
        $this->assertSame(1, substr_count($page->getContent(), '<footer id="contacto" class="home-footer"'));
        $page->assertSee('href="tel:+584125550100"', false);
    }

    public function test_footer_usa_colores_crm_solo_en_dominio_de_agencia(): void
    {
        DB::table('agencias')->where('id', 1)->update([
            'logo' => 'logo-prueba.png', 'sidebar_fondo' => '#FAFAFA', 'sidebar_texto' => '#123456',
            'sidebar_activo' => '#ABCDEF', 'sidebar_texto_activo' => '#654321',
        ]);
        foreach (['http://beachcamp.zarpitravel.com/', 'http://beachcamp.zarpitravel.com/destinos'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('--footer-fondo: #FAFAFA;', false)
                ->assertSee('--footer-texto: #123456;', false)
                ->assertSee('--footer-activo: #ABCDEF;', false)
                ->assertSee('--footer-texto-activo: #654321;', false)
                ->assertSee('/logos/1/logo-prueba.png', false)
                ->assertDontSee('--footer-logo-invert:', false);
        }
        foreach (['http://localhost/', 'http://localhost/agencias/beachcamp'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('--footer-fondo:', false)
                ->assertSee('Información de Zarpi Travel');
        }
        DB::table('agencias')->where('id', 1)->update(['sidebar_fondo' => 'red; color: red', 'sidebar_texto' => '']);
        $this->get('http://beachcamp.zarpitravel.com/')->assertOk()
            ->assertSee('--footer-fondo: #142F54;', false)
            ->assertSee('--footer-texto: #DCE8F8;', false)
            ->assertDontSee('--footer-logo-invert:', false);
    }

    public function test_favicon_personalizado_se_usa_solo_en_su_dominio(): void
    {
        $agencia = DB::table('agencias')->where('id', 1);
        $agencia->update(['favicon' => 'favicon-beachcamp.ico']);
        DB::table('agencias')->where('id', 2)->update(['favicon' => 'favicon-montana.webp']);

        $tienda = 'http://beachcamp.zarpitravel.com';
        foreach (['/', '/iniciar-sesion', '/programaciones/201?opcion=301'] as $ruta) {
            $this->get($tienda.$ruta)->assertOk()
                ->assertSee('/logos/1/favicon-beachcamp.ico"', false)
                ->assertDontSee('/favicon.ico"', false)
                ->assertDontSee('favicon-montana.webp', false);
        }
        $this->get('http://montana.com/')->assertOk()
            ->assertSee('/logos/2/favicon-montana.webp"', false)->assertDontSee('favicon-beachcamp.ico', false);
        $this->get('http://localhost/agencias/beachcamp')->assertOk()
            ->assertSee('/favicon.ico"', false)->assertDontSee('favicon-beachcamp.ico', false);

        $agencia->update(['favicon' => null]);
        $this->get($tienda.'/')->assertOk()
            ->assertSee('/favicon.ico"', false)->assertDontSee('favicon-beachcamp.ico', false);
    }

    public function test_logos_de_agencia_se_muestran_en_su_seccion_y_tienen_respaldo(): void
    {
        $agencia = DB::table('agencias')->where('id', 1);
        $agencia->update([
            'logo' => 'logo-general.webp',
            'logo_header' => 'logo-cabecera.webp',
            'logo_footer' => 'logo-pie.webp',
        ]);

        $tienda = 'http://beachcamp.zarpitravel.com';
        $page = $this->get($tienda.'/destinos')->assertOk();
        $documento = new \DOMDocument;
        $documento->loadHTML($page->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($documento);
        $this->assertStringEndsWith('/logos/1/logo-cabecera.webp', $xpath->evaluate('string(//header//img[@class="home-logo home-agency-brand"]/@src)'));
        $this->assertStringEndsWith('/logos/1/logo-pie.webp', $xpath->evaluate('string(//footer//img/@src)'));
        $this->get($tienda.'/iniciar-sesion')->assertOk()->assertSee('/logos/1/logo-cabecera.webp', false);
        $this->get('http://localhost/agencias')->assertOk()->assertSee('/logos/1/logo-general.webp', false)
            ->assertDontSee('/logos/1/logo-cabecera.webp', false)->assertDontSee('/logos/1/logo-pie.webp', false);

        $agencia->update(['logo_header' => null, 'logo_footer' => null]);
        $page = $this->get($tienda.'/destinos')->assertOk();
        $this->assertSame(2, substr_count($page->getContent(), '/logos/1/logo-general.webp'));
    }

    public function test_home_agencia_comparte_carrusel_destinos_y_conserva_su_filtro(): void
    {
        DB::table('valoraciones')->insert([
            ['programacion_id' => 201, 'puntuacion' => 5],
            ['programacion_id' => 202, 'puntuacion' => 4],
        ]);
        foreach (['http://localhost/agencias/beachcamp', 'http://beachcamp.zarpitravel.com/'] as $url) {
            $pagina = $this->get($url)->assertOk()
                ->assertSee('id="destinos-carrusel"', false)
                ->assertSee('Ver destinos siguientes')
                ->assertSee('Lugares que se quedan contigo.')
                ->assertSee('id="destino-1"', false)
                ->assertDontSee('id="destino-2"', false)
                ->assertDontSee('class="home-destination-grid"', false);

            if ($url === 'http://beachcamp.zarpitravel.com/') {
                $pagina->assertSee('/resultados?destino%5B0%5D=1', false)
                    ->assertDontSee('/resultados?agencia', false);
                $this->assertSame(2, substr_count($pagina->getContent(), 'class="home-text-link" href="http://beachcamp.zarpitravel.com/resultados"'));
            } else {
                $pagina->assertSee('/resultados?agencia%5B0%5D=1&amp;destino%5B0%5D=1', false);
            }
        }
        $this->get('http://localhost/')->assertOk()->assertSee('id="destinos-carrusel"', false);
    }

    public function test_documentos_legales_seleccionan_contenido_segun_dominio(): void
    {
        DB::table('agencias')->where('id', 1)->update(['terminos' => '<p>Términos BeachCamp</p>', 'politicas' => '<p>Políticas BeachCamp</p>']);
        DB::table('agencias')->where('id', 2)->update(['terminos' => '<p>Términos Montaña</p>', 'politicas' => '<p>Políticas Montaña</p>']);
        foreach (['terminos-condiciones' => 'Términos', 'politicas-privacidad' => 'Políticas', 'sobre-nosotros' => 'Acerca de'] as $ruta => $texto) {
            DB::table('paginas_legales')->insert(['slug' => $ruta, 'contenido' => '<p>'.$texto.' Zarpi</p>']);
            $this->get('http://localhost/'.$ruta)->assertOk()->assertSee('<p>'.$texto.' Zarpi</p>', false)
                ->assertDontSee('<p>'.$texto.' BeachCamp</p>', false);
            if ($ruta === 'sobre-nosotros') {
                $this->get('http://beachcamp.zarpitravel.com/'.$ruta)->assertOk()->assertSee('<p>Acerca de Zarpi</p>', false);

                continue;
            }
            foreach (['beachcamp.zarpitravel.com' => 'BeachCamp', 'montana.com' => 'Montaña'] as $host => $agencia) {
                $this->get('http://'.$host.'/'.$ruta)->assertOk()->assertSee('<p>'.$texto.' '.$agencia.'</p>', false)
                    ->assertDontSee('<p>'.$texto.' Zarpi</p>', false);
            }
        }
        DB::table('agencias')->where('id', 1)->update(['terminos' => null, 'politicas' => '']);
        foreach (['terminos-condiciones', 'politicas-privacidad'] as $ruta) {
            $this->get('http://beachcamp.zarpitravel.com/'.$ruta)->assertOk()
                ->assertSee('Contacta con la agencia')->assertDontSee('<p>Términos Zarpi</p>', false)
                ->assertDontSee('<p>Políticas Zarpi</p>', false);
        }
    }

    public function test_valoraciones_del_home_son_las_diez_mejores_de_la_agencia(): void
    {
        $this->get('http://localhost/agencias/beachcamp')->assertOk()->assertDontSee('id="valoraciones"', false);
        $usuario = $this->usuario();
        foreach (range(1, 12) as $id) {
            DB::table('valoraciones')->insert([
                'id' => $id, 'programacion_id' => 201, 'usuario_id' => $usuario->id,
                'puntuacion' => $id === 12 ? 4 : 5,
                'comentario_general' => $id === 11 ? '<script>alert(1)</script>' : 'Opinión '.$id,
                'created_at' => now()->addDays($id),
            ]);
        }
        DB::table('valoraciones')->insert(['id' => 13, 'programacion_id' => 202, 'puntuacion' => 5, 'comentario_general' => 'Opinión ajena']);
        $valoraciones = app(HomeService::class)->agencia(1)['valoraciones'];
        $this->assertSame(range(11, 2), array_column($valoraciones, 'id'));
        $this->assertSame('Usuario', $valoraciones[0]['autor']);
        foreach (['http://localhost/agencias/beachcamp', 'http://beachcamp.zarpitravel.com/'] as $url) {
            $page = $this->get($url)->assertOk()
                ->assertSeeInOrder(['id="destinos"', 'id="valoraciones"', 'id="contacto"'], false)
                ->assertSee('Ver valoraciones siguientes')
                ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
                ->assertDontSee('Opinión ajena')
                ->assertDontSee('Opinión 12');
            $this->assertSame(10, substr_count($page->getContent(), 'class="home-review"'));
        }
        $this->get('http://localhost/')->assertOk()->assertDontSee('id="valoraciones"', false);
    }

    public function test_cada_dominio_solo_muestra_los_viajeros_creados_en_el(): void
    {
        config(['security.livewire_allowed_origins' => 'http://localhost']);
        $this->actingAs($this->usuario());
        DB::table('agencias')->where('id', 2)->update(['nombre' => 'CoralBeach', 'dominio' => 'coralbeach.com']);
        foreach (['localhost' => 'Ana Paula', 'beachcamp.zarpitravel.com' => 'Maria Jose'] as $host => $nombre) {
            $page = $this->get('http://'.$host.'/cuenta/mis-viajeros')->assertOk();
            $this->update($page, [['method' => 'guardarPasajero', 'params' => [[
                'nombre' => $nombre, 'apellido' => 'Prueba', 'tipo' => 'nino', 'fechaNacimiento' => '2020-01-01', 'agencia_id' => 2,
            ]]]], [], $host)->assertOk();
        }
        $this->assertDatabaseHas('viajeros', ['nombre' => 'Ana Paula', 'agencia_id' => null]);
        $this->assertDatabaseHas('viajeros', ['nombre' => 'Maria Jose', 'agencia_id' => 1]);
        $zarpi = $this->get('http://localhost/cuenta/mis-viajeros')->assertOk()->assertSee('Ana Paula')->assertDontSee('Maria Jose');
        $beachcamp = $this->get('http://beachcamp.zarpitravel.com/cuenta/mis-viajeros')->assertOk()->assertSee('Maria Jose')->assertDontSee('Ana Paula');
        $this->get('http://coralbeach.com/cuenta/mis-viajeros')->assertOk()->assertDontSee('Ana Paula')->assertDontSee('Maria Jose');
        foreach (['localhost' => [$zarpi, 'Maria Jose'], 'beachcamp.zarpitravel.com' => [$beachcamp, 'Ana Paula']] as $host => [$page, $nombreAjeno]) {
            $id = Viajero::where('nombre', $nombreAjeno)->value('id');
            $this->update($page, [['method' => 'guardarPasajero', 'params' => [[
                'nombre' => 'Cambio no permitido', 'apellido' => 'Prueba', 'tipo' => 'nino', 'fechaNacimiento' => '2020-01-01',
            ], $id]]], [], $host)->assertNotFound();
        }
    }

    public function test_correo_del_perfil_es_solo_lectura_y_clave_sigue_disponible(): void
    {
        $usuario = $this->usuario();
        $usuario->update(['lastname' => 'Prueba']);
        $this->actingAs($usuario);
        foreach (['localhost', 'beachcamp.zarpitravel.com'] as $host) {
            $this->get('http://'.$host.'/cuenta/mi-perfil')->assertOk()
                ->assertSee($usuario->email)
                ->assertDontSee('/cuenta/mi-perfil/correo', false)
                ->assertSee('/cuenta/mi-perfil/clave', false);
            $this->get('http://'.$host.'/cuenta/mi-perfil/correo')->assertNotFound();
            $this->get('http://'.$host.'/cuenta/mi-perfil/clave')->assertOk()
                ->assertSee('Cambiar contraseña')
                ->assertSee('Actualizar contraseña')
                ->assertDontSee('actualizarCorreo');
        }
    }

    public function test_accion_anterior_de_correo_no_puede_invocarse_por_livewire(): void
    {
        $this->withoutExceptionHandling();
        $this->actingAs($this->usuario());
        $page = $this->get('http://beachcamp.zarpitravel.com/cuenta/mi-perfil/clave')->assertOk();
        $this->expectException(MethodNotFoundException::class);
        $this->update($page, [['method' => 'actualizarCorreo', 'params' => ['Password123']]]);
    }

    public function test_colores_del_perfil_se_obtienen_de_la_agencia_del_dominio(): void
    {
        $usuario = $this->usuario();
        $usuario->update(['lastname' => 'Prueba']);
        $this->actingAs($usuario);
        DB::table('agencias')->where('id', 1)->update([
            'sidebar_fondo' => '#3DAEAC', 'sidebar_texto' => '#FAFAFA',
            'sidebar_activo' => '#203854', 'sidebar_texto_activo' => '#FFFFFF',
        ]);
        foreach (['/cuenta/mi-perfil', '/cuenta/mi-perfil/clave', '/cuenta'] as $ruta) {
            $this->get('http://beachcamp.zarpitravel.com'.$ruta)->assertOk()
                ->assertSee('--cuenta-fondo: #3DAEAC;', false)
                ->assertSee('--cuenta-texto: #FAFAFA;', false)
                ->assertSee('--cuenta-activo: #203854;', false)
                ->assertSee('--cuenta-texto-activo: #FFFFFF;', false);
            $this->get('http://localhost'.$ruta)->assertOk()->assertDontSee('--cuenta-fondo:', false);
        }
    }

    public function test_comprobante_conserva_totales_pagos_y_qr_de_los_paquetes_comprados(): void
    {
        $this->actingAs($this->usuario());
        $this->reserva(1, 1, 1);
        DB::table('tipos_cambios')->insert(['id' => 1, 'valor_usd' => 100]);
        DB::table('reservas')->where('id', 1)->update([
            'tipos_cambios_id' => 1, 'monto_total' => 95,
            'snapshot_json' => json_encode(['paquetes_comprados' => [
                [
                    'programacion_paquete_id' => 301, 'nombre' => 'Paquete de prueba', 'cantidad' => 1,
                    'requisitos' => 'Presentar identificación.', 'recomendaciones' => 'Llevar agua.',
                ],
            ]]),
        ]);
        DB::table('reserva_paquetes')->insert([
            'id' => 1, 'reserva_id' => 1, 'numero' => 1, 'programacion_paquete_id' => 301,
            'personas_incluidas' => 1, 'precio' => 100, 'descuento' => 10, 'tasa_servicio' => 5,
        ]);
        DB::table('pagos_reservas')->insert([
            'reserva_id' => 1, 'tipos_cambios_id' => 1, 'tipo_pago' => 1,
            'monto_usd' => 95, 'estatus' => 2, 'referencia_pago' => 'PAGO-PRUEBA', 'fecha_pago' => now(),
        ]);
        Pasaje::create([
            'reserva_id' => 1, 'viajero' => ['nombre' => 'Ana', 'apellido' => 'Prueba', 'documento_identidad' => 'V123456'],
        ]);
        $this->get('http://beachcamp.zarpitravel.com/cuenta/mis-reservas/1')->assertOk()
            ->assertSee('Paquete de prueba')->assertSee('$95.00', false)->assertSee('Bs. 9.500,00')
            ->assertSee('PAGO-PRUEBA')->assertSee('100,00 Bs/USD')->assertSee('Ana Prueba')
            ->assertSee('Boleto QR de Ana Prueba')->assertSee('data:image/svg+xml;base64,', false)
            ->assertSeeInOrder(['<h4>Requisitos y Recomendaciones</h4>', 'Presentar identificación.', 'Llevar agua.'], false)
            ->assertDontSee('<h4>Requisitos</h4>', false);
    }

    public function test_carrusel_solo_publica_puntuaciones_generales_de_tres_a_cinco(): void
    {
        foreach ([1, 2, 2.9, 3, 4, 5, 5.1] as $indice => $puntuacion) {
            DB::table('valoraciones')->insert([
                'id' => $indice + 1, 'programacion_id' => 201,
                'puntuacion' => $puntuacion, 'comentario_general' => 'General '.$puntuacion,
            ]);
        }
        $valoraciones = app(HomeService::class)->agencia(1)['valoraciones'];
        $this->assertSame([5.0, 4.0, 3.0], array_column($valoraciones, 'puntuacion'));
        foreach (['http://localhost/agencias/beachcamp', 'http://beachcamp.zarpitravel.com/'] as $url) {
            $this->get($url)->assertOk()->assertSee('General 3')->assertSee('General 4')->assertSee('General 5')
                ->assertDontSee('General 1')->assertDontSee('General 2')->assertDontSee('General 5.1');
        }
    }

    public function test_hero_agencia_usa_banner_top_principal_activo_y_no_muestra_buscador(): void
    {
        DB::table('banner_tops')->insert([
            ['id' => 1, 'agencia_id' => 2, 'principal' => 1, 'estatus' => 1, 'titulo' => 'Banner ajeno', 'subtitulo' => '', 'imagen' => 'ajeno.webp'],
            ['id' => 2, 'agencia_id' => 1, 'principal' => 1, 'estatus' => 2, 'titulo' => 'Banner inactivo', 'subtitulo' => '', 'imagen' => 'inactivo.webp'],
            ['id' => 3, 'agencia_id' => 1, 'principal' => 0, 'estatus' => 1, 'titulo' => 'Banner secundario', 'subtitulo' => '', 'imagen' => 'secundario.webp'],
            ['id' => 4, 'agencia_id' => 1, 'principal' => 1, 'estatus' => 1, 'titulo' => 'Viaja con BeachCamp', 'subtitulo' => 'Una experiencia publicada en el CRM.', 'imagen' => 'hero-beachcamp.webp'],
        ]);
        foreach (['http://localhost/agencias/beachcamp', 'http://beachcamp.zarpitravel.com/'] as $url) {
            $this->get($url)->assertOk()->assertSee('Viaja con BeachCamp')
                ->assertSee('Una experiencia publicada en el CRM.')
                ->assertSee('/banners/1/hero-beachcamp.webp', false)
                ->assertDontSee('Banner ajeno')->assertDontSee('Banner inactivo')->assertDontSee('Banner secundario')
                ->assertDontSee('role="search"', false)->assertDontSee('Encuentra tu próxima experiencia');
        }
        $this->get('http://localhost/')->assertOk()->assertSee('role="search"', false)->assertDontSee('Viaja con BeachCamp');
        DB::table('banner_tops')->where('id', 4)->update(['titulo' => 'Título actualizado en CRM', 'imagen' => null]);
        $this->get('http://beachcamp.zarpitravel.com/')->assertOk()->assertSee('Título actualizado en CRM')
            ->assertSee('/assets/img/home/hero-turismo.png', false);
        DB::table('banner_tops')->where('id', 4)->update(['estatus' => 2]);
        $this->get('http://beachcamp.zarpitravel.com/')->assertOk()->assertSee('Descubre la Magia de Venezuela')
            ->assertSee('/assets/img/home/hero-turismo.png', false)->assertDontSee('Título actualizado en CRM');
    }

    private function prepararFiltrosDependientes(): void
    {
        DB::table('destinos')->whereIn('id', [1, 2])->update(['nombre' => 'Mochima']);
        DB::table('paquete_categorias')->insert(['id' => 3, 'nombre' => 'Sin salidas', 'slug' => 'sin-salidas']);
        DB::table('destinos')->insert(['id' => 3, 'agencia_id' => 1, 'nombre' => 'Choroní', 'estatus' => 1]);
        DB::table('paquetes')->insert(['id' => 103, 'agencia_id' => 1, 'nombre' => 'Cultural BeachCamp', 'paquete_categoria_id' => 2, 'estatus' => 1, 'personas_incluidas' => 1]);
        DB::table('programaciones')->insert(['id' => 203, 'nombre' => 'Salida cultural BeachCamp', 'destino_id' => 3, 'paquete_id' => 103, 'estatus' => 1, 'salida_at' => now()->addMonth(), 'fin_at' => now()->addMonth()->addDay(), 'capacidad_personas' => 50]);
        DB::table('programacion_paquetes')->insert(['id' => 303, 'programacion_id' => 203, 'paquete_id' => 103, 'precio' => 75, 'estatus' => 1, 'habilitar_ventas' => 1]);
    }

    private function datosResultados(TestResponse $response): array
    {
        if (str_contains($response->headers->get('Content-Type', ''), 'application/json')) {
            $snapshot = $response->json('components.0.snapshot');
        } else {
            preg_match('/wire:snapshot="([^"]+)"/', $response->getContent(), $coincidencia);
            $snapshot = html_entity_decode($coincidencia[1], ENT_QUOTES);
        }

        return json_decode($snapshot, true)['data'];
    }

    public function test_home_y_resultados_distinguen_el_origen_del_estado_del_destino(): void
    {
        config(['security.livewire_allowed_origins' => 'http://localhost']);
        DB::table('estados')->insert([
            ['id' => 1, 'nombre' => 'Distrito Capital'],
            ['id' => 2, 'nombre' => 'Bolívar'],
        ]);
        DB::table('destinos')->where('id', 1)->update(['estado' => 'Bolívar']);
        DB::table('destinos')->where('id', 2)->update(['estado' => 'Distrito Capital']);
        DB::table('paquetes')->where('id', 101)->update(['estado_origen_id' => 1]);
        DB::table('paquetes')->where('id', 102)->update(['estado_origen_id' => 2]);

        $this->get('http://localhost/')->assertOk()
            ->assertSee('Salgo desde')->assertSee('Quiero visitar')
            ->assertSee('Distrito Capital (Caracas)')->assertSee('Bolívar')
            ->assertSee('/destinos#explorar-por-estado', false);

        $pagina = $this->get('http://localhost/resultados?origen=1&estado_destino=Bol%C3%ADvar')->assertOk();
        $datos = $this->datosResultados($pagina);
        $this->assertSame('1', $datos['estadoOrigen']);
        $this->assertSame('Bolívar', $datos['estadoDestino']);
        $this->assertSame(1, $datos['totalResultados']);
        $pagina->assertSee('Salida BeachCamp')->assertDontSee('Salida Montaña')
            ->assertSeeInOrder(['id="filtro-estado-origen"', 'id="filtro-estado-destino"'], false)
            ->assertSeeInOrder(['id="filtro-estado-origen-movil"', 'id="filtro-estado-destino-movil"'], false);

        $anterior = $this->get('http://localhost/resultados?origen%5B0%5D=1&origen%5B1%5D=2')->assertOk();
        $this->assertSame('1', $this->datosResultados($anterior)['estadoOrigen']);
        $this->assertSame(1, $this->datosResultados($anterior)['totalResultados']);

        $this->assertSame(['Bolívar'], $datos['estadosDestino'][0]);

        $cambioOrigen = $this->update($pagina, [], ['estadoOrigen' => '2'], 'localhost')->assertOk();
        $this->assertSame('', $this->datosResultados($cambioOrigen)['estadoDestino']);
        $this->assertSame(['Distrito Capital'], $this->datosResultados($cambioOrigen)['estadosDestino'][0]);
        $this->assertSame(1, $this->datosResultados($cambioOrigen)['totalResultados']);

        $origenCualquiera = $this->update($pagina, [], ['estadoOrigen' => ''], 'localhost')->assertOk();
        $this->assertSame('Bolívar', $this->datosResultados($origenCualquiera)['estadoDestino']);
        $this->assertSame(['Bolívar', 'Distrito Capital'], $this->datosResultados($origenCualquiera)['estadosDestino'][0]);

        $borrador = $this->update($pagina, [['method' => 'opcionesBorrador', 'params' => [[], [], '2', 'Bolívar', true]]], [], 'localhost')->assertOk();
        $opcionesBorrador = $borrador->json('components.0.effects.returns.0');
        $this->assertSame(['Distrito Capital'], $opcionesBorrador['estadosDestino']);
        $this->assertSame('', $opcionesBorrador['estadoDestino']);
        $this->assertEquals([2], array_column($opcionesBorrador['destinos'], 'id'));
        $this->assertSame('Bolívar', $this->datosResultados($borrador)['estadoDestino']);

        $aplicado = $this->update($borrador, [['method' => 'aplicarFiltros', 'params' => [[
            'estadoOrigen' => '2', 'estadoDestino' => 'Distrito Capital',
        ]]]], [], 'localhost')->assertOk();
        $this->assertSame(1, $this->datosResultados($aplicado)['totalResultados']);
        $this->assertStringContainsString('Salida Montaña', $aplicado->json('components.0.effects.html'));

        $incompatible = $this->get('http://localhost/resultados?origen=1&estado_destino=Distrito+Capital')->assertOk();
        $this->assertSame(0, $this->datosResultados($incompatible)['totalResultados']);
    }

    public function test_destinos_se_pueden_explorar_por_estado_en_su_propio_catalogo(): void
    {
        DB::table('destinos')->where('id', 1)->update(['estado' => 'Bolívar']);
        DB::table('destinos')->where('id', 2)->update(['estado' => 'Mérida']);
        DB::table('destinos')->insert(['id' => 3, 'agencia_id' => 1, 'nombre' => 'La Llovizna', 'estado' => 'Bolívar', 'estatus' => 1]);

        $this->get('http://localhost/destinos?estado=Bol%C3%ADvar')->assertOk()
            ->assertSee('Explorar por estado')->assertSee('La Llovizna')->assertSee('Destino BeachCamp')
            ->assertDontSee('Destino Montaña');
        $this->get('http://beachcamp.zarpitravel.com/destinos?estado=M%C3%A9rida')->assertOk()
            ->assertSee('No hay destinos publicados en este estado.')->assertDontSee('Destino Montaña');
    }

    public function test_opciones_del_catalogo_siguen_categoria_agencia_destino(): void
    {
        $this->prepararFiltrosDependientes();
        $opciones = OfertaPublica::opcionesFiltros();
        $this->assertEqualsCanonicalizing([1, 2], array_column($opciones['categorias'], 'id'));
        $this->assertContains('Mochima · BeachCamp', array_column($opciones['destinos'], 'nombre'));
        $this->assertContains('Mochima · Montaña', array_column($opciones['destinos'], 'nombre'));
        $categoriaUno = OfertaPublica::opcionesFiltros([1]);
        $this->assertEquals([1], array_column($categoriaUno['agencias'], 'id'));
        $this->assertEquals([1], array_column($categoriaUno['destinos'], 'id'));
        $categoriaDos = OfertaPublica::opcionesFiltros([2], [1]);
        $this->assertEqualsCanonicalizing([1, 2], array_column($categoriaDos['agencias'], 'id'));
        $this->assertEquals([3], array_column($categoriaDos['destinos'], 'id'));
        $multiples = OfertaPublica::opcionesFiltros([1, 2], [1, 2]);
        $this->assertEqualsCanonicalizing([1, 2, 3], array_column($multiples['destinos'], 'id'));
    }

    public function test_cambiar_padres_limpia_dependientes_y_conserva_fecha_y_precio(): void
    {
        config(['security.livewire_allowed_origins' => 'http://localhost']);
        $this->prepararFiltrosDependientes();
        $mes = (string) now()->addMonth()->month;
        $page = $this->get('http://localhost/resultados?categoriasSeleccionadas[]=2&agencia[]=1&destino[]=3&precioHasta=500&mes='.$mes)->assertOk();
        $datos = $this->datosResultados($page);
        $this->assertSame([2], $datos['categoriasSeleccionadas'][0]);
        $this->assertSame([1], $datos['agenciasSeleccionadas'][0]);
        $this->assertSame([3], $datos['destinosSeleccionados'][0]);
        $response = $this->update($page, [], ['categoriasSeleccionadas' => [1]], 'localhost')->assertOk();
        $datos = $this->datosResultados($response);
        $this->assertSame([], $datos['agenciasSeleccionadas'][0]);
        $this->assertSame([], $datos['destinosSeleccionados'][0]);
        $this->assertSame('500', $datos['precioHasta']);
        $this->assertSame($mes, $datos['mes']);
        $this->assertSame(1, $datos['pagina']);
        $response = $this->update($response, [], ['categoriasSeleccionadas' => [2]], 'localhost')->assertOk();
        $response = $this->update($response, [], ['agenciasSeleccionadas' => [2]], 'localhost')->assertOk();
        $response = $this->update($response, [], ['destinosSeleccionados' => [2]], 'localhost')->assertOk();
        $response = $this->update($response, [], ['agenciasSeleccionadas' => [1]], 'localhost')->assertOk();
        $datos = $this->datosResultados($response);
        $this->assertSame([2], $datos['categoriasSeleccionadas'][0]);
        $this->assertSame([], $datos['destinosSeleccionados'][0]);
        $this->assertStringContainsString('Choroní', $response->json('components.0.effects.html'));
        $response = $this->update($response, [['method' => 'limpiarFiltros', 'params' => []]], [], 'localhost')->assertOk();
        $datos = $this->datosResultados($response);
        $this->assertSame([], $datos['categoriasSeleccionadas'][0]);
        $this->assertSame([], $datos['agenciasSeleccionadas'][0]);
        $this->assertSame('', $datos['precioHasta']);
        $this->assertSame(3, $datos['totalResultados']);
    }

    public function test_borrador_movil_no_modifica_resultados_y_se_aplica_completo(): void
    {
        config(['security.livewire_allowed_origins' => 'http://localhost']);
        $this->prepararFiltrosDependientes();
        $page = $this->get('http://localhost/resultados?categoriasSeleccionadas[]=1&agencia[]=1&destino[]=1')->assertOk();
        $response = $this->update($page, [['method' => 'opcionesBorrador', 'params' => [[2], [2]]]], [], 'localhost')->assertOk();
        $opciones = $response->json('components.0.effects.returns.0');
        $this->assertEquals([2], array_column($opciones['destinos'], 'id'));
        $this->assertArrayNotHasKey('html', $response->json('components.0.effects'));
        $datos = $this->datosResultados($response);
        $this->assertSame([1], $datos['categoriasSeleccionadas'][0]);
        $this->assertSame([1], $datos['agenciasSeleccionadas'][0]);
        $this->assertSame([1], $datos['destinosSeleccionados'][0]);
        $response = $this->update($response, [['method' => 'aplicarFiltros', 'params' => [[
            'categoriasSeleccionadas' => [2], 'agenciasSeleccionadas' => [2], 'destinosSeleccionados' => [2], 'precioHasta' => '100',
        ]]]], [], 'localhost')->assertOk();
        $datos = $this->datosResultados($response);
        $this->assertSame([2], $datos['categoriasSeleccionadas'][0]);
        $this->assertSame([2], $datos['agenciasSeleccionadas'][0]);
        $this->assertSame([2], $datos['destinosSeleccionados'][0]);
        $this->assertSame(1, $datos['totalResultados']);
    }

    public function test_opciones_y_borrador_no_salen_de_la_agencia_del_dominio(): void
    {
        $this->prepararFiltrosDependientes();
        $page = $this->get('http://beachcamp.zarpitravel.com/resultados?categoriasSeleccionadas[]=2')->assertOk()
            ->assertDontSee('aria-label="Agencias"', false);
        $datos = $this->datosResultados($page);
        $this->assertStringNotContainsString('Mochima · Montaña', $page->getContent());
        $response = $this->update($page, [['method' => 'opcionesBorrador', 'params' => [[2], [2]]]])->assertOk();
        $opciones = $response->json('components.0.effects.returns.0');
        $this->assertEquals([1], array_column($opciones['agencias'], 'id'));
        $this->assertEquals([3], array_column($opciones['destinos'], 'id'));
        $response = $this->update($response, [['method' => 'aplicarFiltros', 'params' => [[
            'categoriasSeleccionadas' => [2], 'agenciasSeleccionadas' => [2],
        ]]]])->assertOk();
        $datos = $this->datosResultados($response);
        $this->assertSame([], $datos['agenciasSeleccionadas'][0]);
        $this->assertSame(1, $datos['totalResultados']);
    }
}
