<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    public function index(Request $request)
    {
        $query = Quotation::with(['customer', 'user', 'items']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('quotation_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('mobile', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $quotations = $query->latest('quotation_date')->latest('id')->paginate(15)->withQueryString();
        $totalQuotations = Quotation::count();
        $totalAmount = Quotation::sum('grand_total');

        return view('quotations.index', compact('quotations', 'totalQuotations', 'totalAmount'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::with('variations')->where('status', 'active')->orderBy('name')->get();

        $count = Quotation::count() + 1;
        $nextQuotationNo = 'QT-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        $defaultGst = (float) Setting::get('default_gst_rate', 18);

        return view('quotations.create', compact('customers', 'products', 'nextQuotationNo', 'defaultGst'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'quotation_number' => 'required|string|unique:quotations,quotation_number',
            'quotation_date' => 'required|date',
            'valid_until' => 'nullable|date',
            'discount_amount' => 'nullable|numeric|min:0',
            'delivery_charges' => 'nullable|numeric|min:0',
            'advance_paid' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string',
            'status' => 'required|in:quotation,confirmed,processing,ready,dispatched,delivered,completed,cancelled',
            'custom_notes' => 'nullable|string',
            'terms' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.variation_id' => 'nullable|exists:product_variations,id',
            'items.*.description' => 'nullable|string',
            'items.*.dimensions' => 'nullable|string',
            'items.*.finishing_requirements' => 'nullable|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.tax_rate' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $request, &$quotation) {
            $subtotal = 0;
            $taxAmount = 0;

            foreach ($validated['items'] as $item) {
                $lineSub = $item['quantity'] * $item['unit_price'];
                $rate = $item['tax_rate'] ?? 0;
                $lineTax = ($lineSub * $rate) / 100;
                $subtotal += $lineSub;
                $taxAmount += $lineTax;
            }

            $discount = (float) ($validated['discount_amount'] ?? 0);
            $delivery = (float) ($validated['delivery_charges'] ?? 0);
            $grandTotal = max(0, ($subtotal + $taxAmount + $delivery) - $discount);
            $advance = (float) ($validated['advance_paid'] ?? 0);
            $due = max(0, $grandTotal - $advance);

            $quotation = Quotation::create([
                'quotation_number' => $validated['quotation_number'],
                'customer_id' => $validated['customer_id'],
                'quotation_date' => $validated['quotation_date'],
                'valid_until' => $validated['valid_until'],
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discount,
                'delivery_charges' => $delivery,
                'grand_total' => $grandTotal,
                'advance_paid' => $advance,
                'due_amount' => $due,
                'status' => $validated['status'],
                'custom_notes' => $validated['custom_notes'],
                'terms' => $validated['terms'] ?? Setting::get('invoice_footer', '1 year warranty on manufacturing defects.'),
                'user_id' => auth()->id(),
            ]);

            foreach ($validated['items'] as $itemData) {
                $lineSub = $itemData['quantity'] * $itemData['unit_price'];
                $rate = $itemData['tax_rate'] ?? 0;
                $lineTax = ($lineSub * $rate) / 100;

                $quotation->items()->create([
                    'product_id' => $itemData['product_id'] ?? null,
                    'variation_id' => $itemData['variation_id'] ?? null,
                    'item_name' => $itemData['item_name'],
                    'description' => $itemData['description'] ?? null,
                    'dimensions' => $itemData['dimensions'] ?? null,
                    'finishing_requirements' => $itemData['finishing_requirements'] ?? null,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'tax_rate' => $rate,
                    'tax_amount' => $lineTax,
                    'total' => $lineSub + $lineTax,
                ]);
            }

            // Record advance payment if > 0
            if ($advance > 0) {
                $payCount = Payment::count() + 1;
                $payNo = 'PAY-' . date('Y') . '-' . str_pad($payCount, 4, '0', STR_PAD_LEFT);

                Payment::create([
                    'payment_number' => $payNo,
                    'type' => 'customer_payment',
                    'customer_id' => $quotation->customer_id,
                    'quotation_id' => $quotation->id,
                    'payment_date' => $quotation->quotation_date,
                    'amount' => $advance,
                    'payment_method' => $validated['payment_method'] ?? 'cash',
                    'transaction_reference' => 'Advance for Quotation ' . $quotation->quotation_number,
                    'notes' => 'Quotation advance deposit',
                    'user_id' => auth()->id(),
                ]);
            }

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'quotation_created',
                'model_type' => 'Quotation',
                'model_id' => $quotation->id,
                'details' => ['quotation_number' => $quotation->quotation_number, 'grand_total' => $grandTotal],
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('quotations.show', $quotation)->with('success', 'Quotation ' . $quotation->quotation_number . ' created successfully.');
    }

    public function show(Quotation $quotation)
    {
        $quotation->load(['customer', 'user', 'items.product', 'items.variation', 'payments', 'convertedSale']);
        return view('quotations.show', compact('quotation'));
    }

    public function convertToSale(Request $request, Quotation $quotation)
    {
        if ($quotation->converted_sale_id) {
            return back()->with('error', 'This quotation has already been converted to Sale Invoice #' . $quotation->convertedSale->invoice_number);
        }

        DB::transaction(function () use ($quotation, $request, &$sale) {
            $prefix = Setting::get('invoice_prefix', 'INV-');
            $count = Sale::count() + 1;
            $invoiceNumber = $prefix . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            $paid = $quotation->advance_paid;
            $due = max(0, $quotation->grand_total - $paid);
            $paymentStatus = ($due <= 0) ? 'paid' : (($paid > 0) ? 'partial' : 'unpaid');

            // 1. Create Sale
            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => $quotation->customer_id,
                'sale_date' => now()->toDateString(),
                'subtotal' => $quotation->subtotal,
                'discount_amount' => $quotation->discount_amount,
                'tax_rate' => 18,
                'tax_amount' => $quotation->tax_amount,
                'delivery_charges' => $quotation->delivery_charges,
                'additional_charges' => 0,
                'grand_total' => $quotation->grand_total,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'payment_status' => $paymentStatus,
                'payment_method' => 'advance_transfer',
                'delivery_status' => 'pending',
                'installation_status' => 'pending',
                'notes' => 'Converted from Quotation ' . $quotation->quotation_number,
                'user_id' => auth()->id(),
            ]);

            // 2. Process Items & Deduct Stock if linked to inventory products
            foreach ($quotation->items as $qItem) {
                $sale->items()->create([
                    'product_id' => $qItem->product_id ?? Product::first()->id,
                    'variation_id' => $qItem->variation_id,
                    'product_name' => $qItem->item_name,
                    'sku' => $qItem->product?->sku ?? 'CUSTOM-ITEM',
                    'unit_price' => $qItem->unit_price,
                    'mrp' => $qItem->unit_price,
                    'quantity' => $qItem->quantity,
                    'discount_amount' => 0,
                    'tax_rate' => $qItem->tax_rate,
                    'tax_amount' => $qItem->tax_amount,
                    'subtotal' => $qItem->quantity * $qItem->unit_price,
                    'total' => $qItem->total,
                ]);

                if ($qItem->product_id) {
                    $target = $qItem->variation ?: $qItem->product;
                    $stockBefore = (int) $target->stock;
                    $stockAfter = max(0, $stockBefore - $qItem->quantity);
                    $target->update(['stock' => $stockAfter]);

                    if ($qItem->variation) {
                        $qItem->product->update(['stock' => $qItem->product->variations()->sum('stock')]);
                    }

                    StockMovement::create([
                        'product_id' => $qItem->product_id,
                        'variation_id' => $qItem->variation_id,
                        'type' => 'sale_deduct',
                        'quantity' => -$qItem->quantity,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'unit_cost' => $target->purchase_price,
                        'reference_type' => 'Sale',
                        'reference_id' => $sale->id,
                        'notes' => 'Converted from quotation ' . $quotation->quotation_number,
                        'user_id' => auth()->id(),
                    ]);
                }
            }

            // 3. Mark quotation as completed & converted
            $quotation->update([
                'status' => 'completed',
                'converted_sale_id' => $sale->id,
            ]);

            // 4. Update customer balance with due amount
            if ($due > 0) {
                Customer::where('id', $quotation->customer_id)->increment('current_balance', $due);
            }

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'quotation_converted_to_sale',
                'model_type' => 'Quotation',
                'model_id' => $quotation->id,
                'details' => ['quotation' => $quotation->quotation_number, 'invoice' => $sale->invoice_number],
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Quotation ' . $quotation->quotation_number . ' successfully converted to Sales Invoice ' . $sale->invoice_number . '!');
    }

    public function print(Quotation $quotation)
    {
        $quotation->load(['customer', 'user', 'items.product', 'items.variation']);
        return view('quotations.print', compact('quotation'));
    }

    public function updateStatus(Request $request, Quotation $quotation)
    {
        $request->validate([
            'status' => 'required|in:quotation,confirmed,processing,ready,dispatched,delivered,completed,cancelled'
        ]);

        $quotation->update(['status' => $request->status]);

        return back()->with('success', 'Status updated to ' . ucfirst($request->status));
    }
}
