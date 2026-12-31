<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicLevel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AcademicLevelController extends Controller
{
    public function index()
    {
        $levels = AcademicLevel::orderBy('sequence')
            ->paginate(20);

        return view('admin.institution.levels.index', compact('levels'));
    }

    public function create()
    {
        return view('admin.institution.levels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:30', 'unique:academic_levels,code'],
            'sequence' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        AcademicLevel::create($validated);

        return redirect()
            ->route('admin.levels.index')
            ->with('success', 'Academic level created successfully.');
    }

    public function edit(AcademicLevel $level)
    {
        return view('admin.institution.levels.edit', compact('level'));
    }

    public function update(Request $request, AcademicLevel $level)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('academic_levels', 'code')->ignore($level->id),
            ],
            'sequence' => ['required', 'integer', 'min:1', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $level->update($validated);

        return redirect()
            ->route('admin.levels.index')
            ->with('success', 'Academic level updated successfully.');
    }
}