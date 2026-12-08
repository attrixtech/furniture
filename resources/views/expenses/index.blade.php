@extends('layouts.app')

@section('content')
<div class="space-y-4" x-data="{ expModal: false, catModal: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">15. Showroom Expenses Management</h1>
            <p class="text-xs text-slate-500">Track shop rent, electricity, staff salaries, freight & packaging expenses</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="catModal = true" class="px-3 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-50">
                + Expense Category
            </button>
            <button type="button" @click="expModal = true" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs shadow-xs transition">
                + Log New Expense
            </button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 gap-3">
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Expenses This Month</div>
            <div class="text-lg font-bold text-rose-700 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($thisMonthTotal, 2) }}</div>
        </div>
        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">All-Time Total Expenses</div>
            <div class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($allTimeTotal, 2) }}</div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('expenses.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
            <div>
                <select name="expense_category_id" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs">
                    <option value="">All Expense Categories</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ request('expense_category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs">
            </div>
            <div>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-1.5 bg-slate-900 text-white rounded text-xs font-medium">Filter</button>
                @if(request()->hasAny(['expense_category_id', 'date_from', 'date_to']))
                    <a href="{{ route('expenses.index') }}" class="text-xs text-slate-500">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Expenses Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                    <th class="py-2.5 px-3">Date</th>
                    <th class="py-2.5 px-3">Category</th>
                    <th class="py-2.5 px-3">Expense Title</th>
                    <th class="py-2.5 px-3">Mode & Ref</th>
                    <th class="py-2.5 px-3 text-right">Amount ({{ \App\Support\CountryProfile::currencySymbol() }})</th>
                    <th class="py-2.5 px-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($expenses as $exp)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">{{ $exp->expense_date->format('d M Y') }}</td>
                        <td class="py-2.5 px-3">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium text-[11px]">{{ $exp->category->name ?? 'Other' }}</span>
                        </td>
                        <td class="py-2.5 px-3 font-bold text-slate-900">{{ $exp->title }}</td>
                        <td class="py-2.5 px-3 text-slate-500 text-[11px] font-mono uppercase">
                            {{ $exp->payment_method }} {{ $exp->reference_number ? '(' . $exp->reference_number . ')' : '' }}
                        </td>
                        <td class="py-2.5 px-3 text-right font-mono font-bold text-rose-700">{{ \App\Support\CountryProfile::currencySymbol() }}{{ number_format($exp->amount, 2) }}</td>
                        <td class="py-2.5 px-3 text-right">
                            <form method="POST" action="{{ route('expenses.destroy', $exp->id) }}" onsubmit="return confirm('Delete this expense entry?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 text-[11px]">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">No expenses logged.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($expenses->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">{{ $expenses->links() }}</div>
        @endif
    </div>

    <!-- Log Expense Modal -->
    <div x-show="expModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="expModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Log Showroom Expense</h3>
                <button @click="expModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form method="POST" action="{{ route('expenses.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Category *</label>
                    <select name="expense_category_id" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Expense Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Monthly Electricity Bill" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Amount ({{ \App\Support\CountryProfile::currencySymbol() }}) *</label>
                        <input type="number" step="0.01" name="amount" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono font-bold">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Date *</label>
                        <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                    </div>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Payment Mode *</label>
                    <select name="payment_method" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="cash">Cash</option>
                        <option value="upi">UPI</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="card">Card</option>
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Reference / Notes</label>
                    <input type="text" name="reference_number" placeholder="Bill or slip number" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="expModal = false" class="px-3 py-1.5 border border-slate-300 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded">Save Expense</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div x-show="catModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="catModal = false" class="bg-white rounded-lg max-w-sm w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">New Expense Category</h3>
                <button @click="catModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form method="POST" action="{{ route('expenses.category') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Category Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Showroom Security" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="catModal = false" class="px-3 py-1.5 border border-slate-300 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-slate-900 text-white font-bold rounded">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
