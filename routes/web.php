<?php

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'dashboard'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::controller(ContactController::class)
        ->prefix('contacts')
        ->name('contacts.')
        ->group(function () {

            Route::get('/', 'index')->name('index');
            // Route::get('/create', 'create')->name('create');
            // Route::post('/', 'store')->name('store');
            // Route::get('/{id}/edit', 'edit')->name('edit');
            // Route::put('/{id}', 'update')->name('update');
            // Route::delete('/{id}', 'destroy')->name('destroy');
            Route::get('/upload', 'uploadForm')->name('upload.form');
            Route::post('/upload', 'upload')->name('upload');
        });

    Route::controller(TemplateController::class)
        ->prefix('templates')
        ->name('templates.')
        ->group(function () {

            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');

        });

    Route::controller(CampaignController::class)
        ->prefix('campaigns')
        ->name('campaigns.')
        ->group(function () {

            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}', 'show')->name('show');
            Route::post('/{id}/send', 'send')->name('send');
        });

});
Route::get('/test-mail', function () {

    Mail::raw('Hello! SendGrid working', function ($message) {
        $message->to('abhaypathania2001@gmail.com')
                ->subject('Test Email');
    });

    return 'Email sent';
});

require __DIR__ . '/auth.php';
