<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminCommentController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CommentReplyController;
use App\Http\Middleware\EnsureAdmin;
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

// Balasan komentar: dipanggil browser setelah pengunjung berkomentar
Route::post('/komentar/{id}/proses', [CommentReplyController::class, 'process'])->whereNumber('id')->name('comments.process');

// Halaman admin balasan komentar
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminCommentController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminCommentController::class, 'login'])->name('login.submit');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::post('/logout', [AdminCommentController::class, 'logout'])->name('logout');
        Route::get('/komentar', [AdminCommentController::class, 'index'])->name('comments');
        Route::post('/komentar/{id}/kirim', [AdminCommentController::class, 'approve'])->whereNumber('id')->name('comments.approve');
        Route::post('/komentar/{id}/abaikan', [AdminCommentController::class, 'ignore'])->whereNumber('id')->name('comments.ignore');
        Route::post('/komentar/{id}/proses', [AdminCommentController::class, 'retry'])->whereNumber('id')->name('comments.retry');
    });
});

Route::redirect('/about',     '/#about')->name('about');
Route::redirect('/education', '/#path')->name('education');
Route::redirect('/project',   '/#works')->name('project');
