<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payment Receipt - {{ $payment->payment_number }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 13px; color: #0f172a; padding: 30px; max-width: 650px; margin: 0 auto; }
        .box { border: 2px solid #0f172a; padding: 20px; border-radius: 4px; }
        .header { display: flex; justify-content: space-between; border-bottom: 1px solid #cbd5e1; padding-bottom: 10px; margin-bottom: 15px; }
        .row { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px dashed #e2e8f0; }
        .amount-box { background: #f8fafc; border: 1px solid #cbd5e1; padding: 10px 15px; font-size: 18px; font-weight: bold; font-family: monospace; margin: 15px 0; display: flex; justify-content: space-between; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 15px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0f172a; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Print Receipt</button>
    </div>

    @php
        $currencySymbol = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
    @endphp
    <div class="box">
        <div class="header">
            <div>
                <div style="font-size: 18px; font-weight: bold;">{{ \App\Models\Setting::get('shop_name', config('branding.name')) }}</div>
                <div style="font-size: 11px; color: #64748b;">{{ \App\Models\Setting::get('shop_address', \App\Support\CountryProfile::fullAddress()) }}</div>
                <div style="font-size: 11px;">Phone: {{ \App\Models\Setting::get('shop_phone', \App\Support\CountryProfile::phone()) }}</div>
            </div>
            <div style="text-align: right;">
                <div style="font-weight: bold; font-size: 14px;">PAYMENT RECEIPT</div>
                <div style="font-family: monospace;">{{ $payment->payment_number }}</div>
                <div style="font-size: 11px;">Date: {{ $payment->payment_date->format('d/m/Y') }}</div>
            </div>
        </div>

        <div class="row">
            <span>Received From / Paid To:</span>
            <strong>{{ $payment->customer->name ?? ($payment->supplier->name ?? 'Walk-in') }}</strong>
        </div>
        <div class="row">
            <span>Transaction Type:</span>
            <span style="text-transform: uppercase;">{{ str_replace('_', ' ', $payment->type) }}</span>
        </div>
        <div class="row">
            <span>Payment Mode:</span>
            <strong style="text-transform: uppercase;">{{ $payment->payment_method }}</strong>
        </div>
        @if($payment->transaction_reference)
            <div class="row">
                <span>Reference / Transaction ID:</span>
                <span style="font-family: monospace;">{{ $payment->transaction_reference }}</span>
            </div>
        @endif

        <div class="amount-box">
            <span>AMOUNT:</span>
            <span>{{ $currencySymbol }}{{ number_format($payment->amount, 2) }}</span>
        </div>

        @if($payment->notes)
            <div style="font-size: 11px; color: #475569;"><strong>Notes:</strong> {{ $payment->notes }}</div>
        @endif

        <div style="margin-top: 35px; display: flex; justify-content: space-between; font-size: 11px; color: #64748b;">
            <div>Customer / Receiver Signature</div>
            <div>Authorized Signatory ({{ $payment->user->name ?? 'Admin' }})</div>
        </div>
        @if(config('branding.powered_by'))
            <div style="margin-top: 16px; text-align: center; font-size: 10px; color: #94a3b8;">{{ config('branding.powered_by') }}</div>
        @endif
    </div>
</body>
</html>
