@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">10. Customer Orders Pipeline</h1>
            <p class="text-xs text-slate-500">Confirmed orders from showroom & quotations through processing, ready, dispatch & delivery</p>
        </div>
        <a href="{{ route('quotations.create') }}" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
            + New Order / Quotation
        </a>
    </div>

    <!-- Stage Pipeline Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 text-xs">
        @foreach(['confirmed' => 'Confirmed', 'processing' => 'Processing', 'ready' => 'Ready', 'dispatched' => 'Dispatched', 'delivered' => 'Delivered'] as $key => $label)
            <a href="{{ route('orders.index', ['status' => $key]) }}" class="bg-white p-2.5 rounded border border-slate-200 hover:border-amber-400 transition block">
                <div class="text-[11px] text-slate-500 font-medium">{{ $label }}</div>
                <div class="text-base font-bold text-slate-900 font-mono mt-0.5">{{ $counts[$key] ?? 0 }}</div>
            </a>
        @endforeach
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Order / Quote No</th>
                        <th class="py-2.5 px-3">Customer</th>
                        <th class="py-2.5 px-3">Date</th>
                        <th class="py-2.5 px-3 text-right">Grand Total</th>
                        <th class="py-2.5 px-3 text-right">Advance</th>
                        <th class="py-2.5 px-3 text-center">Stage</th>
                        <th class="py-2.5 px-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">
                                <a href="{{ route('orders.show', $order->id) }}" class="hover:text-amber-600">{{ $order->quotation_number }}</a>
                            </td>
                            <td class="py-2.5 px-3 font-medium text-slate-800">{{ $order->customer->name }}</td>
                            <td class="py-2.5 px-3 text-slate-500">{{ $order->quotation_date->format('d M Y') }}</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($order->grand_total, 2) }}</td>
                            <td class="py-2.5 px-3 text-right font-mono text-emerald-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($order->advance_paid, 2) }}</td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-100 text-amber-800">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <a href="{{ route('orders.show', $order->id) }}" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-medium">Manage</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No confirmed customer orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">{{ $orders->links() }}</div>
        @endif
    </div>
</div>
@endsection
