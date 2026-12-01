<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\PortfolioController;

/*
|--------------------------------------------------------------------------
| Portfolio Routes
|--------------------------------------------------------------------------
| Website sekarang satu halaman panjang. URL lama diarahkan ke bagiannya.
*/

Route::get('/', [PortfolioController::class, 'home'])->name('home');

// Widget "Tanya Rudayy AI" (Gemini)
Route::post('/chat', [ChatController::class, 'send'])->name('chat');

Route::redirect('/about',     '/#about')->name('about');
Route::redirect('/education', '/#path')->name('education');
Route::redirect('/project',   '/#works')->name('project');
