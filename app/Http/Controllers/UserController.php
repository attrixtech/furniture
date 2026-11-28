<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        // Single business, single branch, Admin & Staff accounts
        $users = User::orderBy('id')->get();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,staff',
            'password' => 'required|string|min:6',
            'permissions' => 'nullable|array',
            'status' => 'required|in:active,inactive',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'permissions' => $validated['role'] === 'admin' 
                ? ['sales', 'purchases', 'inventory', 'customers', 'suppliers', 'orders', 'custom_orders', 'deliveries', 'installations', 'payments', 'expenses', 'reports', 'settings', 'users']
                : ($validated['permissions'] ?? ['sales', 'customers', 'orders', 'payments']),
            'status' => $validated['status'],
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'user_created',
            'model_type' => 'User',
            'model_id' => $user->id,
            'details' => ['name' => $user->name, 'email' => $user->email, 'role' => $user->role],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'User account ' . $user->name . ' created successfully.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,staff',
            'password' => 'nullable|string|min:6',
            'permissions' => 'nullable|array',
            'status' => 'required|in:active,inactive',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'permissions' => $validated['role'] === 'admin'
                ? ['sales', 'purchases', 'inventory', 'customers', 'suppliers', 'orders', 'custom_orders', 'deliveries', 'installations', 'payments', 'expenses', 'reports', 'settings', 'users']
                : ($validated['permissions'] ?? []),
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'user_updated',
            'model_type' => 'User',
            'model_id' => $user->id,
            'details' => ['name' => $user->name, 'email' => $user->email],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'User account updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own logged-in account.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', 'User "' . $name . '" removed.');
    }
}
