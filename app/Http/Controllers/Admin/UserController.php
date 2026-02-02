<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(): View
    {
        $users = User::paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Map role name to role_id
        if (!empty($validated['role'])) {
            $validated['role_id'] = \App\Models\Role::where('name', $validated['role'])->value('id');
            unset($validated['role']);
        }

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        // Map role name to role_id
        if (!empty($validated['role'])) {
            $validated['role_id'] = \App\Models\Role::where('name', $validated['role'])->value('id');
            unset($validated['role']);
        }

        // If password is not provided, remove it from the update
        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = bcrypt($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Display the admin dashboard.
     */
    public function dashboard(): View
    {
        $totalUsers = User::count();
        $adminId = \App\Models\Role::where('name', 'admin')->value('id');
        $studentId = \App\Models\Role::where('name', 'student')->value('id');

        $adminCount = User::where('role_id', $adminId)->count();
        $userCount = User::where('role_id', $studentId)->count();

        return view('admin.dashboard', compact('totalUsers', 'adminCount', 'userCount'));
    }
}
