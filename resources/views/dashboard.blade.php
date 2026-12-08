@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <!-- Top KPI Grid (Section 2: Dashboard) -->
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <!-- 1. Sales Today -->
        <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Today's Sales</div>
                <div class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($todaySales, 2) }}</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Realtime retail collection</div>
            </div>
            <div class="w-9 h-9 rounded bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-sm">
                {{ \App\Support\CountryProfile::currencySymbol() }}
            </div>
        </div>

        <!-- 2. Sales This Month -->
        <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Sales This Month</div>
                <div class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($thisMonthSales, 2) }}</div>
                <div class="text-[10px] text-emerald-600 font-medium mt-0.5">Current billing cycle</div>
            </div>
            <div class="w-9 h-9 rounded bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
        </div>

        <!-- 3. Total Outstanding Payments -->
        <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Customer Due Balance</div>
                <div class="text-lg font-bold text-rose-600 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($customerOutstanding, 2) }}</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Pending collections</div>
            </div>
            <div class="w-9 h-9 rounded bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- 4. Low Stock Alert -->
        <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Low Stock Alert</div>
                <div class="text-lg font-bold {{ $lowStockCount > 0 ? 'text-amber-600' : 'text-slate-800' }} font-mono mt-0.5">
                    {{ $lowStockCount }} Items
                </div>
                <div class="text-[10px] text-slate-400 mt-0.5">Below reorder threshold</div>
            </div>
            <div class="w-9 h-9 rounded {{ $lowStockCount > 0 ? 'bg-amber-50 text-amber-600' : 'bg-slate-50 text-slate-400' }} flex items-center justify-center font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>
    </div>

    <!-- Second Row Operational Metric Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
        <a href="{{ route('customers.index') }}" class="bg-white p-2.5 rounded border border-slate-200 shadow-2xs hover:border-slate-300 transition block">
            <div class="text-[11px] text-slate-500">Total Customers</div>
            <div class="text-base font-bold text-slate-800 mt-0.5 font-mono">{{ $totalCustomers }}</div>
        </a>

        <a href="{{ route('products.index') }}" class="bg-white p-2.5 rounded border border-slate-200 shadow-2xs hover:border-slate-300 transition block">
            <div class="text-[11px] text-slate-500">Active Products</div>
            <div class="text-base font-bold text-slate-800 mt-0.5 font-mono">{{ $totalProducts }}</div>
        </a>

        <a href="{{ route('orders.index') }}" class="bg-white p-2.5 rounded border border-slate-200 shadow-2xs hover:border-slate-300 transition block">
            <div class="text-[11px] text-slate-500">Pending Orders</div>
            <div class="text-base font-bold text-purple-700 mt-0.5 font-mono">{{ $pendingOrdersCount }}</div>
        </a>

        <a href="{{ route('custom-orders.index') }}" class="bg-white p-2.5 rounded border border-slate-200 shadow-2xs hover:border-slate-300 transition block">
            <div class="text-[11px] text-slate-500">Custom Furniture</div>
            <div class="text-base font-bold text-amber-700 mt-0.5 font-mono">{{ $pendingCustomOrdersCount }} in prod</div>
        </a>

        <a href="{{ route('deliveries.index') }}" class="bg-white p-2.5 rounded border border-slate-200 shadow-2xs hover:border-slate-300 transition block">
            <div class="text-[11px] text-slate-500">Pending Deliveries</div>
            <div class="text-base font-bold text-blue-700 mt-0.5 font-mono">{{ $pendingDeliveriesCount }}</div>
        </a>

        <a href="{{ route('installations.index') }}" class="bg-white p-2.5 rounded border border-slate-200 shadow-2xs hover:border-slate-300 transition block">
            <div class="text-[11px] text-slate-500">Pending Assembly</div>
            <div class="text-base font-bold text-teal-700 mt-0.5 font-mono">{{ $pendingInstallationsCount }}</div>
        </a>
    </div>

    <!-- Main Dashboard Body: Left Sales & Charts, Right Low stock & Custom Orders -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Left 2 Cols: Monthly Sales Chart & Recent Sales -->
        <div class="lg:col-span-2 space-y-4">
            <!-- Monthly Revenue Breakdown Chart Visual -->
            <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-3">
                    <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide">
                        Monthly Revenue & Purchases (Last 6 Months)
                    </h2>
                    <span class="text-[11px] text-slate-400">Values in {{ \App\Support\CountryProfile::currencySymbol() }} {{ \App\Support\CountryProfile::currencyCode() }}</span>
                </div>

                <div class="space-y-3">
                    @foreach($monthlyChartData as $bar)
                        <div>
                            <div class="flex justify-between text-[11px] mb-1">
                                <span class="font-medium text-slate-700">{{ $bar['month'] }}</span>
                                <span class="font-mono font-semibold text-slate-900">
                                    Sales: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($bar['sales']) }} &bull; Purchases: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($bar['purchases']) }}
                                </span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2.5 flex overflow-hidden">
                                @php
                                    $maxRef = max(100000, max(array_column($monthlyChartData, 'sales')));
                                    $salesPct = min(100, round(($bar['sales'] / $maxRef) * 100));
                                    $purchPct = min(100, round(($bar['purchases'] / $maxRef) * 100));
                                @endphp
                                <div class="bg-emerald-500 h-2.5 rounded-l-full" style="width: {{ $salesPct }}%" title="Sales: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($bar['sales']) }}"></div>
                                <div class="bg-amber-400 h-2.5 opacity-80" style="width: {{ $purchPct }}%" title="Purchases: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($bar['purchases']) }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Invoices / Sales Table -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Recent Showroom Sales & Invoices</h2>
                    <a href="{{ route('sales.index') }}" class="text-xs text-amber-600 hover:text-amber-700 font-semibold">View All &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/50 text-slate-600 font-semibold">
                                <th class="py-2 px-3">Invoice #</th>
                                <th class="py-2 px-3">Customer</th>
                                <th class="py-2 px-3">Date</th>
                                <th class="py-2 px-3 text-right">Grand Total</th>
                                <th class="py-2 px-3 text-center">Status</th>
                                <th class="py-2 px-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentSales as $sale)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-2 px-3 font-mono font-bold text-slate-800">
                                        <a href="{{ route('sales.show', $sale->id) }}" class="hover:text-amber-600">
                                            {{ $sale->invoice_number }}
                                        </a>
                                    </td>
                                    <td class="py-2 px-3 text-slate-700">
                                        {{ $sale->customer->name ?? 'Walk-in Customer' }}
                                    </td>
                                    <td class="py-2 px-3 text-slate-500">{{ $sale->sale_date->format('d M Y') }}</td>
                                    <td class="py-2 px-3 text-right font-mono font-bold text-slate-900">
                                        {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($sale->grand_total, 2) }}
                                    </td>
                                    <td class="py-2 px-3 text-center">
                                        @if($sale->payment_status === 'paid')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Paid</span>
                                        @elseif($sale->payment_status === 'partial')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Partial</span>
                                        @else
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">Due</span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-3 text-right">
                                        <a href="{{ route('sales.printInvoice', $sale->id) }}" target="_blank" class="text-slate-500 hover:text-slate-900 p-1" title="Print Invoice">
                                            <svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-slate-400">No recent sales records.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right 1 Col: Low Stock Alerts & Active Custom Orders -->
        <div class="space-y-4">
            <!-- Low Stock Alerts Box -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-3 bg-amber-50/70 border-b border-amber-100 flex items-center justify-between">
                    <div class="flex items-center gap-1.5 font-bold text-xs text-amber-900">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Low Stock Items Alert</span>
                    </div>
                    <a href="{{ route('inventory.index', ['stock_status' => 'low']) }}" class="text-[11px] text-amber-700 hover:underline">All &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100 text-xs">
                    @forelse($lowStockProducts as $prod)
                        <div class="p-2.5 flex items-center justify-between hover:bg-slate-50 transition">
                            <div class="truncate pr-2">
                                <a href="{{ route('products.show', $prod->id) }}" class="font-semibold text-slate-800 hover:text-amber-600 truncate block">
                                    {{ $prod->name }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $prod->sku }} &bull; {{ $prod->category->name ?? 'Furniture' }}</div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="px-1.5 py-0.5 rounded text-[11px] font-bold bg-rose-100 text-rose-800 font-mono">
                                    {{ $prod->stock }} left
                                </span>
                                <div class="text-[10px] text-slate-400">Alert: {{ $prod->alert_quantity }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-slate-400 text-xs">All products are healthy above reorder thresholds!</div>
                    @endforelse
                </div>
            </div>

            <!-- Active Custom Orders -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Custom Furniture Progress</h2>
                    <a href="{{ route('custom-orders.index') }}" class="text-[11px] text-amber-600 font-semibold hover:underline">Manage &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100 text-xs">
                    @forelse($activeCustomOrders as $co)
                        <div class="p-2.5 space-y-1.5 hover:bg-slate-50 transition">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-900 truncate pr-2">{{ $co->product_name }}</span>
                                <span class="px-1.5 py-0.2 rounded text-[10px] font-bold uppercase bg-amber-100 text-amber-800">
                                    {{ str_replace('_', ' ', $co->status) }}
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-500 flex justify-between">
                                <span>Cust: {{ $co->customer->name }}</span>
                                <span class="font-mono font-bold text-slate-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($co->agreed_price) }}</span>
                            </div>
                            <!-- Progress Bar -->
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ $co->progress_percentage }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-slate-400 text-xs">No pending custom furniture orders.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
