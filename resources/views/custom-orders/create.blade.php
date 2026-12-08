@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-4xl mx-auto">
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Book Custom Made-to-Order Furniture</h1>
            <p class="text-xs text-slate-500">Specify custom dimensions, timber material, colour, polish & advance payment</p>
        </div>
        <a href="{{ route('custom-orders.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">&larr; Custom Orders</a>
    </div>

    <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-xs">
        <form method="POST" action="{{ route('custom-orders.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Order Number *</label>
                    <input type="text" name="order_number" value="{{ old('order_number', $nextOrderNo) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Customer *</label>
                    <select name="customer_id" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs outline-none">
                        <option value="">-- Select Customer --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->mobile }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Furniture Title / Product Name *</label>
                    <input type="text" name="product_name" required placeholder="e.g. Custom 8-Foot Teak Wood Bar Unit" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Custom Dimensions *</label>
                    <input type="text" name="custom_dimensions" required placeholder='e.g. 96"L x 24"W x 84"H' 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Material</label>
                    <input type="text" name="material" placeholder="e.g. Seasoned CP Teak" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Colour / Shade</label>
                    <input type="text" name="colour" placeholder="e.g. Dark Walnut" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Finish / Polish</label>
                    <input type="text" name="finish" placeholder="e.g. Matte PU Coat" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Agreed Price ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                    <input type="number" step="0.01" name="agreed_price" required class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Advance Amount ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                    <input type="number" step="0.01" name="advance_amount" value="0" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold text-emerald-700 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Expected Completion Date</label>
                    <input type="date" name="expected_completion_date" value="{{ date('Y-m-d', strtotime('+14 days')) }}" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs outline-none">
                </div>

                <div class="sm:col-span-3">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Design Description & Production Notes</label>
                    <textarea name="production_notes" rows="3" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs outline-none" placeholder="Hardware preferences, glass thickness, drawer channels, handle style..."></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <a href="{{ route('custom-orders.index') }}" class="px-4 py-1.5 border border-slate-300 rounded text-xs text-slate-700">Cancel</a>
                <button type="submit" class="px-5 py-1.5 bg-purple-600 hover:bg-purple-500 text-white font-bold rounded text-xs shadow-xs transition">Book Custom Order</button>
            </div>
        </form>
    </div>
</div>
@endsection
