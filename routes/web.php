<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Api\VerificationController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', function () {
//     return redirect('/login');
// });

Route::get('/{any}', function () {
    return view('app');   
})->where('any', '.*');

// Route::get('/login', function () {
//     return view('login');
// })->name('login');

// Route::post('/login', [AuthController::class, 'login']);

// Route::get('/dashboard', function () {
//     $user = Auth::user();
//     return view('dashboard', ['user' => $user]);
// })->middleware('auth')->name('dashboard');

// Logout
// Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');




