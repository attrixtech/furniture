@extends('layouts.app')

@section('content')
<div class="space-y-4" x-data="{ editModal: false, selected: {} }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">12. Delivery & Logistics Management</h1>
            <p class="text-xs text-slate-500">Schedule home deliveries, assign drivers & vehicles, track status & delivery confirmation</p>
        </div>
    </div>

    <!-- Status Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
        <a href="{{ route('deliveries.index', ['status' => 'pending']) }}" class="bg-white p-3 rounded-lg border border-slate-200 hover:border-amber-400">
            <div class="text-[11px] text-slate-500 font-semibold uppercase">Pending</div>
            <div class="text-lg font-bold text-amber-600 font-mono">{{ $pendingCount }}</div>
        </a>
        <a href="{{ route('deliveries.index', ['status' => 'scheduled']) }}" class="bg-white p-3 rounded-lg border border-slate-200 hover:border-blue-400">
            <div class="text-[11px] text-slate-500 font-semibold uppercase">Scheduled</div>
            <div class="text-lg font-bold text-blue-600 font-mono">{{ $scheduledCount }}</div>
        </a>
        <a href="{{ route('deliveries.index', ['status' => 'out_for_delivery']) }}" class="bg-white p-3 rounded-lg border border-slate-200 hover:border-purple-400">
            <div class="text-[11px] text-slate-500 font-semibold uppercase">Out for Delivery</div>
            <div class="text-lg font-bold text-purple-600 font-mono">{{ $outCount }}</div>
        </a>
        <a href="{{ route('deliveries.index', ['status' => 'delivered']) }}" class="bg-white p-3 rounded-lg border border-slate-200 hover:border-emerald-400">
            <div class="text-[11px] text-slate-500 font-semibold uppercase">Delivered</div>
            <div class="text-lg font-bold text-emerald-600 font-mono">{{ $deliveredCount }}</div>
        </a>
    </div>

    <!-- Deliveries Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Delivery No</th>
                        <th class="py-2.5 px-3">Customer & Phone</th>
                        <th class="py-2.5 px-3">Delivery Address</th>
                        <th class="py-2.5 px-3">Schedule</th>
                        <th class="py-2.5 px-3">Driver & Vehicle</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                        <th class="py-2.5 px-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($deliveries as $del)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">
                                {{ $del->delivery_number }}
                                @if($del->sale)
                                    <div class="text-[10px] text-slate-400 font-normal">Inv: {{ $del->sale->invoice_number }}</div>
                                @endif
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="font-bold text-slate-800">{{ $del->customer->name }}</div>
                                <div class="text-[11px] font-mono text-slate-500">{{ $del->customer_phone }}</div>
                            </td>
                            <td class="py-2.5 px-3 text-slate-600 max-w-xs truncate">{{ $del->delivery_address }}</td>
                            <td class="py-2.5 px-3 text-slate-600 text-[11px]">
                                <div>{{ $del->delivery_date ? $del->delivery_date->format('d M Y') : 'TBD' }}</div>
                                <div class="text-slate-400">{{ $del->delivery_time_slot ?? '' }}</div>
                            </td>
                            <td class="py-2.5 px-3 text-slate-600 text-[11px]">
                                <div class="font-medium text-slate-800">{{ $del->delivery_person_name ?? 'Unassigned' }}</div>
                                <div class="text-slate-400">{{ $del->vehicle_details ?? '-' }}</div>
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $del->status === 'delivered' ? 'bg-emerald-100 text-emerald-800' : ($del->status === 'failed' ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ str_replace('_', ' ', $del->status) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <button type="button" 
                                        @click="selected = {{ Js::from($del) }}; editModal = true"
                                        class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-medium">
                                    Update
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No delivery records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($deliveries->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">{{ $deliveries->links() }}</div>
        @endif
    </div>

    <!-- Update Delivery Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="editModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Update Delivery: <span x-text="selected.delivery_number"></span></h3>
                <button @click="editModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form :action="'{{ url('deliveries') }}/' + selected.id + '/status'" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Delivery Status *</label>
                    <select name="status" x-model="selected.status" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="pending">Pending</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="out_for_delivery">Out for Delivery</option>
                        <option value="delivered">Delivered</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Driver Name</label>
                        <input type="text" name="delivery_person_name" x-model="selected.delivery_person_name" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Driver Phone</label>
                        <input type="text" name="delivery_person_phone" x-model="selected.delivery_person_phone" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Vehicle Details</label>
                    <input type="text" name="vehicle_details" x-model="selected.vehicle_details" placeholder="e.g. Tata Ace DL-1L-8822" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Recipient Name (Confirmation)</label>
                    <input type="text" name="recipient_name" x-model="selected.recipient_name" placeholder="Signed / received by" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-3 py-1.5 border border-slate-300 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded">Save Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
