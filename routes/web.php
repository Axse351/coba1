<?php

use App\Http\Controllers\MobilController;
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
    return view('welcome');
});

Route::get('/mobils', [MobilController::class, 'index'])->name('mobils.index');
Route::post('/mobils', [MobilController::class, 'store'])->name('mobils.store');
Route::put('/mobils/{id}', [MobilController::class, 'update'])->name('mobils.update');
