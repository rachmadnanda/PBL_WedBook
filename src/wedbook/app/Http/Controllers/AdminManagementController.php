<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    /**
     * Display a listing of admins
     */
    public function index()
    {
        $admins = User::where('role', 'admin')
            ->where('email', '!=', 'superadmin@gmail.com')
            ->with('events')
            ->latest()
            ->paginate(15);

        return view('superadmin.admins.index', compact('admins'));
    }

    /**
     * Show the form for creating a new admin
     */
    public function create()
    {
        return view('superadmin.admins.create');
    }

    /**
     * Store a newly created admin in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        return redirect()->route('superadmin.admins.index')
            ->with('success', "Admin '{$validated['name']}' created successfully!");
    }

    /**
     * Show the form for editing the specified admin
     */
    public function edit(User $admin)
    {
        if ($admin->role !== 'admin' || $admin->email === 'superadmin@gmail.com') {
            abort(404);
        }

        return view('superadmin.admins.edit', compact('admin'));
    }

    /**
     * Update the specified admin in storage
     */
    public function update(Request $request, User $admin)
    {
        if ($admin->role !== 'admin' || $admin->email === 'superadmin@gmail.com') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];

        if ($validated['password']) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        return redirect()->route('superadmin.admins.index')
            ->with('success', "Admin '{$admin->name}' updated successfully!");
    }

    /**
     * Delete the specified admin
     */
    public function destroy(User $admin)
    {
        if ($admin->role !== 'admin' || $admin->email === 'superadmin@gmail.com') {
            abort(404);
        }

        $adminName = $admin->name;
        $admin->delete();

        return redirect()->route('superadmin.admins.index')
            ->with('success', "Admin '{$adminName}' deleted successfully!");
    }

    /**
     * Show admin details
     */
    public function show(User $admin)
    {
        if ($admin->role !== 'admin' || $admin->email === 'superadmin@gmail.com') {
            abort(404);
        }

        $admin->load('events');

        return view('superadmin.admins.show', compact('admin'));
    }
}
