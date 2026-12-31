<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Department;
use App\Models\AcademicLevel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::with(['department', 'academicLevel'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($request->department_id, function ($query, $id) {
                $query->where('department_id', $id);
            })
            ->when($request->academic_level_id, function ($query, $id) {
                $query->where('academic_level_id', $id);
            })
            ->when($request->status !== null && $request->status !== '', function ($query) use ($request) {
                $query->where('is_active', $request->status === 'active');
            })
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();
        $levels = AcademicLevel::orderBy('sequence')->get();

        return view('admin.courses.index', compact(
            'courses',
            'departments',
            'levels'
        ));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        $levels = AcademicLevel::where('is_active', true)
            ->orderBy('sequence')
            ->get();

        return view('admin.courses.create', compact(
            'departments',
            'levels'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => [
                'required',
                'exists:departments,id',
            ],
            'academic_level_id' => [
                'required',
                'exists:academic_levels,id',
            ],
            'title' => ['required', 'string', 'max:180'],
            'code' => ['required', 'string', 'max:30', 'unique:courses,code'],
            'credit_units' => ['required', 'integer', 'min:1', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $department = Department::findOrFail($validated['department_id']);
        $level = AcademicLevel::findOrFail($validated['academic_level_id']);

        if (! $department->is_active || ! $level->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'department_id' => 'Select an active department and academic level.',
                ]);
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        Course::create($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        $departments = Department::where('is_active', true)
            ->orWhere('id', $course->department_id)
            ->orderBy('name')
            ->get();

        $levels = AcademicLevel::where('is_active', true)
            ->orWhere('id', $course->academic_level_id)
            ->orderBy('sequence')
            ->get();

        return view('admin.courses.edit', compact(
            'course',
            'departments',
            'levels'
        ));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'academic_level_id' => ['required', 'exists:academic_levels,id'],
            'title' => ['required', 'string', 'max:180'],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('courses', 'code')->ignore($course->id),
            ],
            'credit_units' => ['required', 'integer', 'min:1', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $department = Department::findOrFail($validated['department_id']);
        $level = AcademicLevel::findOrFail($validated['academic_level_id']);

        if (! $department->is_active || ! $level->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'department_id' => 'Select an active department and academic level.',
                ]);
        }

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course updated successfully.');
    }
}
