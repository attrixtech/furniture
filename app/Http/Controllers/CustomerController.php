<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount(['sales', 'quotations', 'customOrders']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('customer_type')) {
            $query->where('customer_type', $request->customer_type);
        }

        if ($request->filled('balance_status')) {
            if ($request->balance_status === 'due') {
                $query->where('current_balance', '>', 0);
            } elseif ($request->balance_status === 'clear') {
                $query->where('current_balance', '<=', 0);
            }
        }

        $customers = $query->latest('id')->paginate(15)->withQueryString();
        $totalOutstanding = Customer::sum('current_balance');
        $totalCustomers = Customer::count();

        return view('customers.index', compact('customers', 'totalOutstanding', 'totalCustomers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:20',
            'gstin' => 'nullable|string|max:30',
            'customer_type' => 'required|in:retail,wholesale,corporate',
            'opening_balance' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;
        $validated['current_balance'] = $validated['opening_balance'];

        $customer = Customer::create($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'model_type' => 'Customer',
            'model_id' => $customer->id,
            'details' => ['name' => $customer->name, 'mobile' => $customer->mobile],
            'ip_address' => $request->ip(),
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'customer' => $customer]);
        }

        return redirect()->route('customers.index')->with('success', 'Customer "' . $customer->name . '" registered successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load([
            'sales' => function ($q) { $q->latest('sale_date'); },
            'quotations' => function ($q) { $q->latest('quotation_date'); },
            'customOrders' => function ($q) { $q->latest(); },
            'payments' => function ($q) { $q->latest('payment_date'); },
        ]);

        $totalPurchases = $customer->sales->sum('grand_total');
        $totalPaid = $customer->payments->where('type', 'customer_payment')->sum('amount');

        return view('customers.show', compact('customer', 'totalPurchases', 'totalPaid'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:20',
            'gstin' => 'nullable|string|max:30',
            'customer_type' => 'required|in:retail,wholesale,corporate',
            'notes' => 'nullable|string',
        ]);

        $customer->update($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'model_type' => 'Customer',
            'model_id' => $customer->id,
            'details' => ['name' => $customer->name],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('customers.show', $customer)->with('success', 'Customer details updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->sales()->exists() || $customer->customOrders()->exists()) {
            return back()->with('error', 'Cannot delete customer who has existing sales or orders. Customer ledger must be preserved.');
        }

        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer removed successfully.');
    }

    public function addPayment(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,upi,card,bank_transfer,cheque',
            'transaction_reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $customer, $request) {
            $paymentCount = Payment::count() + 1;
            $paymentNumber = 'PAY-' . date('Y') . '-' . str_pad($paymentCount, 4, '0', STR_PAD_LEFT);

            Payment::create([
                'payment_number' => $paymentNumber,
                'type' => 'customer_payment',
                'customer_id' => $customer->id,
                'payment_date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference'],
                'notes' => $validated['notes'] ?? 'Direct customer ledger payment',
                'user_id' => auth()->id(),
            ]);

            // Deduct customer current balance
            $customer->decrement('current_balance', $validated['amount']);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'customer_payment_recorded',
                'model_type' => 'Customer',
                'model_id' => $customer->id,
                'details' => ['amount' => $validated['amount'], 'method' => $validated['payment_method']],
                'ip_address' => $request->ip(),
            ]);
        });

        $currency = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
        return back()->with('success', 'Payment of ' . $currency . number_format($validated['amount'], 2) . ' received and credited to customer ledger.');
    }
}
