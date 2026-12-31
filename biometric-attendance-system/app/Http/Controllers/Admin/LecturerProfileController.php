<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\LecturerProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LecturerProfileController extends Controller
{
    public function index(Request $request)
    {
        $lecturers = LecturerProfile::with(['user', 'department'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('staff_number', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })
            ->when($request->department_id, fn ($q, $id) =>
                $q->where('department_id', $id))
            ->when($request->status, fn ($q, $status) =>
                $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();

        return view('admin.lecturers.index', compact(
            'lecturers',
            'departments'
        ));
    }

    public function create()
    {
        $users = User::whereDoesntHave('lecturerProfile')
            ->whereHas('roles', fn ($q) => $q->where('slug', 'lecturer'))
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.lecturers.create', compact(
            'users',
            'departments'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id', 'unique:lecturer_profiles,user_id'],
            'staff_number' => ['required', 'string', 'max:50', 'unique:lecturer_profiles,staff_number'],
            'department_id' => ['required', 'exists:departments,id'],
            'designation' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $user = User::with('roles')->findOrFail($validated['user_id']);
        $department = Department::findOrFail($validated['department_id']);

        if (! $user->is_active || ! $user->hasRole('lecturer')) {
            return back()->withInput()->withErrors([
                'user_id' => 'Select an active user with the Lecturer role.',
            ]);
        }

        if (! $department->is_active) {
            return back()->withInput()->withErrors([
                'department_id' => 'Select an active department.',
            ]);
        }

        LecturerProfile::create($validated);

        return redirect()
            ->route('admin.lecturers.index')
            ->with('success', 'Lecturer profile created successfully.');
    }

    public function edit(LecturerProfile $lecturer)
    {
        $departments = Department::where('is_active', true)
            ->orWhere('id', $lecturer->department_id)
            ->orderBy('name')
            ->get();

        return view('admin.lecturers.edit', compact(
            'lecturer',
            'departments'
        ));
    }

    public function update(Request $request, LecturerProfile $lecturer)
    {
        $validated = $request->validate([
            'staff_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('lecturer_profiles', 'staff_number')
                    ->ignore($lecturer->id),
            ],
            'department_id' => ['required', 'exists:departments,id'],
            'designation' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $department = Department::findOrFail($validated['department_id']);

        if (! $department->is_active && $department->id !== $lecturer->department_id) {
            return back()->withInput()->withErrors([
                'department_id' => 'Select an active department.',
            ]);
        }

        $lecturer->update($validated);

        return redirect()
            ->route('admin.lecturers.index')
            ->with('success', 'Lecturer profile updated successfully.');
    }
}
