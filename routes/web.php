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
use App\Livewire\Perfil\MisReservas;
use App\Livewire\Perfil\MisViajeros;
use App\Livewire\Perfil\Perfil;
/* ------------------------------Viajes------------------------------------ */
use App\Livewire\Viajes\Resultados;
use App\Services\AutenticacionService;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

/* ------------------------------Autenticación------------------------------------ */
Route::livewire('iniciar-sesion', Login::class)->name('login');
Route::livewire('registrarse', Register::class)->name('register');

Route::middleware('auth:web')->group(function () {

    Route::post('/cerrar-sesion', function (AutenticacionService $servicio) {
        $servicio->salir();

        return redirect()->route('home');
    })->name('cuenta.salir');

    Route::group(['prefix' => 'cuenta'], function () {

        Route::view('/', 'perfil.inicio')->name('cuenta.index');
        Route::livewire('/mi-perfil', Perfil::class)->name('perfil');
        Route::livewire('/mi-perfil/correo', Credenciales::class)->name('perfil.correo');
        Route::livewire('/mi-perfil/clave', Credenciales::class)->name('perfil.clave');

        Route::livewire('/mis-viajeros', MisViajeros::class)->name('mis-viajeros.index');
        Route::livewire('/mis-reservas', MisReservas::class)->name('mis-reservas.index');
        Route::livewire('/mis-reservas/{reserva}', DetalleReserva::class)->whereNumber('reserva')->name('mis-reservas.show');

    });

});

/* ------------------------------Inicio------------------------------------------- */
Route::livewire('/', Home::class)->name('home');
Route::livewire('/home', Home::class)->name('home.alias');
Route::livewire('/como-elegir-tu-viaje', ComoElegirViaje::class)->name('guia.viaje');

/* ------------------------------Viajes------------------------------------------- */
Route::livewire('/destinos', Destinos::class)->name('destinos.index');
Route::livewire('/resultados', Resultados::class)->name('resultados');

/* ------------------------------Legales------------------------------------------ */
Route::livewire('/sobre-nosotros', PaginaLegal::class)->name('sobre-nosotros');
Route::livewire('/terminos-condiciones', PaginaLegal::class)->name('terminos-condiciones');
Route::livewire('/politicas-privacidad', PaginaLegal::class)->name('politicas-privacidad');

require __DIR__.'/agencias.php';
