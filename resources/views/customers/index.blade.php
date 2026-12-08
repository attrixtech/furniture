@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">5. Customer Directory & Ledgers</h1>
            <p class="text-xs text-slate-500">Retail clients, wholesale architects, corporate contacts, purchase history and outstanding balances</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('customers.create') }}" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-3 py-1.5 rounded text-xs shadow-xs transition">
                <i class="fa-solid fa-user-plus"></i> Add New Customer
            </a>
        </div>
    </div>

    <!-- Summary Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Registered Customers</div>
            <div class="text-base font-bold text-slate-900 font-mono mt-0.5">{{ $totalCustomers }}</div>
            <div class="text-[10px] text-slate-400">Total customer profiles</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-rose-600 uppercase tracking-wider">Total Outstanding Balance</div>
            <div class="text-base font-bold text-rose-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalOutstanding, 2) }}</div>
            <div class="text-[10px] text-rose-600">Pending customer receivables</div>
        </div>

        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs col-span-2 sm:col-span-1">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Quick Search Filter</div>
            <div class="text-xs text-slate-600 mt-1">Search by Mobile, {{ \App\Support\CountryProfile::taxIdLabel() }} or Customer Name</div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('customers.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search customer name, 10-digit mobile, email or city..."
                       class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
            </div>

            <div>
                <select name="customer_type" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Customer Types</option>
                    <option value="retail" {{ request('customer_type') == 'retail' ? 'selected' : '' }}>Retail Walk-in</option>
                    <option value="wholesale" {{ request('customer_type') == 'wholesale' ? 'selected' : '' }}>Wholesale / Reseller</option>
                    <option value="corporate" {{ request('customer_type') == 'corporate' ? 'selected' : '' }}>Corporate / Architect</option>
                </select>
            </div>

            <div class="flex items-center gap-1.5">
                <select name="balance_status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                    <option value="">All Balances</option>
                    <option value="due" {{ request('balance_status') == 'due' ? 'selected' : '' }}>Has Due Balance (> {{ \App\Support\CountryProfile::currencySymbol() }}0)</option>
                    <option value="clear" {{ request('balance_status') == 'clear' ? 'selected' : '' }}>Clear Balance ({{ \App\Support\CountryProfile::currencySymbol() }}0)</option>
                </select>
                <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white rounded text-xs font-medium hover:bg-slate-800 transition">Filter</button>
            </div>
        </form>
    </div>

    <!-- Customers Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Customer Name & Contact</th>
                        <th class="py-2.5 px-3">Location</th>
                        <th class="py-2.5 px-3">{{ \App\Support\CountryProfile::taxIdLabel() }}</th>
                        <th class="py-2.5 px-3 text-center">Type</th>
                        <th class="py-2.5 px-3 text-center">Orders & Bills</th>
                        <th class="py-2.5 px-3 text-right">Outstanding Balance</th>
                        <th class="py-2.5 px-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customers as $c)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3">
                                <a href="{{ route('customers.show', $c->id) }}" class="font-bold text-slate-900 hover:text-amber-600">
                                    {{ $c->name }}
                                </a>
                                <div class="text-[11px] text-slate-500 flex items-center gap-2 mt-0.5">
                                    <span class="font-mono text-slate-700">📱 {{ $c->mobile }}</span>
                                    @if($c->email)
                                        <span class="truncate max-w-[150px]">✉️ {{ $c->email }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-2.5 px-3 text-slate-600 text-[11px]">
                                {{ $c->city ? $c->city . ($c->state ? ', ' . $c->state : '') : ($c->address ? Str::limit($c->address, 25) : '-') }}
                            </td>
                            <td class="py-2.5 px-3 font-mono text-[11px] text-slate-600">
                                {{ $c->gstin ?: '-' }}
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $c->customer_type === 'corporate' ? 'bg-purple-100 text-purple-800' : ($c->customer_type === 'wholesale' ? 'bg-blue-100 text-blue-800' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $c->customer_type }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">
                                    {{ $c->sales_count }} sales &bull; {{ $c->custom_orders_count }} custom
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold">
                                @if($c->current_balance > 0)
                                    <span class="text-rose-600">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($c->current_balance, 2) }}</span>
                                @else
                                    <span class="text-emerald-600">{{ \App\Support\CountryProfile::currencySymbol() }}0.00 (Clear)</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-right space-x-1">
                                <a href="{{ route('customers.show', $c->id) }}" class="px-2 py-1 bg-amber-50 text-amber-700 hover:bg-amber-100 rounded text-[11px] font-medium transition" title="View Customer Ledger">
                                    Ledger
                                </a>
                                <a href="{{ route('customers.edit', $c->id) }}" class="p-1 text-slate-400 hover:text-slate-700">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No customers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
