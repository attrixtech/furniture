@extends('layouts.app')

@section('content')
<div class="space-y-4" x-data="{ adjustModal: false, selectedProduct: null, selectedVariation: null, adjustType: 'add', adjustQty: 1, adjustReason: 'Stock Receipt / Inward' }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">4. Inventory & Stock Valuation</h1>
            <p class="text-xs text-slate-500">Track showroom stock, low-stock warnings, inventory valuation and manual adjustments</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('inventory.export') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 bg-white hover:bg-slate-50 transition shadow-2xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Export Stock (CSV/Excel)</span>
            </a>
            <a href="{{ route('inventory.damaged') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 border border-rose-200 text-rose-700 rounded text-xs font-medium hover:bg-rose-100 transition shadow-2xs">
                <span>Damaged Items</span>
            </a>
            <a href="{{ route('inventory.movements') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-900 text-white rounded text-xs font-medium hover:bg-slate-800 transition shadow-xs">
                <span>Stock Movement History</span>
            </a>
        </div>
    </div>

    <!-- Valuation KPI Cards (Section 5 Requirements) -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Units in Stock</div>
            <div class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ number_format($totalItems) }}</div>
            <div class="text-[10px] text-slate-400">Across all categories</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Cost Valuation (Purchase)</div>
            <div class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($purchaseValuation, 2) }}</div>
            <div class="text-[10px] text-slate-400">Total invested inventory cost</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Retail Valuation (Selling)</div>
            <div class="text-lg font-bold text-emerald-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($retailValuation, 2) }}</div>
            <div class="text-[10px] text-emerald-600 font-medium">Estimated realization</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-amber-700 uppercase tracking-wider">Low / Out of Stock</div>
            <div class="text-lg font-bold text-amber-600 font-mono mt-0.5">{{ $lowStockCount }} Low &bull; {{ $outOfStockCount }} Out</div>
            <div class="text-[10px] text-slate-400">Requires purchase reorder</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('inventory.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search products by SKU or name..."
                       class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
            </div>
            <div>
                <select name="category_id" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-1.5">
                <select name="stock_status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Stock</option>
                    <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Low Stock Alerts</option>
                    <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Out of Stock (0)</option>
                    <option value="in" {{ request('stock_status') == 'in' ? 'selected' : '' }}>In Stock (> Alert)</option>
                </select>
                <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white rounded text-xs font-medium hover:bg-slate-800 transition">Filter</button>
            </div>
        </form>
    </div>

    <!-- Inventory Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Product / SKU</th>
                        <th class="py-2.5 px-3">Category</th>
                        <th class="py-2.5 px-3 text-right">Cost Price</th>
                        <th class="py-2.5 px-3 text-right">Selling Price</th>
                        <th class="py-2.5 px-3 text-center">Available Stock</th>
                        <th class="py-2.5 px-3 text-center">Alert Threshold</th>
                        <th class="py-2.5 px-3 text-right">Inventory Cost Value</th>
                        <th class="py-2.5 px-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $prod)
                        <tr class="hover:bg-slate-50 transition {{ $prod->stock <= $prod->alert_quantity ? 'bg-amber-50/20' : '' }}">
                            <td class="py-2.5 px-3">
                                <div class="font-bold text-slate-900">{{ $prod->name }}</div>
                                <div class="text-[11px] font-mono text-slate-400">SKU: {{ $prod->sku }}</div>
                                @if($prod->has_variations && $prod->variations->isNotEmpty())
                                    <div class="mt-1 space-y-0.5">
                                        @foreach($prod->variations as $var)
                                            <div class="text-[10px] text-slate-600 flex items-center justify-between bg-slate-100/70 px-1.5 py-0.5 rounded">
                                                <span>{{ $var->name }} ({{ $var->sku }}):</span>
                                                <span class="font-bold {{ $var->stock <= $var->alert_quantity ? 'text-amber-700' : 'text-slate-800' }}">{{ $var->stock }} in stock</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $prod->category->name ?? 'N/A' }}</td>
                            <td class="py-2.5 px-3 text-right font-mono text-slate-600">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($prod->purchase_price, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($prod->selling_price, 2) }}</td>
                            <td class="py-2.5 px-3 text-center">
                                @if($prod->stock <= 0)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">0 (Out of stock)</span>
                                @elseif($prod->stock <= $prod->alert_quantity)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">{{ $prod->stock }} (Low Stock)</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">{{ $prod->stock }} In Stock</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono text-slate-500">{{ $prod->alert_quantity }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-800">
                                {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($prod->stock * $prod->purchase_price, 2) }}
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <button type="button" 
                                        @click="selectedProduct = {{ $prod->id }}; selectedVariation = null; adjustModal = true"
                                        class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-medium transition">
                                    Adjust Stock
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No inventory products found matching filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Stock Adjustment Modal (Section 5: Manual stock adjustments) -->
    <div x-show="adjustModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="adjustModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Manual Stock Adjustment</h3>
                <button @click="adjustModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form method="POST" action="{{ route('inventory.adjust') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="product_id" :value="selectedProduct">
                <input type="hidden" name="variation_id" :value="selectedVariation">

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Adjustment Type *</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center gap-2 p-2 border rounded cursor-pointer" :class="adjustType === 'add' ? 'border-emerald-500 bg-emerald-50 text-emerald-800 font-bold' : 'border-slate-300'">
                            <input type="radio" name="type" value="add" x-model="adjustType" class="hidden">
                            <span>+ Stock In (Add)</span>
                        </label>
                        <label class="flex items-center gap-2 p-2 border rounded cursor-pointer" :class="adjustType === 'subtract' ? 'border-rose-500 bg-rose-50 text-rose-800 font-bold' : 'border-slate-300'">
                            <input type="radio" name="type" value="subtract" x-model="adjustType" class="hidden">
                            <span>- Stock Out (Deduct)</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Quantity *</label>
                    <input type="number" name="quantity" min="1" x-model="adjustQty" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Reason *</label>
                    <select name="reason" x-model="adjustReason" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="Showroom Display Wear / Sample">Showroom Display Wear / Sample</option>
                        <option value="Inventory Physical Count Correction">Inventory Physical Count Correction</option>
                        <option value="Customer Return">Customer Return</option>
                        <option value="Supplier Direct Inward">Supplier Direct Inward</option>
                        <option value="Damaged / Write-off">Damaged / Write-off</option>
                        <option value="Internal Use / Shop Utility">Internal Use / Shop Utility</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Audit Notes</label>
                    <textarea name="notes" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Optional notes for transaction audit trail"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="adjustModal = false" class="px-3 py-1.5 border border-slate-300 rounded text-xs text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">Confirm Stock Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
