@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="{
    items: [
        { product_id: '{{ $products->first()->id ?? 1 }}', variation_id: '', quantity: 1, unit_price: {{ $products->first()->purchase_price ?? 0 }}, tax_rate: 18 }
    ],
    discount: 0,
    shipping: 0,
    other: 0,
    paid: 0,
    addItem() {
        this.items.push({ product_id: '{{ $products->first()->id ?? 1 }}', variation_id: '', quantity: 1, unit_price: 0, tax_rate: 18 });
    },
    removeItem(index) {
        if (this.items.length > 1) {
            this.items.splice(index, 1);
        }
    },
    updateProductPrice(index, price) {
        this.items[index].unit_price = price;
    },
    subtotal() {
        return this.items.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
    },
    taxTotal() {
        return this.items.reduce((sum, item) => sum + ((item.quantity * item.unit_price * (item.tax_rate || 0)) / 100), 0);
    },
    grandTotal() {
        return Math.max(0, this.subtotal() + this.taxTotal() + parseFloat(this.shipping || 0) + parseFloat(this.other || 0) - parseFloat(this.discount || 0));
    }
}">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Create Purchase Order (Stock Inward)</h1>
            <p class="text-xs text-slate-500">Order raw materials or finished furniture items from suppliers</p>
        </div>
        <a href="{{ route('purchases.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
            &larr; Back to Purchases
        </a>
    </div>

    <!-- PO Form -->
    <form method="POST" action="{{ route('purchases.store') }}" class="space-y-4">
        @csrf

        <!-- Supplier & Dates -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">PO Number *</label>
                    <input type="text" name="purchase_number" value="{{ $nextPurchaseNo }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold bg-slate-50 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Supplier *</label>
                    <select name="supplier_id" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="">-- Choose Supplier --</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->city ?? 'Vendor' }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Purchase Date *</label>
                    <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Inward Status *</label>
                    <select name="status" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs font-bold text-slate-800 focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="received">Received (Instantly Add to Stock)</option>
                        <option value="ordered">Ordered (Awaiting Truck Delivery)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Line Items -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Purchase Items & Quantities</h3>
                <button type="button" @click="addItem()" class="px-2.5 py-1 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded text-xs">
                    + Add Item Row
                </button>
            </div>

            <div class="space-y-2">
                <template x-for="(item, index) in items" :key="index">
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded grid grid-cols-1 sm:grid-cols-6 gap-2.5 items-end">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-medium text-slate-700 mb-1">Select Furniture Product *</label>
                            <select :name="'items['+index+'][product_id]'" x-model="item.product_id" required 
                                    class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs bg-white focus:ring-1 focus:ring-amber-500 outline-none">
                                @foreach($products as $prod)
                                    <option value="{{ $prod->id }}" data-price="{{ $prod->purchase_price }}">{{ $prod->name }} (SKU: {{ $prod->sku }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-slate-700 mb-1">Quantity *</label>
                            <input type="number" min="1" :name="'items['+index+'][quantity]'" x-model="item.quantity" required 
                                   class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold bg-white outline-none">
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-slate-700 mb-1">Cost Price ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                            <input type="number" step="0.01" min="0" :name="'items['+index+'][unit_price]'" x-model="item.unit_price" required 
                                   class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold bg-white outline-none">
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-slate-700 mb-1">GST Tax %</label>
                            <select :name="'items['+index+'][tax_rate]'" x-model="item.tax_rate" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs bg-white outline-none">
                                <option value="0">0% (Nil)</option>
                                <option value="5">5% GST</option>
                                <option value="12">12% GST</option>
                                <option value="18">18% GST (Standard Furniture)</option>
                                <option value="28">28% GST</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-between pb-1">
                            <div class="text-right flex-1 pr-2">
                                <div class="text-[10px] text-slate-400">Total</div>
                                <div class="font-mono font-bold text-xs text-slate-800" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + (item.quantity * item.unit_price * (1 + (item.tax_rate||0)/100)).toFixed(2)"></div>
                            </div>
                            <button type="button" @click="removeItem(index)" class="text-rose-600 hover:text-rose-800 p-1" title="Remove Row">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Calculations & Payment -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">Disbursement & Terms</h3>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Amount Paid Immediately ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                    <input type="number" step="0.01" name="paid_amount" x-model="paid" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold focus:ring-1 focus:ring-amber-500 outline-none">
                    <span class="text-[10px] text-slate-400">Leave 0 if paying on credit / after delivery</span>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Disbursement Mode</label>
                    <select name="payment_method" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                        <option value="bank_transfer">Bank Transfer (NEFT/RTGS)</option>
                        <option value="upi">Business UPI</option>
                        <option value="cheque">Bank Cheque</option>
                        <option value="cash">Cash</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Internal Notes</label>
                    <textarea name="notes" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Timber grade, moisture percentage, freight terms"></textarea>
                </div>
            </div>

            <!-- Grand Totals Summary Box -->
            <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-2 text-xs">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">Purchase Order Summary</h3>

                <div class="flex justify-between py-1 text-slate-600">
                    <span>Subtotal:</span>
                    <span class="font-mono font-bold text-slate-900" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + subtotal().toFixed(2)"></span>
                </div>

                <div class="flex justify-between py-1 text-slate-600">
                    <span>GST Tax Amount:</span>
                    <span class="font-mono font-bold text-slate-900" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + taxTotal().toFixed(2)"></span>
                </div>

                <div class="flex items-center justify-between py-1">
                    <span class="text-slate-600">Freight / Shipping Charges:</span>
                    <input type="number" step="0.01" name="shipping_charges" x-model="shipping" class="w-24 px-2 py-0.5 border rounded text-right font-mono text-xs">
                </div>

                <div class="flex items-center justify-between py-1">
                    <span class="text-slate-600">Vendor Discount:</span>
                    <input type="number" step="0.01" name="discount_amount" x-model="discount" class="w-24 px-2 py-0.5 border rounded text-right font-mono text-xs">
                </div>

                <div class="flex justify-between py-2 border-t border-b border-slate-200 text-sm font-bold text-slate-900">
                    <span>Grand Total:</span>
                    <span class="font-mono text-amber-600" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + grandTotal().toFixed(2)"></span>
                </div>

                <div class="flex justify-between py-1 font-semibold text-rose-700 text-xs">
                    <span>Remaining Balance Due:</span>
                    <span class="font-mono" x-text="'{{ \App\Support\CountryProfile::currencySymbol() }}' + Math.max(0, grandTotal() - parseFloat(paid || 0)).toFixed(2)"></span>
                </div>

                <div class="pt-3">
                    <button type="submit" class="w-full py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                        Confirm & Generate Purchase Order
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
