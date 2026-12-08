@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-2xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Edit Supplier: {{ $supplier->name }}</h1>
            <p class="text-xs text-slate-500">Update supplier contact, tax and address parameters</p>
        </div>
        <a href="{{ route('suppliers.show', $supplier->id) }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
            &larr; View Ledger
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-xs">
        <form method="POST" action="{{ route('suppliers.update', $supplier->id) }}" class="space-y-3.5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Company / Supplier Name *</label>
                    <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Mobile Number *</label>
                    <input type="tel" name="mobile" value="{{ old('mobile', $supplier->mobile) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $supplier->email) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">{{ \App\Support\CountryProfile::taxIdLabel() }}</label>
                    <input type="text" name="gstin" value="{{ old('gstin', $supplier->gstin) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono uppercase focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Warehouse Address</label>
                    <textarea name="address" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">{{ old('address', $supplier->address) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city', $supplier->city) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">State</label>
                    <input type="text" name="state" value="{{ old('state', $supplier->state) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">PIN Code</label>
                    <input type="text" name="pincode" value="{{ old('pincode', $supplier->pincode) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Current Payable Balance ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                    <div class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded text-xs font-mono font-bold text-slate-800">
                        {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($supplier->current_balance, 2) }}
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Notes</label>
                    <input type="text" name="notes" value="{{ old('notes', $supplier->notes) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <a href="{{ route('suppliers.show', $supplier->id) }}" class="px-4 py-2 border border-slate-300 rounded text-xs text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                    Update Details
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
