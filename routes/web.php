<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Livewire Classes
|--------------------------------------------------------------------------
*/

/* ------------------------------Inicio------------------------------------ */
use App\Livewire\Home;

/* ------------------------------Autenticación------------------------------------ */
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

/* ------------------------------Inicio------------------------------------ */

Route::livewire('/', Home::class)->name('home');
Route::livewire('/home', Home::class)->name('home.alias');

/* ------------------------------Autenticación------------------------------------ */

Route::livewire('iniciar-sesion', Login::class)->name('login');
Route::livewire('registrarse', Register::class)->name('register');

