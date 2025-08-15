<?php

use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/logout', function() {
    Auth::logout();
    return redirect('/'); // redirect to your login page
})->name('logout');

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('/calendar', [GoogleController::class, 'showCalendar'])->middleware('auth');
Route::get('/emails', [GoogleController::class, 'showEmails'])->middleware('auth');
Route::get('/todos', [GoogleController::class, 'showTodos'])->middleware('auth');

