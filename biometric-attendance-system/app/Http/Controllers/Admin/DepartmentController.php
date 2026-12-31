<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $departments = Department::with('faculty')
            ->withCount('programmes')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhereHas('faculty', function ($faculty) use ($search) {
                          $faculty->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.institution.departments.index', compact('departments'));
    }

    public function create()
    {
        $faculties = Faculty::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.institution.departments.create', compact('faculties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'faculty_id' => ['required', 'exists:faculties,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
        ]);

        $exists = Department::where('faculty_id', $validated['faculty_id'])
            ->where('code', $validated['code'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'code' => 'This department code already exists in the selected faculty.',
                ]);
        }

        Department::create($validated);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function edit(Department $department)
    {
        $faculties = Faculty::where('is_active', true)
            ->orWhere('id', $department->faculty_id)
            ->orderBy('name')
            ->get();

        return view(
            'admin.institution.departments.edit',
            compact('department', 'faculties')
        );
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'faculty_id' => ['required', 'exists:faculties,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $exists = Department::where('faculty_id', $validated['faculty_id'])
            ->where('code', $validated['code'])
            ->where('id', '!=', $department->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'code' => 'This department code already exists in the selected faculty.',
                ]);
        }

        $department->update($validated);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department updated successfully.');
    }
}