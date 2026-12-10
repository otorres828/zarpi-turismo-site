<?php

use App\Livewire\Agencias\HomeAgencia;
use App\Livewire\Catalogos\ListadoAgencias;
use Illuminate\Support\Facades\Route;

/* ------------------------------Agencias------------------------------------------ */
Route::group(['prefix' => 'agencias', 'as' => 'agencias.'], function () {

    Route::livewire('/', ListadoAgencias::class)->name('index');

    Route::livewire('/{agencia_slug}', HomeAgencia::class)->where('agencia_slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('show');

});
