<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Receipt - {{ $sale->invoice_number }}</title>
    <style>
        body { font-family: "Courier New", Courier, monospace; width: 78mm; margin: 0 auto; padding: 5px; font-size: 11px; color: #000; line-height: 1.3; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 2px 0; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 10px; text-align: center;">
        <button onclick="window.print()" style="padding: 4px 10px; font-family: sans-serif; font-size: 11px; cursor: pointer;">Print Receipt</button>
    </div>

    @php
        $currencySymbol = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
        $taxLabel = \App\Support\CountryProfile::taxLabel();
        $taxIdLabel = \App\Support\CountryProfile::taxIdLabel();
        $shopTaxId = \App\Models\Setting::get('shop_gstin', \App\Support\CountryProfile::taxId());
    @endphp
    <div class="text-center font-bold" style="font-size: 14px;">
        {{ \App\Models\Setting::get('shop_name', config('branding.name')) }}
    </div>
    <div class="text-center">{{ \App\Models\Setting::get('shop_address', \App\Support\CountryProfile::fullAddress()) }}</div>
    <div class="text-center">Phone: {{ \App\Models\Setting::get('shop_phone', \App\Support\CountryProfile::phone()) }}</div>
    @if($shopTaxId)
        <div class="text-center">{{ $taxIdLabel }}: {{ $shopTaxId }}</div>
    @endif

    <div class="divider"></div>

    <div><strong>Bill No:</strong> {{ $sale->invoice_number }}</div>
    <div><strong>Date:</strong> {{ $sale->sale_date->format('d/m/Y') }}</div>
    <div><strong>Customer:</strong> {{ $sale->customer->name ?? 'Walk-in Cash' }}</div>
    @if($sale->customer && $sale->customer->mobile)
        <div><strong>Mobile:</strong> {{ $sale->customer->mobile }}</div>
    @endif

    <div class="divider"></div>

    <table>
        <thead>
            <tr style="border-bottom: 1px dashed #000;">
                <th style="text-align: left;">Item</th>
                <th style="text-align: center;">Qty</th>
                <th style="text-align: right;">Price</th>
                <th style="text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->unit_price, 0) }}</td>
                    <td class="text-right font-bold">{{ number_format($item->total, 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    <table>
        <tr>
            <td>Subtotal:</td>
            <td class="text-right">{{ $currencySymbol }}{{ number_format($sale->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td>{{ $taxLabel }} Tax:</td>
            <td class="text-right">{{ $currencySymbol }}{{ number_format($sale->tax_amount, 2) }}</td>
        </tr>
        @if($sale->delivery_charges > 0)
            <tr>
                <td>Delivery:</td>
                <td class="text-right">{{ $currencySymbol }}{{ number_format($sale->delivery_charges, 2) }}</td>
            </tr>
        @endif
        @if($sale->discount_amount > 0)
            <tr>
                <td>Discount:</td>
                <td class="text-right">-{{ $currencySymbol }}{{ number_format($sale->discount_amount, 2) }}</td>
            </tr>
        @endif
        <tr class="font-bold" style="font-size: 13px;">
            <td>GRAND TOTAL:</td>
            <td class="text-right">{{ $currencySymbol }}{{ number_format($sale->grand_total, 2) }}</td>
        </tr>
        <tr>
            <td>Paid ({{ strtoupper($sale->payment_method) }}):</td>
            <td class="text-right font-bold">{{ $currencySymbol }}{{ number_format($sale->paid_amount, 2) }}</td>
        </tr>
        @if($sale->due_amount > 0)
            <tr class="font-bold">
                <td>DUE BALANCE:</td>
                <td class="text-right">{{ $currencySymbol }}{{ number_format($sale->due_amount, 2) }}</td>
            </tr>
        @endif
    </table>

    <div class="divider"></div>

    <div class="text-center" style="font-size: 10px;">
        *** THANK YOU FOR YOUR VISIT ***<br>
        1 Year Warranty on Timber &amp; Foam
        @if(config('branding.powered_by'))
            <br>{{ config('branding.powered_by') }}
        @endif
    </div>
</body>
</html>
