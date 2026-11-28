<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['customer', 'supplier', 'sale', 'purchase', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('payment_number', 'like', "%{$search}%")
                  ->orWhere('transaction_reference', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('supplier', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        $payments = $query->latest('payment_date')->latest('id')->paginate(15)->withQueryString();

        // Daily Collection Report metrics
        $today = Carbon::today();
        $todayCustomerCollection = Payment::whereDate('payment_date', $today)->where('type', 'customer_payment')->sum('amount');
        $thisMonthCustomerCollection = Payment::where('payment_date', '>=', Carbon::now()->startOfMonth())->where('type', 'customer_payment')->sum('amount');
        $totalSupplierPaid = Payment::where('type', 'supplier_payment')->sum('amount');

        $customers = Customer::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('payments.index', compact(
            'payments',
            'todayCustomerCollection',
            'thisMonthCustomerCollection',
            'totalSupplierPaid',
            'customers',
            'suppliers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:customer_payment,supplier_payment,customer_refund,supplier_refund',
            'customer_id' => 'required_if:type,customer_payment,customer_refund|nullable|exists:customers,id',
            'supplier_id' => 'required_if:type,supplier_payment,supplier_refund|nullable|exists:suppliers,id',
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,upi,card,bank_transfer,cheque',
            'transaction_reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $request, &$payment) {
            $payCount = Payment::count() + 1;
            $payNo = 'PAY-' . date('Y') . '-' . str_pad($payCount, 4, '0', STR_PAD_LEFT);

            $payment = Payment::create([
                'payment_number' => $payNo,
                'type' => $validated['type'],
                'customer_id' => $validated['customer_id'] ?? null,
                'supplier_id' => $validated['supplier_id'] ?? null,
                'payment_date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference'],
                'notes' => $validated['notes'],
                'user_id' => auth()->id(),
            ]);

            // Update ledger balances
            if ($payment->type === 'customer_payment' && $payment->customer_id) {
                Customer::where('id', $payment->customer_id)->decrement('current_balance', $payment->amount);
            } elseif ($payment->type === 'customer_refund' && $payment->customer_id) {
                Customer::where('id', $payment->customer_id)->increment('current_balance', $payment->amount);
            } elseif ($payment->type === 'supplier_payment' && $payment->supplier_id) {
                Supplier::where('id', $payment->supplier_id)->decrement('current_balance', $payment->amount);
            } elseif ($payment->type === 'supplier_refund' && $payment->supplier_id) {
                Supplier::where('id', $payment->supplier_id)->increment('current_balance', $payment->amount);
            }

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'payment_recorded',
                'model_type' => 'Payment',
                'model_id' => $payment->id,
                'details' => ['payment_number' => $payment->payment_number, 'amount' => $payment->amount, 'type' => $payment->type],
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('payments.index')->with('success', 'Payment voucher ' . $payment->payment_number . ' recorded successfully.');
    }

    public function printReceipt(Payment $payment)
    {
        $payment->load(['customer', 'supplier', 'user', 'sale', 'purchase']);
        return view('payments.receipt', compact('payment'));
    }
}
