<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Livewire Classes
|--------------------------------------------------------------------------
*/

/* ------------------------------Inicio------------------------------------ */
use App\Livewire\Home;
/* ------------------------------Viajes------------------------------------ */
use App\Livewire\Viajes\Resultados;
use App\Livewire\Viajes\DetalleViaje;
use App\Livewire\Viajes\ConsultarViaje;
/* ------------------------------Checkout------------------------------------ */
use App\Livewire\Checkout\PasajerosReserva;
use App\Livewire\Checkout\PagoReserva;
use App\Livewire\Checkout\PendienteReserva;
use App\Livewire\Ticket;
/* ------------------------------Autenticación------------------------------------ */
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
/* ------------------------------Promociones------------------------------------ */
use App\Livewire\Promotions;
/* ------------------------------Ayuda------------------------------------ */
use App\Livewire\Help;
use App\Livewire\Categories;
use App\Livewire\Category;
use App\Livewire\Article;
use App\Livewire\HelpAlternative;
use App\Livewire\PoliticasEmpresa;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

/* ------------------------------Inicio------------------------------------ */

Route::livewire('/', Home::class)->name('home');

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
    Route::livewire('exito', Ticket::class)->name('ticket');

});

/* ------------------------------Promociones------------------------------------ */

Route::livewire('promociones', Promotions::class)->name('promotions');

/* ------------------------------Ayuda------------------------------------ */

Route::prefix('ayuda')->group(function () {

    Route::livewire('/', Help::class)->name('help');
    Route::livewire('categorias', Categories::class)->name('categories');
    Route::livewire('categoria', Category::class)->name('category');
    Route::livewire('articulo/{id}', Article::class)->name('article');

});

Route::livewire('ayuda2', HelpAlternative::class)->name('help-alternative');

/* ------------------------------Políticas de empresas------------------------------------ */

Route::livewire('politicas/empresa/{empresa_id}', PoliticasEmpresa::class)->whereNumber('empresa_id')->name('politicas.empresa');
