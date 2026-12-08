<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount('purchases');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->latest('id')->paginate(15)->withQueryString();
        $totalPayable = Supplier::sum('current_balance');
        $totalSuppliers = Supplier::count();

        return view('suppliers.index', compact('suppliers', 'totalPayable', 'totalSuppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:100',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:20',
            'gstin' => 'nullable|string|max:30',
            'opening_balance' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;
        $validated['current_balance'] = $validated['opening_balance'];

        $supplier = Supplier::create($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'model_type' => 'Supplier',
            'model_id' => $supplier->id,
            'details' => ['name' => $supplier->name],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Supplier "' . $supplier->name . '" added successfully.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load([
            'purchases' => function ($q) { $q->latest('purchase_date'); },
            'payments' => function ($q) { $q->latest('payment_date'); },
        ]);

        $totalPurchases = $supplier->purchases->sum('grand_total');
        $totalPaid = $supplier->payments->where('type', 'supplier_payment')->sum('amount');

        return view('suppliers.show', compact('supplier', 'totalPurchases', 'totalPaid'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:100',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:20',
            'gstin' => 'nullable|string|max:30',
            'notes' => 'nullable|string',
        ]);

        $supplier->update($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'model_type' => 'Supplier',
            'model_id' => $supplier->id,
            'details' => ['name' => $supplier->name],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('suppliers.show', $supplier)->with('success', 'Supplier details updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->purchases()->exists()) {
            return back()->with('error', 'Cannot delete supplier with linked purchase orders.');
        }

        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Supplier removed successfully.');
    }

    public function addPayment(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,upi,bank_transfer,cheque',
            'transaction_reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $supplier, $request) {
            $paymentCount = Payment::count() + 1;
            $paymentNumber = 'PAY-' . date('Y') . '-' . str_pad($paymentCount, 4, '0', STR_PAD_LEFT);

            Payment::create([
                'payment_number' => $paymentNumber,
                'type' => 'supplier_payment',
                'supplier_id' => $supplier->id,
                'payment_date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference'],
                'notes' => $validated['notes'] ?? 'Direct supplier payment',
                'user_id' => auth()->id(),
            ]);

            // Deduct supplier current balance (amount we owe them)
            $supplier->decrement('current_balance', $validated['amount']);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'supplier_payment_recorded',
                'model_type' => 'Supplier',
                'model_id' => $supplier->id,
                'details' => ['amount' => $validated['amount'], 'method' => $validated['payment_method']],
                'ip_address' => $request->ip(),
            ]);
        });

        $currency = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
        return back()->with('success', 'Supplier payment of ' . $currency . number_format($validated['amount'], 2) . ' recorded successfully.');
    }
}
