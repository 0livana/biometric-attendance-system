<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceSession;
use App\Models\CourseOffering;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceSessionController extends Controller
{
    private function isSuperAdmin(Request $request): bool
    {
        return $request->user()->hasRole('super-admin');
    }

    private function assignedOfferingsQuery(Request $request)
    {
        $query = CourseOffering::query();

        if (! $this->isSuperAdmin($request)) {
            $lecturerProfile = $request->user()->lecturerProfile;

            if (! $lecturerProfile) {
                return $query->whereRaw('1 = 0');
            }

            $query->whereHas('lecturers', function ($q) use ($lecturerProfile) {
                $q->where('lecturer_profiles.id', $lecturerProfile->id);
            });
        }

        return $query;
    }

    public function index(Request $request)
    {
        $query = AttendanceSession::with([
            'courseOffering.course',
            'courseOffering.semester.academicSession',
            'creator',
        ]);

        if (! $this->isSuperAdmin($request)) {
            $lecturerProfile = $request->user()->lecturerProfile;

            if (! $lecturerProfile) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereHas('courseOffering.lecturers', function ($q) use ($lecturerProfile) {
                    $q->where('lecturer_profiles.id', $lecturerProfile->id);
                });
            }
        }

        $sessions = $query
            ->when($request->search, function ($q, $search) {
                $q->where(function ($searchQuery) use ($search) {
                    $searchQuery->where('title', 'like', "%{$search}%")
                        ->orWhereHas('courseOffering.course', function ($course) use ($search) {
                            $course->where('code', 'like', "%{$search}%")
                                ->orWhere('title', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->status, fn ($q, $status) =>
                $q->where('status', $status))
            ->orderByDesc('session_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.attendance-sessions.index', compact('sessions'));
    }

    public function create(Request $request)
    {
        $offerings = $this->assignedOfferingsQuery($request)
            ->with(['course', 'semester.academicSession', 'programmes'])
            ->whereIn('status', ['planned', 'active'])
            ->whereHas('semester', function ($q) {
                $q->whereIn('status', ['planned', 'active']);
            })
            ->orderByDesc('created_at')
            ->get();

        return view('admin.attendance-sessions.create', compact('offerings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_offering_id' => ['required', 'exists:course_offerings,id'],
            'title' => ['required', 'string', 'max:150'],
            'session_date' => ['required', 'date_format:Y-m-d'],
            'scheduled_open_at' => [
                'required',
                'date_format:Y-m-d\TH:i',
            ],
            'scheduled_close_at' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'after:scheduled_open_at',
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $offering = $this->assignedOfferingsQuery($request)
            ->with('semester')
            ->findOrFail($validated['course_offering_id']);

        if (! in_array($offering->status, ['planned', 'active'], true)) {
            throw ValidationException::withMessages([
                'course_offering_id' => 'This course offering is not available for attendance sessions.',
            ]);
        }

        if (! in_array($offering->semester->status, ['planned', 'active'], true)) {
            throw ValidationException::withMessages([
                'course_offering_id' => 'The semester is not available for attendance sessions.',
            ]);
        }

        $openAt = now()->parse($validated['scheduled_open_at']);
        $closeAt = now()->parse($validated['scheduled_close_at']);
        $sessionDate = $validated['session_date'];

        if (
            $openAt->toDateString() !== $sessionDate ||
            $closeAt->toDateString() !== $sessionDate
        ) {
            throw ValidationException::withMessages([
                'scheduled_open_at' => 'The opening and closing times must fall on the selected session date.',
            ]);
        }

        if (
            $sessionDate < $offering->semester->start_date->toDateString() ||
            $sessionDate > $offering->semester->end_date->toDateString()
        ) {
            throw ValidationException::withMessages([
                'session_date' => 'The attendance date must fall within the semester dates.',
            ]);
        }

        if ($closeAt->isPast()) {
            throw ValidationException::withMessages([
                'scheduled_close_at' => 'The closing time must be in the future when creating a session.',
            ]);
        }

        $session = AttendanceSession::create([
            'course_offering_id' => $offering->id,
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'session_date' => $sessionDate,
            'scheduled_open_at' => $openAt,
            'scheduled_close_at' => $closeAt,
            'status' => 'scheduled',
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('admin.attendance-sessions.show', $session)
            ->with('success', 'Attendance session scheduled successfully.');
    }

    public function show(Request $request, AttendanceSession $attendanceSession)
    {
        $this->authoriseSession($request, $attendanceSession);

        $attendanceSession->load([
            'courseOffering.course',
            'courseOffering.semester.academicSession',
            'courseOffering.programmes',
            'creator',
            'attendanceRecords.student.user',
        ]);

        $eligibleCount = DB::table('course_registrations')
            ->join('student_profiles', 'student_profiles.id', '=', 'course_registrations.student_profile_id')
            ->where('course_registrations.course_offering_id', $attendanceSession->course_offering_id)
            ->where('course_registrations.status', 'registered')
            ->where('student_profiles.status', 'active')
            ->count();

        $presentCount = $attendanceSession->attendanceRecords()
            ->where('status', 'present')
            ->count();

        $attendanceSession->setAttribute('eligible_count', $eligibleCount);
        $attendanceSession->setAttribute('present_count', $presentCount);

        return view('admin.attendance-sessions.show', compact('attendanceSession'));
    }

    public function cancel(Request $request, AttendanceSession $attendanceSession)
    {
        $this->authoriseSession($request, $attendanceSession);

        if ($attendanceSession->status === 'cancelled') {
            return back()->with('success', 'This session is already cancelled.');
        }

        if ($attendanceSession->attendanceRecords()->exists()) {
            throw ValidationException::withMessages([
                'session' => 'A session with attendance records cannot be cancelled through this action. Use the authorised review process.',
            ]);
        }

        if ($attendanceSession->status === 'closed') {
            throw ValidationException::withMessages([
                'session' => 'A closed session cannot be cancelled.',
            ]);
        }

        $attendanceSession->update([
            'status' => 'cancelled',
            'closed_at' => now(),
        ]);

        return redirect()
            ->route('admin.attendance-sessions.index')
            ->with('success', 'Attendance session cancelled.');
    }

    private function authoriseSession(
        Request $request,
        AttendanceSession $attendanceSession
    ): void {
        if ($this->isSuperAdmin($request)) {
            return;
        }

        $lecturerProfile = $request->user()->lecturerProfile;

        if (
            ! $lecturerProfile ||
            ! $attendanceSession->courseOffering()
                ->whereHas('lecturers', function ($q) use ($lecturerProfile) {
                    $q->where('lecturer_profiles.id', $lecturerProfile->id);
                })
                ->exists()
        ) {
            abort(403, 'You are not assigned to this course offering.');
        }
    }
}
