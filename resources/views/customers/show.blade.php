@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-6xl mx-auto" x-data="{ payModal: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <div class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider">Customer Profile & Ledger</div>
            <h1 class="text-base font-bold text-slate-900">{{ $customer->name }}</h1>
            <div class="text-xs text-slate-500 flex items-center gap-3 mt-0.5">
                <span>📱 {{ $customer->mobile }}</span>
                @if($customer->email) <span>✉️ {{ $customer->email }}</span> @endif
                @if($customer->gstin) <span class="font-mono">GST: {{ $customer->gstin }}</span> @endif
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if($customer->current_balance > 0)
                <button type="button" @click="payModal = true" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded text-xs shadow-xs transition">
                    + Collect Payment
                </button>
            @endif
            <a href="{{ route('customers.edit', $customer->id) }}" class="px-3 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-50">
                Edit Profile
            </a>
            <a href="{{ route('customers.index') }}" class="px-3 py-1.5 text-slate-500 hover:text-slate-800 text-xs">
                Back
            </a>
        </div>
    </div>

    <!-- Ledger Balances Summary (Section 6 Requirements) -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Purchases</div>
            <div class="text-base font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalPurchases, 2) }}</div>
            <div class="text-[10px] text-slate-400">{{ $customer->sales->count() }} bills generated</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Paid to Date</div>
            <div class="text-base font-bold text-emerald-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalPaid, 2) }}</div>
            <div class="text-[10px] text-emerald-600">Verified received amount</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-rose-600 uppercase tracking-wider">Outstanding Balance</div>
            <div class="text-base font-bold {{ $customer->current_balance > 0 ? 'text-rose-700' : 'text-emerald-700' }} font-mono mt-0.5">
                {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($customer->current_balance, 2) }}
            </div>
            <div class="text-[10px] text-slate-400">Current receivable</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Delivery Address</div>
            <div class="text-xs text-slate-700 mt-1 truncate">{{ $customer->address ?: 'Not specified' }}</div>
            <div class="text-[11px] text-slate-400">{{ $customer->city ?? '' }} {{ $customer->pincode ?? '' }}</div>
        </div>
    </div>

    <!-- Sales History Table (Section 6: Purchase History) -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
            Sales & Invoicing History
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Invoice No</th>
                        <th class="py-2.5 px-3">Date</th>
                        <th class="py-2.5 px-3 text-right">Bill Total</th>
                        <th class="py-2.5 px-3 text-right">Paid Amount</th>
                        <th class="py-2.5 px-3 text-right">Due Amount</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                        <th class="py-2.5 px-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customer->sales as $sale)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">
                                <a href="{{ route('sales.show', $sale->id) }}" class="hover:text-amber-600">{{ $sale->invoice_number }}</a>
                            </td>
                            <td class="py-2.5 px-3 text-slate-500">{{ $sale->sale_date->format('d M Y') }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->grand_total, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->paid_amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold {{ $sale->due_amount > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                                {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->due_amount, 2) }}
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $sale->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($sale->payment_status === 'partial' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                    {{ $sale->payment_status }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <a href="{{ route('sales.show', $sale->id) }}" class="text-amber-600 hover:underline font-medium">View Bill</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">No sales recorded for this customer yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Payments Ledger (Section 6: Payment history) -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
            Payment Receipts & Ledger Credits
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Receipt No</th>
                        <th class="py-2.5 px-3">Date</th>
                        <th class="py-2.5 px-3">Payment Method</th>
                        <th class="py-2.5 px-3">Reference / Transaction</th>
                        <th class="py-2.5 px-3 text-right">Amount Received</th>
                        <th class="py-2.5 px-3">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customer->payments as $pay)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">{{ $pay->payment_number }}</td>
                            <td class="py-2.5 px-3 text-slate-500">{{ $pay->payment_date->format('d M Y') }}</td>
                            <td class="py-2.5 px-3 font-mono uppercase text-[11px] text-slate-700">{{ $pay->payment_method }}</td>
                            <td class="py-2.5 px-3 text-slate-600 font-mono text-[11px]">{{ $pay->transaction_reference ?? '-' }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($pay->amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-slate-500 text-[11px]">{{ $pay->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400">No payment transactions recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Collect Payment Modal -->
    <div x-show="payModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="payModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Collect Customer Ledger Payment</h3>
                <button @click="payModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form method="POST" action="{{ route('customers.payment', $customer->id) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Current Due Balance</label>
                    <div class="px-3 py-1.5 bg-rose-50 border border-rose-200 text-rose-800 rounded font-bold font-mono text-sm">
                        {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($customer->current_balance, 2) }}
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Amount Received ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                    <input type="number" step="0.01" name="amount" min="1" max="{{ $customer->current_balance }}" value="{{ $customer->current_balance }}" required 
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
                            <option value="cash">Cash</option>
                            <option value="upi">UPI (GPay / PhonePe / Paytm)</option>
                            <option value="card">Card (Debit / Credit)</option>
                            <option value="bank_transfer">Bank Transfer (NEFT / IMPS)</option>
                            <option value="cheque">Cheque</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Transaction Ref / Cheque No.</label>
                    <input type="text" name="transaction_reference" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none" placeholder="UPI Ref / Bank UTR / Cheque #">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Receipt Notes</label>
                    <textarea name="notes" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Optional notes"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="payModal = false" class="px-3 py-1.5 border border-slate-300 rounded text-xs text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded text-xs shadow-xs transition">Credit to Ledger</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
