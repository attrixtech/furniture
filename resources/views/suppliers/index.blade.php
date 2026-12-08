@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">6. Supplier Management (Timber & Hardware Vendors)</h1>
            <p class="text-xs text-slate-500">Manage timber mills, hardware vendors, foam suppliers, purchase history & accounts payable</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('suppliers.create') }}" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-3 py-1.5 rounded text-xs shadow-xs transition">
                <i class="fa-solid fa-truck-field"></i> Add New Supplier
            </a>
        </div>
    </div>

    <!-- Summary Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Registered Suppliers</div>
            <div class="text-base font-bold text-slate-900 font-mono mt-0.5">{{ $totalSuppliers }}</div>
            <div class="text-[10px] text-slate-400">Timber, hardware & foam vendors</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-amber-700 uppercase tracking-wider">Total Accounts Payable (We Owe)</div>
            <div class="text-base font-bold text-amber-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalPayable, 2) }}</div>
            <div class="text-[10px] text-slate-400">Outstanding supplier liabilities</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs col-span-2 sm:col-span-1">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Purchase Orders</div>
            <div class="text-xs text-slate-600 mt-1">Manage POs & Inward stock receiving</div>
            <a href="{{ route('purchases.create') }}" class="text-[11px] text-amber-600 font-semibold hover:underline mt-0.5 block">+ Create Purchase Order</a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('suppliers.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search supplier name, contact person, mobile, city..."
                       class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-1.5 bg-slate-900 text-white rounded text-xs font-medium hover:bg-slate-800 transition">Search</button>
                @if(request()->filled('search'))
                    <a href="{{ route('suppliers.index') }}" class="text-xs text-slate-500 hover:text-slate-800">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Suppliers Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Supplier / Vendor Name</th>
                        <th class="py-2.5 px-3">Contact Person</th>
                        <th class="py-2.5 px-3">Mobile & Email</th>
                        <th class="py-2.5 px-3">Location</th>
                        <th class="py-2.5 px-3 font-mono">{{ \App\Support\CountryProfile::taxIdLabel() }}</th>
                        <th class="py-2.5 px-3 text-center">Purchase Orders</th>
                        <th class="py-2.5 px-3 text-right">Balance Payable</th>
                        <th class="py-2.5 px-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suppliers as $s)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3">
                                <a href="{{ route('suppliers.show', $s->id) }}" class="font-bold text-slate-900 hover:text-amber-600">
                                    {{ $s->name }}
                                </a>
                                @if($s->notes)
                                    <div class="text-[10px] text-slate-400 truncate max-w-[200px]">{{ $s->notes }}</div>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-slate-700 font-medium">
                                {{ $s->contact_person ?? '-' }}
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="font-mono text-slate-800">📱 {{ $s->mobile }}</div>
                                <div class="text-[10px] text-slate-400">{{ $s->email ?? '-' }}</div>
                            </td>
                            <td class="py-2.5 px-3 text-slate-600 text-[11px]">
                                {{ $s->city ?? 'N/A' }}{{ $s->state ? ', ' . $s->state : '' }}
                            </td>
                            <td class="py-2.5 px-3 font-mono text-[11px] text-slate-600">
                                {{ $s->gstin ?: '-' }}
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">
                                    {{ $s->purchases_count }} orders
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold">
                                @if($s->current_balance > 0)
                                    <span class="text-amber-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($s->current_balance, 2) }}</span>
                                @else
                                    <span class="text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}0.00 (Clear)</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-right space-x-1">
                                <a href="{{ route('suppliers.show', $s->id) }}" class="px-2 py-1 bg-amber-50 text-amber-700 hover:bg-amber-100 rounded text-[11px] font-medium transition" title="View Vendor Ledger">
                                    Ledger
                                </a>
                                <a href="{{ route('suppliers.edit', $s->id) }}" class="p-1 text-slate-400 hover:text-slate-700">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No suppliers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($suppliers->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
