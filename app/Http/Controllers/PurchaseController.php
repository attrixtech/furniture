<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'user', 'items']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('purchase_number', 'like', "%{$search}%")
                  ->orWhereHas('supplier', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $purchases = $query->latest('purchase_date')->latest('id')->paginate(15)->withQueryString();
        $suppliers = Supplier::orderBy('name')->get();

        return view('purchases.index', compact('purchases', 'suppliers'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::with('variations')->where('status', 'active')->orderBy('name')->get();
        
        $count = Purchase::count() + 1;
        $nextPurchaseNo = 'PUR-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        return view('purchases.create', compact('suppliers', 'products', 'nextPurchaseNo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_number' => 'required|string|unique:purchases,purchase_number',
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'expected_delivery_date' => 'nullable|date',
            'status' => 'required|in:ordered,received',
            'discount_amount' => 'nullable|numeric|min:0',
            'shipping_charges' => 'nullable|numeric|min:0',
            'other_charges' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.variation_id' => 'nullable|exists:product_variations,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.tax_rate' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $request, &$purchase) {
            $subtotal = 0;
            $taxAmount = 0;

            foreach ($validated['items'] as $item) {
                $itemSubtotal = $item['quantity'] * $item['unit_price'];
                $itemTaxRate = $item['tax_rate'] ?? 0;
                $itemTax = ($itemSubtotal * $itemTaxRate) / 100;
                $subtotal += $itemSubtotal;
                $taxAmount += $itemTax;
            }

            $discount = (float) ($validated['discount_amount'] ?? 0);
            $shipping = (float) ($validated['shipping_charges'] ?? 0);
            $other = (float) ($validated['other_charges'] ?? 0);

            $grandTotal = max(0, ($subtotal + $taxAmount + $shipping + $other) - $discount);
            $paid = (float) ($validated['paid_amount'] ?? 0);
            $due = max(0, $grandTotal - $paid);

            $paymentStatus = 'unpaid';
            if ($paid >= $grandTotal && $grandTotal > 0) {
                $paymentStatus = 'paid';
            } elseif ($paid > 0) {
                $paymentStatus = 'partial';
            }

            $purchase = Purchase::create([
                'purchase_number' => $validated['purchase_number'],
                'supplier_id' => $validated['supplier_id'],
                'purchase_date' => $validated['purchase_date'],
                'expected_delivery_date' => $validated['expected_delivery_date'],
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discount,
                'shipping_charges' => $shipping,
                'other_charges' => $other,
                'grand_total' => $grandTotal,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'payment_status' => $paymentStatus,
                'status' => $validated['status'],
                'notes' => $validated['notes'],
                'user_id' => auth()->id(),
            ]);

            // Create items
            foreach ($validated['items'] as $itemData) {
                $product = Product::find($itemData['product_id']);
                $variation = !empty($itemData['variation_id']) ? ProductVariation::find($itemData['variation_id']) : null;
                $itemName = $product->name . ($variation ? ' (' . $variation->name . ')' : '');

                $lineSubtotal = $itemData['quantity'] * $itemData['unit_price'];
                $lineTaxRate = $itemData['tax_rate'] ?? 0;
                $lineTax = ($lineSubtotal * $lineTaxRate) / 100;
                $lineTotal = $lineSubtotal + $lineTax;

                $pItem = $purchase->items()->create([
                    'product_id' => $product->id,
                    'variation_id' => $variation?->id,
                    'product_name' => $itemName,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'tax_rate' => $lineTaxRate,
                    'tax_amount' => $lineTax,
                    'total_price' => $lineTotal,
                    'received_quantity' => ($validated['status'] === 'received') ? $itemData['quantity'] : 0,
                ]);

                // If marked received, increment stock immediately
                if ($validated['status'] === 'received') {
                    $target = $variation ?: $product;
                    $stockBefore = (int) $target->stock;
                    $stockAfter = $stockBefore + $itemData['quantity'];
                    $target->update(['stock' => $stockAfter]);

                    if ($variation) {
                        $product->update(['stock' => $product->variations()->sum('stock')]);
                    }

                    StockMovement::create([
                        'product_id' => $product->id,
                        'variation_id' => $variation?->id,
                        'type' => 'purchase_receive',
                        'quantity' => $itemData['quantity'],
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'unit_cost' => $itemData['unit_price'],
                        'reference_type' => 'Purchase',
                        'reference_id' => $purchase->id,
                        'notes' => 'Received via PO ' . $purchase->purchase_number,
                        'user_id' => auth()->id(),
                    ]);
                }
            }

            // Record initial payment if paid > 0
            if ($paid > 0) {
                $payCount = Payment::count() + 1;
                $payNo = 'PAY-' . date('Y') . '-' . str_pad($payCount, 4, '0', STR_PAD_LEFT);

                Payment::create([
                    'payment_number' => $payNo,
                    'type' => 'supplier_payment',
                    'supplier_id' => $purchase->supplier_id,
                    'purchase_id' => $purchase->id,
                    'payment_date' => $purchase->purchase_date,
                    'amount' => $paid,
                    'payment_method' => $validated['payment_method'] ?? 'bank_transfer',
                    'transaction_reference' => 'PO Payment ' . $purchase->purchase_number,
                    'notes' => 'Initial payment for purchase order',
                    'user_id' => auth()->id(),
                ]);
            }

            // Update supplier balance (we owe due amount)
            if ($due > 0) {
                Supplier::where('id', $purchase->supplier_id)->increment('current_balance', $due);
            }

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'purchase_created',
                'model_type' => 'Purchase',
                'model_id' => $purchase->id,
                'details' => ['purchase_number' => $purchase->purchase_number, 'grand_total' => $grandTotal],
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('purchases.show', $purchase)->with('success', 'Purchase Order ' . $purchase->purchase_number . ' created successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.product', 'items.variation', 'user', 'payments']);
        return view('purchases.show', compact('purchase'));
    }

    public function receiveStock(Request $request, Purchase $purchase)
    {
        if ($purchase->status === 'received') {
            return back()->with('error', 'This purchase order has already been marked as received.');
        }

        DB::transaction(function () use ($purchase, $request) {
            foreach ($purchase->items as $item) {
                $product = $item->product;
                $variation = $item->variation;
                $target = $variation ?: $product;

                $stockBefore = (int) $target->stock;
                $stockAfter = $stockBefore + $item->quantity;
                $target->update(['stock' => $stockAfter]);

                if ($variation) {
                    $product->update(['stock' => $product->variations()->sum('stock')]);
                }

                $item->update(['received_quantity' => $item->quantity]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'variation_id' => $variation?->id,
                    'type' => 'purchase_receive',
                    'quantity' => $item->quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'unit_cost' => $item->unit_price,
                    'reference_type' => 'Purchase',
                    'reference_id' => $purchase->id,
                    'notes' => 'Stock received for PO ' . $purchase->purchase_number,
                    'user_id' => auth()->id(),
                ]);
            }

            $purchase->update(['status' => 'received']);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'purchase_stock_received',
                'model_type' => 'Purchase',
                'model_id' => $purchase->id,
                'details' => ['purchase_number' => $purchase->purchase_number],
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('success', 'Stock from Purchase Order ' . $purchase->purchase_number . ' added to inventory successfully.');
    }

    public function addPayment(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:' . $purchase->due_amount,
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,upi,bank_transfer,cheque',
            'transaction_reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $purchase, $request) {
            $payCount = Payment::count() + 1;
            $payNo = 'PAY-' . date('Y') . '-' . str_pad($payCount, 4, '0', STR_PAD_LEFT);

            Payment::create([
                'payment_number' => $payNo,
                'type' => 'supplier_payment',
                'supplier_id' => $purchase->supplier_id,
                'purchase_id' => $purchase->id,
                'payment_date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference'],
                'notes' => $validated['notes'] ?? 'Payment against ' . $purchase->purchase_number,
                'user_id' => auth()->id(),
            ]);

            $newPaid = $purchase->paid_amount + $validated['amount'];
            $newDue = max(0, $purchase->grand_total - $newPaid);
            $payStatus = ($newDue <= 0) ? 'paid' : 'partial';

            $purchase->update([
                'paid_amount' => $newPaid,
                'due_amount' => $newDue,
                'payment_status' => $payStatus,
            ]);

            // Deduct supplier balance
            Supplier::where('id', $purchase->supplier_id)->decrement('current_balance', $validated['amount']);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'purchase_payment_recorded',
                'model_type' => 'Purchase',
                'model_id' => $purchase->id,
                'details' => ['amount' => $validated['amount'], 'purchase_number' => $purchase->purchase_number],
                'ip_address' => $request->ip(),
            ]);
        });

        $currency = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
        return back()->with('success', 'Payment of ' . $currency . number_format($validated['amount'], 2) . ' recorded for ' . $purchase->purchase_number . '.');
    }

    public function print(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.product', 'items.variation', 'user']);
        return view('purchases.print', compact('purchase'));
    }
}
