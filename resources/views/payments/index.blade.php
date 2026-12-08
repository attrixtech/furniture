@extends('layouts.app')

@section('content')
<div class="space-y-4" x-data="{ payModal: false, payType: 'customer_payment' }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">14. Payment & Collection Center</h1>
            <p class="text-xs text-slate-500">Track customer receipts, supplier payouts, refunds & daily showroom collections</p>
        </div>
        <button type="button" @click="payModal = true" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded text-xs shadow-xs transition">
            + Record Payment / Receipt
        </button>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider">Today's Collection</div>
            <div class="text-lg font-bold text-emerald-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($todayCollection, 2) }}</div>
        </div>
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">This Month Collection</div>
            <div class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($thisMonthCollection, 2) }}</div>
        </div>
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-amber-700 uppercase tracking-wider">This Month Supplier Paid</div>
            <div class="text-lg font-bold text-amber-600 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($thisMonthSupplierPaid, 2) }}</div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Voucher No</th>
                        <th class="py-2.5 px-3">Date</th>
                        <th class="py-2.5 px-3">Type</th>
                        <th class="py-2.5 px-3">Party (Customer / Supplier)</th>
                        <th class="py-2.5 px-3">Mode & Ref</th>
                        <th class="py-2.5 px-3 text-right">Amount ({{ \App\Support\CountryProfile::currencySymbol() }})</th>
                        <th class="py-2.5 px-3 text-right">Receipt</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payments as $pay)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">{{ $pay->payment_number }}</td>
                            <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">{{ $pay->payment_date->format('d M Y') }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ str_contains($pay->type, 'customer_payment') ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ str_replace('_', ' ', $pay->type) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 font-medium text-slate-800">
                                {{ $pay->customer->name ?? ($pay->supplier->name ?? 'Walk-in') }}
                            </td>
                            <td class="py-2.5 px-3 text-slate-600 text-[11px]">
                                <span class="font-mono uppercase font-bold">{{ $pay->payment_method }}</span>
                                @if($pay->transaction_reference)
                                    <span class="text-slate-400">({{ $pay->transaction_reference }})</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold {{ str_contains($pay->type, 'customer_payment') ? 'text-emerald-700' : 'text-slate-900' }}">
                                {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($pay->amount, 2) }}
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <a href="{{ route('payments.print', $pay->id) }}" target="_blank" class="text-amber-600 hover:underline font-medium">Print</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No payment vouchers recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">{{ $payments->links() }}</div>
        @endif
    </div>

    <!-- Record Payment Modal -->
    <div x-show="payModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="payModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Record Payment Voucher</h3>
                <button @click="payModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form method="POST" action="{{ route('payments.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Transaction Type *</label>
                    <select name="type" x-model="payType" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="customer_payment">Customer Payment Received (+)</option>
                        <option value="supplier_payment">Supplier Payment Paid (-)</option>
                        <option value="customer_refund">Customer Refund (-)</option>
                    </select>
                </div>

                <div x-show="payType === 'customer_payment' || payType === 'customer_refund'">
                    <label class="block font-medium text-slate-700 mb-1">Select Customer *</label>
                    <select name="customer_id" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="">-- Choose Customer --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} (Due: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($c->current_balance) }})</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="payType === 'supplier_payment'">
                    <label class="block font-medium text-slate-700 mb-1">Select Supplier *</label>
                    <select name="supplier_id" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="">-- Choose Supplier --</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} (Payable: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($s->current_balance) }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Amount ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                        <input type="number" step="0.01" name="amount" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono font-bold">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Date *</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Payment Mode *</label>
                    <select name="payment_method" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="upi">UPI</option>
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Reference / Notes</label>
                    <input type="text" name="transaction_reference" placeholder="UTR / Cheque No" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="payModal = false" class="px-3 py-1.5 border border-slate-300 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-600 text-white font-bold rounded">Save Voucher</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
