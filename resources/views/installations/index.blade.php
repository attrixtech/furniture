@extends('layouts.app')

@section('content')
<div class="space-y-4" x-data="{ editModal: false, selected: {} }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">13. Installation & Assembly Management</h1>
            <p class="text-xs text-slate-500">Assign carpenters & technicians for bed, wardrobe and modular furniture assembly</p>
        </div>
    </div>

    <!-- Status Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
        <a href="{{ route('installations.index', ['status' => 'pending']) }}" class="bg-white p-3 rounded-lg border border-slate-200">
            <div class="text-[11px] text-slate-500 font-semibold uppercase">Pending</div>
            <div class="text-lg font-bold text-amber-600 font-mono">{{ $pendingCount }}</div>
        </a>
        <a href="{{ route('installations.index', ['status' => 'scheduled']) }}" class="bg-white p-3 rounded-lg border border-slate-200">
            <div class="text-[11px] text-slate-500 font-semibold uppercase">Scheduled</div>
            <div class="text-lg font-bold text-blue-600 font-mono">{{ $scheduledCount }}</div>
        </a>
        <a href="{{ route('installations.index', ['status' => 'in_progress']) }}" class="bg-white p-3 rounded-lg border border-slate-200">
            <div class="text-[11px] text-slate-500 font-semibold uppercase">In Progress</div>
            <div class="text-lg font-bold text-purple-600 font-mono">{{ $inProgressCount }}</div>
        </a>
        <a href="{{ route('installations.index', ['status' => 'completed']) }}" class="bg-white p-3 rounded-lg border border-slate-200">
            <div class="text-[11px] text-slate-500 font-semibold uppercase">Completed</div>
            <div class="text-lg font-bold text-emerald-600 font-mono">{{ $completedCount }}</div>
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">Installation No</th>
                        <th class="py-2.5 px-3">Customer & Phone</th>
                        <th class="py-2.5 px-3">Site Address</th>
                        <th class="py-2.5 px-3">Date</th>
                        <th class="py-2.5 px-3">Assigned Technician</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                        <th class="py-2.5 px-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($installations as $ins)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-bold text-slate-900">{{ $ins->installation_number }}</td>
                            <td class="py-2.5 px-3">
                                <div class="font-bold text-slate-800">{{ $ins->customer->name }}</div>
                                <div class="text-[11px] font-mono text-slate-500">{{ $ins->customer_phone }}</div>
                            </td>
                            <td class="py-2.5 px-3 text-slate-600 max-w-xs truncate">{{ $ins->customer_address }}</td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $ins->installation_date ? $ins->installation_date->format('d M Y') : 'TBD' }}</td>
                            <td class="py-2.5 px-3">
                                <div class="font-medium text-slate-800">{{ $ins->technician_name ?? 'Unassigned' }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $ins->technician_phone ?? '' }}</div>
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $ins->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-indigo-100 text-indigo-800' }}">
                                    {{ str_replace('_', ' ', $ins->status) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <button type="button" @click="selected = {{ Js::from($ins) }}; editModal = true" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-medium">
                                    Update
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No installation jobs scheduled.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($installations->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">{{ $installations->links() }}</div>
        @endif
    </div>

    <!-- Update Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="editModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Update Installation: <span x-text="selected.installation_number"></span></h3>
                <button @click="editModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form :action="'{{ url('installations') }}/' + selected.id + '/status'" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Status *</label>
                    <select name="status" x-model="selected.status" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="pending">Pending</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Technician / Carpenter</label>
                        <input type="text" name="technician_name" x-model="selected.technician_name" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Technician Phone</label>
                        <input type="text" name="technician_phone" x-model="selected.technician_phone" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                    </div>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Customer Confirmation Notes</label>
                    <textarea name="customer_confirmation_notes" x-model="selected.customer_confirmation_notes" rows="2" class="w-full px-2.5 py-1.5 border border-slate-300 rounded"></textarea>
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
