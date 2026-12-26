<?php

use App\Http\Controllers\admin\AjuanMasukAdminController;
use App\Http\Controllers\admin\DashboardAdminController;
use App\Http\Controllers\admin\DataUserController;
use App\Http\Controllers\AkunConteroller;
use App\Http\Controllers\ArsipController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PrController;
use App\Http\Controllers\Pengaju\AjuanSponsorshipController;
use App\Http\Controllers\pr\AjuanKlienController;
use App\Http\Controllers\pr\dashboardPRController;
use App\Http\Controllers\pr\MeetingController;
use App\Http\Controllers\pr\MouController;
use App\Models\Pengaju\AjuanSponsorship;
use Illuminate\Support\Facades\Session;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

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

Route::get('/', function () {
    return view('landing', [
        "title" => "Beranda"
    ]);
})->name('landing');

Route::controller(AuthController::class)->group(function () {
    Route::get('register', 'register')->name('register');
    Route::post('register', 'registerSave')->name('register.save');

    Route::get('login', 'login')->name('login');
    Route::post('login', 'loginAction')->name('login.action');

    Route::post('/logout', 'logout')->name('logout');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('forgot.password');
    Route::post('/send-otp', [AuthController::class, 'sendOtp'])->name('send.otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify.otp');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('resend.otp');
    Route::post('/save-password', [AuthController::class, 'savePassword'])->name('save.password');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::controller(DashboardAdminController::class)->prefix('admin/dashboard')->group(function () {
        Route::get('', 'dashboardAdminShow')->name('dashboardAdmin.show');
        Route::get('/chart/yearly-data', 'getYearlyData');
        Route::get('/chart/monthly-data/{year}', 'getMonthlyData');
        Route::get('/chart/status-data/{year}/{month}', 'getStatusData');
    });

    Route::controller(AjuanMasukAdminController::class)->prefix('ajuanmasuk')->group(function () {
        Route::get('', 'index')->name('ajuanmasuk.index');
        Route::get('show/{id}', 'showajuan')->name('detailajuan.show');
        // Route untuk menerima pengajuan
        Route::post('/ajuan/terima/{id}', 'terima')->name('ajuan.setujui');

        // Route untuk menolak pengajuan
        Route::post('/ajuan/tolak/{id}', 'tolak')->name('ajuan.tolak');
        Route::post('/ajuan/{id}/schedule', 'scheduleMeeting')->name('scheduleMeeting');
    });

    Route::controller(DataUserController::class)->prefix('datauser')->group(function () {
        Route::get('', 'index')->name('datauser.index');
        Route::post('add', 'simpanUser')->name('datauser.add');
        Route::delete('/admin/{id}', 'destroy')->name('datauser.destroy');
    });

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
});

// Pengaju routes
Route::middleware(['auth', 'role:pengaju'])->group(function () {
    // Mengarahkan langsung ke halaman Ajuan Sponsorship
    Route::controller(AjuanSponsorshipController::class)->prefix('ajuan-sponsorship')->group(function () {
        Route::get('', 'index')->name('ajuan.index'); // Daftar Ajuan Sponsorship
        Route::get('create', 'create')->name('ajuan.create'); // Form untuk membuat Ajuan Sponsorship
        Route::post('store', 'store')->name('ajuan.store'); // Menyimpan Ajuan Sponsorship
        Route::get('show/{id}', 'show')->name('ajuan.show'); // Menampilkan Ajuan Sponsorship
        Route::delete('destroy/{id}', 'destroy')->name('ajuan.destroy'); // Menghapus Ajuan Sponsorship
        Route::post('update-status/{id}', 'updateStatus')->name('pengajuan.update.status'); // Route untuk keputusan PIC setelah diterima PR
        Route::post('/pengajuans/{id}/signature', 'storeSignature')->name('pengajuans.signature.store');
    });

    Route::get('/profile', [AuthController::class, 'profile'])->name('pengaju.profile');
});


// Pr routes
Route::middleware(['auth', 'role:pr'])->group(function () {

    Route::controller(dashboardPRController::class)->prefix('pr/dashboard')->group(function () {
        Route::get('', 'index')->name('dashboardPR.index');
    });

    Route::controller(MeetingController::class)->prefix('pr/meeting')->group(function () {
        Route::get('', 'index')->name('meeting.index');
        Route::get('show/{id}', 'showMeet')->name('meeting.show');
        Route::post('show/{id}/terima', 'updateMeeting')->name('meeting.update');
        Route::post('show/{id}/tolak', 'tolak')->name('meeting.tolak');
    });

    Route::controller(AjuanKlienController::class)->prefix('pr/ajuanklien')->group(function () {
        Route::get('', 'index')->name('ajuanklien.index');
        Route::get('/show/{id}', 'show')->name('ajuanklien.show');
        Route::post('/show/{id}/terima', 'terima_banding')->name('banding.setujui');
        Route::post('/show/{id}/tolak', 'tolak_banding')->name('banding.ditolak');
        Route::post('/ajuan/{id}/signature', 'storeSignaturePR')->name('ttd.store');
    });
});

// Pr-pengaju-admin routes
Route::middleware(['auth', 'role:pr|admin|pengaju'])->group(function () {

    Route::controller(AkunConteroller::class)->prefix('akun')->group(function () {
        Route::get('', 'index')->name('akun.index');
        Route::put('update', 'update')->name('akun.update');
    });

    Route::controller(ArsipController::class)->prefix('arsip')->group(function () {
        Route::get('', 'index')->name('arsip.index');
        Route::get('/show/{id}', 'show')->name('arsip.show');
    });

    Route::controller(DistribusiController::class)->prefix('distriusi-benefit')->group(function () {
        Route::get('', 'index')->name('distribusi.index');
        Route::get('/show/{id}', 'show')->name('distribusi.show');
        Route::post('/pr/upload-dokumentasi', 'uploadDokumentasi')->name('pr.uploadDokumentasi');
        Route::post('/{id}/selesai', 'distribusiSelesai')->name('distribusi.selesai');
        Route::get('/mou/preview/{id}', 'preview')->name('mou.preview');
    });

    Route::get('/signature/{id}', [AjuanSponsorshipController::class, 'showSignature'])->name('signature.show');
});
