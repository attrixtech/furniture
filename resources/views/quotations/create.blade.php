@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="{
    items: [
        { product_id: '', item_name: '', dimensions: '', finishing_requirements: '', quantity: 1, unit_price: 0, tax_rate: {{ $defaultGst }} }
    ],
    discount: 0,
    delivery: 0,
    advance: 0,
    products: {{ Js::from($products) }},
    addItem() {
        this.items.push({ product_id: '', item_name: '', dimensions: '', finishing_requirements: '', quantity: 1, unit_price: 0, tax_rate: {{ $defaultGst }} });
    },
    removeItem(idx) {
        if (this.items.length > 1) this.items.splice(idx, 1);
    },
    onProductSelect(idx) {
        const p = this.products.find(prod => prod.id == this.items[idx].product_id);
        if (p) {
            this.items[idx].item_name = p.name;
            this.items[idx].unit_price = p.selling_price;
            if (p.length && p.width && p.height) {
                this.items[idx].dimensions = `${p.length}x${p.width}x${p.height} cm`;
            }
            this.items[idx].finishing_requirements = p.finish || '';
        }
    },
    subtotal() {
        return this.items.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
    },
    taxTotal() {
        return this.items.reduce((sum, item) => sum + ((item.quantity * item.unit_price * (item.tax_rate || 0)) / 100), 0);
    },
    grandTotal() {
        return Math.max(0, (this.subtotal() + this.taxTotal() + parseFloat(this.delivery || 0)) - parseFloat(this.discount || 0));
    }
}">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">Create Customer Quotation</h1>
            <p class="text-xs text-slate-500">Build formal estimate with custom dimensions, finishes and validity date</p>
        </div>
        <a href="{{ route('quotations.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
            &larr; Quotations
        </a>
    </div>

    <form method="POST" action="{{ route('quotations.store') }}" class="space-y-4">
        @csrf

        <!-- Customer & Validity -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Quotation No *</label>
                    <input type="text" name="quotation_number" value="{{ old('quotation_number', $nextQuotationNo) }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs font-mono font-bold outline-none">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-medium text-slate-700">Customer *</label>
                        <button type="button" onclick="document.getElementById('quickCustomerModal').classList.remove('hidden')" class="text-[11px] font-semibold text-amber-600 hover:text-amber-700">
                            + Add Customer
                        </button>
                    </div>
                    <select name="customer_id" id="quotation_customer_id" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs outline-none">
                        <option value="">-- Select Customer --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->mobile }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Quotation Date *</label>
                    <input type="date" name="quotation_date" value="{{ date('Y-m-d') }}" required 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Valid Until</label>
                    <input type="date" name="valid_until" value="{{ date('Y-m-d', strtotime('+15 days')) }}" 
                           class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs outline-none">
                </div>
            </div>
        </div>

        <!-- Line Items -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Quoted Furniture Items</h2>
                <button type="button" @click="addItem()" class="px-2.5 py-1 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs transition">
                    + Add Item Row
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(item, idx) in items" :key="idx">
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded space-y-2">
                        <div class="grid grid-cols-1 sm:grid-cols-6 gap-2">
                            <div class="sm:col-span-2">
                                <label class="block text-[10px] font-medium text-slate-500">Pick Catalog Product (Optional)</label>
                                <select :name="'items['+idx+'][product_id]'" x-model="item.product_id" @change="onProductSelect(idx)" class="w-full px-2 py-1 border border-slate-300 rounded text-xs bg-white">
                                    <option value="">-- Custom / Manual Item --</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[10px] font-medium text-slate-500">Item Name / Title *</label>
                                <input type="text" :name="'items['+idx+'][item_name]'" x-model="item.item_name" required placeholder="e.g. Custom 6-Seater Dining" class="w-full px-2 py-1 border border-slate-300 rounded text-xs bg-white font-bold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-medium text-slate-500">Qty *</label>
                                <input type="number" min="1" :name="'items['+idx+'][quantity]'" x-model.number="item.quantity" required class="w-full px-2 py-1 border border-slate-300 rounded text-xs font-mono text-center bg-white">
                            </div>
                            <div>
                                <label class="block text-[10px] font-medium text-slate-500">Unit Price ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                                <input type="number" step="0.01" :name="'items['+idx+'][unit_price]'" x-model.number="item.unit_price" required class="w-full px-2 py-1 border border-slate-300 rounded text-xs font-mono text-right bg-white font-bold">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-2 items-center">
                            <div>
                                <input type="text" :name="'items['+idx+'][dimensions]'" x-model="item.dimensions" placeholder="Dimensions (e.g. 72x36x30 in)" class="w-full px-2 py-1 border border-slate-300 rounded text-xs bg-white">
                            </div>
                            <div>
                                <input type="text" :name="'items['+idx+'][finishing_requirements]'" x-model="item.finishing_requirements" placeholder="Polish / Fabric finish" class="w-full px-2 py-1 border border-slate-300 rounded text-xs bg-white">
                            </div>
                            <div>
                                <input type="number" step="0.1" :name="'items['+idx+'][tax_rate]'" x-model.number="item.tax_rate" placeholder="GST %" class="w-full px-2 py-1 border border-slate-300 rounded text-xs font-mono bg-white">
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-bold text-xs text-slate-800">
                                    Total: {{ \App\Support\CountryProfile::currencySymbol() }}<span x-text="((item.quantity * item.unit_price) * (1 + (item.tax_rate || 0)/100)).toFixed(2)"></span>
                                </span>
                                <button type="button" @click="removeItem(idx)" class="text-rose-500 hover:text-rose-700 text-xs font-medium">Remove</button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Totals & Terms -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-3">
                <input type="hidden" name="status" value="quotation">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Custom Notes / Specifications</label>
                    <textarea name="custom_notes" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs outline-none" placeholder="Additional customer requests..."></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Terms & Conditions</label>
                    <textarea name="terms" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs outline-none">50% advance on order confirmation, balance on delivery. Delivery within 10 business days.</textarea>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs space-y-2 text-xs">
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] text-slate-600">Discount ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                        <input type="number" step="0.01" name="discount_amount" x-model.number="discount" class="w-full px-2 py-1 border border-slate-300 rounded font-mono text-right">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-600">Delivery Charges ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                        <input type="number" step="0.01" name="delivery_charges" x-model.number="delivery" class="w-full px-2 py-1 border border-slate-300 rounded font-mono text-right">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] text-slate-600">Advance Deposit Paid ({{ \App\Support\CountryProfile::currencySymbol() }})</label>
                    <input type="number" step="0.01" name="advance_paid" x-model.number="advance" class="w-full px-2 py-1 border border-slate-300 rounded font-mono text-right font-bold text-emerald-700">
                </div>

                <div class="border-t border-slate-200 pt-2 space-y-1">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span class="font-mono">{{ \App\Support\CountryProfile::currencySymbol() }}<span x-text="subtotal().toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between">
                        <span>GST Tax:</span>
                        <span class="font-mono">{{ \App\Support\CountryProfile::currencySymbol() }}<span x-text="taxTotal().toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-slate-900 border-t border-slate-200 pt-1">
                        <span>Estimated Grand Total:</span>
                        <span class="font-mono text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}<span x-text="grandTotal().toFixed(2)"></span></span>
                    </div>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <a href="{{ route('quotations.index') }}" class="px-4 py-2 border border-slate-300 rounded text-xs">Cancel</a>
                    <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">Save Quotation</button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Quick Add Customer Modal -->
