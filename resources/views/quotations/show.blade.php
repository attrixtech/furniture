@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <div class="text-[11px] font-mono text-slate-400 uppercase tracking-wider">Quotation / Estimate</div>
            <h1 class="text-base font-bold text-slate-900">{{ $quotation->quotation_number }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if(!$quotation->converted_sale_id)
                <form method="POST" action="{{ route('quotations.convert', $quotation->id) }}" onsubmit="return confirm('Convert this quotation into a live Sales Invoice and deduct inventory stock?');">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded text-xs shadow-xs transition">
                        ⚡ Convert to Sales Invoice
                    </button>
                </form>
            @else
                <a href="{{ route('sales.show', $quotation->converted_sale_id) }}" class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold rounded text-xs">
                    ✓ Converted to {{ $quotation->convertedSale->invoice_number }}
                </a>
            @endif

            <a href="{{ route('quotations.print', $quotation->id) }}" target="_blank" class="px-3 py-1.5 bg-slate-900 text-white rounded text-xs font-medium hover:bg-slate-800 transition">
                Print Quotation
            </a>
            <a href="{{ route('quotations.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                &larr; Quotations
            </a>
        </div>
    </div>

    <!-- Details -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Estimated Total</div>
            <div class="text-lg font-bold font-mono text-slate-900 mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($quotation->grand_total, 2) }}</div>
            <div class="text-[10px] text-slate-400">Valid until: {{ $quotation->valid_until ? $quotation->valid_until->format('d M Y') : 'N/A' }}</div>
        </div>
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider">Advance Paid</div>
            <div class="text-lg font-bold font-mono text-emerald-700 mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($quotation->advance_paid, 2) }}</div>
            <div class="text-[10px] text-slate-400">Balance: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($quotation->due_amount, 2) }}</div>
        </div>
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Order Status</div>
            <form method="POST" action="{{ route('quotations.status', $quotation->id) }}" class="mt-1 flex gap-1">
                @csrf
                <select name="status" class="px-2 py-0.5 border border-slate-300 rounded text-xs bg-white">
                    @foreach(['quotation', 'confirmed', 'processing', 'ready', 'dispatched', 'delivered', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" {{ $quotation->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-2 py-0.5 bg-slate-800 text-white rounded text-[11px]">Set</button>
            </form>
        </div>
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs text-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Customer</div>
            <div class="font-bold text-slate-900 mt-1">{{ $quotation->customer->name }}</div>
            <div class="text-[11px] text-slate-500">{{ $quotation->customer->mobile }}</div>
        </div>
    </div>

    <!-- Items Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-3 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
            Quoted Furniture Specifications
        </div>
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/50 text-slate-600 font-semibold">
                    <th class="py-2 px-3">Item Description</th>
                    <th class="py-2 px-3">Dimensions & Finish</th>
                    <th class="py-2 px-3 text-center">Qty</th>
                    <th class="py-2 px-3 text-right">Unit Price</th>
                    <th class="py-2 px-3 text-right">Tax</th>
                    <th class="py-2 px-3 text-right">Line Total ({{ \App\Support\CountryProfile::currencySymbol() }})</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($quotation->items as $item)
                    <tr>
                        <td class="py-2 px-3 font-bold text-slate-900">{{ $item->item_name }}</td>
                        <td class="py-2 px-3 text-slate-600 text-[11px]">
                            <div>Dim: {{ $item->dimensions ?? 'Standard' }}</div>
                            <div>Finish: {{ $item->finishing_requirements ?? 'Standard' }}</div>
                        </td>
                        <td class="py-2 px-3 text-center font-mono font-bold">{{ $item->quantity }}</td>
                        <td class="py-2 px-3 text-right font-mono">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->unit_price, 2) }}</td>
                        <td class="py-2 px-3 text-right font-mono text-slate-500">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->tax_amount, 2) }}</td>
                        <td class="py-2 px-3 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
