<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Programme;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgrammeController extends Controller
{
    public function index(Request $request)
    {
        $programmes = Programme::with('department.faculty')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhereHas('department', function ($department) use ($search) {
                          $department->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.institution.programmes.index', compact('programmes'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)
            ->with('faculty')
            ->orderBy('name')
            ->get();

        return view('admin.institution.programmes.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:180'],
            'code' => ['required', 'string', 'max:40'],
            'award_type' => ['nullable', 'string', 'max:50'],
            'duration_years' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $exists = Programme::where('department_id', $validated['department_id'])
            ->where('code', $validated['code'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'code' => 'This programme code already exists in the selected department.',
                ]);
        }

        Programme::create($validated);

        return redirect()
            ->route('admin.programmes.index')
            ->with('success', 'Programme created successfully.');
    }

    public function edit(Programme $programme)
    {
        $departments = Department::with('faculty')
            ->where('is_active', true)
            ->orWhere('id', $programme->department_id)
            ->orderBy('name')
            ->get();

        return view(
            'admin.institution.programmes.edit',
            compact('programme', 'departments')
        );
    }

    public function update(Request $request, Programme $programme)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:180'],
            'code' => ['required', 'string', 'max:40'],
            'award_type' => ['nullable', 'string', 'max:50'],
            'duration_years' => ['nullable', 'integer', 'min:1', 'max:10'],
            'is_active' => ['required', 'boolean'],
        ]);

        $exists = Programme::where('department_id', $validated['department_id'])
            ->where('code', $validated['code'])
            ->where('id', '!=', $programme->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'code' => 'This programme code already exists in the selected department.',
                ]);
        }

        $programme->update($validated);

        return redirect()
            ->route('admin.programmes.index')
            ->with('success', 'Programme updated successfully.');
    }
}