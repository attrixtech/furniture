@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    <div class="flex items-center justify-between bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">18. Business Settings & Audit Logs</h1>
            <p class="text-xs text-slate-500">Configure showroom details, {{ \App\Support\CountryProfile::taxIdLabel() }}, invoice prefix, default tax & receipt format</p>
        </div>
        <a href="{{ route('settings.profile') }}" class="px-3 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-50">
            My Profile & Security
        </a>
    </div>

    <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-xs">
        <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Shop / Showroom Name *</label>
                    <input type="text" name="shop_name" value="{{ $settings['shop_name'] }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Tagline</label>
                    <input type="text" name="shop_tagline" value="{{ $settings['shop_tagline'] }}" class="w-full px-3 py-1.5 border border-slate-300 rounded">
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-medium text-slate-700 mb-1">Showroom Address *</label>
                    <input type="text" name="shop_address" value="{{ $settings['shop_address'] }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">City *</label>
                    <input type="text" name="shop_city" value="{{ $settings['shop_city'] }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">State *</label>
                    <input type="text" name="shop_state" value="{{ $settings['shop_state'] }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">PIN Code *</label>
                    <input type="text" name="shop_pincode" value="{{ $settings['shop_pincode'] }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded font-mono">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Phone *</label>
                    <input type="text" name="shop_phone" value="{{ $settings['shop_phone'] }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded font-mono">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Email *</label>
                    <input type="email" name="shop_email" value="{{ $settings['shop_email'] }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">{{ \App\Support\CountryProfile::taxIdLabel() }}</label>
                    <input type="text" name="shop_gstin" value="{{ $settings['shop_gstin'] }}" class="w-full px-3 py-1.5 border border-slate-300 rounded font-mono uppercase">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Invoice Prefix *</label>
                    <input type="text" name="invoice_prefix" value="{{ $settings['invoice_prefix'] }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded font-mono">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Default {{ \App\Support\CountryProfile::taxLabel() }} Rate (%) *</label>
                    <input type="number" step="0.1" name="default_gst_rate" value="{{ $settings['default_gst_rate'] }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded font-mono">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Default Delivery Charge ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                    <input type="number" step="0.01" name="default_delivery_charge" value="{{ $settings['default_delivery_charge'] }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded font-mono">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Default Receipt Format *</label>
                    <select name="receipt_format" class="w-full px-3 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="a4" {{ $settings['receipt_format'] === 'a4' ? 'selected' : '' }}>A4 Tax Invoice</option>
                        <option value="thermal" {{ $settings['receipt_format'] === 'thermal' ? 'selected' : '' }}>80mm Thermal POS Receipt</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-medium text-slate-700 mb-1">Invoice Footer / Terms</label>
                    <textarea name="invoice_footer" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded">{{ $settings['invoice_footer'] }}</textarea>
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-100">
                <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                    Save Business Settings
                </button>
            </div>
        </form>
    </div>

    <!-- Recent Audit Logs -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-3 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-800 uppercase tracking-wide">
            System Security & Audit Trail (Latest 30)
        </div>
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/50 text-slate-600 font-semibold">
                    <th class="py-2 px-3">Timestamp</th>
                    <th class="py-2 px-3">User</th>
                    <th class="py-2 px-3">Action</th>
                    <th class="py-2 px-3">Module</th>
                    <th class="py-2 px-3">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($auditLogs as $log)
                    <tr>
                        <td class="py-2 px-3 text-slate-500">{{ $log->created_at->format('d M Y, H:i') }}</td>
                        <td class="py-2 px-3 font-medium text-slate-800">{{ $log->user->name ?? 'System' }}</td>
                        <td class="py-2 px-3 font-mono text-[11px] uppercase text-amber-700 font-bold">{{ $log->action }}</td>
                        <td class="py-2 px-3 text-slate-600">{{ $log->model_type }} #{{ $log->model_id }}</td>
                        <td class="py-2 px-3 font-mono text-slate-400 text-[11px]">{{ $log->ip_address }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
