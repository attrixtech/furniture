@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="{ recordModal: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Damaged Furniture Records (Section 5)</h1>
            <p class="text-xs text-slate-500">Track showroom transit damages, display wear, defective joinery and repair status</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="recordModal = true" class="inline-flex items-center gap-1.5 bg-rose-600 hover:bg-rose-500 text-white font-bold px-3 py-1.5 rounded text-xs shadow-xs transition">
                <span>+ Report Damaged Item</span>
            </button>
            <a href="{{ route('inventory.index') }}" class="px-3 py-1.5 border border-slate-300 rounded text-xs text-slate-700 hover:bg-slate-50 font-medium">
                Back to Inventory
            </a>
        </div>
    </div>

    <!-- Loss Banner -->
    <div class="bg-rose-50 border border-rose-200 p-3.5 rounded-lg flex items-center justify-between text-xs">
        <div>
            <div class="font-bold text-rose-900">Total Recorded Damage Loss Valuation</div>
            <div class="text-[11px] text-rose-700">Cumulative loss from reported broken, chipped or ruined furniture stock</div>
        </div>
        <div class="text-lg font-bold text-rose-800 font-mono">
            {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalLoss, 2) }}
        </div>
    </div>

    <!-- Damaged List Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Date</th>
                        <th class="py-2.5 px-3">Product Item</th>
                        <th class="py-2.5 px-3 text-center">Damaged Qty</th>
                        <th class="py-2.5 px-3 text-right">Loss Amount</th>
                        <th class="py-2.5 px-3">Reason</th>
                        <th class="py-2.5 px-3">Remarks</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($damagedItems as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">{{ $item->reported_date->format('d M Y') }}</td>
                            <td class="py-2.5 px-3 font-bold text-slate-900">
                                {{ $item->product->name }}
                                @if($item->variation)
                                    <span class="text-[10px] text-slate-500 font-normal">({{ $item->variation->name }})</span>
                                @endif
                                <div class="text-[10px] font-mono text-slate-400">SKU: {{ $item->product->sku }}</div>
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono font-bold text-rose-700">{{ $item->quantity }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($item->loss_amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-slate-700 font-medium">{{ ucwords(str_replace('_', ' ', $item->reason)) }}</td>
                            <td class="py-2.5 px-3 text-slate-500 text-[11px]">{{ $item->remarks ?? '-' }}</td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $item->status === 'repaired' ? 'bg-emerald-100 text-emerald-800' : ($item->status === 'written_off' ? 'bg-slate-100 text-slate-600' : 'bg-rose-100 text-rose-800') }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No damaged furniture items reported.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($damagedItems->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $damagedItems->links() }}
            </div>
        @endif
    </div>

    <!-- Report Damaged Modal -->
    <div x-show="recordModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="recordModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Report Damaged Furniture Item</h3>
                <button @click="recordModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form method="POST" action="{{ route('inventory.storeDamaged') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Select Product *</label>
                    <select name="product_id" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="">-- Choose Item --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} (Available: {{ $p->stock }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Damaged Qty *</label>
                        <input type="number" name="quantity" min="1" value="1" required 
                               class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold focus:ring-1 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Reported Date *</label>
                        <input type="date" name="reported_date" value="{{ date('Y-m-d') }}" required 
                               class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Damage Reason *</label>
                    <select name="reason" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="transit damage">Transit / Delivery Truck Breakage</option>
                        <option value="showroom display wear">Showroom Floor Display Wear</option>
                        <option value="defective material">Defective Timber / Joinery Weakness</option>
                        <option value="handling accident">Unloading / Warehouse Handling Accident</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Remarks / Details</label>
                    <textarea name="remarks" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Describe damage location (e.g. cracked leg, torn fabric)"></textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="deduct_stock" id="deduct_stock" value="1" checked class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                    <label for="deduct_stock" class="text-xs text-slate-700 cursor-pointer">Immediately deduct from available inventory stock</label>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="recordModal = false" class="px-3 py-1.5 border border-slate-300 rounded text-xs text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-rose-600 hover:bg-rose-500 text-white font-bold rounded text-xs shadow-xs transition">Record Damage</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
