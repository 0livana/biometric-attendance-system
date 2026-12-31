<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SemesterController extends Controller
{
    private const SEMESTER_NAMES = [
        'First Semester',
        'Second Semester',
    ];

    public function index(Request $request)
    {
        $semesters = Semester::with('academicSession')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->academic_session_id, function ($query, $id) {
                $query->where('academic_session_id', $id);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        $sessions = AcademicSession::orderByDesc('start_date')->get();

        return view('admin.semesters.index', compact(
            'semesters',
            'sessions'
        ));
    }

    public function create()
    {
        $sessions = AcademicSession::orderByDesc('start_date')->get();

        return view('admin.semesters.create', compact('sessions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_session_id' => [
                'required',
                'exists:academic_sessions,id',
            ],
            'name' => [
                'required',
                Rule::in(self::SEMESTER_NAMES),
                Rule::unique('semesters', 'name')
                    ->where('academic_session_id', $request->academic_session_id),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $session = AcademicSession::findOrFail(
            $validated['academic_session_id']
        );

        if (
            $validated['start_date'] < $session->start_date->format('Y-m-d') ||
            $validated['end_date'] > $session->end_date->format('Y-m-d')
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_date' => 'Semester dates must fall within the selected academic session.',
                ]);
        }

        $overlappingSemester = Semester::where(
            'academic_session_id',
            $session->id
        )
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($overlappingSemester) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_date' => 'The semester dates overlap with another semester in this academic session.',
                ]);
        }

        $today = now()->toDateString();

        $validated['status'] = match (true) {
            $validated['end_date'] < $today => 'closed',
            $validated['start_date'] <= $today => 'active',
            default => 'planned',
        };

        Semester::create($validated);

        return redirect()
            ->route('admin.semesters.index')
            ->with('success', 'Semester created successfully.');
    }

    public function edit(Semester $semester)
    {
        $sessions = AcademicSession::orderByDesc('start_date')->get();

        return view('admin.semesters.edit', compact(
            'semester',
            'sessions'
        ));
    }

    public function update(Request $request, Semester $semester)
    {
        $validated = $request->validate([
            'academic_session_id' => [
                'required',
                'exists:academic_sessions,id',
            ],
            'name' => [
                'required',
                Rule::in(self::SEMESTER_NAMES),
                Rule::unique('semesters', 'name')
                    ->where('academic_session_id', $request->academic_session_id)
                    ->ignore($semester->id),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $session = AcademicSession::findOrFail(
            $validated['academic_session_id']
        );

        if (
            $validated['start_date'] < $session->start_date->format('Y-m-d') ||
            $validated['end_date'] > $session->end_date->format('Y-m-d')
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_date' => 'Semester dates must fall within the selected academic session.',
                ]);
        }

        $overlappingSemester = Semester::where(
            'academic_session_id',
            $session->id
        )
            ->where('id', '!=', $semester->id)
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($overlappingSemester) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_date' => 'The semester dates overlap with another semester in this academic session.',
                ]);
        }

        $today = now()->toDateString();

        $validated['status'] = match (true) {
            $validated['end_date'] < $today => 'closed',
            $validated['start_date'] <= $today => 'active',
            default => 'planned',
        };

        $semester->update($validated);

        return redirect()
            ->route('admin.semesters.index')
            ->with('success', 'Semester updated successfully.');
    }
}
