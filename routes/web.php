<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SensorController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Api\DummyController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Api\ActuatorController;
use App\Http\Controllers\NotificationController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\UserMiddleware;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuditReportController;


Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/suhu', [PageController::class, 'suhu'])->name('suhu');
    Route::get('/cahaya', [PageController::class, 'cahaya'])->name('cahaya');
    Route::get('/kelembapan-tanah', [PageController::class, 'kelembapan'])->name('kelembapan');
    Route::get('/pompa-air', [PageController::class, 'pompa'])->name('pompa');

    Route::view('/activity', 'pages.audit')->name('activity');

    Route::get('/audit', [AuditReportController::class, 'index'])
        ->name('audit')
        ->middleware(AdminMiddleware::class);

    Route::get('/audit/export', [AuditReportController::class, 'export'])
        ->name('audit.export')
        ->middleware(AdminMiddleware::class);

    Route::get('/profil', [ProfileController::class, 'profile'])->name('profile.index');
    Route::get('/pengaturan-akun', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::post('/pengaturan-akun', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard')->middleware(UserMiddleware::class);

    Route::get('/admin/dashboard', [PageController::class, 'dashboard'])
        ->name('admin.dashboard')
        ->middleware(AdminMiddleware::class);

    Route::prefix('api/dummy')->middleware('web')->group(function () {
        Route::get('/summary', [DummyController::class, 'summary']);
        Route::get('/timeseries', [DummyController::class, 'timeseries']);
        Route::get('/reading', [DummyController::class, 'reading']);
        Route::get('/pump-status', [DummyController::class, 'pumpStatus']);

        Route::get('/pump-toggle', [DummyController::class, 'pumpToggle'])
            ->middleware(AdminMiddleware::class);
    });

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::get('/notifications/{id}/go', [NotificationController::class, 'readAndGo'])->name('notifications.go');

    Route::get('/notifications/poll', [NotificationController::class, 'poll'])
    ->name('notifications.poll');
});


Route::get('/api/ping', function () {
    return response()->json(['ok' => true]);
});

Route::get('/api/suhu', [SensorController::class, 'storeSuhu']);
Route::get('/api/humidity', [SensorController::class, 'storeHumidity']);
Route::get('/api/cahaya', [SensorController::class, 'storeCahaya']);
Route::get('/api/kelembapan-tanah', [SensorController::class, 'storeKelembapanTanah']);
Route::get('/api/sensors', [SensorController::class, 'storeBatch']);
Route::get('/api/actuators/states', [\App\Http\Controllers\Api\ActuatorController::class, 'getStates']);



Route::get('/api/reading', [SensorController::class, 'latest']);

Route::get('/api/timeseries', [SensorController::class, 'timeseries']);

Route::get('/api/actuators/state', [ActuatorController::class, 'getState']);

Route::post('/api/actuators/state', [ActuatorController::class, 'setState'])
    ->middleware(['auth', AdminMiddleware::class]);

Route::get('/api/audit/latest', [ActuatorController::class, 'latestAudit'])
    ->middleware('auth');

Route::get('/api/sensor-health', [SensorController::class, 'health']);
