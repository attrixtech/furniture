@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-2xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Add New Furniture Supplier</h1>
            <p class="text-xs text-slate-500">Record timber merchant, hardware mill or foam distributor</p>
        </div>
        <a href="{{ route('suppliers.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
            &larr; Back to Suppliers
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-xs">
        <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-3.5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Company / Supplier Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none"
                           placeholder="e.g. Rajasthan Teak & Timber Mart">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none"
                           placeholder="e.g. Gopal Pareek">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Mobile Number *</label>
                    <input type="tel" name="mobile" value="{{ old('mobile') }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none"
                           placeholder="e.g. 9829012345">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none"
                           placeholder="sales@vendor.com">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">{{ \App\Support\CountryProfile::taxIdLabel() }}</label>
                    <input type="text" name="gstin" value="{{ old('gstin') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono uppercase focus:ring-1 focus:ring-amber-500 outline-none"
                           placeholder="e.g. 08AABCR1234F1Z1">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Factory / Warehouse Address</label>
                    <textarea name="address" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Plot / Survey number, Industrial Area">{{ old('address') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="e.g. Jodhpur">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">State</label>
                    <input type="text" name="state" value="{{ old('state') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="e.g. Rajasthan">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">PIN Code</label>
                    <input type="text" name="pincode" value="{{ old('pincode') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none" placeholder="342001">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Opening Payable Balance ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                    <input type="number" step="0.01" name="opening_balance" value="{{ old('opening_balance', 0) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none" placeholder="0.00">
                    <span class="text-[10px] text-slate-400">Positive value means we owe this supplier</span>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Supplier Products & Notes</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="e.g. Primary vendor for raw Sheesham and seasoned Teak wood">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <a href="{{ route('suppliers.index') }}" class="px-4 py-2 border border-slate-300 rounded text-xs text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                    Save Supplier Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
