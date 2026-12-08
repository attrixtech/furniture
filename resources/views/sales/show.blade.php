@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="{ payModal: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <div class="text-[11px] font-mono text-slate-400 uppercase tracking-wider">Sale Invoice Details</div>
            <h1 class="text-base font-bold text-slate-900">{{ $sale->invoice_number }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($sale->due_amount > 0)
                <button type="button" @click="payModal = true" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded text-xs shadow-xs transition">
                    + Collect Due Balance
                </button>
            @endif

            <a href="{{ route('sales.printInvoice', $sale->id) }}" target="_blank" class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded text-xs shadow-xs transition">
                🖨️ A4 Tax Invoice
            </a>

            <a href="{{ route('sales.printThermal', $sale->id) }}" target="_blank" class="px-3 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-50">
                🧾 Thermal Receipt (80mm)
            </a>

            <a href="{{ route('sales.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                &larr; Sales
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Invoice Total</div>
            <div class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->grand_total, 2) }}</div>
            <div class="text-[10px] text-slate-400">GST: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->tax_amount, 2) }}</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider">Paid Amount</div>
            <div class="text-lg font-bold text-emerald-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->paid_amount, 2) }}</div>
            <div class="text-[10px] text-slate-400">Mode: {{ strtoupper($sale->payment_method) }}</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-rose-600 uppercase tracking-wider">Balance Due</div>
            <div class="text-lg font-bold font-mono mt-0.5 {{ $sale->due_amount > 0 ? 'text-rose-700' : 'text-slate-800' }}">
                {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->due_amount, 2) }}
            </div>
            <div class="text-[10px] text-slate-400">Status: {{ ucfirst($sale->payment_status) }}</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs text-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Customer Details</div>
            <div class="font-bold text-slate-900 mt-1 truncate">{{ $sale->customer->name ?? 'Walk-in Cash Customer' }}</div>
            <div class="text-[11px] text-slate-500">{{ $sale->customer->mobile ?? 'Direct Sale' }}</div>
        </div>
    </div>

    <!-- Items Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-3 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
            Invoiced Furniture Items
        </div>
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/50 text-slate-600 font-semibold">
                    <th class="py-2.5 px-3">Item Name</th>
                    <th class="py-2.5 px-3">SKU</th>
                    <th class="py-2.5 px-3 text-center">Qty</th>
                    <th class="py-2.5 px-3 text-right">Unit Price</th>
                    <th class="py-2.5 px-3 text-right">Discount</th>
                    <th class="py-2.5 px-3 text-right">Tax (GST)</th>
                    <th class="py-2.5 px-3 text-right">Line Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($sale->items as $item)
                    <tr>
                        <td class="py-2.5 px-3 font-bold text-slate-900">{{ $item->product_name }}</td>
                        <td class="py-2.5 px-3 font-mono text-slate-400 text-[11px]">{{ $item->sku ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-center font-mono font-bold">{{ $item->quantity }}</td>
                        <td class="py-2.5 px-3 text-right font-mono">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->unit_price, 2) }}</td>
                        <td class="py-2.5 px-3 text-right font-mono text-slate-400">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->discount_amount, 2) }}</td>
                        <td class="py-2.5 px-3 text-right font-mono text-slate-500">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->tax_amount, 2) }}</td>
                        <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Breakdown -->
        <div class="p-4 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row justify-between text-xs text-slate-600">
            <div>
                <div><span class="font-bold text-slate-700">Sale Date:</span> {{ $sale->sale_date->format('d M Y') }}</div>
                <div><span class="font-bold text-slate-700">Cashier:</span> {{ $sale->user->name }}</div>
                @if($sale->notes)
                    <div class="mt-1"><span class="font-bold text-slate-700">Notes:</span> {{ $sale->notes }}</div>
                @endif
            </div>

            <div class="space-y-1 text-right mt-2 sm:mt-0">
                <div>Subtotal: <span class="font-mono font-bold">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->subtotal, 2) }}</span></div>
                <div>GST Tax: <span class="font-mono font-bold">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->tax_amount, 2) }}</span></div>
                @if($sale->delivery_charges > 0)
                    <div>Delivery Charges: <span class="font-mono font-bold">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->delivery_charges, 2) }}</span></div>
                @endif
                @if($sale->discount_amount > 0)
                    <div>Bill Discount: <span class="font-mono font-bold">-{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->discount_amount, 2) }}</span></div>
                @endif
                <div class="text-sm font-bold text-slate-900 border-t border-slate-200 pt-1">
                    Grand Total: <span class="font-mono text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->grand_total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Linked Delivery & Installation Status -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @if($sale->delivery)
            <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs text-xs space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-slate-800">🚚 Linked Delivery: {{ $sale->delivery->delivery_number }}</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-blue-100 text-blue-800">{{ $sale->delivery->status }}</span>
                </div>
                <div>Address: {{ $sale->delivery->delivery_address }}</div>
                <div>Contact: {{ $sale->delivery->customer_phone }}</div>
                <div>Driver: {{ $sale->delivery->delivery_person_name ?? 'Pending Assignment' }}</div>
            </div>
        @endif

        @if($sale->installation)
            <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs text-xs space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-slate-800">🔧 Linked Assembly: {{ $sale->installation->installation_number }}</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-indigo-100 text-indigo-800">{{ $sale->installation->status }}</span>
                </div>
                <div>Technician: {{ $sale->installation->technician_name ?? 'Pending Assignment' }}</div>
                <div>Date: {{ $sale->installation->installation_date ? $sale->installation->installation_date->format('d M Y') : 'TBD' }}</div>
            </div>
        @endif
    </div>

    <!-- Collect Balance Modal -->
    <div x-show="payModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="payModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Collect Due Payment for Invoice #{{ $sale->invoice_number }}</h3>
                <button @click="payModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form method="POST" action="{{ route('sales.payment', $sale->id) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Due Amount</label>
                    <div class="text-base font-bold text-rose-700 font-mono">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->due_amount, 2) }}</div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Payment Amount ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                    <input type="number" step="0.01" max="{{ $sale->due_amount }}" name="amount" value="{{ $sale->due_amount }}" required 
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
                            <option value="upi">UPI</option>
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Reference / UTR</label>
                    <input type="text" name="transaction_reference" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="UPI ref no">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="payModal = false" class="px-3 py-1.5 border border-slate-300 rounded text-xs text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded text-xs shadow-xs transition">Confirm Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
