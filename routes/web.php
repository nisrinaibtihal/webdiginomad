<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaffContoller;
use App\Http\Controllers\PhotoController;    
use App\Http\Controllers\GajihController;
use App\Http\Controllers\PenilaiansController;
use App\Http\Controllers\JadwalsController;
use App\Http\Controllers\AbsensisController;
use App\Http\Controllers\KaryawansController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/events/overview', [EventController::class, 'overview'])
    ->name('events.overview');

// ✅ RESOURCE TANPA show
Route::resource('events', EventController::class)
    ->except(['show']);


Route::get('/welcome', function () {
    return 'Hello World Index';
});

Route::get('/events/lampiran/download', [EventController::class, 'downloadLampiran'])
    ->name('events.lampiran.download');

Route::resources([
    'photo' => PhotoController::class,
]);

Route::get('/staff', [StaffContoller::class, 'index']);
Route::resource('gajih', GajihController::class);

Route::resource('karyawans', KaryawansController::class)
    ->parameters(['karyawans' => 'karyawans']);

Route::resource('penilaians', PenilaiansController::class)
    ->parameters(['penilaians' => 'penilaians']);

Route::resource('jadwals', JadwalsController::class);
Route::resource('absensis', AbsensisController::class);

Route::view('/link1', '/layout.layout');

Route::post('/login', [App\Http\Controllers\LoginController::class, 'authenticate'])
    ->name('login.authenticate');

Route::get('/login', function () {
    return view('login.form');
})->name('login');


Route::middleware(['auth'])->group(function () {

    Route::resources([
        'karyawans'  => KaryawansController::class,
        'absensis'   => AbsensisController::class,
        'gajih'      => GajihController::class,
        'jadwals'    => JadwalsController::class,
        'penilaians' => PenilaiansController::class,
    ]);

    Route::get('/absensis/form', [AbsensisController::class, 'create'])
        ->name('absensis.form');

    Route::get('/logout', [App\Http\Controllers\LoginController::class, 'logout'])
        ->name('logout');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profile/update', [ProfileController::class, 'update'])
        ->name('profile.update');
});


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home')
    ->middleware('auth');
