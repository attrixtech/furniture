@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="{ 
    hasVariations: false,
    variations: [],
    addVariation() {
        this.variations.push({
            name: '',
            sku: '{{ 'VAR-' . time() . '-' }}' + (this.variations.length + 1),
            purchase_price: document.getElementById('purchase_price').value || 0,
            selling_price: document.getElementById('selling_price').value || 0,
            mrp: document.getElementById('mrp').value || 0,
            stock: 1
        });
    },
    removeVariation(index) {
        this.variations.splice(index, 1);
    }
}">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Add New Furniture Product</h1>
            <p class="text-xs text-slate-500">Record showroom product details, timber specifications and variations</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-xs text-slate-600 hover:text-slate-900 flex items-center gap-1 font-medium">
            <i class="fa-solid fa-arrow-left"></i> Back to Catalog
        </a>
    </div>

    <form method="POST" action="{{ route('products.store') }}" class="space-y-4">
        @csrf

        <!-- 1. GENERAL INFORMATION -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2 flex items-center gap-1.5">
                <i class="fa-solid fa-cube text-amber-500"></i> General Information
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none"
                           placeholder="e.g. Heritage Solid Teak Wood Bed">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">SKU / Product Code *</label>
                    <input type="text" name="sku" value="{{ old('sku', 'FUR-' . strtoupper(Str::random(6))) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Category *</label>
                    <select name="category_id" required class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Brand / Maker</label>
                    <input type="text" name="brand" value="{{ old('brand', config('branding.name')) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Barcode (EAN / UPC)</label>
                    <input type="text" name="barcode" value="{{ old('barcode') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none" placeholder="e.g. 890123456789">
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Product Description</label>
                    <textarea name="description" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Detailed showroom specifications, joinery style, cushions and care instructions">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 2. PRICING & INVENTORY -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2 flex items-center gap-1.5">
                <i class="fa-solid fa-indian-rupee-sign text-emerald-600"></i> Pricing & Stock Levels
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Purchase Price ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                    <input type="number" step="0.01" name="purchase_price" id="purchase_price" value="{{ old('purchase_price', 0) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Selling Price ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                    <input type="number" step="0.01" name="selling_price" id="selling_price" value="{{ old('selling_price', 0) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold text-slate-900 focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">MRP ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                    <input type="number" step="0.01" name="mrp" id="mrp" value="{{ old('mrp', 0) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Initial Stock Quantity *</label>
                    <input type="number" name="stock" value="{{ old('stock', 5) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Low Stock Alert *</label>
                    <input type="number" name="alert_quantity" value="{{ old('alert_quantity', 2) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono focus:ring-1 focus:ring-amber-500 outline-none">
                </div>
            </div>
        </div>

        <!-- 3. FURNITURE-SPECIFIC ATTRIBUTES -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2 flex items-center gap-1.5">
                <i class="fa-solid fa-couch text-amber-600"></i> Furniture Specific Attributes
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Material</label>
                    <select name="material" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="">Select Material</option>
                        <option value="Teak">Teak Wood</option>
                        <option value="Sheesham">Sheesham Wood (Rosewood)</option>
                        <option value="Wood">Solid Hardwood</option>
                        <option value="MDF">MDF Board</option>
                        <option value="Plywood">Commercial / Marine Plywood</option>
                        <option value="Metal">Forged Iron / Steel</option>
                        <option value="Plastic">Engineered Polymer</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Colour / Shade</label>
                    <input type="text" name="colour" value="{{ old('colour') }}" placeholder="e.g. Honey Oak, Walnut, Emerald" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Finish Type</label>
                    <input type="text" name="finish" value="{{ old('finish') }}" placeholder="e.g. Matte PU, High Gloss, Melamine" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Upholstery Type</label>
                    <input type="text" name="upholstery_type" value="{{ old('upholstery_type') }}" placeholder="e.g. Premium Velvet, Leatherette, Linen" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <!-- Dimensions -->
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Length (cm / in)</label>
                    <input type="number" step="0.1" name="length" value="{{ old('length') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Length">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Width (cm / in)</label>
                    <input type="number" step="0.1" name="width" value="{{ old('width') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Width">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Height (cm / in)</label>
                    <input type="number" step="0.1" name="height" value="{{ old('height') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Height">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Weight (kg)</label>
                    <input type="number" step="0.1" name="weight" value="{{ old('weight') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Weight in kg">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Warranty Period</label>
                    <input type="text" name="warranty_period" value="{{ old('warranty_period', '3 Years') }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="e.g. 5 Years on Timber">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="active">Active (Available for Sale)</option>
                        <option value="inactive">Inactive (Discontinued)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- 4. PRODUCT VARIATIONS (Sofa 3/2/1, Bed King/Queen, Wardrobe 2/3/4 door) -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="has_variations" id="has_variations" x-model="hasVariations" value="1" 
                           class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                    <label for="has_variations" class="text-xs font-bold text-slate-800 uppercase tracking-wide cursor-pointer">
                        This Product Has Variations (e.g. 3-Seater/2-Seater, King/Queen, 2/3/4-Door)
                    </label>
                </div>
                <button type="button" x-show="hasVariations" @click="addVariation()" 
                        class="px-2.5 py-1 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs transition">
                    + Add Variation
                </button>
            </div>

            <div x-show="hasVariations" class="space-y-2">
                <div class="text-[11px] text-slate-500">
                    Define sizes, seating configurations or finishes with their individual SKU, cost price, selling price and stock.
                </div>

                <template x-for="(v, index) in variations" :key="index">
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded grid grid-cols-2 md:grid-cols-6 gap-2 items-end">
                        <div>
                            <label class="block text-[11px] font-medium text-slate-700 mb-0.5">Variation Name *</label>
                            <input type="text" :name="'variations['+index+'][name]'" x-model="v.name" required
                                   placeholder="e.g. King Size" class="w-full px-2.5 py-1 border border-slate-300 rounded text-xs bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-700 mb-0.5">Variation SKU *</label>
                            <input type="text" :name="'variations['+index+'][sku]'" x-model="v.sku" required
                                   class="w-full px-2.5 py-1 border border-slate-300 rounded text-xs font-mono bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-700 mb-0.5">Cost ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                            <input type="number" step="0.01" :name="'variations['+index+'][purchase_price]'" x-model="v.purchase_price" required
                                   class="w-full px-2.5 py-1 border border-slate-300 rounded text-xs font-mono bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-700 mb-0.5">Selling Price ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                            <input type="number" step="0.01" :name="'variations['+index+'][selling_price]'" x-model="v.selling_price" required
                                   class="w-full px-2.5 py-1 border border-slate-300 rounded text-xs font-mono font-bold bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-700 mb-0.5">Stock Qty *</label>
                            <input type="number" :name="'variations['+index+'][stock]'" x-model="v.stock" required
                                   class="w-full px-2.5 py-1 border border-slate-300 rounded text-xs font-mono bg-white">
                        </div>
                        <div class="flex items-center justify-end pb-1">
                            <button type="button" @click="removeVariation(index)" class="text-rose-600 hover:text-rose-800 text-xs font-semibold px-2 py-1">
                                <i class="fa-solid fa-trash-can"></i> Remove
                            </button>
                        </div>
                    </div>
                </template>

                <div x-show="variations.length === 0" class="text-center py-4 bg-slate-50 border border-dashed border-slate-300 rounded text-xs text-slate-500">
                    Click <strong>"+ Add Variation"</strong> above to add specific variations (e.g., 3-Seater, King, 4-Door).
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end gap-2 pt-2">
            <a href="{{ route('products.index') }}" class="px-4 py-2 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-100 transition">
                Cancel
            </a>
            <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                Save Furniture Product
            </button>
        </div>
    </form>
</div>
@endsection
