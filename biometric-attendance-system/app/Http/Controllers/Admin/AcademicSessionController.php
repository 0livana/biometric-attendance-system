<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AcademicSessionController extends Controller
{
    public function index(Request $request)
    {
        $sessions = AcademicSession::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->withCount('semesters')
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.academic-sessions.index', compact('sessions'));
    }

    public function create()
    {
        return view('admin.academic-sessions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:20', 'unique:academic_sessions,name'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['planned', 'active', 'closed'])],
        ]);

        if ($validated['status'] === 'active') {
            $alreadyActive = AcademicSession::where('status', 'active')->exists();

            if ($alreadyActive) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'status' => 'Another academic session is already active. Close it before activating a new session.',
                    ]);
            }
        }

        AcademicSession::create($validated);

        return redirect()
            ->route('admin.academic-sessions.index')
            ->with('success', 'Academic session created successfully.');
    }

    public function edit(AcademicSession $academicSession)
    {
        return view('admin.academic-sessions.edit', compact('academicSession'));
    }

    public function update(Request $request, AcademicSession $academicSession)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:20',
                Rule::unique('academic_sessions', 'name')->ignore($academicSession->id),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['planned', 'active', 'closed'])],
        ]);

        $hasActiveSession = AcademicSession::where('status', 'active')
            ->where('id', '!=', $academicSession->id)
            ->exists();

        if ($validated['status'] === 'active' && $hasActiveSession) {
            return back()
                ->withInput()
                ->withErrors([
                    'status' => 'Another academic session is already active.',
                ]);
        }

        $academicSession->update($validated);

        return redirect()
            ->route('admin.academic-sessions.index')
            ->with('success', 'Academic session updated successfully.');
    }
}
