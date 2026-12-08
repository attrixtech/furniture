@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">9. Quotations & Estimates</h1>
            <p class="text-xs text-slate-500">Create customer quotations, custom dimensions, finishing specs & convert to sales invoices</p>
        </div>
        <a href="{{ route('quotations.create') }}" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-3 py-1.5 rounded text-xs shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Create Quotation</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('quotations.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search quotation # or customer name..."
                       class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
            </div>
            <div>
                <select name="status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Statuses</option>
                    @foreach(['quotation', 'confirmed', 'processing', 'ready', 'dispatched', 'delivered', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white rounded text-xs font-medium hover:bg-slate-800 transition">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('quotations.index') }}" class="text-xs text-slate-500 hover:text-slate-800">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Quotations Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Quotation No</th>
                        <th class="py-2.5 px-3">Date</th>
                        <th class="py-2.5 px-3">Valid Until</th>
                        <th class="py-2.5 px-3">Customer</th>
                        <th class="py-2.5 px-3 text-right">Grand Total</th>
                        <th class="py-2.5 px-3 text-right">Advance</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                        <th class="py-2.5 px-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($quotations as $q)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">
                                <a href="{{ route('quotations.show', $q->id) }}" class="hover:text-amber-600">{{ $q->quotation_number }}</a>
                            </td>
                            <td class="py-2.5 px-3 text-slate-600 whitespace-nowrap">{{ $q->quotation_date->format('d M Y') }}</td>
                            <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">{{ $q->valid_until ? $q->valid_until->format('d M Y') : '-' }}</td>
                            <td class="py-2.5 px-3 font-medium text-slate-800">{{ $q->customer->name }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($q->grand_total, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($q->advance_paid, 2) }}</td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $q->status === 'completed' || $q->status === 'delivered' ? 'bg-emerald-100 text-emerald-800' : ($q->status === 'cancelled' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $q->status }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('quotations.show', $q->id) }}" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-medium">View</a>
                                <a href="{{ route('quotations.print', $q->id) }}" target="_blank" class="p-1 text-slate-400 hover:text-slate-700" title="Print Quotation">Print</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No quotations created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($quotations->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $quotations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
