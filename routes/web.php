<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Livewire Classes
|--------------------------------------------------------------------------
*/

/* ------------------------------Inicio------------------------------------ */
use App\Livewire\Home;
use App\Livewire\CategoriaExperiencias;
use App\Livewire\Agencias\HomeAgencia;
/* ------------------------------Viajes------------------------------------ */
use App\Livewire\Viajes\Resultados;
use App\Livewire\Viajes\DetalleViaje;
use App\Livewire\Viajes\ConsultarViaje;
/* ------------------------------Checkout------------------------------------ */
use App\Livewire\Checkout\PasajerosReserva;
use App\Livewire\Checkout\PagoReserva;
use App\Livewire\Checkout\PendienteReserva;
/* ------------------------------Autenticación------------------------------------ */
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
/* ------------------------------Ayuda------------------------------------ */
use App\Livewire\PoliticasEmpresa;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

/* ------------------------------Inicio------------------------------------ */

Route::livewire('/', Home::class)->name('home');
Route::livewire('home', Home::class)->name('home.index');
Route::livewire('categorias/{categoria}', CategoriaExperiencias::class)->name('categorias.show');
Route::livewire('agencias/{agencia_id}', HomeAgencia::class)->whereNumber('agencia_id')->name('agencias.home');

/* ------------------------------Autenticación------------------------------------ */

Route::livewire('iniciar-sesion', Login::class)->name('login');
Route::livewire('registrarse', Register::class)->name('register');

/* ------------------------------Viajes------------------------------------ */

Route::livewire('resultados', Resultados::class)->name('results');
Route::livewire('viaje/{programacion_tramo_id}', DetalleViaje::class)->whereNumber('programacion_tramo_id')->name('trip');
Route::livewire('consultar-viaje', ConsultarViaje::class)->middleware('cache.headers:no_store;private')->name('lookup');

/* ------------------------------Checkout------------------------------------ */

Route::prefix('checkout')->name('checkout.')->group(function () {

    Route::livewire('pasajeros/{programacion_tramo_id}/{reserva_id}', PasajerosReserva::class)->whereNumber(['programacion_tramo_id', 'reserva_id'])->name('passengers');
    Route::livewire('pagar/{programacion_tramo_id}/{reserva_id}', PagoReserva::class)->middleware('auth')->whereNumber(['programacion_tramo_id', 'reserva_id'])->name('payment');
    Route::livewire('pendiente/{reserva_id}', PendienteReserva::class)->middleware('auth')->whereNumber('reserva_id')->name('pending');

});

/* ------------------------------Políticas de empresas------------------------------------ */

Route::livewire('politicas/empresa/{empresa_id}', PoliticasEmpresa::class)->whereNumber('empresa_id')->name('politicas.empresa');
