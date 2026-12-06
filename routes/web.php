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


