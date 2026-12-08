@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">2. Furniture Products Management</h1>
            <p class="text-xs text-slate-500">Catalog of showroom furniture items, materials, variations & stock alerts</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('products.create') }}" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-3 py-1.5 rounded text-xs shadow-xs transition">
                <i class="fa-solid fa-plus"></i> Add New Product
            </a>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
            <div class="lg:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search by product name, SKU, barcode, brand..."
                       class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
            </div>

            <div>
                <select name="category_id" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Categories</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="material" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Materials</option>
                    @foreach(['Teak', 'Sheesham', 'Wood', 'MDF', 'Plywood', 'Metal', 'Plastic'] as $mat)
                        <option value="{{ $mat }}" {{ request('material') == $mat ? 'selected' : '' }}>{{ $mat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-1.5">
                <select name="stock_status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Stock Levels</option>
                    <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Low Stock Alerts</option>
                    <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Out of Stock</option>
                </select>
                <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-white font-medium rounded text-xs transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'category_id', 'material', 'stock_status']))
                    <a href="{{ route('products.index') }}" class="p-1.5 text-slate-500 hover:text-slate-800" title="Reset Filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Product Name & Specifications</th>
                        <th class="py-2.5 px-3">Category</th>
                        <th class="py-2.5 px-3">Material & Finish</th>
                        <th class="py-2.5 px-3 text-right">Cost Price</th>
                        <th class="py-2.5 px-3 text-right">Selling Price</th>
                        <th class="py-2.5 px-3 text-center">Stock</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                        <th class="py-2.5 px-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-2.5 px-3">
                                <div class="font-bold text-slate-900">
                                    <a href="{{ route('products.show', $product->id) }}" class="hover:text-amber-600">
                                        {{ $product->name }}
                                    </a>
                                </div>
                                <div class="text-[11px] text-slate-500 flex items-center gap-2 mt-0.5">
                                    <span class="font-mono bg-slate-100 px-1 rounded text-slate-700">SKU: {{ $product->sku }}</span>
                                    @if($product->brand)
                                        <span>Brand: {{ $product->brand }}</span>
                                    @endif
                                    @if($product->has_variations)
                                        <span class="px-1.5 py-0.2 rounded bg-purple-100 text-purple-700 font-semibold text-[10px]">
                                            {{ $product->variations->count() }} Variations
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-2.5 px-3 text-slate-700">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium text-[11px]">
                                    {{ $product->category->name ?? 'Unassigned' }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-slate-600 text-[11px]">
                                <div><span class="font-medium text-slate-700">Mat:</span> {{ $product->material ?? '-' }}</div>
                                <div><span class="font-medium text-slate-700">Color/Fin:</span> {{ $product->colour ?? '-' }} / {{ $product->finish ?? '-' }}</div>
                            </td>
                            <td class="py-2.5 px-3 text-right text-slate-600 font-mono">
                                {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($product->purchase_price, 2) }}
                            </td>
                            <td class="py-2.5 px-3 text-right font-bold text-slate-900 font-mono">
                                {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($product->selling_price, 2) }}
                                @if($product->mrp > $product->selling_price)
                                    <div class="text-[10px] text-slate-400 line-through">MRP: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($product->mrp) }}</div>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                @if($product->stock <= 0)
                                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-rose-100 text-rose-800">Out of Stock (0)</span>
                                @elseif($product->stock <= $product->alert_quantity)
                                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-800">Low Stock ({{ $product->stock }})</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800">{{ $product->stock }} in stock</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                @if($product->status === 'active')
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Active</span>
                                @else
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500">Inactive</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-right space-x-1">
                                <a href="{{ route('products.show', $product->id) }}" class="p-1.5 text-slate-500 hover:text-blue-600 rounded hover:bg-slate-100" title="View Specifications">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('products.edit', $product->id) }}" class="p-1.5 text-slate-500 hover:text-amber-600 rounded hover:bg-slate-100" title="Edit Product">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form method="POST" action="{{ route('products.destroy', $product->id) }}" class="inline" onsubmit="return confirm('Delete product {{ addslashes($product->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded hover:bg-rose-50" title="Delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No furniture products match your query.</td>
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
</div>
@endsection
