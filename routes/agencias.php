<?php

use App\Livewire\Agencias\HomeAgencia;
use App\Livewire\Catalogos\Agencias;
use App\Livewire\Viajes\DetalleViaje;
use Illuminate\Support\Facades\Route;

// Detalle de una salida en el dominio de la agencia.
Route::livewire('/programaciones/{programacion_id}', DetalleViaje::class)
    ->where('programacion_id', '(?:[a-z0-9]+-)*[1-9][0-9]*')->name('programaciones.show');

/* ------------------------------Agencias------------------------------------------ */
Route::group(['prefix' => 'agencias', 'as' => 'agencias.'], function () {

    Route::livewire('/', Agencias::class)->name('index');

    Route::livewire('/{agencia_id}', HomeAgencia::class)->whereNumber('agencia_id')->name('show');

    Route::livewire('/{agencia_id}/programaciones/{programacion_id}', DetalleViaje::class)->whereNumber('agencia_id')->where('programacion_id', '(?:[a-z0-9]+-)*[1-9][0-9]*')->name('programaciones.show');

});
