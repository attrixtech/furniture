@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">11. Custom Made-to-Order Furniture</h1>
            <p class="text-xs text-slate-500">Bespoke timber & upholstery production tracking, dimensions, progress % & advance payments</p>
        </div>
        <a href="{{ route('custom-orders.create') }}" class="inline-flex items-center gap-1.5 bg-purple-600 hover:bg-purple-500 text-white font-bold px-3 py-1.5 rounded text-xs shadow-xs transition">
            + Book Custom Order
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Active in Production</div>
            <div class="text-lg font-bold text-purple-700 font-mono mt-0.5">{{ $activeOrdersCount }} Orders</div>
        </div>
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Custom Revenue</div>
            <div class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalCustomRevenue, 2) }}</div>
        </div>
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs col-span-2 sm:col-span-1">
            <div class="text-[11px] font-semibold text-rose-600 uppercase tracking-wider">Balance Receivable</div>
            <div class="text-lg font-bold text-rose-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($totalBalanceDue, 2) }}</div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Order No</th>
                        <th class="py-2.5 px-3">Customer</th>
                        <th class="py-2.5 px-3">Furniture & Dimensions</th>
                        <th class="py-2.5 px-3 text-right">Agreed Price</th>
                        <th class="py-2.5 px-3 text-right">Balance Due</th>
                        <th class="py-2.5 px-3 text-center">Progress</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                        <th class="py-2.5 px-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customOrders as $co)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">
                                <a href="{{ route('custom-orders.show', $co->id) }}" class="hover:text-purple-600">{{ $co->order_number }}</a>
                            </td>
                            <td class="py-2.5 px-3 font-medium text-slate-800">{{ $co->customer->name }}</td>
                            <td class="py-2.5 px-3">
                                <div class="font-bold text-slate-900">{{ $co->product_name }}</div>
                                <div class="text-[10px] text-slate-500">{{ $co->custom_dimensions }} &bull; {{ $co->material ?? 'Timber' }}</div>
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($co->agreed_price, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold {{ $co->balance_amount > 0 ? 'text-rose-600' : 'text-slate-800' }}">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($co->balance_amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-center">
                                <div class="w-20 bg-slate-200 rounded-full h-1.5 mx-auto">
                                    <div class="bg-purple-600 h-1.5 rounded-full" style="width: {{ $co->progress_percentage }}%"></div>
                                </div>
                                <div class="text-[10px] font-mono text-slate-600 mt-0.5">{{ $co->progress_percentage }}%</div>
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-purple-100 text-purple-800">
                                    {{ str_replace('_', ' ', $co->status) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <a href="{{ route('custom-orders.show', $co->id) }}" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-medium">Track</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No custom furniture orders booked yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customOrders->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">{{ $customOrders->links() }}</div>
        @endif
    </div>
</div>
@endsection
