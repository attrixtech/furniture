@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <div class="text-[11px] font-mono text-slate-400 uppercase tracking-wider">Product Code: {{ $product->sku }}</div>
            <h1 class="text-base font-bold text-slate-900">{{ $product->name }}</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('products.edit', $product->id) }}" class="inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white font-medium px-3 py-1.5 rounded text-xs transition">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <a href="{{ route('products.index') }}" class="text-xs text-slate-600 hover:text-slate-900 flex items-center gap-1 font-medium">
                <i class="fa-solid fa-arrow-left"></i> Catalog
            </a>
        </div>
    </div>

    <!-- Overview Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] text-slate-500 font-medium">Selling Price</div>
            <div class="text-base font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($product->selling_price, 2) }}</div>
            <div class="text-[10px] text-slate-400">MRP: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($product->mrp, 2) }}</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] text-slate-500 font-medium">Purchase / Cost Price</div>
            <div class="text-base font-bold text-slate-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($product->purchase_price, 2) }}</div>
            <div class="text-[10px] text-emerald-600 font-medium">Profit Margin: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($product->selling_price - $product->purchase_price, 2) }}</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] text-slate-500 font-medium">Available Stock</div>
            <div class="text-base font-bold text-slate-900 font-mono mt-0.5">{{ $product->stock }} Units</div>
            <div class="text-[10px] {{ $product->stock <= $product->alert_quantity ? 'text-amber-600 font-bold' : 'text-slate-400' }}">
                Alert Qty: {{ $product->alert_quantity }}
            </div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] text-slate-500 font-medium">Category & Brand</div>
            <div class="text-xs font-bold text-slate-800 mt-1 truncate">{{ $product->category->name ?? 'Unassigned' }}</div>
            <div class="text-[11px] text-slate-500 truncate">{{ $product->brand ?? config('branding.name') }}</div>
        </div>
    </div>

    <!-- Specifications Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
            Furniture Specifications & Joinery Attributes
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-100 text-xs">
            <div class="p-4 space-y-2.5">
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-500">Primary Material:</span>
                    <span class="font-semibold text-slate-800">{{ $product->material ?? 'Solid Wood' }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-500">Colour / Shade:</span>
                    <span class="font-semibold text-slate-800">{{ $product->colour ?? 'Standard' }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-500">Finish / Polish:</span>
                    <span class="font-semibold text-slate-800">{{ $product->finish ?? 'Melamine / PU' }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-500">Upholstery:</span>
                    <span class="font-semibold text-slate-800">{{ $product->upholstery_type ?? 'None' }}</span>
                </div>
            </div>

            <div class="p-4 space-y-2.5">
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-500">Dimensions (L &times; W &times; H):</span>
                    <span class="font-semibold text-slate-800">
                        {{ $product->length ?? '-' }} &times; {{ $product->width ?? '-' }} &times; {{ $product->height ?? '-' }} cm
                    </span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-500">Product Weight:</span>
                    <span class="font-semibold text-slate-800">{{ $product->weight ? $product->weight . ' kg' : '-' }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-500">Warranty Period:</span>
                    <span class="font-semibold text-slate-800">{{ $product->warranty_period ?? '1 Year' }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-500">Barcode / EAN:</span>
                    <span class="font-mono font-semibold text-slate-800">{{ $product->barcode ?? 'None' }}</span>
                </div>
            </div>
        </div>
        @if($product->description)
            <div class="p-4 bg-slate-50/50 border-t border-slate-100 text-xs text-slate-700">
                <span class="font-bold text-slate-800">Description:</span> {{ $product->description }}
            </div>
        @endif
    </div>

    <!-- Variations Section -->
    @if($product->has_variations && $product->variations->isNotEmpty())
        <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
                Available Variations & Stock Allocation
            </div>
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50 font-semibold text-slate-600">
                        <th class="p-2.5">Variation Name</th>
                        <th class="p-2.5">Variation SKU</th>
                        <th class="p-2.5 text-right">Cost ({{ \App\Support\CountryProfile::currencySymbol() }})</th>
                        <th class="p-2.5 text-right">Selling Price ({{ \App\Support\CountryProfile::currencySymbol() }})</th>
                        <th class="p-2.5 text-center">Available Stock</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($product->variations as $var)
                        <tr>
                            <td class="p-2.5 font-bold text-slate-800">{{ $var->name }}</td>
                            <td class="p-2.5 font-mono text-slate-500 text-[11px]">{{ $var->sku }}</td>
                            <td class="p-2.5 text-right font-mono text-slate-600">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($var->purchase_price, 2) }}</td>
                            <td class="p-2.5 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($var->selling_price, 2) }}</td>
                            <td class="p-2.5 text-center font-bold text-slate-900">
                                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[11px]">
                                    {{ $var->stock }} in stock
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Stock Movement History -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
            Recent Stock Movement Audit Log
        </div>
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/50 font-semibold text-slate-600">
                    <th class="p-2.5">Date & Time</th>
                    <th class="p-2.5">Type</th>
                    <th class="p-2.5 text-center">Quantity</th>
                    <th class="p-2.5 text-center">Before &rarr; After</th>
                    <th class="p-2.5">Notes / Reference</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($product->stockMovements as $move)
                    <tr>
                        <td class="p-2.5 text-slate-500">{{ $move->created_at->format('d M Y, h:i A') }}</td>
                        <td class="p-2.5">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                {{ $move->quantity > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ str_replace('_', ' ', $move->type) }}
                            </span>
                        </td>
                        <td class="p-2.5 text-center font-mono font-bold {{ $move->quantity > 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                            {{ $move->quantity > 0 ? '+' : '' }}{{ $move->quantity }}
                        </td>
                        <td class="p-2.5 text-center font-mono text-slate-600 text-[11px]">
                            {{ $move->stock_before }} &rarr; {{ $move->stock_after }}
                        </td>
                        <td class="p-2.5 text-slate-600 text-[11px]">{{ $move->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-slate-400">No stock movements logged yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
