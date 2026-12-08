@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">8. Sales & Invoicing Records</h1>
            <p class="text-xs text-slate-500">Retail sales, credit bills, payment statuses and tax invoices</p>
        </div>
        <a href="{{ route('sales.pos') }}" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-3.5 py-1.5 rounded text-xs shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Open POS Terminal</span>
        </a>
    </div>

    <!-- Sales KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Sales Invoiced</div>
            <div class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalSalesAmount, 2) }}</div>
            <div class="text-[10px] text-slate-400">Total gross turnover</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider">Total Collected</div>
            <div class="text-lg font-bold text-emerald-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalCollected, 2) }}</div>
            <div class="text-[10px] text-emerald-600">Settled receipts</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs col-span-2 sm:col-span-1">
            <div class="text-[11px] font-semibold text-rose-600 uppercase tracking-wider">Outstanding Due on Bills</div>
            <div class="text-lg font-bold font-mono mt-0.5 {{ $totalDue > 0 ? 'text-rose-700' : 'text-slate-800' }}">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalDue, 2) }}</div>
            <div class="text-[10px] text-slate-400">Unsettled credit balance</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('sales.index') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-2.5">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Invoice # or customer name..."
                       class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
            </div>
            <div>
                <select name="payment_status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Payment Statuses</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid in Full</option>
                    <option value="partial" {{ request('payment_status') === 'partial' ? 'selected' : '' }}>Partially Paid</option>
                    <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Unpaid / Credit</option>
                </select>
            </div>
            <div>
                <select name="payment_method" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Payment Modes</option>
                    <option value="upi" {{ request('payment_method') === 'upi' ? 'selected' : '' }}>UPI</option>
                    <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="card" {{ request('payment_method') === 'card' ? 'selected' : '' }}>Card</option>
                    <option value="credit" {{ request('payment_method') === 'credit' ? 'selected' : '' }}>Credit</option>
                </select>
            </div>
            <div>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs">
            </div>
            <div class="flex items-center gap-1.5">
                <button type="submit" class="px-4 py-1.5 bg-slate-900 text-white rounded text-xs font-medium hover:bg-slate-800 transition">Filter</button>
                @if(request()->hasAny(['search', 'payment_status', 'payment_method', 'date_from']))
                    <a href="{{ route('sales.index') }}" class="text-xs text-slate-500 hover:text-slate-800">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Sales Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Invoice No</th>
                        <th class="py-2.5 px-3">Date</th>
                        <th class="py-2.5 px-3">Customer</th>
                        <th class="py-2.5 px-3 text-right">Grand Total</th>
                        <th class="py-2.5 px-3 text-right">Paid</th>
                        <th class="py-2.5 px-3 text-right">Due</th>
                        <th class="py-2.5 px-3 text-center">Payment Mode</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                        <th class="py-2.5 px-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sales as $s)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">
                                <a href="{{ route('sales.show', $s->id) }}" class="hover:text-amber-600">
                                    {{ $s->invoice_number }}
                                </a>
                            </td>
                            <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">{{ $s->sale_date->format('d M Y') }}</td>
                            <td class="py-2.5 px-3 font-medium text-slate-800">
                                {{ $s->customer->name ?? 'Walk-in Cash Customer' }}
                                @if($s->customer && $s->customer->mobile)
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $s->customer->mobile }}</div>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($s->grand_total, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($s->paid_amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold {{ $s->due_amount > 0 ? 'text-rose-600' : 'text-slate-400' }}">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($s->due_amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-center font-mono uppercase text-[11px] text-slate-600">
                                {{ $s->payment_method }}
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $s->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($s->payment_status === 'partial' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                    {{ $s->payment_status }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('sales.show', $s->id) }}" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-medium">
                                    View
                                </a>
                                <a href="{{ route('sales.printInvoice', $s->id) }}" target="_blank" class="p-1 text-slate-400 hover:text-slate-800" title="Print A4 Tax Invoice">
                                    <svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                </a>
                                <a href="{{ route('sales.printThermal', $s->id) }}" target="_blank" class="p-1 text-slate-400 hover:text-slate-800" title="Print 80mm Receipt">
                                    <svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400">No sales transactions logged.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
