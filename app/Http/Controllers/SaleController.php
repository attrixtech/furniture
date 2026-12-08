<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Delivery;
use App\Models\Installation;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'user', 'items']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('mobile', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }

        $sales = $query->latest('sale_date')->latest('id')->paginate(15)->withQueryString();
        
        $totalSalesAmount = Sale::sum('grand_total');
        $totalCollected = Sale::sum('paid_amount');
        $totalDue = Sale::sum('due_amount');

        return view('sales.index', compact('sales', 'totalSalesAmount', 'totalCollected', 'totalDue'));
    }

    public function pos()
    {
        $categories = \App\Models\Category::where('is_active', true)->with('products')->orderBy('name')->get();
        $products = Product::with(['category', 'variations'])
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
        $customers = Customer::orderBy('name')->get();

        $prefix = Setting::get('invoice_prefix', 'INV-');
        $count = Sale::count() + 1;
        $nextInvoice = $prefix . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $defaultGst = (float) Setting::get('default_gst_rate', 18);
        $defaultDelivery = (float) Setting::get('default_delivery_charge', 500);

        return view('sales.pos', compact(
            'categories',
            'products',
            'customers',
            'nextInvoice',
            'defaultGst',
            'defaultDelivery'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'sale_date' => 'required|date',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0',
            'delivery_charges' => 'nullable|numeric|min:0',
            'additional_charges' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,upi,card,bank_transfer,credit,multiple',
            'notes' => 'nullable|string',
            'create_delivery' => 'nullable|boolean',
            'delivery_address' => 'required_if:create_delivery,1|nullable|string',
            'delivery_phone' => 'required_if:create_delivery,1|nullable|string',
            'delivery_date' => 'nullable|date',
            'create_installation' => 'nullable|boolean',
            'installation_date' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.variation_id' => 'nullable|exists:product_variations,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $request, &$sale) {
            $prefix = Setting::get('invoice_prefix', 'INV-');
            $count = Sale::count() + 1;
            $invoiceNumber = $prefix . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            $subtotal = 0;
            $itemsToProcess = [];

            // 1. Validate all items and stock first
            foreach ($validated['items'] as $itemData) {
                $product = Product::lockForUpdate()->find($itemData['product_id']);
                $variation = !empty($itemData['variation_id']) ? ProductVariation::lockForUpdate()->find($itemData['variation_id']) : null;
                $target = $variation ?: $product;

                if ($target->stock < $itemData['quantity']) {
                    throw new \Exception("Insufficient stock for \"{$target->name}\". Available: {$target->stock}, Requested: {$itemData['quantity']}");
                }

                $qty = (int) $itemData['quantity'];
                $unitPrice = (float) $itemData['unit_price'];
                $itemDiscount = (float) ($itemData['discount'] ?? 0);
                $lineSubtotal = max(0, ($qty * $unitPrice) - $itemDiscount);

                $subtotal += $lineSubtotal;

                $itemsToProcess[] = [
                    'product' => $product,
                    'variation' => $variation,
                    'target' => $target,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'discount_amount' => $itemDiscount,
                    'subtotal' => $lineSubtotal,
                ];
            }

            // 2. Calculations
            $billDiscount = (float) ($validated['discount_amount'] ?? 0);
            $taxRate = (float) ($validated['tax_rate'] ?? 0);
            $taxableAmount = max(0, $subtotal - $billDiscount);
            $taxAmount = ($taxableAmount * $taxRate) / 100;
            $deliveryCharges = (float) ($validated['delivery_charges'] ?? 0);
            $additionalCharges = (float) ($validated['additional_charges'] ?? 0);

            $grandTotal = round($taxableAmount + $taxAmount + $deliveryCharges + $additionalCharges, 2);
            $paidAmount = min($grandTotal, (float) ($validated['paid_amount'] ?? $grandTotal));
            $dueAmount = max(0, $grandTotal - $paidAmount);

            $paymentStatus = 'paid';
            if ($dueAmount > 0) {
                $paymentStatus = ($paidAmount > 0) ? 'partial' : 'unpaid';
            }

            $deliveryStatus = $request->boolean('create_delivery') ? 'pending' : 'not_applicable';
            $installationStatus = $request->boolean('create_installation') ? 'pending' : 'not_applicable';

            // 3. Create Sale record
            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => $validated['customer_id'] ?? null,
                'sale_date' => $validated['sale_date'],
                'subtotal' => $subtotal,
                'discount_amount' => $billDiscount,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'delivery_charges' => $deliveryCharges,
                'additional_charges' => $additionalCharges,
                'grand_total' => $grandTotal,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'payment_status' => $paymentStatus,
                'payment_method' => $validated['payment_method'],
                'delivery_status' => $deliveryStatus,
                'installation_status' => $installationStatus,
                'notes' => $validated['notes'] ?? null,
                'user_id' => auth()->id(),
            ]);

            // 4. Create Sale Items and deduct stock accurately (never deduct twice)
            foreach ($itemsToProcess as $item) {
                $product = $item['product'];
                $variation = $item['variation'];
                $target = $item['target'];

                $lineTotal = $item['subtotal'] + ($item['subtotal'] * $taxRate / 100);

                $sale->items()->create([
                    'product_id' => $product->id,
                    'variation_id' => $variation?->id,
                    'product_name' => $product->name . ($variation ? ' - ' . $variation->name : ''),
                    'sku' => $target->sku,
                    'unit_price' => $item['unit_price'],
                    'mrp' => $target->mrp,
                    'quantity' => $item['quantity'],
                    'discount_amount' => $item['discount_amount'],
                    'tax_rate' => $taxRate,
                    'tax_amount' => ($item['subtotal'] * $taxRate / 100),
                    'subtotal' => $item['subtotal'],
                    'total' => $lineTotal,
                ]);

                // Stock deduction
                $stockBefore = (int) $target->stock;
                $stockAfter = $stockBefore - $item['quantity'];
                $target->update(['stock' => $stockAfter]);

                if ($variation) {
                    $product->update(['stock' => $product->variations()->sum('stock')]);
                }

                StockMovement::create([
                    'product_id' => $product->id,
                    'variation_id' => $variation?->id,
                    'type' => 'sale_deduct',
                    'quantity' => -$item['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'unit_cost' => $target->purchase_price,
                    'reference_type' => 'Sale',
                    'reference_id' => $sale->id,
                    'notes' => 'Sold on Invoice ' . $sale->invoice_number,
                    'user_id' => auth()->id(),
                ]);
            }

            // 5. Payment record
            if ($paidAmount > 0) {
                $payCount = Payment::count() + 1;
                $payNo = 'PAY-' . date('Y') . '-' . str_pad($payCount, 4, '0', STR_PAD_LEFT);

                Payment::create([
                    'payment_number' => $payNo,
                    'type' => 'customer_payment',
                    'customer_id' => $sale->customer_id,
                    'sale_id' => $sale->id,
                    'payment_date' => $sale->sale_date,
                    'amount' => $paidAmount,
                    'payment_method' => $sale->payment_method,
                    'transaction_reference' => 'Invoice ' . $sale->invoice_number,
                    'notes' => 'Received against sale',
                    'user_id' => auth()->id(),
                ]);
            }

            // 6. Update customer balance if credit/due exists
            if ($sale->customer_id && $dueAmount > 0) {
                Customer::where('id', $sale->customer_id)->increment('current_balance', $dueAmount);
            }

            // 7. Create Delivery if requested
            if ($request->boolean('create_delivery') && $sale->customer_id) {
                $delCount = Delivery::count() + 1;
                Delivery::create([
                    'delivery_number' => 'DEL-' . date('Y') . '-' . str_pad($delCount, 4, '0', STR_PAD_LEFT),
                    'sale_id' => $sale->id,
                    'customer_id' => $sale->customer_id,
                    'delivery_address' => $request->delivery_address ?? $sale->customer->address,
                    'customer_phone' => $request->delivery_phone ?? $sale->customer->mobile,
                    'delivery_date' => $request->delivery_date ?? now()->addDay()->toDateString(),
                    'delivery_charges' => $deliveryCharges,
                    'status' => 'pending',
                    'delivery_notes' => 'Auto-created from Sale ' . $sale->invoice_number,
                ]);
            }

            // 8. Create Installation if requested
            if ($request->boolean('create_installation') && $sale->customer_id) {
                $insCount = Installation::count() + 1;
                Installation::create([
                    'installation_number' => 'INS-' . date('Y') . '-' . str_pad($insCount, 4, '0', STR_PAD_LEFT),
                    'sale_id' => $sale->id,
                    'customer_id' => $sale->customer_id,
                    'customer_address' => $request->delivery_address ?? $sale->customer->address,
                    'customer_phone' => $request->delivery_phone ?? $sale->customer->mobile,
                    'installation_date' => $request->installation_date ?? now()->addDays(2)->toDateString(),
                    'status' => 'pending',
                    'technician_notes' => 'Auto-created from Sale ' . $sale->invoice_number,
                ]);
            }

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'sale_completed',
                'model_type' => 'Sale',
                'model_id' => $sale->id,
                'details' => [
                    'invoice_number' => $sale->invoice_number,
                    'grand_total' => $grandTotal,
                    'paid' => $paidAmount,
                    'due' => $dueAmount,
                ],
                'ip_address' => $request->ip(),
            ]);
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'sale_id' => $sale->id,
                'invoice_number' => $sale->invoice_number,
                'redirect' => route('sales.show', $sale),
            ]);
        }

        return redirect()->route('sales.show', $sale)->with('success', 'Sale ' . $sale->invoice_number . ' generated successfully!');
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product', 'items.variation', 'payments', 'delivery', 'installation']);
        return view('sales.show', compact('sale'));
    }

    public function printInvoice(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product', 'items.variation', 'payments']);
        return view('sales.print-a4', compact('sale'));
    }

    public function printThermal(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product', 'items.variation', 'payments']);
        return view('sales.print-thermal', compact('sale'));
    }

    public function addPayment(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:' . $sale->due_amount,
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,upi,card,bank_transfer',
            'transaction_reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $sale, $request) {
            $payCount = Payment::count() + 1;
            $payNo = 'PAY-' . date('Y') . '-' . str_pad($payCount, 4, '0', STR_PAD_LEFT);

            Payment::create([
                'payment_number' => $payNo,
                'type' => 'customer_payment',
                'customer_id' => $sale->customer_id,
                'sale_id' => $sale->id,
                'payment_date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference'],
                'notes' => $validated['notes'] ?? 'Balance payment for ' . $sale->invoice_number,
                'user_id' => auth()->id(),
            ]);

            $newPaid = $sale->paid_amount + $validated['amount'];
            $newDue = max(0, $sale->grand_total - $newPaid);
            $payStatus = ($newDue <= 0) ? 'paid' : 'partial';

            $sale->update([
                'paid_amount' => $newPaid,
                'due_amount' => $newDue,
                'payment_status' => $payStatus,
            ]);

            if ($sale->customer_id) {
                Customer::where('id', $sale->customer_id)->decrement('current_balance', $validated['amount']);
            }

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'sale_payment_collected',
                'model_type' => 'Sale',
                'model_id' => $sale->id,
                'details' => ['amount' => $validated['amount'], 'invoice' => $sale->invoice_number],
                'ip_address' => $request->ip(),
            ]);
        });

        $currency = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
        return back()->with('success', 'Payment of ' . $currency . number_format($validated['amount'], 2) . ' recorded for ' . $sale->invoice_number . '.');
    }
}
