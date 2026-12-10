<?php

use App\Livewire\Agencias\HomeAgencia;
use App\Livewire\Catalogos\Agencias;
use Illuminate\Support\Facades\Route;

/* ------------------------------Agencias------------------------------------------ */
Route::group(['prefix' => 'agencias', 'as' => 'agencias.'], function () {

    Route::livewire('/', Agencias::class)->name('index');

    Route::livewire('/{agencia_slug}', HomeAgencia::class)->where('agencia_slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('show');

});
