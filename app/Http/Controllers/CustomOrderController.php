<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CustomOrder;
use App\Models\CustomOrderProgressLog;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = CustomOrder::with(['customer', 'user', 'progressLogs']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('product_name', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('mobile', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest('id')->paginate(15)->withQueryString();
        $activeCount = CustomOrder::whereNotIn('status', ['delivered', 'cancelled'])->count();
        $totalAgreed = CustomOrder::sum('agreed_price');
        $totalAdvance = CustomOrder::sum('advance_amount');

        return view('custom_orders.index', compact('orders', 'activeCount', 'totalAgreed', 'totalAdvance'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $count = CustomOrder::count() + 1;
        $nextOrderNo = 'CUST-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        return view('custom_orders.create', compact('customers', 'nextOrderNo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|string|unique:custom_orders,order_number',
            'customer_id' => 'required|exists:customers,id',
            'product_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'custom_dimensions' => 'nullable|string|max:255',
            'material' => 'nullable|string|max:100',
            'colour' => 'nullable|string|max:100',
            'finish' => 'nullable|string|max:100',
            'agreed_price' => 'required|numeric|min:0',
            'advance_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string',
            'expected_completion_date' => 'nullable|date',
            'production_notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $request, &$order) {
            $agreed = (float) $validated['agreed_price'];
            $advance = (float) ($validated['advance_amount'] ?? 0);
            $balance = max(0, $agreed - $advance);

            $order = CustomOrder::create([
                'order_number' => $validated['order_number'],
                'customer_id' => $validated['customer_id'],
                'product_name' => $validated['product_name'],
                'description' => $validated['description'],
                'custom_dimensions' => $validated['custom_dimensions'],
                'material' => $validated['material'],
                'colour' => $validated['colour'],
                'finish' => $validated['finish'],
                'agreed_price' => $agreed,
                'advance_amount' => $advance,
                'balance_amount' => $balance,
                'expected_completion_date' => $validated['expected_completion_date'],
                'status' => 'received',
                'progress_percentage' => 10,
                'production_notes' => $validated['production_notes'],
                'user_id' => auth()->id(),
            ]);

            // Initial progress log
            CustomOrderProgressLog::create([
                'custom_order_id' => $order->id,
                'status' => 'received',
                'progress_percentage' => 10,
                'notes' => 'Custom order booked with specifications and timber choice.',
                'updated_by_user_id' => auth()->id(),
            ]);

            // Advance payment
            if ($advance > 0) {
                $payCount = Payment::count() + 1;
                $payNo = 'PAY-' . date('Y') . '-' . str_pad($payCount, 4, '0', STR_PAD_LEFT);

                Payment::create([
                    'payment_number' => $payNo,
                    'type' => 'customer_payment',
                    'customer_id' => $order->customer_id,
                    'custom_order_id' => $order->id,
                    'payment_date' => now()->toDateString(),
                    'amount' => $advance,
                    'payment_method' => $validated['payment_method'] ?? 'cash',
                    'transaction_reference' => 'Advance for ' . $order->order_number,
                    'notes' => 'Advance deposit for made-to-order furniture',
                    'user_id' => auth()->id(),
                ]);
            }

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'custom_order_created',
                'model_type' => 'CustomOrder',
                'model_id' => $order->id,
                'details' => ['order_number' => $order->order_number, 'agreed_price' => $agreed],
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('custom-orders.show', $order)->with('success', 'Custom furniture order ' . $order->order_number . ' booked successfully.');
    }

    public function show(CustomOrder $customOrder)
    {
        $customOrder->load(['customer', 'user', 'progressLogs.updatedBy', 'payments']);
        return view('custom_orders.show', compact('customOrder'));
    }

    public function updateProgress(Request $request, CustomOrder $customOrder)
    {
        $validated = $request->validate([
            'status' => 'required|in:received,design_approved,in_production,polishing_finishing,quality_check,ready,delivered,cancelled',
            'progress_percentage' => 'required|integer|min:0|max:100',
            'notes' => 'required|string',
        ]);

        DB::transaction(function () use ($validated, $customOrder) {
            $customOrder->update([
                'status' => $validated['status'],
                'progress_percentage' => $validated['progress_percentage'],
            ]);

            if ($validated['status'] === 'delivered') {
                $customOrder->update(['actual_completion_date' => now()->toDateString()]);
            }

            CustomOrderProgressLog::create([
                'custom_order_id' => $customOrder->id,
                'status' => $validated['status'],
                'progress_percentage' => $validated['progress_percentage'],
                'notes' => $validated['notes'],
                'updated_by_user_id' => auth()->id(),
            ]);
        });

        return back()->with('success', 'Production progress updated to ' . $validated['progress_percentage'] . '% (' . ucfirst(str_replace('_', ' ', $validated['status'])) . ').');
    }

    public function addPayment(Request $request, CustomOrder $customOrder)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:' . $customOrder->balance_amount,
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,upi,card,bank_transfer',
            'transaction_reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $customOrder, $request) {
            $payCount = Payment::count() + 1;
            $payNo = 'PAY-' . date('Y') . '-' . str_pad($payCount, 4, '0', STR_PAD_LEFT);

            Payment::create([
                'payment_number' => $payNo,
                'type' => 'customer_payment',
                'customer_id' => $customOrder->customer_id,
                'custom_order_id' => $customOrder->id,
                'payment_date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference'],
                'notes' => $validated['notes'] ?? 'Payment against ' . $customOrder->order_number,
                'user_id' => auth()->id(),
            ]);

            $newAdvance = $customOrder->advance_amount + $validated['amount'];
            $newBalance = max(0, $customOrder->agreed_price - $newAdvance);

            $customOrder->update([
                'advance_amount' => $newAdvance,
                'balance_amount' => $newBalance,
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'custom_order_payment_received',
                'model_type' => 'CustomOrder',
                'model_id' => $customOrder->id,
                'details' => ['amount' => $validated['amount'], 'order' => $customOrder->order_number],
                'ip_address' => $request->ip(),
            ]);
        });

        $currency = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
        return back()->with('success', 'Payment of ' . $currency . number_format($validated['amount'], 2) . ' credited to ' . $customOrder->order_number . '.');
    }
}
