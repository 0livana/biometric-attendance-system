<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceDevice;
use App\Models\LecturerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AttendanceDeviceController extends Controller
{
    public function index(Request $request)
    {
        $devices = AttendanceDevice::with([
            'assignedLecturer.user',
            'creator',
        ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('device_uid', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.devices.index', compact('devices'));
    }

    public function create()
    {
        $lecturers = LecturerProfile::with('user')
            ->where('status', 'active')
            ->whereHas('user', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('staff_number')
            ->get();

        return view('admin.devices.create', compact('lecturers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'serial_number' => [
                'nullable',
                'string',
                'max:100',
                'unique:attendance_devices,serial_number',
            ],
            'hardware_model' => ['nullable', 'string', 'max:100'],
            'firmware_version' => ['nullable', 'string', 'max:50'],
            'assigned_lecturer_profile_id' => [
                'nullable',
                'exists:lecturer_profiles,id',
            ],
        ]);

        if (!empty($validated['assigned_lecturer_profile_id'])) {
            $lecturer = LecturerProfile::with('user')
                ->findOrFail($validated['assigned_lecturer_profile_id']);

            if (
                $lecturer->status !== 'active' ||
                !$lecturer->user ||
                !$lecturer->user->is_active
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'assigned_lecturer_profile_id' =>
                            'Select an active lecturer.',
                    ]);
            }
        }

        // The plaintext secret is shown only once after creation.
        $secret = Str::random(64);

        $device = AttendanceDevice::create([
            'device_uid' => 'DOU-ESP32-' . Str::upper(Str::random(12)),
            'name' => $validated['name'],
            'serial_number' => $validated['serial_number'] ?? null,
            'hardware_model' => $validated['hardware_model'] ?? null,
            'firmware_version' => $validated['firmware_version'] ?? null,
            'device_secret' => $secret,
            'assigned_lecturer_profile_id' =>
                $validated['assigned_lecturer_profile_id'] ?? null,
            'created_by' => $request->user()->id,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('admin.devices.show', $device)
            ->with('new_device_secret', $secret)
            ->with('success', 'Device registered. Save its secret securely now.');
    }

    public function show(AttendanceDevice $device)
    {
        $device->load([
            'assignedLecturer.user',
            'creator',
        ]);

        return view('admin.devices.show', compact('device'));
    }

    public function edit(AttendanceDevice $device)
    {
        if ($device->status === 'revoked') {
            return back()->withErrors([
                'device' => 'A revoked device cannot be edited.',
            ]);
        }

        $lecturers = LecturerProfile::with('user')
            ->where('status', 'active')
            ->whereHas('user', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('staff_number')
            ->get();

        return view('admin.devices.edit', compact('device', 'lecturers'));
    }

    public function update(Request $request, AttendanceDevice $device)
    {
        if ($device->status === 'revoked') {
            return back()->withErrors([
                'device' => 'A revoked device cannot be edited.',
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'serial_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('attendance_devices', 'serial_number')
                    ->ignore($device->id),
            ],
            'hardware_model' => ['nullable', 'string', 'max:100'],
            'firmware_version' => ['nullable', 'string', 'max:50'],
            'assigned_lecturer_profile_id' => [
                'nullable',
                'exists:lecturer_profiles,id',
            ],
        ]);

        if (!empty($validated['assigned_lecturer_profile_id'])) {
            $lecturer = LecturerProfile::with('user')
                ->findOrFail($validated['assigned_lecturer_profile_id']);

            if (
                $lecturer->status !== 'active' ||
                !$lecturer->user ||
                !$lecturer->user->is_active
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'assigned_lecturer_profile_id' =>
                            'Select an active lecturer.',
                    ]);
            }
        }

        $device->update($validated);

        return redirect()
            ->route('admin.devices.show', $device)
            ->with('success', 'Device details updated.');
    }

    public function activate(AttendanceDevice $device)
    {
        if ($device->status === 'revoked') {
            return back()->withErrors([
                'device' => 'A revoked device cannot be activated.',
            ]);
        }

        $device->update([
            'status' => 'active',
            'activated_at' => $device->activated_at ?? now(),
        ]);

        return back()->with('success', 'Device activated.');
    }

    public function deactivate(AttendanceDevice $device)
    {
        if ($device->status === 'revoked') {
            return back()->withErrors([
                'device' => 'This device has already been revoked.',
            ]);
        }

        $device->update([
            'status' => 'inactive',
        ]);

        return back()->with('success', 'Device deactivated.');
    }

    public function revoke(AttendanceDevice $device)
    {
        if ($device->status === 'revoked') {
            return back()->withErrors([
                'device' => 'This device has already been revoked.',
            ]);
        }

        $device->update([
            'status' => 'revoked',
            'revoked_at' => now(),
        ]);

        return back()->with('success', 'Device credentials have been revoked.');
    }

    public function rotateSecret(AttendanceDevice $device)
    {
        if ($device->status !== 'active') {
            return back()->withErrors([
                'device' => 'Only an active device can have its secret rotated.',
            ]);
        }

        $newSecret = Str::random(64);

        $device->update([
            'device_secret' => $newSecret,
        ]);

        return redirect()
            ->route('admin.devices.show', $device)
            ->with('new_device_secret', $newSecret)
            ->with(
                'success',
                'Device secret rotated. Update the device firmware configuration.'
            );
    }
}
