<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceDevice;
use Illuminate\Http\Request;

class AttendanceDeviceApiController extends Controller
{
    public function heartbeat(Request $request)
    {
        /** @var AttendanceDevice $device */
        $device = $request->attributes->get('attendance_device');

        $validated = $request->validate([
            'firmware_version' => ['nullable', 'string', 'max:50'],
            'battery_percentage' => [
                'nullable',
                'integer',
                'between:0,100',
            ],
            'wifi_rssi' => [
                'nullable',
                'integer',
                'between:-120,0',
            ],
        ]);

        $device->update([
            'last_seen_at' => now(),
            'firmware_version' =>
                $validated['firmware_version'] ?? $device->firmware_version,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Device communication verified.',
            'server_time' => now()->toIso8601String(),
            'device' => [
                'uid' => $device->device_uid,
                'status' => $device->status,
            ],
            'telemetry' => [
                'battery_percentage' =>
                    $validated['battery_percentage'] ?? null,
                'wifi_rssi' => $validated['wifi_rssi'] ?? null,
            ],
        ]);
    }
}
