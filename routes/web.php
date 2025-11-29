<?php
use App\Http\Controllers\CommentController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;


// Route::middleware(['auth'])->group(function () {
//     Route::resource('posts', PostController::class);
// });
Route::get('/', function () {
    return view('welcome');
});

Route::get('/lang/{locale}', [LocalizationController::class, 'switch']);


Route::middleware(['auth'])->group(function () {
    Route::get('/notification', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notification/read', [NotificationController::class, 'markAsRead'])->name('notifications.mark_as_read');
});


Route::middleware(['auth'])->group(function () {
    Route::resource('posts', PostController::class);
});

Route::resource('posts', PostController::class);
