@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">7. Purchase Orders & Stock Inward</h1>
            <p class="text-xs text-slate-500">Record supplier orders, receive raw timber and finished stock into inventory</p>
        </div>
        <a href="{{ route('purchases.create') }}" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-3 py-1.5 rounded text-xs shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Create Purchase Order</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('purchases.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="PO Number or supplier name..."
                       class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
            </div>
            <div>
                <select name="status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Receiving Statuses</option>
                    <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Received & In Stock</option>
                    <option value="ordered" {{ request('status') === 'ordered' ? 'selected' : '' }}>Ordered (Pending Inward)</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <select name="payment_status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Payment Statuses</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="partial" {{ request('payment_status') === 'partial' ? 'selected' : '' }}>Partially Paid</option>
                    <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Unpaid / Credit</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-1.5 bg-slate-900 text-white rounded text-xs font-medium hover:bg-slate-800 transition">Filter</button>
                @if(request()->hasAny(['search', 'status', 'payment_status']))
                    <a href="{{ route('purchases.index') }}" class="text-xs text-slate-500 hover:text-slate-800">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Purchases Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">PO Number</th>
                        <th class="py-2.5 px-3">Supplier Name</th>
                        <th class="py-2.5 px-3">Purchase Date</th>
                        <th class="py-2.5 px-3 text-right">Grand Total</th>
                        <th class="py-2.5 px-3 text-right">Paid</th>
                        <th class="py-2.5 px-3 text-right">Due Balance</th>
                        <th class="py-2.5 px-3 text-center">Inward Status</th>
                        <th class="py-2.5 px-3 text-center">Payment</th>
                        <th class="py-2.5 px-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($purchases as $po)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">
                                <a href="{{ route('purchases.show', $po->id) }}" class="hover:text-amber-600">
                                    {{ $po->purchase_number }}
                                </a>
                            </td>
                            <td class="py-2.5 px-3 text-slate-800 font-medium">
                                {{ $po->supplier->name }}
                            </td>
                            <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">{{ $po->purchase_date->format('d M Y') }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($po->grand_total, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($po->paid_amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold {{ $po->due_amount > 0 ? 'text-amber-700' : 'text-slate-400' }}">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($po->due_amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $po->status === 'received' ? 'bg-emerald-100 text-emerald-800' : ($po->status === 'cancelled' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $po->status }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $po->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($po->payment_status === 'partial' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                    {{ $po->payment_status }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right space-x-1">
                                <a href="{{ route('purchases.show', $po->id) }}" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-medium">
                                    View PO
                                </a>
                                <a href="{{ route('purchases.print', $po->id) }}" target="_blank" class="p-1 text-slate-400 hover:text-slate-700">
                                    <svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400">No purchase orders found matching criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($purchases->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $purchases->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
