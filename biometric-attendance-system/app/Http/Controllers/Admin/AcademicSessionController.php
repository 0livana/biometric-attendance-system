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
            ->orderByDesc('start_date')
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
            'name' => [
                'required',
                'string',
                'max:20',
                'unique:academic_sessions,name',
            ],
            'start_date' => ['required', 'date'],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],
        ]);

        $overlappingSession = AcademicSession::whereDate(
            'start_date',
            '<=',
            $validated['end_date']
        )
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($overlappingSession) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_date' => 'The dates overlap with another academic session.',
                ]);
        }

        $today = now()->toDateString();

        $validated['status'] = match (true) {
            $validated['end_date'] < $today => 'closed',
            $validated['start_date'] <= $today => 'active',
            default => 'planned',
        };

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
                Rule::unique('academic_sessions', 'name')
                    ->ignore($academicSession->id),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],
        ]);

        $overlappingSession = AcademicSession::where(
            'id',
            '!=',
            $academicSession->id
        )
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($overlappingSession) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_date' => 'The dates overlap with another academic session.',
                ]);
        }

        // Do not allow date changes that invalidate existing semesters.
        $hasOutOfRangeSemesters = $academicSession->semesters()
            ->where(function ($query) use ($validated) {
                $query->whereDate('start_date', '<', $validated['start_date'])
                    ->orWhereDate('end_date', '>', $validated['end_date']);
            })
            ->exists();

        if ($hasOutOfRangeSemesters) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_date' => 'The new session dates would exclude one or more existing semesters. Update those semesters first.',
                ]);
        }

        $today = now()->toDateString();

        $validated['status'] = match (true) {
            $validated['end_date'] < $today => 'closed',
            $validated['start_date'] <= $today => 'active',
            default => 'planned',
        };

        $academicSession->update($validated);

        return redirect()
            ->route('admin.academic-sessions.index')
            ->with('success', 'Academic session updated successfully.');
    }
}
