<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', Login::class)->name('login')->middleware('guest');
Route::get('/dashboard', Dashboard::class)->name('dashboard')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/clients', \App\Livewire\Clients\Index::class)->name('clients.index');
    Route::get('/clients/create', \App\Livewire\Clients\Create::class)->name('clients.create');
    Route::get('/clients/{client}/edit', \App\Livewire\Clients\Edit::class)->name('clients.edit');

    Route::get('/receptions', App\Livewire\Receptions\Index::class)->name('receptions.index');
    Route::get('/receptions/create', App\Livewire\Receptions\Create::class)->name('receptions.create');
    Route::get('/receptions/{reception}/edit', App\Livewire\Receptions\Edit::class)->name('receptions.edit');
    Route::get('/receptions/{reception}/print', App\Http\Controllers\ReceptionPrintController::class)->name('receptions.print');
    Route::get('/receptions/{reception}', App\Livewire\Receptions\Show::class)->name('receptions.show');
});
