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

/* ------------------------------Viajes------------------------------------ */
use App\Livewire\Viajes\ExplorarExperiencias;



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
Route::livewire('/explorar', ExplorarExperiencias::class)->name('experiencias.resultados');


