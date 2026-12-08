@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="{ payModal: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <div class="text-[11px] font-mono text-slate-400 uppercase tracking-wider">Purchase Order Voucher</div>
            <h1 class="text-base font-bold text-slate-900">{{ $purchase->purchase_number }}</h1>
        </div>
        <div class="flex items-center gap-2">
            @if($purchase->status === 'ordered')
                <form method="POST" action="{{ route('purchases.receive', $purchase->id) }}" onsubmit="return confirm('Verify stock arrival and add items to inventory?');">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded text-xs shadow-xs transition">
                        ✔ Receive Stock into Warehouse
                    </button>
                </form>
            @endif

            @if($purchase->due_amount > 0)
                <button type="button" @click="payModal = true" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                    + Pay Supplier
                </button>
            @endif

            <a href="{{ route('purchases.print', $purchase->id) }}" target="_blank" class="px-3 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print PO
            </a>

            <a href="{{ route('purchases.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                &larr; Back
            </a>
        </div>
    </div>

    <!-- PO Details Card -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Grand Total Amount</div>
            <div class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($purchase->grand_total, 2) }}</div>
            <div class="text-[10px] text-slate-400">Total payable for PO</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider">Paid Amount</div>
            <div class="text-lg font-bold text-emerald-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($purchase->paid_amount, 2) }}</div>
            <div class="text-[10px] text-emerald-600">Disbursed to vendor</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-amber-700 uppercase tracking-wider">Due Amount</div>
            <div class="text-lg font-bold font-mono mt-0.5 {{ $purchase->due_amount > 0 ? 'text-amber-700' : 'text-slate-400' }}">
                {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($purchase->due_amount, 2) }}
            </div>
            <div class="text-[10px] text-slate-400">{{ ucfirst($purchase->payment_status) }}</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs text-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Supplier Information</div>
            <div class="font-bold text-slate-900 mt-1 truncate">{{ $purchase->supplier->name }}</div>
            <div class="text-[11px] text-slate-500">📱 {{ $purchase->supplier->mobile }}</div>
        </div>
    </div>

    <!-- Line Items Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-3 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
            Ordered Furniture Items
        </div>
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/50 text-slate-600 font-semibold">
                    <th class="py-2.5 px-3">#</th>
                    <th class="py-2.5 px-3">Item Name</th>
                    <th class="py-2.5 px-3 text-center">Ordered Qty</th>
                    <th class="py-2.5 px-3 text-center">Received Qty</th>
                    <th class="py-2.5 px-3 text-right">Cost Price</th>
                    <th class="py-2.5 px-3 text-right">Tax (GST)</th>
                    <th class="py-2.5 px-3 text-right">Line Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($purchase->items as $idx => $item)
                    <tr>
                        <td class="py-2.5 px-3 text-slate-400 font-mono">{{ $idx + 1 }}</td>
                        <td class="py-2.5 px-3 font-bold text-slate-900">
                            {{ $item->product_name }}
                            @if($item->product)
                                <div class="text-[10px] font-mono text-slate-400">SKU: {{ $item->product->sku }}</div>
                            @endif
                        </td>
                        <td class="py-2.5 px-3 text-center font-mono font-bold text-slate-800">{{ $item->quantity }}</td>
                        <td class="py-2.5 px-3 text-center font-mono font-bold {{ $item->received_quantity >= $item->quantity ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ $item->received_quantity }}
                        </td>
                        <td class="py-2.5 px-3 text-right font-mono text-slate-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->unit_price, 2) }}</td>
                        <td class="py-2.5 px-3 text-right font-mono text-slate-500">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->tax_amount, 2) }} ({{ $item->tax_rate }}%)</td>
                        <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Payments Made Against This PO -->
    @if($purchase->payments->isNotEmpty())
        <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-3 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
                Payments Disbursed for this Purchase Order
            </div>
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50 text-slate-600 font-semibold">
                        <th class="py-2 px-3">Payment Number</th>
                        <th class="py-2 px-3">Date</th>
                        <th class="py-2 px-3 text-right">Amount</th>
                        <th class="py-2 px-3">Method</th>
                        <th class="py-2 px-3">Reference</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($purchase->payments as $p)
                        <tr>
                            <td class="py-2 px-3 font-mono font-bold text-slate-900">{{ $p->payment_number }}</td>
                            <td class="py-2 px-3 text-slate-600">{{ $p->payment_date->format('d M Y') }}</td>
                            <td class="py-2 px-3 text-right font-mono font-bold text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($p->amount, 2) }}</td>
                            <td class="py-2 px-3 font-mono uppercase text-slate-700">{{ $p->payment_method }}</td>
                            <td class="py-2 px-3 text-slate-500 font-mono text-[11px]">{{ $p->transaction_reference ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Pay Supplier Modal -->
    <div x-show="payModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="payModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Record PO Payment</h3>
                <button @click="payModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form method="POST" action="{{ route('purchases.payment', $purchase->id) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Due Amount on this PO</label>
                    <div class="text-base font-bold text-amber-700 font-mono">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($purchase->due_amount, 2) }}</div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Payment Amount ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                    <input type="number" step="0.01" name="amount" max="{{ $purchase->due_amount }}" value="{{ $purchase->due_amount }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Payment Date *</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required 
                               class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Payment Mode *</label>
                        <select name="payment_method" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="upi">UPI</option>
                            <option value="cheque">Cheque</option>
                            <option value="cash">Cash</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Reference / UTR</label>
                    <input type="text" name="transaction_reference" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Bank ref / UTR">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="payModal = false" class="px-3 py-1.5 border border-slate-300 rounded text-xs text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">Confirm Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
