<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Purchase Order - {{ $purchase->purchase_number }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 12px; color: #1e293b; margin: 20px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 20px; }
        .po-title { font-size: 20px; font-weight: bold; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; font-weight: 600; font-size: 11px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals { width: 300px; margin-left: auto; margin-top: 15px; }
        .totals td { border: none; padding: 4px 6px; }
        .totals tr.grand { font-size: 14px; font-weight: bold; border-top: 1px solid #0f172a; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 6px 12px; background: #0f172a; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Print Purchase Order</button>
    </div>

    @php
        $currencySymbol = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
        $taxLabel = \App\Support\CountryProfile::taxLabel();
        $taxIdLabel = \App\Support\CountryProfile::taxIdLabel();
        $shopName = \App\Models\Setting::get('shop_name', config('branding.name'));
        $shopAddress = \App\Models\Setting::get('shop_address', \App\Support\CountryProfile::fullAddress());
        $shopPhone = \App\Models\Setting::get('shop_phone', \App\Support\CountryProfile::phone());
        $shopEmail = \App\Models\Setting::get('shop_email', \App\Support\CountryProfile::brandEmail('billing'));
        $shopTaxId = \App\Models\Setting::get('shop_gstin', \App\Support\CountryProfile::taxId());
    @endphp
    <div class="header">
        <div>
            <div class="po-title">PURCHASE ORDER</div>
            <div><strong>PO Number:</strong> {{ $purchase->purchase_number }}</div>
            <div><strong>Date:</strong> {{ $purchase->purchase_date->format('d M Y') }}</div>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 14px; font-weight: bold;">{{ $shopName }}</div>
            <div>{{ $shopAddress }}</div>
            <div>{{ $shopPhone }} | {{ $shopEmail }}</div>
            @if($shopTaxId)
                <div><strong>{{ $taxIdLabel }}:</strong> {{ $shopTaxId }}</div>
            @endif
        </div>
    </div>

    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
        <div>
            <strong>Supplier / Vendor:</strong><br>
            {{ $purchase->supplier->name }}<br>
            Attn: {{ $purchase->supplier->contact_person ?? 'Manager' }}<br>
            Phone: {{ $purchase->supplier->mobile }}<br>
            {{ $taxIdLabel }}: {{ $purchase->supplier->gstin ?? 'Unregistered' }}
        </div>
        <div style="text-align: right;">
            <strong>Shipping / Inward Address:</strong><br>
            {{ $shopName }} Warehouse<br>
            {{ $shopAddress }}<br>
            Expected Delivery: {{ $purchase->expected_delivery_date ? $purchase->expected_delivery_date->format('d M Y') : 'Immediate' }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">#</th>
                <th>Item Description / Furniture Model</th>
                <th class="text-center" style="width: 60px;">Qty</th>
                <th class="text-right" style="width: 90px;">Cost Price</th>
                <th class="text-right" style="width: 60px;">{{ $taxLabel }} %</th>
                <th class="text-right" style="width: 90px;">Tax Amount</th>
                <th class="text-right" style="width: 100px;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchase->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $item->product_name }}</strong></td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">{{ $currencySymbol }}{{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right">{{ $item->tax_rate }}%</td>
                    <td class="text-right">{{ $currencySymbol }}{{ number_format($item->tax_amount, 2) }}</td>
                    <td class="text-right"><strong>{{ $currencySymbol }}{{ number_format($item->total_price, 2) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal:</td>
            <td class="text-right">{{ $currencySymbol }}{{ number_format($purchase->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td>{{ $taxLabel }} Tax:</td>
            <td class="text-right">{{ $currencySymbol }}{{ number_format($purchase->tax_amount, 2) }}</td>
        </tr>
        @if($purchase->shipping_charges > 0)
            <tr>
                <td>Freight / Shipping:</td>
                <td class="text-right">{{ $currencySymbol }}{{ number_format($purchase->shipping_charges, 2) }}</td>
            </tr>
        @endif
        @if($purchase->discount_amount > 0)
            <tr>
                <td>Discount:</td>
                <td class="text-right">-{{ $currencySymbol }}{{ number_format($purchase->discount_amount, 2) }}</td>
            </tr>
        @endif
        <tr class="grand">
            <td>Grand Total:</td>
            <td class="text-right">{{ $currencySymbol }}{{ number_format($purchase->grand_total, 2) }}</td>
        </tr>
    </table>

    <div style="margin-top: 40px; display: flex; justify-content: space-between; border-top: 1px dashed #cbd5e1; padding-top: 15px;">
        <div>
            <div>Authorized Signatory</div>
            <div style="margin-top: 35px; border-top: 1px solid #64748b; width: 180px;">For {{ $shopName }}</div>
        </div>
        <div style="text-align: right;">
            <div>Vendor Acceptance</div>
            <div style="margin-top: 35px; border-top: 1px solid #64748b; width: 180px; margin-left: auto;">Sign & Stamp</div>
        </div>
    </div>
    @if(config('branding.powered_by'))
        <div style="margin-top: 20px; text-align: center; font-size: 10px; color: #94a3b8;">{{ config('branding.powered_by') }}</div>
    @endif
</body>
</html>
