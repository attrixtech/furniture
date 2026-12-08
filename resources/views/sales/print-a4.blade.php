<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tax Invoice - {{ $sale->invoice_number }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 12px; color: #0f172a; padding: 25px; line-height: 1.4; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #0f172a; padding-bottom: 15px; margin-bottom: 20px; }
        .title { font-size: 22px; font-weight: bold; color: #0f172a; }
        .invoice-badge { display: inline-block; padding: 2px 8px; background: #0f172a; color: #fff; font-size: 11px; font-weight: bold; border-radius: 3px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .meta-table td { vertical-align: top; width: 50%; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.items th { background: #f8fafc; border-bottom: 2px solid #cbd5e1; padding: 8px; text-align: left; font-size: 11px; text-transform: uppercase; }
        table.items td { border-bottom: 1px solid #e2e8f0; padding: 8px; font-size: 12px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-mono { font-family: monospace; }
        .totals { float: right; width: 320px; margin-top: 10px; }
        .totals-row { display: flex; justify-content: space-between; padding: 4px 0; }
        .grand-total { font-size: 16px; font-weight: bold; border-top: 2px solid #0f172a; padding-top: 6px; margin-top: 6px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 15px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 18px; background: #0f172a; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: bold;">Print Tax Invoice</button>
    </div>

    @php
        $currencySymbol = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
        $taxLabel = \App\Support\CountryProfile::taxLabel();
        $taxIdLabel = \App\Support\CountryProfile::taxIdLabel();
        $shopName = \App\Models\Setting::get('shop_name', config('branding.name'));
        $shopTagline = \App\Models\Setting::get('shop_tagline', config('branding.tagline'));
        $shopAddress = \App\Models\Setting::get('shop_address', \App\Support\CountryProfile::street());
        $shopCity = \App\Models\Setting::get('shop_city', \App\Support\CountryProfile::city());
        $shopPincode = \App\Models\Setting::get('shop_pincode', \App\Support\CountryProfile::postalCode());
        $shopPhone = \App\Models\Setting::get('shop_phone', \App\Support\CountryProfile::phone());
        $shopEmail = \App\Models\Setting::get('shop_email', \App\Support\CountryProfile::brandEmail('billing'));
        $shopTaxId = \App\Models\Setting::get('shop_gstin', \App\Support\CountryProfile::taxId());
    @endphp
    <div class="header">
        <div>
            <div class="title">{{ $shopName }}</div>
            <div style="font-size: 11px; color: #64748b;">{{ $shopTagline }}</div>
            <div style="margin-top: 6px;">{{ $shopAddress }}, {{ $shopCity }} - {{ $shopPincode }}</div>
            <div>Phone: {{ $shopPhone }} | Email: {{ $shopEmail }}</div>
            @if($shopTaxId)
                <div><strong>{{ $taxIdLabel }}:</strong> {{ $shopTaxId }}</div>
            @endif
        </div>
        <div class="text-right">
            <span class="invoice-badge">TAX INVOICE</span>
            <div class="font-mono" style="font-size: 16px; font-weight: bold; margin-top: 5px;">{{ $sale->invoice_number }}</div>
            <div>Date: {{ $sale->sale_date->format('d/m/Y') }}</div>
            <div>Payment: <strong>{{ strtoupper($sale->payment_method) }}</strong></div>
        </div>
    </div>

    <table class="meta-table">
        <tr>
            <td>
                <strong>BILLED TO:</strong><br>
                <strong>{{ $sale->customer->name ?? 'Walk-in Cash Customer' }}</strong><br>
                @if($sale->customer)
                    Phone: {{ $sale->customer->mobile }}<br>
                    @if($sale->customer->address)
                        Address: {{ $sale->customer->address }}, {{ $sale->customer->city }}<br>
                    @endif
                    @if($sale->customer->gstin)
                        {{ $taxIdLabel }}: {{ $sale->customer->gstin }}<br>
                    @endif
                @endif
            </td>
            <td class="text-right">
                <strong>INVOICE DETAILS:</strong><br>
                Cashier: {{ $sale->user->name ?? 'Admin' }}<br>
                Payment Status: <strong>{{ strtoupper($sale->payment_status) }}</strong><br>
                Delivery: {{ ucwords(str_replace('_', ' ', $sale->delivery_status)) }}
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>#</th>
                <th>Product Description</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Disc</th>
                <th class="text-center">{{ $taxLabel }}</th>
                <th class="text-right">Tax Amount</th>
                <th class="text-right">Total ({{ $currencySymbol }})</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $item->product_name }}</strong>
                        @if($item->sku)
                            <span class="font-mono" style="font-size: 10px; color: #64748b;">(SKU: {{ $item->sku }})</span>
                        @endif
                    </td>
                    <td class="text-center font-mono">{{ $item->quantity }}</td>
                    <td class="text-right font-mono">{{ $currencySymbol }}{{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right font-mono">{{ $currencySymbol }}{{ number_format($item->discount_amount, 2) }}</td>
                    <td class="text-center font-mono">{{ $item->tax_rate }}%</td>
                    <td class="text-right font-mono">{{ $currencySymbol }}{{ number_format($item->tax_amount, 2) }}</td>
                    <td class="text-right font-mono font-bold">{{ $currencySymbol }}{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="totals-row">
            <span>Subtotal:</span>
            <span class="font-mono">{{ $currencySymbol }}{{ number_format($sale->subtotal, 2) }}</span>
        </div>
        <div class="totals-row">
            <span>{{ $taxLabel }} Tax:</span>
            <span class="font-mono">{{ $currencySymbol }}{{ number_format($sale->tax_amount, 2) }}</span>
        </div>
        @if($sale->delivery_charges > 0)
            <div class="totals-row">
                <span>Delivery Charges:</span>
                <span class="font-mono">{{ $currencySymbol }}{{ number_format($sale->delivery_charges, 2) }}</span>
            </div>
        @endif
        @if($sale->discount_amount > 0)
            <div class="totals-row">
                <span>Discount:</span>
                <span class="font-mono">-{{ $currencySymbol }}{{ number_format($sale->discount_amount, 2) }}</span>
            </div>
        @endif
        <div class="totals-row grand-total">
            <span>Grand Total:</span>
            <span class="font-mono">{{ $currencySymbol }}{{ number_format($sale->grand_total, 2) }}</span>
        </div>
        <div class="totals-row" style="color: #047857; font-weight: bold;">
            <span>Amount Received:</span>
            <span class="font-mono">{{ $currencySymbol }}{{ number_format($sale->paid_amount, 2) }}</span>
        </div>
        @if($sale->due_amount > 0)
            <div class="totals-row" style="color: #be123c; font-weight: bold;">
                <span>Balance Due:</span>
                <span class="font-mono">{{ $currencySymbol }}{{ number_format($sale->due_amount, 2) }}</span>
            </div>
        @endif
    </div>

    <div style="clear: both; margin-top: 50px; border-top: 1px solid #cbd5e1; padding-top: 15px; font-size: 11px; color: #64748b;">
        <div><strong>Terms & Warranty:</strong> {{ \App\Models\Setting::get('invoice_footer') }}</div>
        <div style="margin-top: 30px; display: flex; justify-content: space-between;">
            <div>Customer Signature</div>
            <div>For {{ $shopName }}<br><br>Authorized Signatory</div>
        </div>
        @if(config('branding.powered_by'))
            <div style="margin-top: 20px; text-align: center; font-size: 10px; color: #94a3b8;">{{ config('branding.powered_by') }}</div>
        @endif
    </div>
</body>
</html>
