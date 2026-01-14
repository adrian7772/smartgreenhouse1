<?php
// routes/api.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DummyController;

/*
|--------------------------------------------------------------------------
| API Routes (hanya dummy sementara)
|--------------------------------------------------------------------------
*/

Route::prefix('dummy')->group(function () {
    Route::get('/reading',    [DummyController::class, 'reading']);     // ?sensor=suhu|humidity|kelembapan|cahaya
    Route::get('/timeseries', [DummyController::class, 'timeseries']);  // ?sensor=...&points=24
});
