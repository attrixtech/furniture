@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="{ payModal: false }">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <div class="text-[11px] font-mono text-slate-400 uppercase tracking-wider">Custom Furniture Production</div>
            <h1 class="text-base font-bold text-slate-900">{{ $customOrder->order_number }} &mdash; {{ $customOrder->product_name }}</h1>
        </div>
        <div class="flex items-center gap-2">
            @if($customOrder->balance_amount > 0)
                <button type="button" @click="payModal = true" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded text-xs shadow-xs transition">
                    + Collect Balance
                </button>
            @endif
            <a href="{{ route('custom-orders.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">&larr; Custom Orders</a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Agreed Price</div>
            <div class="text-lg font-bold font-mono text-slate-900 mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($customOrder->agreed_price, 2) }}</div>
        </div>
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider">Advance Paid</div>
            <div class="text-lg font-bold font-mono text-emerald-700 mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($customOrder->advance_amount, 2) }}</div>
        </div>
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-rose-600 uppercase tracking-wider">Balance Due</div>
            <div class="text-lg font-bold font-mono text-rose-700 mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($customOrder->balance_amount, 2) }}</div>
        </div>
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs text-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Customer</div>
            <div class="font-bold text-slate-900 mt-1">{{ $customOrder->customer->name }}</div>
            <div class="text-[11px] text-slate-500">{{ $customOrder->customer->mobile }}</div>
        </div>
    </div>

    <!-- Specs & Progress Updater -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-2 text-xs">
            <h3 class="font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-1.5">Specifications</h3>
            <div><strong>Dimensions:</strong> {{ $customOrder->custom_dimensions }}</div>
            <div><strong>Material:</strong> {{ $customOrder->material ?? '-' }}</div>
            <div><strong>Colour:</strong> {{ $customOrder->colour ?? '-' }}</div>
            <div><strong>Finish:</strong> {{ $customOrder->finish ?? '-' }}</div>
            <div><strong>Expected Completion:</strong> {{ $customOrder->expected_completion_date ? $customOrder->expected_completion_date->format('d M Y') : 'TBD' }}</div>
            @if($customOrder->production_notes)
                <div class="pt-1 text-slate-600"><strong>Notes:</strong> {{ $customOrder->production_notes }}</div>
            @endif
        </div>

        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-1.5">Update Production Progress</h3>
            <form method="POST" action="{{ route('custom-orders.progress', $customOrder->id) }}" class="space-y-2.5 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-medium text-slate-600 mb-0.5">Stage Status</label>
                        <select name="status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                            @foreach(['received', 'design_approved', 'in_production', 'polishing_finishing', 'quality_check', 'ready', 'delivered', 'cancelled'] as $st)
                                <option value="{{ $st }}" {{ $customOrder->status === $st ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $st)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-slate-600 mb-0.5">Progress %</label>
                        <input type="number" min="0" max="100" name="progress_percentage" value="{{ $customOrder->progress_percentage }}" class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono font-bold">
                    </div>
                </div>
                <div>
                    <input type="text" name="notes" placeholder="Progress update note (e.g. Carpentry frame complete)" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <button type="submit" class="px-4 py-1.5 bg-purple-600 hover:bg-purple-500 text-white font-bold rounded text-xs transition">Log Progress Update</button>
            </form>
        </div>
    </div>

    <!-- Progress History Log -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-3 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
            Workshop Production Timeline
        </div>
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/50 text-slate-600 font-semibold">
                    <th class="py-2 px-3">Date & Time</th>
                    <th class="py-2 px-3">Stage</th>
                    <th class="py-2 px-3 text-center">Progress</th>
                    <th class="py-2 px-3">Workshop Notes</th>
                    <th class="py-2 px-3">Updated By</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($customOrder->progressLogs as $log)
                    <tr>
                        <td class="py-2 px-3 text-slate-500">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                        <td class="py-2 px-3 font-bold uppercase text-[10px] text-purple-700">{{ str_replace('_', ' ', $log->status) }}</td>
                        <td class="py-2 px-3 text-center font-mono font-bold">{{ $log->progress_percentage }}%</td>
                        <td class="py-2 px-3 text-slate-700">{{ $log->notes }}</td>
                        <td class="py-2 px-3 text-slate-500">{{ $log->updatedBy->name ?? 'Staff' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Collect Balance Modal -->
    <div x-show="payModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="payModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Collect Balance for {{ $customOrder->order_number }}</h3>
                <button @click="payModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form method="POST" action="{{ route('custom-orders.payment', $customOrder->id) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Amount ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                    <input type="number" step="0.01" max="{{ $customOrder->balance_amount }}" name="amount" value="{{ $customOrder->balance_amount }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Date *</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Mode *</label>
                        <select name="payment_method" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs">
                            <option value="upi">UPI</option>
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="payModal = false" class="px-3 py-1.5 border border-slate-300 rounded text-xs">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-600 text-white font-bold rounded text-xs">Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
