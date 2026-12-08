<?php

use App\Livewire\Agencias\HomeAgencia;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Livewire Classes
|--------------------------------------------------------------------------
*/

/* ------------------------------Autenticación------------------------------ */
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;

/* ------------------------------Inicio------------------------------------ */
use App\Livewire\Home;
use App\Livewire\Catalogos\Agencias;
use App\Livewire\Catalogos\Destinos;
use App\Livewire\ComoElegirViaje;
use App\Livewire\Legales\PaginaLegal;
use App\Http\Controllers\Perfil\CredencialesController;
use App\Livewire\Perfil\Perfil;
use App\Livewire\Perfil\MisReservas;
use App\Livewire\Perfil\MisViajeros;
use App\Livewire\Perfil\DetalleReserva;
use App\Livewire\Programaciones\DetalleViaje;

/* ------------------------------Viajes------------------------------------ */
use App\Livewire\Viajes\Resultados;



/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

/* ------------------------------Autenticación------------------------------------ */
Route::livewire('iniciar-sesion', Login::class)->name('login');
Route::livewire('registrarse', Register::class)->name('register');

Route::middleware('auth:web')->group(function () {

    Route::post('/cerrar-sesion', function (\App\Services\AutenticacionService $servicio) {
        $servicio->salir();
        return redirect()->route('home');
    })->name('cuenta.salir');

    Route::group(['prefix' => 'cuenta'], function () {

        Route::view('/', 'perfil.inicio')->name('cuenta.index');
        Route::livewire('/mi-perfil', Perfil::class)->name('perfil');
        Route::view('/mi-perfil/correo', 'perfil.credenciales', ['correo' => true])->name('perfil.correo');
        Route::view('/mi-perfil/clave', 'perfil.credenciales', ['correo' => false])->name('perfil.clave');
        Route::middleware('throttle:6,1')->group(function () {
            Route::patch('/mi-perfil/correo', [CredencialesController::class, 'actualizarCorreo'])->name('perfil.correo.actualizar');
            Route::patch('/mi-perfil/clave', [CredencialesController::class, 'actualizarClave'])->name('perfil.clave.actualizar');
        });

        Route::livewire('/mis-viajeros', MisViajeros::class)->name('mis-viajeros.index');
        Route::livewire('/mis-reservas', MisReservas::class)->name('mis-reservas.index');
        Route::livewire('/mis-reservas/{reserva}', DetalleReserva::class)->whereNumber('reserva')->name('mis-reservas.show');
        
    });

});

/* ------------------------------Inicio------------------------------------------- */
Route::livewire('/', Home::class)->name('home');
Route::livewire('/home', Home::class)->name('home.alias');

/* ------------------------------Viajes------------------------------------------- */
Route::livewire('/destinos', Destinos::class)->name('destinos.index');
Route::livewire('/resultados', Resultados::class)->name('resultados');

/* ------------------------------Legales------------------------------------------ */
Route::livewire('/sobre-nosotros', PaginaLegal::class)->name('sobre-nosotros');
Route::livewire('/terminos-condiciones', PaginaLegal::class)->name('terminos-condiciones');
Route::livewire('/politicas-privacidad', PaginaLegal::class)->name('politicas-privacidad');
Route::livewire('/como-elegir-tu-viaje', ComoElegirViaje::class)->name('guia.viaje');

/* ------------------------------Agencias------------------------------------------ */
Route::group(['prefix' => 'agencias', 'as' => 'agencias.'], function () {

    Route::livewire('/', Agencias::class)->name('index');

    Route::livewire('/{agencia_id}', HomeAgencia::class)->whereNumber('agencia_id')->name('show');

    Route::livewire('/{agencia_id}/programaciones/{programacion_id}', DetalleViaje::class)->whereNumber('agencia_id')->where('programacion_id', '(?:[a-z0-9]+-)*[1-9][0-9]*')->name('programaciones.show');

});