<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Delivery;
use App\Models\Sale;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        $query = Delivery::with(['customer', 'sale']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('delivery_number', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('delivery_person_name', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $deliveries = $query->latest('id')->paginate(15)->withQueryString();

        $pendingCount = Delivery::where('status', 'pending')->count();
        $scheduledCount = Delivery::where('status', 'scheduled')->count();
        $outCount = Delivery::where('status', 'out_for_delivery')->count();
        $deliveredCount = Delivery::where('status', 'delivered')->count();

        return view('deliveries.index', compact('deliveries', 'pendingCount', 'scheduledCount', 'outCount', 'deliveredCount'));
    }

    public function create()
    {
        $sales = Sale::with('customer')->latest()->take(30)->get();
        $customers = Customer::orderBy('name')->get();
        $count = Delivery::count() + 1;
        $nextDelNo = 'DEL-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        return view('deliveries.create', compact('sales', 'customers', 'nextDelNo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'delivery_number' => 'required|string|unique:deliveries,delivery_number',
            'sale_id' => 'nullable|exists:sales,id',
            'customer_id' => 'required|exists:customers,id',
            'delivery_address' => 'required|string',
            'customer_phone' => 'required|string',
            'delivery_date' => 'nullable|date',
            'delivery_time_slot' => 'nullable|string',
            'delivery_charges' => 'nullable|numeric|min:0',
            'delivery_person_name' => 'nullable|string',
            'delivery_person_phone' => 'nullable|string',
            'vehicle_details' => 'nullable|string',
            'status' => 'required|in:pending,scheduled,out_for_delivery,delivered,failed',
            'delivery_notes' => 'nullable|string',
        ]);

        $delivery = Delivery::create($validated);

        if ($delivery->sale_id) {
            Sale::where('id', $delivery->sale_id)->update(['delivery_status' => $delivery->status]);
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delivery_created',
            'model_type' => 'Delivery',
            'model_id' => $delivery->id,
            'details' => ['delivery_number' => $delivery->delivery_number],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('deliveries.index')->with('success', 'Delivery ' . $delivery->delivery_number . ' scheduled.');
    }

    public function updateStatus(Request $request, Delivery $delivery)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,scheduled,out_for_delivery,delivered,failed',
            'delivery_person_name' => 'nullable|string',
            'delivery_person_phone' => 'nullable|string',
            'vehicle_details' => 'nullable|string',
            'recipient_name' => 'nullable|string',
            'delivery_notes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'delivered' && !$delivery->delivered_at) {
            $validated['delivered_at'] = now();
        }

        $delivery->update($validated);

        if ($delivery->sale_id) {
            Sale::where('id', $delivery->sale_id)->update(['delivery_status' => $validated['status']]);
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delivery_status_updated',
            'model_type' => 'Delivery',
            'model_id' => $delivery->id,
            'details' => ['status' => $validated['status']],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Delivery status updated to ' . str_replace('_', ' ', $validated['status']) . '.');
    }
}
