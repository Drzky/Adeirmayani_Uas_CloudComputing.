
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ADMIN
use App\Http\Controllers\AdminWasteController;
use App\Http\Controllers\AdminTransportController;
use App\Http\Controllers\AdminSortingController;
use App\Http\Controllers\AdminRecyclingController;
use App\Http\Controllers\AdminApplicantController;

// PETUGAS
use App\Http\Controllers\PetugasTransportController;
use App\Http\Controllers\PetugasSortingController;
use App\Http\Controllers\PetugasRecyclingController;

// GPS TRACKING
use App\Http\Controllers\GpsTrackingController;


/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});


/*
|--------------------------------------------------------------------------
| PROGRES PENDAFTARAN
|--------------------------------------------------------------------------
*/

Route::get('/status-pendaftaran', [
    AuthController::class,
    'registrationStatus'
])
    ->middleware('auth')
    ->name('registration.status');


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');


        // DATA SAMPAH
        Route::resource('/data-sampah', AdminWasteController::class)
            ->parameters([
                'data-sampah' => 'wasteRecord',
            ])
            ->names('waste');


        // PENGANGKUTAN
        Route::resource('/pengangkutan', AdminTransportController::class)
            ->parameters([
                'pengangkutan' => 'wasteTransport',
            ])
            ->names('transport');


        // PEMILAHAN SAMPAH
        Route::resource('/pemilahan', AdminSortingController::class)
            ->parameters([
                'pemilahan' => 'wasteSorting',
            ])
            ->names('pemilahan');


        // DAUR ULANG
        Route::resource('/daur-ulang', AdminRecyclingController::class)
            ->parameters([
                'daur-ulang' => 'wasteRecycling',
            ])
            ->names('daur-ulang');


        // LAPORAN OPERASIONAL
        Route::get('/laporan', function () {
            return view('admin.laporan.index');
        })->name('laporan');


        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI PENDAFTARAN PETUGAS
        |--------------------------------------------------------------------------
        */

        // DAFTAR CALON PETUGAS
        Route::get('/pendaftar-petugas', [
            AdminApplicantController::class,
            'index'
        ])->name('applicants.index');


        // DETAIL CALON PETUGAS
        Route::get('/pendaftar-petugas/{applicant}', [
            AdminApplicantController::class,
            'show'
        ])->name('applicants.show');


        // SETUJUI PENDAFTARAN
        Route::patch('/pendaftar-petugas/{applicant}/setujui', [
            AdminApplicantController::class,
            'approve'
        ])->name('applicants.approve');


        // TOLAK PENDAFTARAN
        Route::patch('/pendaftar-petugas/{applicant}/tolak', [
            AdminApplicantController::class,
            'reject'
        ])->name('applicants.reject');


        // HAPUS AKUN PETUGAS (SOFT DELETE)
        Route::delete('/pendaftar-petugas/{applicant}', [
            AdminApplicantController::class,
            'destroy'
        ])->name('applicants.destroy');


        /*
        |--------------------------------------------------------------------------
        | GPS TRACKING ADMIN
        |--------------------------------------------------------------------------
        */

        // HALAMAN GOOGLE MAPS MONITORING
        Route::get('/tracking', function () {
            return view('admin.tracking.index');
        })->name('tracking.index');


        // MENGAMBIL DATA LOKASI TERBARU PETUGAS
        Route::get('/tracking/locations', [
            GpsTrackingController::class,
            'adminLocations'
        ])->name('tracking.locations');

    });


/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
| Hanya Petugas dengan application_status approved.
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:petugas',
    'petugas.approved',
])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // DASHBOARD PETUGAS
        Route::get('/dashboard', function () {
            return view('petugas.dashboard');
        })->name('dashboard');


        // DATA SAMPAH
        Route::resource('/data-sampah', AdminWasteController::class)
            ->parameters([
                'data-sampah' => 'wasteRecord',
            ])
            ->except(['destroy'])
            ->names('waste');


        // PENGANGKUTAN
        Route::get('/pengangkutan', [
            PetugasTransportController::class,
            'index'
        ])->name('transport.index');

        Route::get('/pengangkutan/{wasteTransport}', [
            PetugasTransportController::class,
            'show'
        ])->name('transport.show');

        Route::patch('/pengangkutan/{wasteTransport}/status', [
            PetugasTransportController::class,
            'updateStatus'
        ])->name('transport.status');


        /*
        |--------------------------------------------------------------------------
        | GPS TRACKING PETUGAS
        |--------------------------------------------------------------------------
        */

        // MEMULAI TRACKING
        Route::post('/pengangkutan/{wasteTransport}/tracking/start', [
            GpsTrackingController::class,
            'start'
        ])->name('tracking.start');


        // MENGIRIM KOORDINAT GPS
        Route::post('/pengangkutan/{wasteTransport}/tracking/location', [
            GpsTrackingController::class,
            'updateLocation'
        ])->name('tracking.location');


        // MENGHENTIKAN TRACKING
        Route::post('/pengangkutan/{wasteTransport}/tracking/stop', [
            GpsTrackingController::class,
            'stop'
        ])->name('tracking.stop');


        // PEMILAHAN SAMPAH
        Route::resource('/pemilahan', PetugasSortingController::class)
            ->parameters([
                'pemilahan' => 'wasteSorting',
            ])
            ->only([
                'index',
                'create',
                'store',
                'show'
            ])
            ->names('pemilahan');


        // DAUR ULANG
        Route::resource('/daur-ulang', PetugasRecyclingController::class)
            ->parameters([
                'daur-ulang' => 'wasteRecycling',
            ])
            ->only([
                'index',
                'create',
                'store',
                'show'
            ])
            ->names('daur-ulang');


        // LAPORAN OPERASIONAL
        Route::get('/laporan', function () {
            return view('petugas.laporan.index');
        })->name('laporan');

    });
