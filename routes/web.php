<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/resolve-account', [App\Http\Controllers\TransactionController::class, 'resolveAccount'])->name('resolve.account');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/deposit', [TransactionController::class, 'showDepositForm'])->name('deposit.form');
    Route::post('/deposit', [TransactionController::class, 'deposit'])->name('deposit');

    Route::get('/transactions', [TransactionController::class, 'transactions']);

    Route::get('/withdraw', [TransactionController::class, 'showWithdrawForm'])->name('withdraw.form');
    Route::post('/withdraw', [TransactionController::class, 'withdraw'])->name('withdraw');
    Route::post('/transfer', [TransactionController::class, 'transfer'])->name('transfer');
});

require __DIR__.'/auth.php';
