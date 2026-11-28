@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Complete Stock Movement History (Audit Trail)</h1>
            <p class="text-xs text-slate-500">Verified log of all inventory additions, deductions, sales, purchases, adjustments and returns</p>
        </div>
        <a href="{{ route('inventory.index') }}" class="px-3 py-1.5 border border-slate-300 rounded text-xs text-slate-700 hover:bg-slate-50 font-medium">
            Back to Inventory
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('inventory.movements') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            <div>
                <select name="type" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Movement Types</option>
                    <option value="purchase_receive" {{ request('type') == 'purchase_receive' ? 'selected' : '' }}>Purchase Receiving (+)</option>
                    <option value="sale_deduct" {{ request('type') == 'sale_deduct' ? 'selected' : '' }}>Sale Deduction (-)</option>
                    <option value="manual_adjustment" {{ request('type') == 'manual_adjustment' ? 'selected' : '' }}>Manual Stock Adjustment (+/-)</option>
                    <option value="damaged" {{ request('type') == 'damaged' ? 'selected' : '' }}>Damaged Furniture (-)</option>
                </select>
            </div>
            <div>
                <select name="product_id" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">Filter by Product</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-1.5 bg-slate-900 text-white rounded text-xs font-medium hover:bg-slate-800 transition">Filter</button>
                @if(request()->hasAny(['type', 'product_id']))
                    <a href="{{ route('inventory.movements') }}" class="text-xs text-slate-500 hover:text-slate-800">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Movements Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Date & Time</th>
                        <th class="py-2.5 px-3">Product Name & SKU</th>
                        <th class="py-2.5 px-3">Type</th>
                        <th class="py-2.5 px-3 text-center">Qty Change</th>
                        <th class="py-2.5 px-3 text-center">Before &rarr; After</th>
                        <th class="py-2.5 px-3">Reference / Notes</th>
                        <th class="py-2.5 px-3">Logged By</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($movements as $m)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">{{ $m->created_at->format('d M Y, h:i A') }}</td>
                            <td class="py-2.5 px-3 font-bold text-slate-900">
                                {{ $m->product->name }}
                                @if($m->variation)
                                    <span class="text-[10px] text-slate-500 font-normal">({{ $m->variation->name }})</span>
                                @endif
                                <div class="text-[10px] font-mono text-slate-400">SKU: {{ $m->product->sku }}</div>
                            </td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $m->quantity > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ str_replace('_', ' ', $m->type) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono font-bold {{ $m->quantity > 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono text-slate-600 text-[11px]">
                                {{ $m->stock_before }} &rarr; {{ $m->stock_after }}
                            </td>
                            <td class="py-2.5 px-3 text-slate-600 text-[11px]">{{ $m->notes ?? '-' }}</td>
                            <td class="py-2.5 px-3 text-slate-500 text-[11px]">{{ $m->user->name ?? 'System' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No stock movements found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($movements->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $movements->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
