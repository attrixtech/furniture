@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="{ userModal: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">17. User & Staff Management</h1>
            <p class="text-xs text-slate-500">Single business, single branch &bull; Manage Admin & Staff accounts with role-based permissions</p>
        </div>
        <button type="button" @click="userModal = true" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
            + Add Staff User
        </button>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                    <th class="py-2.5 px-3">Name & Email</th>
                    <th class="py-2.5 px-3">Phone</th>
                    <th class="py-2.5 px-3 text-center">Role</th>
                    <th class="py-2.5 px-3">Permissions</th>
                    <th class="py-2.5 px-3 text-center">Status</th>
                    <th class="py-2.5 px-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-3">
                            <div class="font-bold text-slate-900">{{ $u->name }}</div>
                            <div class="text-[11px] text-slate-500">{{ $u->email }}</div>
                        </td>
                        <td class="py-2.5 px-3 font-mono text-slate-600">{{ $u->phone ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-center">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                {{ $u->role === 'admin' ? 'bg-slate-900 text-amber-400' : 'bg-blue-100 text-blue-800' }}">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-[10px] text-slate-500 max-w-xs">
                            {{ $u->role === 'admin' ? 'Full System Access' : implode(', ', $u->permissions ?? []) }}
                        </td>
                        <td class="py-2.5 px-3 text-center">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $u->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                {{ $u->status }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-right">
                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $u->id) }}" onsubmit="return confirm('Remove user {{ addslashes($u->name) }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 text-[11px]">Delete</button>
                                </form>
                            @else
                                <span class="text-[10px] text-slate-400">Current User</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Add User Modal -->
    <div x-show="userModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="userModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Create Staff / Admin Account</h3>
                <button @click="userModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form method="POST" action="{{ route('users.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Full Name *</label>
                    <input type="text" name="name" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Email *</label>
                        <input type="email" name="email" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Phone</label>
                        <input type="text" name="phone" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Role *</label>
                        <select name="role" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                            <option value="staff">Staff</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Status *</label>
                        <select name="status" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Password *</label>
                    <input type="password" name="password" required minlength="6" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Staff Module Permissions</label>
                    <div class="grid grid-cols-3 gap-1.5 text-[11px] bg-slate-50 p-2 rounded border border-slate-200">
                        @foreach(['sales', 'purchases', 'inventory', 'customers', 'orders', 'deliveries', 'installations', 'payments', 'reports'] as $perm)
                            <label class="flex items-center gap-1 cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="{{ $perm }}" checked class="rounded border-slate-300 text-amber-600">
                                <span class="capitalize">{{ $perm }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="userModal = false" class="px-3 py-1.5 border border-slate-300 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
