<?php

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
use App\Livewire\Programaciones\Detalle;
use App\Livewire\Programaciones\Viajeros;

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

/* ------------------------------Inicio------------------------------------------- */
Route::livewire('/', Home::class)->name('home');
Route::livewire('/home', Home::class)->name('home.alias');

/* ------------------------------Viajes------------------------------------------- */
Route::livewire('/resultados', Resultados::class)->name('resultados');
Route::livewire('/agencias', Agencias::class)->name('agencias.index');
Route::livewire('/destinos', Destinos::class)->name('destinos.index');

/* ------------------------------Legales------------------------------------------ */
Route::livewire('/terminos-condiciones', PaginaLegal::class)->name('terminos-condiciones');
Route::livewire('/politicas-privacidad', PaginaLegal::class)->name('politicas-privacidad');
Route::livewire('/como-elegir-tu-viaje', ComoElegirViaje::class)->name('guia.viaje');

Route::livewire('/agencia/{agencia}/programaciones/{programacion_id}', Detalle::class)->whereNumber('agencia')->where('programacion_id', '(?:[a-z0-9]+-)*[1-9][0-9]*')->name('programaciones.show');
Route::livewire('/agencia/{agencia}/programaciones/{programacion_id}/viajeros', Viajeros::class)->whereNumber(['agencia', 'programacion_id'])->name('programaciones.viajeros');
Route::livewire('/agencia/{agencia}/programaciones/{programacion_id}/paquetes/{paquete}', Detalle::class)->whereNumber(['agencia', 'paquete'])->where('programacion_id', '(?:[a-z0-9]+-)*[1-9][0-9]*')->name('programaciones.paquete');
