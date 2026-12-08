@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Edit Product: {{ $product->name }}</h1>
            <p class="text-xs text-slate-500">Update specifications, pricing, timber materials and stock parameters</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('products.show', $product->id) }}" class="text-xs text-slate-600 hover:text-slate-900 flex items-center gap-1 font-medium">
                <i class="fa-solid fa-eye"></i> View Details
            </a>
            <a href="{{ route('products.index') }}" class="text-xs text-slate-600 hover:text-slate-900 flex items-center gap-1 font-medium">
                <i class="fa-solid fa-arrow-left"></i> Back to Catalog
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('products.update', $product->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- General Info -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">
                General Information
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">SKU *</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Category *</label>
                    <select name="category_id" required class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Brand</label>
                    <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Barcode</label>
                    <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Pricing & Stock -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">
                Pricing & Stock Parameters
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Cost Price ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                    <input type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Selling Price ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                    <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">MRP ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                    <input type="number" step="0.01" name="mrp" value="{{ old('mrp', $product->mrp) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Current Stock *</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Alert Quantity *</label>
                    <input type="number" name="alert_quantity" value="{{ old('alert_quantity', $product->alert_quantity) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>
            </div>
        </div>

        <!-- Furniture Specific Attributes -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">
                Furniture Specifications
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Material</label>
                    <select name="material" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="">Select Material</option>
                        @foreach(['Teak', 'Sheesham', 'Wood', 'MDF', 'Plywood', 'Metal', 'Plastic'] as $m)
                            <option value="{{ $m }}" {{ old('material', $product->material) == $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Colour / Shade</label>
                    <input type="text" name="colour" value="{{ old('colour', $product->colour) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Finish Type</label>
                    <input type="text" name="finish" value="{{ old('finish', $product->finish) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Upholstery Type</label>
                    <input type="text" name="upholstery_type" value="{{ old('upholstery_type', $product->upholstery_type) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Length (cm)</label>
                    <input type="number" step="0.1" name="length" value="{{ old('length', $product->length) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Width (cm)</label>
                    <input type="number" step="0.1" name="width" value="{{ old('width', $product->width) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Height (cm)</label>
                    <input type="number" step="0.1" name="height" value="{{ old('height', $product->height) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Warranty Period</label>
                    <input type="text" name="warranty_period" value="{{ old('warranty_period', $product->warranty_period) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="active" {{ $product->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $product->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Variations Section if product has variations -->
        @if($product->has_variations && $product->variations->isNotEmpty())
            <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
                <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">
                    Product Variations ({{ $product->variations->count() }})
                </h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                                <th class="p-2">Variation Name</th>
                                <th class="p-2">SKU</th>
                                <th class="p-2 text-right">Cost ({{ \App\Support\CountryProfile::currencySymbol() }})</th>
                                <th class="p-2 text-right">Selling Price ({{ \App\Support\CountryProfile::currencySymbol() }})</th>
                                <th class="p-2 text-center">Stock</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($product->variations as $var)
                                <tr>
                                    <td class="p-2 font-medium">{{ $var->name }}</td>
                                    <td class="p-2 font-mono text-slate-600">{{ $var->sku }}</td>
                                    <td class="p-2 text-right font-mono">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($var->purchase_price, 2) }}</td>
                                    <td class="p-2 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($var->selling_price, 2) }}</td>
                                    <td class="p-2 text-center font-bold text-slate-800">{{ $var->stock }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="flex items-center justify-end gap-2 pt-2">
            <a href="{{ route('products.index') }}" class="px-4 py-2 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-100">
                Cancel
            </a>
            <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                Update Product
            </button>
        </div>
    </form>
</div>
@endsection
