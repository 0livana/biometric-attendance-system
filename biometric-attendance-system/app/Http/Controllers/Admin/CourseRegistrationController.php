<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseOffering;
use App\Models\CourseRegistration;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CourseRegistrationController extends Controller
{
    public function index(Request $request)
    {
        $registrations = CourseRegistration::with([
                'student.user',
                'student.programme',
                'courseOffering.course',
                'courseOffering.semester.academicSession',
            ])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('student', function ($student) use ($search) {
                    $student->where('matric_number', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($user) use ($search) {
                            $user->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->course_offering_id, fn ($q, $id) =>
                $q->where('course_offering_id', $id))
            ->when($request->status, fn ($q, $status) =>
                $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $offerings = CourseOffering::with(['course', 'semester.academicSession'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.registrations.index', compact(
            'registrations',
            'offerings'
        ));
    }

    public function create()
    {
        $students = StudentProfile::with('user', 'programme')
            ->where('status', 'active')
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->orderBy('matric_number')
            ->get();

        $offerings = CourseOffering::with([
                'course',
                'semester.academicSession',
                'programmes',
            ])
            ->whereIn('status', ['planned', 'active'])
            ->whereHas('semester', function ($query) {
                $query->where('status', '!=', 'closed');
            })
            ->orderByDesc('created_at')
            ->get();

        return view('admin.registrations.create', compact(
            'students',
            'offerings'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_profile_id' => [
                'required',
                'exists:student_profiles,id',
            ],
            'course_offering_id' => [
                'required',
                'exists:course_offerings,id',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $student = StudentProfile::with('user', 'programme')
                ->whereKey($validated['student_profile_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $offering = CourseOffering::with('programmes', 'semester')
                ->whereKey($validated['course_offering_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $student->status !== 'active' ||
                ! $student->user->is_active
            ) {
                throw ValidationException::withMessages([
                    'student_profile_id' => 'This student account or profile is inactive.',
                ]);
            }

            if (! in_array($offering->status, ['planned', 'active'], true)) {
                throw ValidationException::withMessages([
                    'course_offering_id' => 'This course offering is not available for registration.',
                ]);
            }

            if ($offering->semester->status === 'closed') {
                throw ValidationException::withMessages([
                    'course_offering_id' => 'Registration is not allowed for a closed semester.',
                ]);
            }

            $eligible = $offering->programmes
                ->contains('id', $student->programme_id);

            if (! $eligible) {
                throw ValidationException::withMessages([
                    'course_offering_id' => 'The student programme is not eligible for this course offering.',
                ]);
            }

            $registration = CourseRegistration::where(
                'student_profile_id',
                $student->id
            )
                ->where('course_offering_id', $offering->id)
                ->lockForUpdate()
                ->first();

            if ($registration && $registration->status === 'registered') {
                throw ValidationException::withMessages([
                    'course_offering_id' => 'The student is already registered for this course.',
                ]);
            }

            $registeredCount = CourseRegistration::where(
                'course_offering_id',
                $offering->id
            )
                ->where('status', 'registered')
                ->count();

            if (
                $offering->capacity !== null &&
                $registeredCount >= $offering->capacity
            ) {
                throw ValidationException::withMessages([
                    'course_offering_id' => 'This course offering has reached its registration capacity.',
                ]);
            }

            if ($registration) {
                $registration->update([
                    'status' => 'registered',
                    'registered_at' => now(),
                ]);
            } else {
                CourseRegistration::create([
                    'student_profile_id' => $student->id,
                    'course_offering_id' => $offering->id,
                    'registered_at' => now(),
                    'status' => 'registered',
                ]);
            }
        }, 3);

        return redirect()
            ->route('admin.registrations.index')
            ->with('success', 'Student course registration completed successfully.');
    }

    public function updateStatus(Request $request, CourseRegistration $registration)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['registered', 'dropped', 'completed']),
            ],
        ]);

        DB::transaction(function () use ($validated, $registration) {
            $registration = CourseRegistration::whereKey($registration->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $validated['status'] === 'registered' &&
                $registration->status !== 'registered'
            ) {
                $offering = CourseOffering::whereKey(
                    $registration->course_offering_id
                )->lockForUpdate()->firstOrFail();

                if (! in_array($offering->status, ['planned', 'active'], true)) {
                    throw ValidationException::withMessages([
                        'status' => 'This offering is no longer open for registration.',
                    ]);
                }

                if ($offering->capacity !== null) {
                    $count = CourseRegistration::where(
                        'course_offering_id',
                        $offering->id
                    )->where('status', 'registered')->count();

                    if ($count >= $offering->capacity) {
                        throw ValidationException::withMessages([
                            'status' => 'The course offering has reached capacity.',
                        ]);
                    }
                }
            }

            $registration->update([
                'status' => $validated['status'],
                'registered_at' => $validated['status'] === 'registered'
                    ? now()
                    : $registration->registered_at,
            ]);
        }, 3);

        return back()->with('success', 'Course registration status updated.');
    }
}
