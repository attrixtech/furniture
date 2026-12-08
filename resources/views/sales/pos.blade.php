@extends('layouts.app')

@section('content')
<div class="space-y-4" x-data="{
    cart: [],
    searchQuery: '',
    selectedCategory: '',
    products: {{ Js::from($products) }},
    customers: {{ Js::from($customers) }},
    customerId: '',
    discount: 0,
    taxRate: {{ $defaultGst }},
    deliveryCharges: 0,
    additionalCharges: 0,
    paymentMethod: 'cash',
    paidAmount: null,
    createDelivery: false,
    deliveryAddress: '',
    deliveryPhone: '',
    createInstallation: false,
    notes: '',

    get filteredProducts() {
        return this.products.filter(p => {
            let matchCat = !this.selectedCategory || p.category_id == this.selectedCategory;
            let query = this.searchQuery.toLowerCase().trim();
            let matchSearch = !query || p.name.toLowerCase().includes(query) || (p.sku && p.sku.toLowerCase().includes(query)) || (p.barcode && p.barcode.includes(query));
            return matchCat && matchSearch;
        });
    },

    addToCart(product, variation = null) {
        let itemId = variation ? `v-${variation.id}` : `p-${product.id}`;
        let existing = this.cart.find(c => c.id === itemId);

        let maxStock = variation ? variation.stock : product.stock;
        if (maxStock <= 0) {
            alert('This item is currently out of stock.');
            return;
        }

        if (existing) {
            if (existing.quantity >= maxStock) {
                alert(`Cannot add more. Only ${maxStock} available in stock.`);
                return;
            }
            existing.quantity++;
        } else {
            this.cart.push({
                id: itemId,
                product_id: product.id,
                variation_id: variation ? variation.id : null,
                name: product.name + (variation ? ` (${variation.name})` : ''),
                sku: variation ? variation.sku : product.sku,
                unit_price: variation ? parseFloat(variation.selling_price) : parseFloat(product.selling_price),
                mrp: variation ? parseFloat(variation.mrp || variation.selling_price) : parseFloat(product.mrp || product.selling_price),
                quantity: 1,
                max_stock: maxStock,
                discount: 0
            });
        }
        this.updatePaidDefault();
    },

    removeFromCart(index) {
        this.cart.splice(index, 1);
        this.updatePaidDefault();
    },

    updateQty(item, delta) {
        let newQty = item.quantity + delta;
        if (newQty <= 0) {
            return;
        }
        if (newQty > item.max_stock) {
            alert(`Only ${item.max_stock} available in stock.`);
            return;
        }
        item.quantity = newQty;
        this.updatePaidDefault();
    },

    subtotal() {
        return this.cart.reduce((sum, item) => sum + (item.quantity * item.unit_price) - parseFloat(item.discount || 0), 0);
    },

    taxAmount() {
        let taxable = Math.max(0, this.subtotal() - parseFloat(this.discount || 0));
        return (taxable * parseFloat(this.taxRate || 0)) / 100;
    },

    grandTotal() {
        let total = (this.subtotal() - parseFloat(this.discount || 0)) + this.taxAmount() + parseFloat(this.deliveryCharges || 0) + parseFloat(this.additionalCharges || 0);
        return Math.max(0, Math.round(total * 100) / 100);
    },

    updatePaidDefault() {
        if (this.paidAmount === null || this.paidAmount == 0) {
            this.paidAmount = this.grandTotal();
        }
    },

    setPaidFull() {
        this.paidAmount = this.grandTotal();
    },

    dueAmount() {
        return Math.max(0, this.grandTotal() - parseFloat(this.paidAmount || 0));
    }
}">
    <!-- Top Bar -->
    <div class="flex items-center justify-between bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
        <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded bg-emerald-600 text-white font-black text-sm flex items-center justify-center">POS</span>
            <div>
                <h1 class="text-sm font-bold text-slate-800">Showroom Point of Sale Terminal</h1>
                <div class="text-[11px] text-slate-500 font-mono">Invoice Number: <span class="font-bold text-slate-700">{{ $nextInvoice }}</span></div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('sales.index') }}" class="px-3 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                Sales Records
            </a>
        </div>
    </div>

    <!-- Main POS Grid: Left Product Picker, Right Cart & Checkout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        <!-- Left: Product Catalog & Search (7 Cols) -->
        <div class="lg:col-span-7 space-y-3">
            <!-- Search & Category Bar -->
            <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs space-y-2">
                <div class="relative">
                    <input type="text" x-model="searchQuery" 
                           placeholder="Type product name, SKU or scan barcode (e.g. Sheesham bed, sofa)..."
                           class="w-full pl-9 pr-4 py-2 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <!-- Category Pills Filter -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs">
                    <button type="button" @click="selectedCategory = ''"
                            :class="!selectedCategory ? 'bg-slate-900 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            class="px-2.5 py-1 rounded text-[11px] whitespace-nowrap transition">
                        All Items
                    </button>
                    @foreach($categories as $cat)
                        <button type="button" @click="selectedCategory = '{{ $cat->id }}'"
                                :class="selectedCategory == '{{ $cat->id }}' ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                class="px-2.5 py-1 rounded text-[11px] whitespace-nowrap transition">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 max-h-[520px] overflow-y-auto p-0.5">
                <template x-for="p in filteredProducts" :key="p.id">
                    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-2xs hover:border-amber-400 transition flex flex-col justify-between">
                        <div>
                            <div class="text-[10px] font-mono text-slate-400 truncate" x-text="p.sku"></div>
                            <div class="font-bold text-xs text-slate-900 line-clamp-2 mt-0.5" x-text="p.name"></div>
                            <div class="text-[10px] text-slate-500 mt-1" x-text="p.material ? 'Mat: ' + p.material : ''"></div>
                        </div>

                        <div class="mt-3 pt-2 border-t border-slate-100">
                            <div class="flex items-center justify-between">
                                <div class="font-bold font-mono text-xs text-slate-900" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + Number(p.selling_price).toLocaleString()"></div>
                                <span class="text-[10px] px-1.5 py-0.5 rounded font-mono font-bold"
                                      :class="p.stock <= 0 ? 'bg-rose-100 text-rose-800' : (p.stock <= p.alert_quantity ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-700')"
                                      x-text="p.stock + ' in stock'"></span>
                            </div>

                            <!-- Single Product Add -->
                            <template x-if="!p.has_variations || !p.variations || p.variations.length === 0">
                                <button type="button" @click="addToCart(p)" 
                                        :disabled="p.stock <= 0"
                                        class="w-full mt-2 py-1 bg-slate-900 hover:bg-slate-800 disabled:bg-slate-200 disabled:cursor-not-allowed text-white text-[11px] font-medium rounded transition">
                                    + Add to Bill
                                </button>
                            </template>

                            <!-- Variations Selector -->
                            <template x-if="p.has_variations && p.variations && p.variations.length > 0">
                                <div class="mt-2 space-y-1">
                                    <template x-for="v in p.variations" :key="v.id">
                                        <button type="button" @click="addToCart(p, v)"
                                                :disabled="v.stock <= 0"
                                                class="w-full py-0.5 px-1.5 bg-slate-100 hover:bg-amber-100 text-slate-800 text-[10px] rounded flex items-center justify-between transition">
                                            <span class="truncate font-medium" x-text="v.name"></span>
                                            <span class="font-mono font-bold" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + Number(v.selling_price).toLocaleString()"></span>
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Right: Cart, Customer & Checkout Form (5 Cols) -->
        <div class="lg:col-span-5 bg-white rounded-lg border border-slate-200 shadow-xs p-4 flex flex-col justify-between">
            <form method="POST" action="{{ route('sales.store') }}" class="space-y-3">
                @csrf

                <!-- Customer Picker -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-bold text-slate-800">Customer *</label>
                        <a href="{{ route('customers.create') }}" target="_blank" class="text-[11px] text-amber-600 hover:underline font-medium">+ New Customer</a>
                    </div>
                    <select name="customer_id" x-model="customerId" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="">Walk-in Cash Customer (No registered account)</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->mobile }}) - Bal: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($c->current_balance) }}</option>
                        @endforeach
                    </select>
                </div>

                <input type="hidden" name="sale_date" value="{{ date('Y-m-d') }}">

                <!-- Cart Items List -->
                <div>
                    <div class="flex items-center justify-between border-b border-slate-100 pb-1 mb-2">
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wide">Cart Items (<span x-text="cart.length"></span>)</span>
                        <button type="button" @click="cart = []" x-show="cart.length > 0" class="text-[11px] text-rose-600 hover:underline">Clear Cart</button>
                    </div>

                    <div class="space-y-1.5 max-h-48 overflow-y-auto">
                        <template x-for="(item, idx) in cart" :key="item.id">
                            <div class="p-2 bg-slate-50 border border-slate-200 rounded flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0 flex-1">
                                    <div class="font-bold text-slate-900 truncate" x-text="item.name"></div>
                                    <div class="text-[10px] font-mono text-slate-400" x-text="item.sku"></div>
                                    <div class="text-[11px] font-mono text-slate-700" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + item.unit_price"></div>
                                </div>

                                <div class="flex items-center gap-1.5">
                                    <button type="button" @click="updateQty(item, -1)" class="w-6 h-6 rounded bg-slate-200 text-slate-700 font-bold flex items-center justify-center">-</button>
                                    <span class="font-mono font-bold w-6 text-center" x-text="item.quantity"></span>
                                    <button type="button" @click="updateQty(item, 1)" class="w-6 h-6 rounded bg-slate-200 text-slate-700 font-bold flex items-center justify-center">+</button>
                                </div>

                                <div class="text-right">
                                    <div class="font-bold font-mono text-slate-900" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + (item.quantity * item.unit_price).toFixed(2)"></div>
                                    <button type="button" @click="removeFromCart(idx)" class="text-rose-500 hover:text-rose-700 text-[10px]">&times; Remove</button>
                                </div>

                                <!-- Hidden Inputs for form submit -->
                                <input type="hidden" :name="'items['+idx+'][product_id]'" :value="item.product_id">
                                <input type="hidden" :name="'items['+idx+'][variation_id]'" :value="item.variation_id">
                                <input type="hidden" :name="'items['+idx+'][quantity]'" :value="item.quantity">
                                <input type="hidden" :name="'items['+idx+'][unit_price]'" :value="item.unit_price">
                                <input type="hidden" :name="'items['+idx+'][discount]'" :value="item.discount">
                            </div>
                        </template>

                        <div x-show="cart.length === 0" class="py-6 text-center text-slate-400 text-xs border border-dashed border-slate-200 rounded">
                            Select products from the catalog to add to invoice.
                        </div>
                    </div>
                </div>

                <!-- Billing Modifiers (Discount, GST %, Delivery) -->
                <div class="p-3 bg-slate-50 border border-slate-200 rounded space-y-2 text-xs">
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] text-slate-600 mb-0.5">Bill Discount ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                            <input type="number" step="0.01" name="discount_amount" x-model.number="discount" @input="updatePaidDefault()"
                                   class="w-full px-2 py-1 border border-slate-300 rounded font-mono text-right bg-white text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-600 mb-0.5">GST Rate (%)</label>
                            <select name="tax_rate" x-model.number="taxRate" @change="updatePaidDefault()" class="w-full px-2 py-1 border border-slate-300 rounded font-mono bg-white text-xs">
                                <option value="0">0% (Exempt)</option>
                                <option value="5">5% GST</option>
                                <option value="12">12% GST</option>
                                <option value="18">18% GST (Standard)</option>
                                <option value="28">28% GST</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] text-slate-600 mb-0.5">Delivery Fee ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                            <input type="number" step="0.01" name="delivery_charges" x-model.number="deliveryCharges" @input="updatePaidDefault()"
                                   class="w-full px-2 py-1 border border-slate-300 rounded font-mono text-right bg-white text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-600 mb-0.5">Other Charges ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                            <input type="number" step="0.01" name="additional_charges" x-model.number="additionalCharges" @input="updatePaidDefault()"
                                   class="w-full px-2 py-1 border border-slate-300 rounded font-mono text-right bg-white text-xs">
                        </div>
                    </div>
                </div>

                <!-- Grand Total & Summary -->
                <div class="border-t border-b border-slate-200 py-2.5 space-y-1.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Items Subtotal:</span>
                        <span class="font-mono font-bold" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + subtotal().toFixed(2)"></span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>GST Tax (<span x-text="taxRate"></span>%):</span>
                        <span class="font-mono" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + taxAmount().toFixed(2)"></span>
                    </div>
                    <div class="flex justify-between text-sm font-bold text-slate-900 border-t border-slate-100 pt-1">
                        <span>Grand Total:</span>
                        <span class="font-mono text-emerald-700 text-base" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + grandTotal().toFixed(2)"></span>
                    </div>
                </div>

                <!-- Payment Details -->
                <div class="space-y-2 text-xs">
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Payment Mode *</label>
                            <select name="payment_method" x-model="paymentMethod" required class="w-full px-2 py-1.5 border border-slate-300 rounded font-medium bg-white text-xs">
                                <option value="cash">Cash</option>
                                <option value="upi">UPI (GPay / PhonePe / Paytm)</option>
                                <option value="card">Card (Debit / Credit)</option>
                                <option value="bank_transfer">Bank Transfer (NEFT)</option>
                                <option value="credit">Credit (Full Due)</option>
                            </select>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-0.5">
                                <label class="block text-[11px] font-bold text-slate-700">Received ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                                <button type="button" @click="setPaidFull()" class="text-[10px] text-emerald-600 hover:underline">Full</button>
                            </div>
                            <input type="number" step="0.01" name="paid_amount" x-model.number="paidAmount" required 
                                   class="w-full px-2 py-1.5 border border-slate-300 rounded font-mono font-bold text-emerald-800 text-xs">
                        </div>
                    </div>

                    <div class="flex justify-between items-center text-xs font-bold" x-show="dueAmount() > 0">
                        <span class="text-rose-600">Balance Due (Credit):</span>
                        <span class="font-mono text-rose-700" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + dueAmount().toFixed(2)"></span>
                    </div>
                </div>

                <!-- Delivery & Assembly Checkboxes -->
                <div class="pt-1 border-t border-slate-100 space-y-1.5 text-xs">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="create_delivery" value="1" x-model="createDelivery" class="rounded border-slate-300 text-amber-600">
                        <span class="text-slate-700">Schedule Delivery for this sale</span>
                    </label>

                    <div x-show="createDelivery" class="p-2 bg-slate-50 border border-slate-200 rounded space-y-2 mt-1">
                        <input type="text" name="delivery_address" x-model="deliveryAddress" placeholder="Delivery street address" class="w-full px-2 py-1 border rounded text-xs bg-white">
                        <input type="text" name="delivery_phone" x-model="deliveryPhone" placeholder="Contact number at delivery site" class="w-full px-2 py-1 border rounded text-xs bg-white">
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="create_installation" value="1" x-model="createInstallation" class="rounded border-slate-300 text-amber-600">
                        <span class="text-slate-700">Requires On-Site Installation / Assembly</span>
                    </label>
                </div>

                <!-- Complete Sale Button -->
                <div class="pt-2">
                    <button type="submit" 
                            :disabled="cart.length === 0"
                            class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-500 disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-bold rounded text-xs shadow-sm transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Complete Sale & Print Bill</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
