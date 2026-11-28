@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs flex items-center justify-between">
        <div>
            <h1 class="text-sm font-bold text-slate-800">My Profile & Security</h1>
            <p class="text-xs text-slate-500">Manage account information, phone number and login credentials</p>
        </div>
    </div>

    <!-- Profile Details Card -->
    <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-xs space-y-4">
        <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">
            Profile Information
        </h2>

        <form method="POST" action="{{ route('settings.profile.update') }}" class="space-y-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Mobile Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none"
                           placeholder="+91 98112 23344">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">System Role</label>
                    <input type="text" value="{{ ucfirst($user->role) }}" disabled
                           class="w-full px-3 py-1.5 border border-slate-200 rounded text-xs bg-slate-100 text-slate-500">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                    Save Profile Changes
                </button>
            </div>
        </form>
    </div>

    <!-- Password Security Card -->
    <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-xs space-y-4">
        <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">
            Change Password
        </h2>

        <form method="POST" action="{{ route('settings.profile.password') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Current Password</label>
                <input type="password" name="current_password" required
                       class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">New Password</label>
                    <input type="password" name="password" required minlength="6"
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required minlength="6"
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-medium rounded text-xs shadow-xs transition">
                    Update Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
