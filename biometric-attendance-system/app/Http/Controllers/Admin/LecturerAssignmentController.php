<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseOffering;
use App\Models\LecturerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LecturerAssignmentController extends Controller
{
    public function index()
    {
        $offerings = CourseOffering::with([
                'course',
                'semester.academicSession',
                'department',
                'lecturers.user',
            ])
            ->latest()
            ->paginate(15);

        return view('admin.lecturer-assignments.index', compact('offerings'));
    }

    public function create()
    {
        $offerings = CourseOffering::with([
                'course',
                'semester.academicSession',
            ])
            ->whereIn('status', ['planned', 'active'])
            ->orderByDesc('created_at')
            ->get();

        $lecturers = LecturerProfile::with(['user', 'department'])
            ->where('status', 'active')
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->orderBy('staff_number')
            ->get();

        return view('admin.lecturer-assignments.create', compact(
            'offerings',
            'lecturers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_offering_id' => [
                'required',
                'exists:course_offerings,id',
            ],
            'lecturer_profile_ids' => [
                'required',
                'array',
                'min:1',
            ],
            'lecturer_profile_ids.*' => [
                'integer',
                'distinct',
                'exists:lecturer_profiles,id',
            ],
        ]);

        $offering = CourseOffering::findOrFail(
            $validated['course_offering_id']
        );

        if (! in_array($offering->status, ['planned', 'active'], true)) {
            return back()->withInput()->withErrors([
                'course_offering_id' => 'This course offering is not available for assignment.',
            ]);
        }

        $lecturers = LecturerProfile::with('user')
            ->whereIn('id', $validated['lecturer_profile_ids'])
            ->where('status', 'active')
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->get();

        if ($lecturers->count() !== count($validated['lecturer_profile_ids'])) {
            return back()->withInput()->withErrors([
                'lecturer_profile_ids' => 'One or more selected lecturers are inactive.',
            ]);
        }

        DB::transaction(function () use ($offering, $lecturers, $request) {
            $offering->lecturers()->syncWithoutDetaching(
                $lecturers->mapWithKeys(fn ($lecturer) => [
                    $lecturer->id => [
                        'assigned_by' => $request->user()->id,
                    ],
                ])->all()
            );
        });

        return redirect()
            ->route('admin.lecturer-assignments.index')
            ->with('success', 'Lecturer assignment completed successfully.');
    }

    public function destroy(CourseOffering $offering, LecturerProfile $lecturer)
    {
        $assigned = $offering->lecturers()
            ->where('lecturer_profiles.id', $lecturer->id)
            ->exists();

        if (! $assigned) {
            throw ValidationException::withMessages([
                'lecturer' => 'This lecturer is not assigned to the selected course offering.',
            ]);
        }

        $offering->lecturers()->detach($lecturer->id);

        return back()->with('success', 'Lecturer removed from course offering.');
    }
}
