<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\AdminRegisterController;

/*
|--------------------------------------------------------------------------
| ROUTE UMUM
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH (BREEZE / DEFAULT)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| AUTH GOOGLE
|--------------------------------------------------------------------------
*/
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
    ->name('google.auth');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'CallbackGoogle'])
    ->name('google.callback');

/*
|--------------------------------------------------------------------------
| CAPTCHA
|--------------------------------------------------------------------------
*/
Route::get('/refresh-captcha', function () {
    return response()->json([
        'captcha' => captcha_img('flat')
    ]);
})->name('refresh.captcha');

/*
|--------------------------------------------------------------------------
| ROUTE SETELAH LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Semua user login bisa lihat
    Route::resource('genre', GenreController::class);

    // Export (harus login)
    Route::get('/buku/export/pdf', [BukuController::class,'exportPDF'])
        ->name('buku.pdf');

    Route::get('/buku/export/excel', [BukuController::class,'exportExcel'])
        ->name('buku.excel');
});

/*
|--------------------------------------------------------------------------
| KHUSUS ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])->group(function () {

    Route::resource('buku', BukuController::class);
    Route::resource('barang', BarangController::class);
    Route::resource('kategori', KategoriController::class);
});

/*
|--------------------------------------------------------------------------
| TEST EMAIL (OPTIONAL)
|--------------------------------------------------------------------------
*/
Route::get('/test-email', function () {
    Mail::raw('Ini email testing SMTP (MailTrap)', function ($message) {
        $message->to('dummy@gmail.com')
                ->subject('Test SMTP');
    });

    return 'Email berhasil dikirim (cek Mailtrap)';
});

Route::middleware('guest')->group(function () {
    Route::get('/admin/register', [AdminRegisterController::class, 'create'])->name('admin.register');
    Route::post('/admin/register', [AdminRegisterController::class, 'store'])->name('admin.register.store');
    });