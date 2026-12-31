<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SemesterController extends Controller
{
    public function index(Request $request)
    {
        $semesters = Semester::with('academicSession')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
                });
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
            'name' => ['required', 'string', 'max:50'],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('semesters', 'code')
                    ->where('academic_session_id', $request->academic_session_id),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['planned', 'active', 'closed'])],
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

        if ($validated['status'] === 'active') {
            $activeSemesterExists = Semester::where(
                'academic_session_id',
                $session->id
            )->where('status', 'active')->exists();

            if ($activeSemesterExists) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'status' => 'This academic session already has an active semester.',
                    ]);
            }
        }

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
            'name' => ['required', 'string', 'max:50'],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('semesters', 'code')
                    ->where('academic_session_id', $request->academic_session_id)
                    ->ignore($semester->id),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['planned', 'active', 'closed'])],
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

        $activeSemesterExists = Semester::where(
            'academic_session_id',
            $session->id
        )
            ->where('status', 'active')
            ->where('id', '!=', $semester->id)
            ->exists();

        if ($validated['status'] === 'active' && $activeSemesterExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'status' => 'This academic session already has an active semester.',
                ]);
        }

        $semester->update($validated);

        return redirect()
            ->route('admin.semesters.index')
            ->with('success', 'Semester updated successfully.');
    }
}
