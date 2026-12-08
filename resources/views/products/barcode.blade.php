@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto space-y-4">
    <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs text-center space-y-4">
        <div class="text-xs text-slate-500 font-medium">SHOWROOM BARCODE LABEL</div>
        <div class="text-sm font-bold text-slate-900">{{ $product->name }}</div>
        
        <div class="p-4 bg-slate-50 rounded border border-dashed border-slate-300 flex flex-col items-center justify-center">
            <!-- Simulated Standard Barcode using SVG bars -->
            <div class="font-mono text-xs tracking-widest font-black uppercase text-slate-800">
                ||||| | |||| ||| |||| | ||||| ||||
            </div>
            <div class="font-mono text-xs text-slate-700 mt-1 font-bold">{{ $product->barcode ?: $product->sku }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Price: {{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($product->selling_price, 2) }} (Incl. Taxes)</div>
        </div>

        <div class="flex justify-center gap-2 no-print">
            <button onclick="window.print()" class="px-4 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded shadow-xs">
                Print Barcode Sticker
            </button>
            <a href="{{ route('products.show', $product->id) }}" class="px-3 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-100">
                Back
            </a>
        </div>
    </div>
</div>
@endsection
