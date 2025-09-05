<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PessoaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    //Tela principal
    Route::get('/dashboard', [PessoaController::class, 'index'])->name('dashboard');

    // Outras rotas protegidas...
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //Pessoas
    Route::get('/pessoas', [PessoaController::class, 'index'])->name('pessoas.index');
    Route::post('/pessoas', [PessoaController::class, 'store'])->name('pessoas.store');
    Route::delete('/pessoas/{pessoa}', [PessoaController::class, 'destroy'])->name('pessoas.destroy');
});


require __DIR__.'/auth.php';
