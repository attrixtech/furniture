@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <div class="text-[11px] font-mono text-slate-400 uppercase tracking-wider">Customer Order Tracking</div>
            <h1 class="text-base font-bold text-slate-900">{{ $order->quotation_number }}</h1>
        </div>
        <a href="{{ route('orders.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">&larr; Back to Orders</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-2 text-xs">
            <h3 class="font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-1.5">Customer & Summary</h3>
            <div><strong>Customer:</strong> {{ $order->customer->name }} ({{ $order->customer->mobile }})</div>
            <div><strong>Total Amount:</strong> <span class="font-mono font-bold">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($order->grand_total, 2) }}</span></div>
            <div><strong>Advance Paid:</strong> <span class="font-mono text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($order->advance_paid, 2) }}</span></div>
            <div><strong>Balance Due:</strong> <span class="font-mono text-rose-600 font-bold">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($order->due_amount, 2) }}</span></div>
        </div>

        <div class="md:col-span-2 bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-1.5">Update Order Status</h3>
            <form method="POST" action="{{ route('orders.status', $order->id) }}" class="flex flex-wrap items-center gap-2">
                @csrf
                <select name="status" class="px-3 py-1.5 border border-slate-300 rounded text-xs bg-white">
                    @foreach(['confirmed', 'processing', 'ready', 'dispatched', 'delivered', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs transition">Update Stage</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-3 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">Ordered Items</div>
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/50 text-slate-600 font-semibold">
                    <th class="py-2 px-3">Item</th>
                    <th class="py-2 px-3">Dimensions & Finish</th>
                    <th class="py-2 px-3 text-center">Qty</th>
                    <th class="py-2 px-3 text-right">Total ({{ \App\Support\CountryProfile::currencySymbol() }})</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($order->items as $item)
                    <tr>
                        <td class="py-2 px-3 font-bold text-slate-900">{{ $item->item_name }}</td>
                        <td class="py-2 px-3 text-slate-500 text-[11px]">{{ $item->dimensions ?? '-' }} | {{ $item->finishing_requirements ?? '-' }}</td>
                        <td class="py-2 px-3 text-center font-mono">{{ $item->quantity }}</td>
                        <td class="py-2 px-3 text-right font-mono font-bold">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
