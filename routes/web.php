<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WalletSecurityController;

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
    return redirect('/admin');
});

Route::get('/dashboard', function () {
    return redirect('/admin');
})->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/wallet-security/{id}', [WalletSecurityController::class, 'show'])
        ->name('wallet.security');
});
