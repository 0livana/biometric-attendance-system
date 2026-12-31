<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('roles')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->status === 'active', function ($query) {
                $query->where('is_active', true);
            })
            ->when($request->status === 'inactive', function ($query) {
                $query->where('is_active', false);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'role_id' => ['required', 'exists:roles,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        $role = Role::findOrFail($validated['role_id']);

        if (
            $role->slug === 'super-admin'
            && ! $request->user()->hasRole('super-admin')
        ) {
            abort(403, 'You cannot assign the Super Administrator role.');
        }

        DB::transaction(function () use ($validated, $role) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'is_active' => $validated['is_active'],
            ]);

            $user->roles()->sync([$role->id]);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account created successfully.');
    }

    public function show(User $user)
    {
        $user->load('roles');

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role_id' => ['required', 'exists:roles,id'],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ]);

        $role = Role::findOrFail($validated['role_id']);

        $actor = $request->user();

        if (
            $role->slug === 'super-admin'
            && ! $actor->hasRole('super-admin')
        ) {
            abort(403, 'You cannot assign the Super Administrator role.');
        }

        if (
            $user->is($actor)
            && ! (bool) $validated['is_active']
        ) {
            throw ValidationException::withMessages([
                'is_active' => 'You cannot deactivate your own account.',
            ]);
        }

        if (
            $user->hasRole('super-admin')
            && $role->slug !== 'super-admin'
            && $user->is($actor)
        ) {
            throw ValidationException::withMessages([
                'role_id' => 'You cannot remove your own Super Administrator role.',
            ]);
        }

        DB::transaction(function () use ($validated, $user, $role) {
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->is_active = $validated['is_active'];

            if (! empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            $user->roles()->sync([$role->id]);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account updated successfully.');
    }

    public function destroy(User $user, Request $request)
    {
        if ($user->is($request->user())) {
            return back()->withErrors([
                'user' => 'You cannot deactivate your own account.',
            ]);
        }

        if ($user->hasRole('super-admin')) {
            $activeSuperAdmins = User::where('is_active', true)
                ->whereHas('roles', function ($query) {
                    $query->where('slug', 'super-admin');
                })
                ->count();

            if ($activeSuperAdmins <= 1 && $user->is_active) {
                return back()->withErrors([
                    'user' => 'You cannot deactivate the last active Super Administrator.',
                ]);
            }
        }

        $user->update([
            'is_active' => false,
        ]);

        return back()->with('success', 'User account deactivated successfully.');
    }
}