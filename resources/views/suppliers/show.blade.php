@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-6xl mx-auto" x-data="{ payModal: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <div class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider">Supplier Account & Ledger</div>
            <h1 class="text-base font-bold text-slate-900">{{ $supplier->name }}</h1>
            <div class="text-xs text-slate-500 flex items-center gap-3 mt-0.5">
                <span>Contact: {{ $supplier->contact_person ?? 'Manager' }} (📱 {{ $supplier->mobile }})</span>
                @if($supplier->email) <span>✉️ {{ $supplier->email }}</span> @endif
                @if($supplier->gstin) <span class="font-mono">GST: {{ $supplier->gstin }}</span> @endif
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if($supplier->current_balance > 0)
                <button type="button" @click="payModal = true" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded text-xs shadow-xs transition">
                    + Record Supplier Payment
                </button>
            @endif
            <a href="{{ route('purchases.create') }}" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                + New Purchase Order
            </a>
            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="px-3 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-50">
                Edit
            </a>
            <a href="{{ route('suppliers.index') }}" class="px-3 py-1.5 text-slate-500 hover:text-slate-800 text-xs">
                Back
            </a>
        </div>
    </div>

    <!-- Ledger Balances Summary -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Purchase Volume</div>
            <div class="text-base font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalPurchases, 2) }}</div>
            <div class="text-[10px] text-slate-400">{{ $supplier->purchases->count() }} purchase orders</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Amount Paid</div>
            <div class="text-base font-bold text-emerald-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalPaid, 2) }}</div>
            <div class="text-[10px] text-emerald-600">Disbursed via Bank/UPI/Cash</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-amber-700 uppercase tracking-wider">Payable Balance (We Owe)</div>
            <div class="text-base font-bold {{ $supplier->current_balance > 0 ? 'text-amber-700' : 'text-emerald-700' }} font-mono mt-0.5">
                {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($supplier->current_balance, 2) }}
            </div>
            <div class="text-[10px] text-slate-400">Current liability</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Location / Mill</div>
            <div class="text-xs text-slate-700 mt-1 truncate">{{ $supplier->address ?: 'Not specified' }}</div>
            <div class="text-[11px] text-slate-400">{{ $supplier->city ?? '' }} {{ $supplier->state ?? '' }}</div>
        </div>
    </div>

    <!-- Purchases History Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
            Purchase Orders & Raw Material Inward
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">PO Number</th>
                        <th class="py-2.5 px-3">PO Date</th>
                        <th class="py-2.5 px-3 text-right">Subtotal</th>
                        <th class="py-2.5 px-3 text-right">Tax & Freight</th>
                        <th class="py-2.5 px-3 text-right">Grand Total</th>
                        <th class="py-2.5 px-3 text-right">Paid</th>
                        <th class="py-2.5 px-3 text-right">Due Balance</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                        <th class="py-2.5 px-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($supplier->purchases as $po)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">
                                <a href="{{ route('purchases.show', $po->id) }}" class="hover:text-amber-600">{{ $po->purchase_number }}</a>
                            </td>
                            <td class="py-2.5 px-3 text-slate-500">{{ $po->purchase_date->format('d M Y') }}</td>
                            <td class="py-2.5 px-3 text-right font-mono">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($po->subtotal, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono text-slate-500">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($po->tax_amount + $po->shipping_charges, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($po->grand_total, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($po->paid_amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold {{ $po->due_amount > 0 ? 'text-amber-700' : 'text-slate-400' }}">
                                {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($po->due_amount, 2) }}
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $po->status === 'received' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $po->status }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <a href="{{ route('purchases.show', $po->id) }}" class="text-amber-600 hover:underline font-medium">View PO</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-6 text-center text-slate-400">No purchase orders on record for this vendor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Vendor Payments Log -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
            Vendor Disbursed Payments Log
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Voucher No</th>
                        <th class="py-2.5 px-3">Date</th>
                        <th class="py-2.5 px-3">Payment Method</th>
                        <th class="py-2.5 px-3">Reference / UTR</th>
                        <th class="py-2.5 px-3 text-right">Amount Disbursed</th>
                        <th class="py-2.5 px-3">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($supplier->payments as $pay)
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
                            <td colspan="6" class="py-6 text-center text-slate-400">No disbursements recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Record Payment Modal -->
    <div x-show="payModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="payModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Record Vendor Disbursement</h3>
                <button @click="payModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form method="POST" action="{{ route('suppliers.payment', $supplier->id) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Payable Balance to Supplier</label>
                    <div class="px-3 py-1.5 bg-amber-50 border border-amber-200 text-amber-900 rounded font-bold font-mono text-sm">
                        {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($supplier->current_balance, 2) }}
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Amount Paid ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                    <input type="number" step="0.01" name="amount" min="1" max="{{ $supplier->current_balance }}" value="{{ $supplier->current_balance }}" required 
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
                            <option value="bank_transfer">Bank Transfer (NEFT / RTGS)</option>
                            <option value="cheque">Bank Cheque</option>
                            <option value="upi">Business UPI</option>
                            <option value="cash">Cash</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Transaction Ref / UTR / Cheque #</label>
                    <input type="text" name="transaction_reference" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Bank UTR number">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Notes</label>
                    <textarea name="notes" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Payment remarks"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="payModal = false" class="px-3 py-1.5 border border-slate-300 rounded text-xs text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded text-xs shadow-xs transition">Confirm Disbursement</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
