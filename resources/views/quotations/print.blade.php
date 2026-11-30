<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Quotation - {{ $quotation->quotation_number }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 12px; color: #0f172a; padding: 25px; line-height: 1.4; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #0f172a; padding-bottom: 15px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.items th { background: #f8fafc; border-bottom: 2px solid #cbd5e1; padding: 8px; text-align: left; font-size: 11px; text-transform: uppercase; }
        table.items td { border-bottom: 1px solid #e2e8f0; padding: 8px; font-size: 12px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-mono { font-family: monospace; }
        .totals { float: right; width: 300px; }
        .totals-row { display: flex; justify-content: space-between; padding: 4px 0; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 15px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 18px; background: #0f172a; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: bold;">Print Quotation</button>
    </div>

    <div class="header">
        <div>
            <div class="title">{{ \App\Models\Setting::get('shop_name', 'thrumble.furniture') }}</div>
            <div>{{ \App\Models\Setting::get('shop_address') }}, {{ \App\Models\Setting::get('shop_city') }}</div>
            <div>Phone: {{ \App\Models\Setting::get('shop_phone') }} | GSTIN: {{ \App\Models\Setting::get('shop_gstin') }}</div>
        </div>
        <div class="text-right">
            <h2 style="margin: 0;">QUOTATION</h2>
            <div class="font-mono" style="font-size: 14px; font-weight: bold;">{{ $quotation->quotation_number }}</div>
            <div>Date: {{ $quotation->quotation_date->format('d/m/Y') }}</div>
            <div>Valid Until: {{ $quotation->valid_until ? $quotation->valid_until->format('d/m/Y') : '15 Days' }}</div>
        </div>
    </div>

    <div style="margin-bottom: 20px;">
        <strong>PREPARED FOR:</strong><br>
        <strong>{{ $quotation->customer->name }}</strong><br>
        Phone: {{ $quotation->customer->mobile }}<br>
        Address: {{ $quotation->customer->address ?? '-' }}, {{ $quotation->customer->city }}
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>#</th>
                <th>Furniture Item & Specifications</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">GST Tax</th>
                <th class="text-right">Total (₹)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $item->item_name }}</strong>
                        @if($item->dimensions) <br><small>Dimensions: {{ $item->dimensions }}</small> @endif
                        @if($item->finishing_requirements) <br><small>Finish: {{ $item->finishing_requirements }}</small> @endif
                    </td>
                    <td class="text-center font-mono">{{ $item->quantity }}</td>
                    <td class="text-right font-mono">₹{{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right font-mono">₹{{ number_format($item->tax_amount, 2) }}</td>
                    <td class="text-right font-mono font-bold">₹{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="totals-row"><span>Subtotal:</span><span class="font-mono">₹{{ number_format($quotation->subtotal, 2) }}</span></div>
        <div class="totals-row"><span>GST Tax:</span><span class="font-mono">₹{{ number_format($quotation->tax_amount, 2) }}</span></div>
        @if($quotation->delivery_charges > 0)
            <div class="totals-row"><span>Delivery:</span><span class="font-mono">₹{{ number_format($quotation->delivery_charges, 2) }}</span></div>
        @endif
        <div class="totals-row" style="font-size: 15px; font-weight: bold; border-top: 2px solid #0f172a; padding-top: 6px; margin-top: 6px;">
            <span>Estimated Total:</span><span class="font-mono">₹{{ number_format($quotation->grand_total, 2) }}</span>
        </div>
    </div>

    <div style="clear: both; margin-top: 40px; border-top: 1px solid #cbd5e1; padding-top: 10px; font-size: 11px; color: #64748b;">
        <strong>Terms:</strong> {{ $quotation->terms }}
    </div>
</body>
</html>
