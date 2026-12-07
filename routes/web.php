<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerfilMedicoController;
use App\Http\Controllers\EmergencyProfileController;
use App\Http\Controllers\BraceletController;
use App\Models\Bracelet;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {$bracelet = Bracelet::where(
        'user_id',
        auth()->id()
    )->first();
    return view('dashboard', compact('bracelet'));
})->middleware(['auth', 'verified'])
  ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/perfil-medico', [PerfilMedicoController::class, 'store'])->name('perfil-medico.store');
    Route::get('/perfil-medico', [PerfilMedicoController::class, 'create'])->name('perfil-medico.create');
    Route::get('/pulseras/vincular',[BraceletController::class, 'create'])->name('bracelets.create');
    Route::post('/pulseras/vincular',[BraceletController::class, 'store'])->name('bracelets.store');
    Route::get('/mi-perfil-medico',[PerfilMedicoController::class, 'show'])->name('perfil-medico.show');
    Route::get('/mi-perfil-medico/editar',[PerfilMedicoController::class, 'edit'])->name('perfil-medico.edit');
    Route::put('/mi-perfil-medico',[PerfilMedicoController::class, 'update'])->name('perfil-medico.update');
    Route::get('/mis-pulseras',[BraceletController::class, 'index'])->name('bracelets.index');
    Route::patch('/mis-pulseras/{bracelet}',[BraceletController::class, 'update'])->name('bracelets.update');
    Route::patch('/mis-pulseras/{bracelet}/desactivar',[BraceletController::class, 'disable'])->name('bracelets.disable');

});

Route::get('/tag/{token}',[EmergencyProfileController::class, 'show'])->name('emergency.profile');


require __DIR__.'/auth.php';