<div id="quickCustomerModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
            <h3 class="text-sm font-bold text-slate-900">Quick Add Customer</h3>
            <button type="button" onclick="document.getElementById('quickCustomerModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form id="quickCustomerForm" class="space-y-3 text-xs">
            <div>
                <label class="block font-medium text-slate-700 mb-1">Customer Name *</label>
                <input type="text" id="qc_name" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded outline-none" placeholder="e.g. Rajesh Kumar">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Mobile *</label>
                    <input type="text" id="qc_mobile" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono outline-none" placeholder="9876543210">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Customer Type</label>
                    <select id="qc_type" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white outline-none">
                        <option value="retail">Retail</option>
                        <option value="wholesale">Wholesale</option>
                        <option value="corporate">Corporate</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">City</label>
                <input type="text" id="qc_city" class="w-full px-2.5 py-1.5 border border-slate-300 rounded outline-none" placeholder="e.g. New Delhi">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Address</label>
                <input type="text" id="qc_address" class="w-full px-2.5 py-1.5 border border-slate-300 rounded outline-none" placeholder="Optional delivery address">
            </div>
            <div id="qc_error" class="hidden text-rose-600 text-[11px]"></div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('quickCustomerModal').classList.add('hidden')" class="px-3 py-1.5 border border-slate-300 rounded">Cancel</button>
                <button type="submit" id="qc_submit" class="px-4 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded">Save & Select</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('quickCustomerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('qc_submit');
    const errBox = document.getElementById('qc_error');
    btn.disabled = true;
    btn.textContent = 'Saving...';
    errBox.classList.add('hidden');

    try {
        const res = await fetch('{{ route('customers.store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                name: document.getElementById('qc_name').value,
                mobile: document.getElementById('qc_mobile').value,
                customer_type: document.getElementById('qc_type').value,
                city: document.getElementById('qc_city').value,
                address: document.getElementById('qc_address').value
            })
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            throw new Error(data.message || 'Failed to add customer');
        }
        const select = document.getElementById('quotation_customer_id');
        const opt = document.createElement('option');
        opt.value = data.customer.id;
        opt.textContent = `${data.customer.name} (${data.customer.mobile})`;
        opt.selected = true;
        select.appendChild(opt);
        document.getElementById('quickCustomerModal').classList.add('hidden');
        this.reset();
    } catch (err) {
        errBox.textContent = err.message;
        errBox.classList.remove('hidden');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Save & Select';
    }
});
</script>
@endsection
