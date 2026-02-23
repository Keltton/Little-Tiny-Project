<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MovimentacaoController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\Admin\MotoristaController;
use App\Http\Controllers\Admin\SecretariaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VeiculoController;


Route::get('/', function () {
    return view('welcome');
});

    Route::get('/cadastrar-usuario', [UserController::class, 'create'])->name('novo.usuario');
    Route::post('/cadastrar-usuario', [UserController::class, 'store'])->name('cadastrar.usuario');



Route::get('/login', [AuthController::class, 'index'])->name('auth.index');
Route::post('/login', [AuthController::class,'login'])->name('auth.login');

Route::middleware(['auth'])->group(function () {

Route::get('/dashboard', [AuthController::class, 'index'])->name('dashboard.index');

});
