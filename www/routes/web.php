<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\UserController;

 Route::view('/', 'welcome')->name('home');
//  Route::view('/', '')->name('home');
//   Route::view('/dashboard', 'dashboard')->name('dashboard');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/chat',[MessageController::class,'index'])->name('chat');

    Route::get('/users',[MessageController::class,'users']);

    Route::post('/send',[MessageController::class,'send']);

    Route::get('/messages',[MessageController::class,'missed']);
});

require __DIR__.'/settings.php';
