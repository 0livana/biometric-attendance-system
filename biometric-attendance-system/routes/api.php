<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AttendanceDeviceApiController;

Route::prefix('v1')->middleware([
    'device.auth',
    'throttle:60,1',
])->group(function () {
    Route::post('/device/heartbeat', [
        AttendanceDeviceApiController::class,
        'heartbeat',
    ]);
});