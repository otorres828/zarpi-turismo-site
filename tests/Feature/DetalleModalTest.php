<?php

namespace Tests\Feature;

use App\Livewire\Viajes\DetalleModal;
use App\Services\CotizacionService;
use App\Services\ReservaService;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

class DetalleModalTest extends TestCase
{
    public function test_seleccionar_sin_autenticacion_conserva_tarifa_y_solicita_login(): void
    {
        $this->instance(CotizacionService::class, Mockery::mock(CotizacionService::class)->shouldNotReceive('obtenerDetalleViaje')->getMock());
        $this->instance(ReservaService::class, Mockery::mock(ReservaService::class)->shouldNotReceive('aplicar')->getMock());

        Livewire::test(DetalleModal::class)
            ->assertSet('tarifaId', 0)
            ->call('seleccionar', 7335)
            ->assertSet('tarifaId', 7335)
            ->assertSet('mostrarLogin', true);
    }

}
