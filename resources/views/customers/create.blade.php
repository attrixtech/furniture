@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-2xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Add New Customer Profile</h1>
            <p class="text-xs text-slate-500">Record customer contact, delivery address, {{ \App\Support\CountryProfile::taxIdLabel() }} and opening balance</p>
        </div>
        <a href="{{ route('customers.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
            &larr; Back to Customers
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-xs">
        <form method="POST" action="{{ route('customers.store') }}" class="space-y-3.5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Customer Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none"
                           placeholder="e.g. Vikram Malhotra">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Mobile Number (Primary) *</label>
                    <input type="tel" name="mobile" value="{{ old('mobile') }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none"
                           placeholder="e.g. 9876543210">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none"
                           placeholder="vikram@example.com">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Customer Type *</label>
                    <select name="customer_type" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="retail" {{ old('customer_type') == 'retail' ? 'selected' : '' }}>Retail Walk-in Customer</option>
                        <option value="wholesale" {{ old('customer_type') == 'wholesale' ? 'selected' : '' }}>Wholesale / Reseller</option>
                        <option value="corporate" {{ old('customer_type') == 'corporate' ? 'selected' : '' }}>Corporate Client / Interior Architect</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">{{ \App\Support\CountryProfile::taxIdLabel() }} Number (Optional)</label>
                    <input type="text" name="gstin" value="{{ old('gstin') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono uppercase focus:ring-1 focus:ring-amber-500 outline-none"
                           placeholder="e.g. 07AAAAA1234A1Z5">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Delivery Address</label>
                    <textarea name="address" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="House/Flat number, building, street, landmark">{{ old('address') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city', 'New Delhi') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">State</label>
                    <input type="text" name="state" value="{{ old('state', 'Delhi') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">PIN Code</label>
                    <input type="text" name="pincode" value="{{ old('pincode') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none" placeholder="110001">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Opening Balance ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                    <input type="number" step="0.01" name="opening_balance" value="{{ old('opening_balance', 0) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none" placeholder="0.00">
                    <span class="text-[10px] text-slate-400">Positive value means customer owes money</span>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Notes / Preferences</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="e.g. Prefers teak wood finish; delivery timing mornings only">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <a href="{{ route('customers.index') }}" class="px-4 py-2 border border-slate-300 rounded text-xs text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                    Save Customer Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
