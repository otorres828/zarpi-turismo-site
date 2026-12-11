<?php

use App\Livewire\Auth\Login;
/*
|--------------------------------------------------------------------------
| Livewire Classes
|--------------------------------------------------------------------------
*/

/* ------------------------------Autenticación------------------------------ */
use App\Livewire\Auth\Register;
/* ------------------------------Inicio------------------------------------ */
use App\Livewire\Catalogos\Destinos;
use App\Livewire\ComoElegirViaje;
use App\Livewire\Home;
use App\Livewire\Legales\PaginaLegal;
use App\Livewire\Perfil\Credenciales;
/* ------------------------------Cuenta------------------------------------ */
use App\Livewire\Perfil\DetalleReserva;
use App\Livewire\Perfil\Inicio;
use App\Livewire\Perfil\MisReservas;
use App\Livewire\Perfil\MisViajeros;
use App\Livewire\Perfil\Perfil;
use App\Livewire\Viajes\ConsultarViaje;
use App\Livewire\Viajes\DetalleViaje;
/* ------------------------------Viajes------------------------------------ */
use App\Livewire\Viajes\Resultados;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

/* ------------------------------Autenticación------------------------------------ */
Route::livewire('iniciar-sesion', Login::class)->name('login');
Route::livewire('registrarse', Register::class)->name('register');

/* ------------------------------Cuenta------------------------------------------- */
Route::middleware('auth:web')->group(function () {

    Route::group(['prefix' => 'cuenta'], function () {

        Route::livewire('/', Inicio::class)->name('cuenta.index');
        Route::livewire('/mi-perfil', Perfil::class)->name('perfil');
        Route::livewire('/mi-perfil/clave', Credenciales::class)->name('perfil.clave');

        Route::livewire('/mis-viajeros', MisViajeros::class)->name('mis-viajeros.index');
        Route::livewire('/mis-reservas', MisReservas::class)->name('mis-reservas.index');
        Route::livewire('/mis-reservas/{reserva}', DetalleReserva::class)->whereNumber('reserva')->name('mis-reservas.show');

    });

});

/* ------------------------------Inicio------------------------------------------- */
Route::livewire('/', Home::class)->name('home');
Route::livewire('/como-elegir-tu-viaje', ComoElegirViaje::class)->name('guia.viaje');

/* ------------------------------Viajes------------------------------------------- */
Route::livewire('/destinos', Destinos::class)->name('destinos.index');
Route::livewire('/resultados', Resultados::class)->name('resultados');
Route::livewire('/consultar-viaje', ConsultarViaje::class)->middleware('cache.headers:no_store;private')->name('lookup');
Route::livewire('/programaciones/{programacion_id}', DetalleViaje::class)->where('programacion_id', '(?:[a-z0-9]+-)*[1-9][0-9]*')->name('programaciones.show');

/* ------------------------------Legales------------------------------------------ */
Route::livewire('/sobre-nosotros', PaginaLegal::class)->name('sobre-nosotros');
Route::livewire('/terminos-condiciones', PaginaLegal::class)->name('terminos-condiciones');
Route::livewire('/politicas-privacidad', PaginaLegal::class)->name('politicas-privacidad');

require __DIR__.'/agencias.php';
