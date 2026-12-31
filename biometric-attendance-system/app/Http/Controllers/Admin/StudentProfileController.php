<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicLevel;
use App\Models\Programme;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class StudentProfileController extends Controller
{
    public function index(Request $request)
    {
        $students = StudentProfile::with([
                'user',
                'programme.department',
                'academicLevel',
            ])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('matric_number', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })
            ->when($request->programme_id, fn ($q, $id) =>
                $q->where('programme_id', $id))
            ->when($request->status, fn ($q, $status) =>
                $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $programmes = Programme::orderBy('name')->get();

        return view('admin.students.index', compact(
            'students',
            'programmes'
        ));
    }

    public function create()
    {
        $users = User::whereDoesntHave('studentProfile')
            ->whereHas('roles', fn ($q) => $q->where('slug', 'student'))
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $programmes = Programme::where('is_active', true)
            ->orderBy('name')
            ->get();

        $levels = AcademicLevel::where('is_active', true)
            ->orderBy('sequence')
            ->get();

        return view('admin.students.create', compact(
            'users',
            'programmes',
            'levels'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'exists:users,id',
                Rule::unique('student_profiles', 'user_id'),
            ],
            'matric_number' => [
                'required',
                'string',
                'max:50',
                'unique:student_profiles,matric_number',
            ],
            'programme_id' => ['required', 'exists:programmes,id'],
            'academic_level_id' => ['required', 'exists:academic_levels,id'],
            'admission_year' => [
                'required',
                'integer',
                'min:2000',
                'max:' . (now()->year + 1),
            ],
            'status' => ['required', Rule::in(['active', 'suspended', 'graduated'])],
        ]);

        $user = User::with('roles')->findOrFail($validated['user_id']);
        $programme = Programme::findOrFail($validated['programme_id']);
        $level = AcademicLevel::findOrFail($validated['academic_level_id']);

        if (! $user->is_active || ! $user->hasRole('student')) {
            return back()->withInput()->withErrors([
                'user_id' => 'Select an active user with the Student role.',
            ]);
        }

        if (! $programme->is_active || ! $level->is_active) {
            return back()->withInput()->withErrors([
                'programme_id' => 'Select an active programme and academic level.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            StudentProfile::create($validated);
        });

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student profile created successfully.');
    }

    public function edit(StudentProfile $student)
    {
        $programmes = Programme::where('is_active', true)
            ->orWhere('id', $student->programme_id)
            ->orderBy('name')
            ->get();

        $levels = AcademicLevel::where('is_active', true)
            ->orWhere('id', $student->academic_level_id)
            ->orderBy('sequence')
            ->get();

        return view('admin.students.edit', compact(
            'student',
            'programmes',
            'levels'
        ));
    }

    public function update(Request $request, StudentProfile $student)
    {
        $validated = $request->validate([
            'matric_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('student_profiles', 'matric_number')
                    ->ignore($student->id),
            ],
            'programme_id' => ['required', 'exists:programmes,id'],
            'academic_level_id' => ['required', 'exists:academic_levels,id'],
            'admission_year' => [
                'required',
                'integer',
                'min:2000',
                'max:' . (now()->year + 1),
            ],
            'status' => ['required', Rule::in(['active', 'suspended', 'graduated'])],
        ]);

        $programme = Programme::findOrFail($validated['programme_id']);
        $level = AcademicLevel::findOrFail($validated['academic_level_id']);

        if (
            (! $programme->is_active && $programme->id !== $student->programme_id) ||
            (! $level->is_active && $level->id !== $student->academic_level_id)
        ) {
            return back()->withInput()->withErrors([
                'programme_id' => 'Select an active programme and academic level.',
            ]);
        }

        $student->update($validated);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student profile updated successfully.');
    }
}
