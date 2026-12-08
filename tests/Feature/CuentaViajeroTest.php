<?php

namespace Tests\Feature;

use App\Livewire\Perfil\Credenciales;
use App\Livewire\Perfil\MisReservas;
use App\Livewire\Perfil\Perfil;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class CuentaViajeroTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('lastname');
            $table->string('email');
            $table->string('password')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
        });
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('usuario_id')->nullable();
            $table->unsignedInteger('programacion_id')->nullable();
            $table->unsignedInteger('agencia_id')->nullable();
            $table->string('codigo_referencia');
            $table->json('snapshot_json');
            $table->integer('estado_pago');
            $table->dateTime('fecha_compra');
            $table->decimal('monto_total');
            $table->integer('personas_incluidas')->default(2);
            $table->text('comprador_json')->nullable();
            $table->integer('tipos_cambios_id')->nullable();
            $table->string('tipo_cambio')->nullable();
            $table->decimal('monto_paquete')->nullable();
            $table->decimal('tasa_servicio')->default(0);
            $table->decimal('descuento_aplicado')->default(0);
        });
        Schema::create('programacion_paquetes', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('programacion_id');
            $table->string('imagen_banner')->nullable();
        });
        Schema::create('reserva_paquetes', function (Blueprint $table) {
            $table->id();
            $table->integer('reserva_id');
            $table->integer('programacion_paquete_id');
            $table->integer('numero');
            $table->integer('personas_incluidas');
            $table->decimal('precio');
            $table->decimal('descuento')->default(0);
            $table->decimal('tasa_servicio')->default(0);
        });
        Schema::create('pasajes', function (Blueprint $table) {
            $table->id();
            $table->integer('reserva_id');
            $table->integer('reserva_paquete_id');
            $table->text('viajero');
            $table->string('localizador');
            $table->boolean('gratuito')->default(false);
        });
        Schema::create('tipos_cambios', function (Blueprint $table) {
            $table->id();
            $table->decimal('valor_usd');
        });
        Schema::create('pagos_reservas', function (Blueprint $table) {
            $table->id();
            $table->integer('reserva_id');
            $table->integer('dato_bancario_id')->nullable();
            $table->integer('tipos_cambios_id')->nullable();
            $table->integer('tipo_pago');
            $table->string('referencia_pago');
            $table->dateTime('fecha_pago');
            $table->decimal('monto_usd');
            $table->integer('estatus');
        });
        Schema::create('datos_bancarios', function (Blueprint $table) {
            $table->id();
            $table->string('banco');
        });
    }

    public function test_el_viajero_puede_cambiar_su_correo_y_su_clave_desde_el_perfil(): void
    {
        $usuario = User::create([
            'name' => 'Ana', 'lastname' => 'Gil', 'email' => 'ana@example.test', 'password' => 'Inicial123',
        ]);
        $this->actingAs($usuario);
        $this->get(route('perfil'))->assertSee(route('perfil.correo'))->assertSee(route('perfil.clave'));
        $this->get(route('perfil.correo'))->assertOk()->assertSeeLivewire('perfil.credenciales')
            ->assertSee('Nuevo correo electrónico')->assertDontSee('Confirmar nueva contraseña');
        $this->get(route('perfil.clave'))->assertOk()->assertSeeLivewire('perfil.credenciales')
            ->assertSee('Confirmar nueva contraseña')->assertDontSee('Nuevo correo electrónico');

        Livewire::test(Credenciales::class)
            ->set('email', 'VIAJES@example.test')
            ->call('actualizarCorreo', 'Inicial123')->assertHasNoErrors()->assertRedirect(route('perfil'));
        $this->assertAuthenticatedAs($usuario);
        $this->get(route('perfil'))->assertSee('viajes@example.test');

        Livewire::test(Credenciales::class)
            ->call('actualizarClave', 'Inicial123', 'Segunda456', 'Segunda456')
            ->assertHasNoErrors()->assertRedirect(route('login'));
        $this->assertGuest('web');
        $this->get(route('login'))->assertOk()->assertSee('Inicia sesión con tu nueva contraseña');

        $login = app(\App\Services\AutenticacionService::class);
        $this->assertArrayHasKey('password', $login->ingresar('ana@example.test', 'Segunda456'));
        $this->assertArrayHasKey('password', $login->ingresar('viajes@example.test', 'Inicial123'));
        $this->assertSame([], $login->ingresar('viajes@example.test', 'Segunda456'));
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_los_cambios_de_credenciales_validan_al_titular_y_los_nuevos_datos(): void
    {
        $usuario = User::create([
            'name' => 'Ana', 'lastname' => 'Gil', 'email' => 'ana@example.test', 'password' => 'Inicial123',
        ]);
        User::create(['name' => 'Luis', 'lastname' => 'Sol', 'email' => 'luis@example.test']);
        foreach (['perfil.correo', 'perfil.clave'] as $ruta) {
            $this->get(route($ruta))->assertRedirect(route('login'));
        }

        $this->actingAs($usuario);
        Livewire::test(Credenciales::class)
            ->set('email', 'otra@example.test')
            ->call('actualizarCorreo', 'Incorrecta123')->assertHasErrors('current_password')->assertDontSee('Incorrecta123')
            ->set('email', 'LUIS@example.test')
            ->call('actualizarCorreo', 'Inicial123')->assertHasErrors('email')->assertHasNoErrors('current_password');
        $clave = Livewire::test(Credenciales::class);
        foreach ([
            ['Incorrecta123', 'Segunda456', 'Segunda456', 'current_password'],
            ['Inicial123', 'abcdefgh', 'abcdefgh', 'password'],
            ['Inicial123', 'Segunda456', 'Distinta789', 'password'],
        ] as [$actual, $nueva, $confirmacion, $error]) {
            $clave->call('actualizarClave', $actual, $nueva, $confirmacion)
                ->assertHasErrors($error)->assertDontSee($actual)->assertDontSee($nueva);
        }
        $this->assertSame('ana@example.test', $usuario->fresh()->email);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('Inicial123', $usuario->fresh()->password));
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_las_acciones_livewire_de_credenciales_comparten_el_limite_de_intentos(): void
    {
        $usuario = User::create([
            'name' => 'Ana', 'lastname' => 'Gil', 'email' => 'ana@example.test', 'password' => 'Inicial123',
        ]);
        $this->actingAs($usuario);
        $pantalla = Livewire::test(Credenciales::class)->set('email', 'nuevo@example.test');
        for ($intento = 0; $intento < 6; $intento++) {
            $pantalla->call('actualizarCorreo', 'Incorrecta123')->assertHasErrors('current_password');
        }

        $pantalla->call('actualizarClave', 'Inicial123', 'Segunda456', 'Segunda456')->assertStatus(429);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('Inicial123', $usuario->fresh()->password));
    }

    public function test_paginacion_de_reservas_conserva_el_estado_en_los_enlaces(): void
    {
        $usuario = User::create(['name' => 'Ana', 'lastname' => 'Gil', 'email' => 'ana@example.test']);
        $this->actingAs($usuario);
        foreach (range(1, 12) as $numero) {
            DB::table('reservas')->insert([
                'usuario_id' => $usuario->id, 'codigo_referencia' => 'VIAJE-'.$numero.'-REF',
                'snapshot_json' => '{}', 'estado_pago' => $numero === 12 ? 3 : 2,
                'fecha_compra' => now(), 'monto_total' => 100,
            ]);
        }

        $primera = route('mis-reservas.index', ['estado' => '2', 'page' => 1]);
        $segunda = route('mis-reservas.index', ['estado' => '2', 'page' => 2]);
        $this->get($primera)->assertOk()->assertSee('Paginación de mis reservas')
            ->assertSee('Siguiente')->assertSee($segunda)->assertDontSee('VIAJE-1-REF');
        $this->get($segunda)->assertOk()->assertSee('Anterior')->assertSee($primera)
            ->assertSee('VIAJE-1-REF')->assertDontSee('VIAJE-12-REF')
            ->assertSee('aria-current="page"', false)->assertDontSee('rel="next"', false);
        $this->get(route('mis-reservas.index', ['estado' => '3']))->assertOk()
            ->assertSee('VIAJE-12-REF')->assertDontSee('Paginación de mis reservas');
    }

    public function test_la_portada_de_cuenta_y_las_migas_conectan_los_apartados(): void
    {
        $usuario = User::create(['name' => 'Ana', 'lastname' => 'Gil', 'email' => 'ana@example.test']);
        $this->actingAs($usuario);
        $this->get(route('cuenta.index'))->assertOk()->assertSee('¡Hola, Ana Gil!')
            ->assertSeeInOrder(['Secciones de mi cuenta', route('perfil'), route('mis-reservas.index'), route('cuenta.salir')])
            ->assertDontSee('Información personal')->assertDontSee('Ruta de la cuenta');
        foreach (['perfil', 'mis-reservas.index'] as $apartado) {
            $this->get(route($apartado))->assertOk()->assertSeeInOrder(['Ruta de la cuenta', route('cuenta.index')]);
        }
        foreach (['perfil.correo', 'perfil.clave'] as $apartado) {
            $this->get(route($apartado))->assertOk()
                ->assertSeeInOrder(['Ruta de la cuenta', route('cuenta.index'), route('perfil')]);
        }
    }

    public function test_se_requiere_ingresar_para_ver_la_cuenta(): void
    {
        foreach ([route('cuenta.index'), route('perfil'), route('mis-reservas.index'), route('mis-reservas.show', 1)] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_el_viajero_puede_editar_su_perfil_y_consultar_un_historial_vacio(): void
    {
        $usuario = User::create(['name' => 'Ana', 'lastname' => 'Gil', 'email' => 'ana@example.test']);
        $this->actingAs($usuario);
        $this->get(route('perfil'))->assertOk()->assertSee('¡Hola, Ana Gil!')->assertSee('ana@example.test');
        Livewire::test(Perfil::class)
            ->set('editando', true)->set('nombre', 'Borrador')->call('cancelar')
            ->assertSet('nombre', 'Ana')->assertSet('editando', false)
            ->set('editando', true)->set('nombre', 'Andrea')->call('guardar')
            ->assertHasNoErrors()->assertSee('¡Hola, Andrea Gil!')->assertSet('editando', false);
        $this->assertSame('Andrea', $usuario->fresh()->name);
        $this->get(route('mis-reservas.index'))->assertOk()->assertSee('Aún no tienes reservas');
        $this->post(route('cuenta.salir'))->assertRedirect(route('home'));
        $this->assertGuest('web');
    }

    public function test_el_detalle_muestra_un_banner_por_oferta_comprada_que_tenga_imagen(): void
    {
        $usuario = User::create(['name' => 'Ana', 'lastname' => 'Gil', 'email' => 'ana@example.test']);
        $this->actingAs($usuario);
        config(['catalogo.media_url' => 'https://fotos.example.test']);

        foreach ([41 => 'costa.jpg', 42 => 'islas.jpg', 43 => null, 44 => 'otra.jpg'] as $id => $archivo) {
            DB::table('programacion_paquetes')->insert(['id' => $id, 'programacion_id' => 7, 'imagen_banner' => $archivo]);
        }
        $id = DB::table('reservas')->insertGetId([
            'usuario_id' => $usuario->id, 'agencia_id' => 2, 'programacion_id' => 7, 'codigo_referencia' => 'WEB-BANNERS',
            'estado_pago' => 2, 'fecha_compra' => now(), 'monto_total' => 320,
            'snapshot_json' => json_encode(['paquetes_comprados' => [
                ['programacion_paquete_id' => 41, 'nombre' => 'Costa', 'cantidad' => 2],
                ['programacion_paquete_id' => 42, 'nombre' => 'Islas', 'cantidad' => 1],
                ['programacion_paquete_id' => 43, 'nombre' => 'Sendero', 'cantidad' => 1],
            ]]),
        ]);
        $url = route('mis-reservas.show', $id);
        $base = 'https://fotos.example.test/programaciones/2/';
        $this->get($url)->assertOk()->assertSee($base.'costa.jpg')->assertSee($base.'islas.jpg')
            ->assertSee('Sendero')->assertDontSee('otra.jpg');

        foreach ([41, 41, 42, 43] as $indice => $oferta) {
            DB::table('reserva_paquetes')->insert([
                'reserva_id' => $id, 'programacion_paquete_id' => $oferta, 'numero' => $indice + 1,
                'personas_incluidas' => 1, 'precio' => 80,
            ]);
        }
        $pagina = $this->get($url)->assertOk()->assertSeeInOrder([
            'Paquetes de la compra', $base.'costa.jpg', '<table', 'Personas incluidas', 'Precio', 'Descuento',
            'Tasa de servicio', 'Total', '#1 · Costa', '#2 · Costa', '</table>', $base.'islas.jpg', '#3 · Islas', '#4 · Sendero',
        ], false);
        $this->assertSame(1, substr_count($pagina->getContent(), $base.'costa.jpg'));

        DB::table('programacion_paquetes')->whereIn('id', [41, 42])->update(['imagen_banner' => null]);
        $this->get($url)->assertOk()->assertDontSee('class="comprobante-banner"', false)->assertSee('#4 · Sendero');
    }

    public function test_cada_pago_muestra_su_tasa_historica_en_el_detalle_de_la_reserva(): void
    {
        $usuario = User::create(['name' => 'Ana', 'lastname' => 'Gil', 'email' => 'ana@example.test']);
        $this->actingAs($usuario);
        $tasaCompra = DB::table('tipos_cambios')->insertGetId(['valor_usd' => 500]);
        $reserva = DB::table('reservas')->insertGetId([
            'usuario_id' => $usuario->id, 'codigo_referencia' => 'WEB-ABONOS', 'estado_pago' => 2,
            'snapshot_json' => '{}', 'fecha_compra' => '2026-12-01', 'monto_total' => 30,
            'tipos_cambios_id' => $tasaCompra, 'tipo_cambio' => 'bcv_usd',
        ]);
        foreach ([1 => 515.25, 2 => 520.50, 3 => null] as $dia => $valor) {
            $tasa = $valor === null ? null : DB::table('tipos_cambios')->insertGetId(['valor_usd' => $valor]);
            DB::table('pagos_reservas')->insert([
                'reserva_id' => $reserva, 'tipo_pago' => 1, 'tipos_cambios_id' => $tasa, 'monto_usd' => 10,
                'fecha_pago' => '2026-12-0'.$dia, 'referencia_pago' => 'ABONO-'.$dia, 'estatus' => 2,
            ]);
        }

        $this->get(route('mis-reservas.show', $reserva))->assertOk()
            ->assertSeeInOrder(['Resumen de la reserva', 'comprobante-tabla-totales', 'Concepto', 'Importe', 'Total de la reserva',
                'Pagos reportados', 'comprobante-tabla-pagos', 'Medio de pago', 'Importe reportado', 'Tipo de cambio',
                'Estado del pago', 'Referencia', 'Fecha reportada'])
            ->assertDontSeeText('Tipo de cambio de la compra')->assertDontSeeText('500,00 Bs/USD')
            ->assertSeeTextInOrder(['Sin tasa registrada', 'ABONO-3', '520,50 Bs/USD · BCV USD', 'ABONO-2',
                '515,25 Bs/USD · BCV USD', 'ABONO-1']);
    }

    public function test_comprobante_asocia_pasajeros_y_paquetes_y_solo_emite_qr_para_la_compra_pagada(): void
    {
        $titular = User::create(['name' => 'Ana', 'lastname' => 'Gil', 'email' => 'ana@example.test']);
        $this->actingAs($titular);
        $cambio = DB::table('tipos_cambios')->insertGetId(['valor_usd' => '10.50']);
        $reservaId = DB::table('reservas')->insertGetId([
            'usuario_id' => $titular->id, 'codigo_referencia' => 'WEBPROPIA', 'estado_pago' => 2,
            'comprador_json' => encrypt(json_encode(['nombre' => 'Ana María Gil']), false),
            'snapshot_json' => json_encode([
                'programacion' => ['nombre' => 'Mochima', 'encuentro' => ['nombre' => 'Muelle 1'], 'instrucciones' => 'Llegar a las ocho'],
                'paquetes_comprados' => [
                    ['programacion_paquete_id' => 41, 'nombre' => 'Costa', 'cantidad' => 1, 'servicios_incluidos' => ['Lancha']],
                    ['programacion_paquete_id' => 42, 'nombre' => 'Islas', 'cantidad' => 1, 'politicas' => 'Reembolso parcial'],
                ],
            ]),
            'fecha_compra' => now(), 'monto_paquete' => 80, 'descuento_aplicado' => 4,
            'tasa_servicio' => 2, 'monto_total' => 78, 'tipos_cambios_id' => $cambio, 'tipo_cambio' => 'bcv_usd',
        ]);
        foreach ([1 => ['Sol', 'SolAB123', 'V-1001'], 2 => ['Luna', 'LunaX456', 'V-1002']] as $numero => [$nombre, $codigo, $documento]) {
            $unidadId = DB::table('reserva_paquetes')->insertGetId([
                'reserva_id' => $reservaId, 'numero' => $numero, 'programacion_paquete_id' => 40 + $numero,
                'personas_incluidas' => 1, 'precio' => 40, 'descuento' => 2, 'tasa_servicio' => 1,
            ]);
            DB::table('pasajes')->insert([
                'reserva_id' => $reservaId, 'reserva_paquete_id' => $unidadId, 'localizador' => $codigo,
                'viajero' => encrypt(json_encode(['nombre' => $nombre, 'apellido' => 'Gil', 'tipo_pasajero' => 'adulto', 'documento_identidad' => $documento]), false),
            ]);
        }
        $bancoId = DB::table('datos_bancarios')->insertGetId(['banco' => 'Banco del viaje']);
        DB::table('pagos_reservas')->insert([
            'reserva_id' => $reservaId, 'tipo_pago' => 3, 'referencia_pago' => 'REC-1',
            'monto_usd' => 78, 'estatus' => 2, 'fecha_pago' => now(), 'dato_bancario_id' => $bancoId,
        ]);

        $url = route('mis-reservas.show', $reservaId);
        $respuesta = $this->get($url)->assertOk()
            ->assertSeeInOrder(['Ruta de la cuenta', route('cuenta.index'), route('mis-reservas.index'), 'Reserva WEBPROPIA'])
            ->assertSeeInOrder([
            'Sol Gil', 'Paquete #1 · Costa', 'V-1001', 'SolAB123',
            'Luna Gil', 'Paquete #2 · Islas', 'V-1002', 'LunaX456',
        ])->assertSee('Ana María Gil')->assertSee('Llegar a las ocho')->assertSee('Muelle 1')
            ->assertSee('Lancha')->assertSee('Reembolso parcial')->assertSee('Bs 819,00')->assertSee('Banco del viaje')->assertSee('REC-1');
        $respuesta->assertSeeTextInOrder([
            'Paquetes de la compra', '#1 · Costa', '$40.00', 'Bs. 420,00', '$2.00', 'Bs. 21,00',
            '$1.00', 'Bs. 10,50', '$39.00', 'Bs. 409,50', 'Condiciones de Costa', '#2 · Islas',
        ]);
        preg_match_all('/src="(data:image\/svg\+xml;base64,[^"]+)"/', $respuesta->getContent(), $imagenes);
        $this->assertCount(2, $imagenes[1]);
        $writer = new \BaconQrCode\Writer(new \BaconQrCode\Renderer\ImageRenderer(
            new \BaconQrCode\Renderer\RendererStyle\RendererStyle(256, 4),
            new \BaconQrCode\Renderer\Image\SvgImageBackEnd(),
        ));
        foreach (['SolAB123', 'LunaX456'] as $indice => $localizador) {
            $this->assertSame('data:image/svg+xml;base64,'.base64_encode($writer->writeString($localizador)), $imagenes[1][$indice]);
        }

        foreach ([1, 3, 5, 6, 7] as $estado) {
            DB::table('reservas')->where('id', $reservaId)->update(['estado_pago' => $estado]);
            $this->get($url)->assertOk()->assertSee('Luna Gil')->assertDontSee('data:image/svg+xml;base64,')
                ->assertDontSee('SolAB123')->assertDontSee('LunaX456');
        }
        $otro = User::create(['name' => 'Luis', 'lastname' => 'Gil', 'email' => 'luis@example.test']);
        $this->actingAs($otro)->get($url)->assertNotFound()->assertDontSee('V-1001');
    }

    public function test_el_listado_y_el_detalle_solo_muestran_las_reservas_propias_en_su_estado_real(): void
    {
        $usuario = User::create(['name' => 'Ana', 'lastname' => 'Gil', 'email' => 'ana@example.test']);
        $this->actingAs($usuario);
        $reserva = [
            'usuario_id' => $usuario->id,
            'snapshot_json' => json_encode([
                'programacion' => ['nombre' => 'Fin de semana en Mérida'],
                'agencia' => ['nombre' => 'Andes Travel'],
                'paquetes_comprados' => [['nombre' => 'Pareja', 'cantidad' => 1]],
            ]),
            'fecha_compra' => now(),
            'monto_total' => 250,
        ];
        DB::table('reservas')->insert(array_merge($reserva, [
            'usuario_id' => $usuario->id + 1, 'codigo_referencia' => 'AJENA', 'estado_pago' => 2,
        ]));
        $this->get(route('mis-reservas.show', 1))->assertNotFound();

        foreach ([1 => 'Nueva', 'Pagada', 'Pendiente', 'Cancelada', 'Reprogramada', 'Reembolsada', 'Pago fallido'] as $estado => $texto) {
            $id = DB::table('reservas')->insertGetId($reserva + ['codigo_referencia' => 'PROPIA'.$estado, 'estado_pago' => $estado]);
            if ($estado === 4) {
                $this->get(route('mis-reservas.show', $id))->assertNotFound();
                continue;
            }
            $this->get(route('mis-reservas.show', $id))->assertOk()->assertSee($texto)
                ->assertSee('Fin de semana en Mérida')->assertSee('Pareja')->assertSee('USD 250.00');
        }

        $this->get(route('mis-reservas.index'))->assertOk()->assertSee('PROPIA2')->assertSee('PROPIA4')
            ->assertDontSee('Ver detalle de la reserva PROPIA4')->assertSee('Ver detalle de la reserva PROPIA2')
            ->assertDontSee('PROPIA1')->assertDontSee('PROPIA5')->assertDontSee('PROPIA6')->assertDontSee('PROPIA7')->assertDontSee('AJENA')
            ->assertDontSeeText('Pago fallido')->assertDontSeeText('Nueva')->assertDontSeeText('Reprogramada')->assertDontSeeText('Reembolsada');
        Livewire::test(MisReservas::class)
            ->set('estado', '2')->assertSee('PROPIA2')->assertDontSee('PROPIA7')->assertDontSee('AJENA')
            ->set('estado', '')->assertSee('PROPIA3')->assertDontSee('PROPIA7');

        foreach (['1', '5', '6', '7'] as $oculto) {
            $this->get(route('mis-reservas.index', ['estado' => $oculto]))->assertOk()
                ->assertSee('PROPIA2')->assertDontSee('PROPIA1')->assertDontSee('PROPIA5')->assertDontSee('PROPIA6')->assertDontSee('PROPIA7');
        }
    }
}
