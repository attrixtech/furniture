@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs no-print">
        <div>
            <h1 class="text-sm font-bold text-slate-800">16. Business Reports & Analytics</h1>
            <p class="text-xs text-slate-500">Sales, purchases, profit estimates, inventory valuation, outstanding ledgers & CSV exports</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.export', ['type' => $reportType, 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
               class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded text-xs shadow-xs transition">
                Export CSV / Excel
            </a>
            <button type="button" onclick="window.print()" class="px-3 py-1.5 bg-slate-900 text-white rounded text-xs font-medium hover:bg-slate-800 transition">
                Print / PDF
            </button>
        </div>
    </div>

    <!-- Report Selector & Date Filter -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs no-print">
        <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
            <div>
                <select name="type" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs font-bold bg-white">
                    <option value="daily_sales" {{ $reportType === 'daily_sales' ? 'selected' : '' }}>1. Daily Sales Report</option>
                    <option value="monthly_sales" {{ $reportType === 'monthly_sales' ? 'selected' : '' }}>2. Monthly Sales Summary</option>
                    <option value="product_sales" {{ $reportType === 'product_sales' ? 'selected' : '' }}>3. Product-wise Sales</option>
                    <option value="category_sales" {{ $reportType === 'category_sales' ? 'selected' : '' }}>4. Category-wise Sales</option>
                    <option value="profit_estimates" {{ $reportType === 'profit_estimates' ? 'selected' : '' }}>5. Profit Estimates (Gross Margin)</option>
                    <option value="purchases" {{ $reportType === 'purchases' ? 'selected' : '' }}>6. Purchase Orders Report</option>
                    <option value="inventory_valuation" {{ $reportType === 'inventory_valuation' ? 'selected' : '' }}>7. Inventory & Low Stock Valuation</option>
                    <option value="damaged_stock" {{ $reportType === 'damaged_stock' ? 'selected' : '' }}>8. Damaged Stock Report</option>
                    <option value="customer_outstanding" {{ $reportType === 'customer_outstanding' ? 'selected' : '' }}>9. Customer Outstanding Due</option>
                    <option value="supplier_outstanding" {{ $reportType === 'supplier_outstanding' ? 'selected' : '' }}>10. Supplier Outstanding Payable</option>
                    <option value="payments" {{ $reportType === 'payments' ? 'selected' : '' }}>11. Payment Collection Report</option>
                    <option value="expenses" {{ $reportType === 'expenses' ? 'selected' : '' }}>12. Expense Report</option>
                    <option value="deliveries" {{ $reportType === 'deliveries' ? 'selected' : '' }}>13. Delivery Status Report</option>
                </select>
            </div>
            <div>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs">
            </div>
            <div>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs">
            </div>
            <div>
                <button type="submit" class="w-full py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs transition">
                    Generate Report
                </button>
            </div>
        </form>
    </div>

    <!-- Report Content Area -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden p-4">
        @if($reportType === 'daily_sales')
            <div class="flex justify-between items-center border-b border-slate-100 pb-2 mb-3">
                <h2 class="text-xs font-bold text-slate-800 uppercase">Daily Sales Report ({{ $dateFrom }} to {{ $dateTo }})</h2>
                <div class="text-xs font-mono font-bold text-emerald-700">Total: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($data['totalAmount'], 2) }}</div>
            </div>
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 font-semibold text-slate-600">
                        <th class="py-2 px-3">Invoice</th>
                        <th class="py-2 px-3">Date</th>
                        <th class="py-2 px-3">Customer</th>
                        <th class="py-2 px-3 text-right">Grand Total</th>
                        <th class="py-2 px-3 text-right">Paid</th>
                        <th class="py-2 px-3 text-right">Due</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($data['sales'] as $s)
                        <tr>
                            <td class="py-2 px-3 font-mono font-bold">{{ $s->invoice_number }}</td>
                            <td class="py-2 px-3">{{ $s->sale_date->format('d M Y') }}</td>
                            <td class="py-2 px-3">{{ $s->customer->name ?? 'Walk-in' }}</td>
                            <td class="py-2 px-3 text-right font-mono font-bold">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($s->grand_total, 2) }}</td>
                            <td class="py-2 px-3 text-right font-mono text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($s->paid_amount, 2) }}</td>
                            <td class="py-2 px-3 text-right font-mono text-rose-600">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($s->due_amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @elseif($reportType === 'profit_estimates')
            <h2 class="text-xs font-bold text-slate-800 uppercase border-b border-slate-100 pb-2 mb-3">Gross Profit Estimate ({{ $dateFrom }} to {{ $dateTo }})</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <div class="p-3 bg-slate-50 rounded border border-slate-200">
                    <div class="text-slate-500">Total Sales Revenue</div>
                    <div class="text-lg font-bold font-mono text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($data['profit']['revenue'], 2) }}</div>
                </div>
                <div class="p-3 bg-slate-50 rounded border border-slate-200">
                    <div class="text-slate-500">Estimated Cost of Goods</div>
                    <div class="text-lg font-bold font-mono text-slate-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($data['profit']['cost'], 2) }}</div>
                </div>
                <div class="p-3 bg-emerald-50 rounded border border-emerald-200">
                    <div class="text-emerald-700 font-semibold">Estimated Gross Profit</div>
                    <div class="text-lg font-bold font-mono text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($data['profit']['gross_profit'], 2) }}</div>
                </div>
                <div class="p-3 bg-amber-50 rounded border border-amber-200">
                    <div class="text-amber-700 font-semibold">Profit Margin %</div>
                    <div class="text-lg font-bold font-mono text-amber-700">{{ $data['profit']['margin_percent'] }}%</div>
                </div>
            </div>

        @elseif($reportType === 'inventory_valuation')
            <div class="flex justify-between items-center border-b border-slate-100 pb-2 mb-3">
                <h2 class="text-xs font-bold text-slate-800 uppercase">Inventory Valuation & Stock Report</h2>
                <div class="text-xs font-mono font-bold">Cost Value: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($data['costValuation'], 2) }} | Retail Value: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($data['retailValuation'], 2) }}</div>
            </div>
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 font-semibold text-slate-600">
                        <th class="py-2 px-3">SKU</th>
                        <th class="py-2 px-3">Product</th>
                        <th class="py-2 px-3 text-center">Stock</th>
                        <th class="py-2 px-3 text-right">Cost Price</th>
                        <th class="py-2 px-3 text-right">Cost Valuation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($data['products'] as $p)
                        <tr>
                            <td class="py-2 px-3 font-mono">{{ $p->sku }}</td>
                            <td class="py-2 px-3 font-bold">{{ $p->name }}</td>
                            <td class="py-2 px-3 text-center font-mono">{{ $p->stock }}</td>
                            <td class="py-2 px-3 text-right font-mono">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($p->purchase_price, 2) }}</td>
                            <td class="py-2 px-3 text-right font-mono font-bold">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($p->stock * $p->purchase_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @elseif($reportType === 'customer_outstanding')
            <div class="flex justify-between items-center border-b border-slate-100 pb-2 mb-3">
                <h2 class="text-xs font-bold text-slate-800 uppercase">Customer Outstanding Receivable Report</h2>
                <div class="text-xs font-mono font-bold text-rose-700">Total Due: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($data['totalOutstanding'], 2) }}</div>
            </div>
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 font-semibold text-slate-600">
                        <th class="py-2 px-3">Customer Name</th>
                        <th class="py-2 px-3">Mobile</th>
                        <th class="py-2 px-3">City</th>
                        <th class="py-2 px-3 text-right">Outstanding Balance ({{ \App\Support\CountryProfile::currencySymbol() }})</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($data['customers'] as $c)
                        <tr>
                            <td class="py-2 px-3 font-bold">{{ $c->name }}</td>
                            <td class="py-2 px-3 font-mono">{{ $c->mobile }}</td>
                            <td class="py-2 px-3">{{ $c->city }}</td>
                            <td class="py-2 px-3 text-right font-mono font-bold text-rose-600">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($c->current_balance, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @else
            <div class="text-xs text-slate-600 py-4">
                Report generated for <strong>{{ strtoupper(str_replace('_', ' ', $reportType)) }}</strong> ({{ $dateFrom }} to {{ $dateTo }}).
                <pre class="mt-2 bg-slate-50 p-3 rounded border border-slate-200 overflow-x-auto text-[11px]">{{ json_encode($data, JSON_PRETTY_PRINT) }}</pre>
            </div>
        @endif
    </div>
</div>
@endsection
