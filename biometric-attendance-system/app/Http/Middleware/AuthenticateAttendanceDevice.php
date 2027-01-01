<?php

namespace App\Http\Middleware;

use App\Models\AttendanceDevice;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class AuthenticateAttendanceDevice
{
    public function handle(Request $request, Closure $next): Response
    {
        $uid = $request->header('X-Device-UID');
        $timestamp = $request->header('X-Timestamp');
        $nonce = $request->header('X-Nonce');
        $signature = $request->header('X-Signature');

        if (!$uid || !$timestamp || !$nonce || !$signature) {
            return response()->json([
                'message' => 'Missing device authentication headers.',
            ], 401);
        }

        if (
            !ctype_digit((string) $timestamp) ||
            !preg_match('/^[A-Za-z0-9_-]{16,100}$/', $nonce) ||
            !preg_match('/^[a-fA-F0-9]{64}$/', $signature)
        ) {
            return response()->json([
                'message' => 'Invalid authentication header format.',
            ], 401);
        }

        $requestTime = (int) $timestamp;

        if (abs(time() - $requestTime) > 300) {
            return response()->json([
                'message' => 'Request timestamp expired.',
            ], 401);
        }

        $device = AttendanceDevice::where('device_uid', $uid)->first();

        if (!$device || $device->status !== 'active') {
            return response()->json([
                'message' => 'Device is not authorised.',
            ], 401);
        }

        $bodyHash = hash('sha256', $request->getContent());

        $canonical = implode("\n", [
            (string) $timestamp,
            $nonce,
            strtoupper($request->method()),
            '/' . ltrim($request->path(), '/'),
            $bodyHash,
        ]);

        $expectedSignature = hash_hmac(
            'sha256',
            $canonical,
            $device->device_secret
        );

        if (!hash_equals($expectedSignature, strtolower($signature))) {
            return response()->json([
                'message' => 'Invalid device signature.',
            ], 401);
        }

        try {
            DB::table('device_api_nonces')->insert([
                'attendance_device_id' => $device->id,
                'nonce' => $nonce,
                'expires_at' => now()->addMinutes(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Throwable $exception) {
            // A duplicate nonce means this request has already been accepted.
            if (str_contains(
                strtolower($exception->getMessage()),
                'duplicate'
            )) {
                return response()->json([
                    'message' => 'Request replay detected.',
                ], 409);
            }

            Log::error('Device nonce storage failed.', [
                'device_id' => $device->id,
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Authentication service temporarily unavailable.',
            ], 503);
        }

        $request->attributes->set('attendance_device', $device);

        return $next($request);
    }
}
