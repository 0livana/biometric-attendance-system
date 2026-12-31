<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Department;
use App\Models\Programme;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CourseOfferingController extends Controller
{
    public function index(Request $request)
    {
        $offerings = CourseOffering::with([
                'course',
                'semester.academicSession',
                'department',
                'programmes',
            ])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('course', function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($request->semester_id, function ($query, $id) {
                $query->where('semester_id', $id);
            })
            ->when($request->department_id, function ($query, $id) {
                $query->where('department_id', $id);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $semesters = Semester::with('academicSession')
            ->orderByDesc('start_date')
            ->get();

        $departments = Department::orderBy('name')->get();

        return view('admin.offerings.index', compact(
            'offerings',
            'semesters',
            'departments'
        ));
    }

    public function create()
    {
        $courses = Course::where('is_active', true)
            ->orderBy('code')
            ->get();

        $semesters = Semester::with('academicSession')
            ->where('status', '!=', 'closed')
            ->orderByDesc('start_date')
            ->get();

        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        $programmes = Programme::with('department')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.offerings.create', compact(
            'courses',
            'semesters',
            'departments',
            'programmes'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'section' => ['required', 'string', 'max:30'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'status' => [
                'required',
                Rule::in(['planned', 'active', 'closed']),
            ],
            'programme_ids' => ['required', 'array', 'min:1'],
            'programme_ids.*' => [
                'integer',
                'distinct',
                'exists:programmes,id',
            ],
        ]);

        $course = Course::findOrFail($validated['course_id']);
        $semester = Semester::findOrFail($validated['semester_id']);
        $department = Department::findOrFail($validated['department_id']);

        if (! $course->is_active || ! $department->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'course_id' => 'Select an active course and delivery department.',
                ]);
        }

        if ($semester->status === 'closed') {
            return back()
                ->withInput()
                ->withErrors([
                    'semester_id' => 'You cannot create an offering in a closed semester.',
                ]);
        }

        $activeProgrammes = Programme::whereIn(
            'id',
            $validated['programme_ids']
        )->where('is_active', true)->count();

        if ($activeProgrammes !== count($validated['programme_ids'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'programme_ids' => 'One or more selected programmes are inactive.',
                ]);
        }

        $duplicate = CourseOffering::where('course_id', $course->id)
            ->where('semester_id', $semester->id)
            ->where('section', $validated['section'])
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'section' => 'This course already has that section in the selected semester.',
                ]);
        }

        DB::transaction(function () use ($validated) {
            $offering = CourseOffering::create([
                'course_id' => $validated['course_id'],
                'semester_id' => $validated['semester_id'],
                'department_id' => $validated['department_id'],
                'section' => $validated['section'],
                'capacity' => $validated['capacity'] ?? null,
                'status' => $validated['status'],
            ]);

            $offering->programmes()->sync($validated['programme_ids']);
        });

        return redirect()
            ->route('admin.offerings.index')
            ->with('success', 'Course offering created successfully.');
    }

    public function edit(CourseOffering $offering)
    {
        $offering->load('programmes');

        $courses = Course::where('is_active', true)
            ->orWhere('id', $offering->course_id)
            ->orderBy('code')
            ->get();

        $semesters = Semester::with('academicSession')
            ->where('status', '!=', 'closed')
            ->orWhere('id', $offering->semester_id)
            ->orderByDesc('start_date')
            ->get();

        $departments = Department::where('is_active', true)
            ->orWhere('id', $offering->department_id)
            ->orderBy('name')
            ->get();

        $programmes = Programme::with('department')
            ->where('is_active', true)
            ->orWhereIn('id', $offering->programmes->pluck('id'))
            ->orderBy('name')
            ->get();

        return view('admin.offerings.edit', compact(
            'offering',
            'courses',
            'semesters',
            'departments',
            'programmes'
        ));
    }

    public function update(Request $request, CourseOffering $offering)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'section' => ['required', 'string', 'max:30'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'status' => [
                'required',
                Rule::in(['planned', 'active', 'closed']),
            ],
            'programme_ids' => ['required', 'array', 'min:1'],
            'programme_ids.*' => [
                'integer',
                'distinct',
                'exists:programmes,id',
            ],
        ]);

        $course = Course::findOrFail($validated['course_id']);
        $semester = Semester::findOrFail($validated['semester_id']);
        $department = Department::findOrFail($validated['department_id']);

        if (! $course->is_active || ! $department->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'course_id' => 'Select an active course and delivery department.',
                ]);
        }

        if ($semester->status === 'closed') {
            return back()
                ->withInput()
                ->withErrors([
                    'semester_id' => 'You cannot assign an offering to a closed semester.',
                ]);
        }

        $activeProgrammes = Programme::whereIn(
            'id',
            $validated['programme_ids']
        )->where('is_active', true)->count();

        if ($activeProgrammes !== count($validated['programme_ids'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'programme_ids' => 'One or more selected programmes are inactive.',
                ]);
        }

        $duplicate = CourseOffering::where('course_id', $course->id)
            ->where('semester_id', $semester->id)
            ->where('section', $validated['section'])
            ->where('id', '!=', $offering->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'section' => 'This course already has that section in the selected semester.',
                ]);
        }

        DB::transaction(function () use ($validated, $offering) {
            $offering->update([
                'course_id' => $validated['course_id'],
                'semester_id' => $validated['semester_id'],
                'department_id' => $validated['department_id'],
                'section' => $validated['section'],
                'capacity' => $validated['capacity'] ?? null,
                'status' => $validated['status'],
            ]);

            $offering->programmes()->sync($validated['programme_ids']);
        });

        return redirect()
            ->route('admin.offerings.index')
            ->with('success', 'Course offering updated successfully.');
    }
}
