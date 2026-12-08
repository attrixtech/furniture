@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-3xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Edit Customer: {{ $customer->name }}</h1>
            <p class="text-xs text-slate-500">Update contact numbers, billing address and tax details</p>
        </div>
        <a href="{{ route('customers.show', $customer->id) }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
            &larr; Customer Ledger
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-xs">
        <form method="POST" action="{{ route('customers.update', $customer->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Customer Name *</label>
                    <input type="text" name="name" value="{{ old('name', $customer->name) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Mobile Number *</label>
                    <input type="text" name="mobile" value="{{ old('mobile', $customer->mobile) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $customer->email) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Customer Type *</label>
                    <select name="customer_type" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="retail" {{ $customer->customer_type === 'retail' ? 'selected' : '' }}>Retail Walk-in</option>
                        <option value="wholesale" {{ $customer->customer_type === 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                        <option value="corporate" {{ $customer->customer_type === 'corporate' ? 'selected' : '' }}>Corporate</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">{{ \App\Support\CountryProfile::taxIdLabel() }}</label>
                    <input type="text" name="gstin" value="{{ old('gstin', $customer->gstin) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono uppercase focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Delivery Address</label>
                    <textarea name="address" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">{{ old('address', $customer->address) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city', $customer->city) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">State</label>
                    <input type="text" name="state" value="{{ old('state', $customer->state) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">PIN Code</label>
                    <input type="text" name="pincode" value="{{ old('pincode', $customer->pincode) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Notes</label>
                    <textarea name="notes" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">{{ old('notes', $customer->notes) }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <a href="{{ route('customers.show', $customer->id) }}" class="px-3.5 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                    Update Details
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
