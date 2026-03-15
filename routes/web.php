<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; // <--- MAKE SURE THIS LINE IS HERE

Route::get('/', function () { return view('page.account'); })->name('home');

// These lines need the AuthController to be imported above
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/success', function () {
    if (!auth()->check()) return redirect('/');
    return view('page.success', [
        'firstname' => auth()->user()->firstname,
        'lastname' => auth()->user()->lastname
    ]);
});