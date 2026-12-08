<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\DamagedItem;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'variations']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->whereColumn('stock', '<=', 'alert_quantity')->where('stock', '>', 0);
            } elseif ($request->stock_status === 'out') {
                $query->where('stock', '<=', 0);
            } elseif ($request->stock_status === 'in') {
                $query->whereColumn('stock', '>', 'alert_quantity');
            }
        }

        $products = $query->orderBy('stock', 'asc')->paginate(15)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        // Inventory valuation
        $totalItems = Product::where('status', 'active')->sum('stock');
        $purchaseValuation = Product::where('status', 'active')->selectRaw('SUM(stock * purchase_price) as val')->value('val') ?? 0;
        $retailValuation = Product::where('status', 'active')->selectRaw('SUM(stock * selling_price) as val')->value('val') ?? 0;
        $lowStockCount = Product::where('status', 'active')->whereColumn('stock', '<=', 'alert_quantity')->count();
        $outOfStockCount = Product::where('status', 'active')->where('stock', '<=', 0)->count();

        return view('inventory.index', compact(
            'products',
            'categories',
            'totalItems',
            'purchaseValuation',
            'retailValuation',
            'lowStockCount',
            'outOfStockCount'
        ));
    }

    public function adjust(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variation_id' => 'nullable|exists:product_variations,id',
            'type' => 'required|in:add,subtract',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $product = Product::lockForUpdate()->find($validated['product_id']);
            $variation = null;
            if (!empty($validated['variation_id'])) {
                $variation = ProductVariation::lockForUpdate()->find($validated['variation_id']);
            }

            $target = $variation ?: $product;
            $stockBefore = (int) $target->stock;
            $qtyChange = (int) $validated['quantity'];

            if ($validated['type'] === 'subtract') {
                if ($stockBefore < $qtyChange) {
                    throw new \Exception("Cannot reduce {$qtyChange} units. Only {$stockBefore} available in stock.");
                }
                $stockAfter = $stockBefore - $qtyChange;
                $signedQty = -$qtyChange;
            } else {
                $stockAfter = $stockBefore + $qtyChange;
                $signedQty = $qtyChange;
            }

            $target->update(['stock' => $stockAfter]);

            if ($variation) {
                $product->update(['stock' => $product->variations()->sum('stock')]);
            }

            StockMovement::create([
                'product_id' => $product->id,
                'variation_id' => $variation?->id,
                'type' => 'manual_adjustment',
                'quantity' => $signedQty,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'unit_cost' => $target->purchase_price,
                'reference_type' => 'ManualAdjustment',
                'notes' => $validated['reason'] . ($validated['notes'] ? ' - ' . $validated['notes'] : ''),
                'user_id' => auth()->id(),
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'stock_adjusted',
                'model_type' => 'Product',
                'model_id' => $product->id,
                'details' => [
                    'item' => $target->name ?? $product->name,
                    'type' => $validated['type'],
                    'qty' => $qtyChange,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reason' => $validated['reason'],
                ],
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('success', 'Stock adjustment recorded successfully.');
    }

    public function damaged()
    {
        $damagedItems = DamagedItem::with(['product', 'variation', 'user'])
            ->latest('reported_date')
            ->paginate(15);
        $products = Product::where('status', 'active')->orderBy('name')->get();
        $totalLoss = DamagedItem::sum('loss_amount');

        return view('inventory.damaged', compact('damagedItems', 'products', 'totalLoss'));
    }

    public function storeDamaged(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variation_id' => 'nullable|exists:product_variations,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
            'reported_date' => 'required|date',
            'remarks' => 'nullable|string',
            'deduct_stock' => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $product = Product::lockForUpdate()->find($validated['product_id']);
            $variation = !empty($validated['variation_id']) ? ProductVariation::lockForUpdate()->find($validated['variation_id']) : null;
            $target = $variation ?: $product;

            $lossAmount = $target->purchase_price * $validated['quantity'];

            $damaged = DamagedItem::create([
                'product_id' => $product->id,
                'variation_id' => $variation?->id,
                'quantity' => $validated['quantity'],
                'loss_amount' => $lossAmount,
                'reported_date' => $validated['reported_date'],
                'reason' => $validated['reason'],
                'remarks' => $validated['remarks'],
                'status' => 'reported',
                'user_id' => auth()->id(),
            ]);

            // Deduct stock if requested
            if ($request->boolean('deduct_stock')) {
                $stockBefore = (int) $target->stock;
                $stockAfter = max(0, $stockBefore - $validated['quantity']);
                $target->update(['stock' => $stockAfter]);

                if ($variation) {
                    $product->update(['stock' => $product->variations()->sum('stock')]);
                }

                StockMovement::create([
                    'product_id' => $product->id,
                    'variation_id' => $variation?->id,
                    'type' => 'damaged',
                    'quantity' => -$validated['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'unit_cost' => $target->purchase_price,
                    'reference_type' => 'DamagedItem',
                    'reference_id' => $damaged->id,
                    'notes' => 'Damaged item recorded: ' . $validated['reason'],
                    'user_id' => auth()->id(),
                ]);
            }
        });

        return back()->with('success', 'Damaged furniture record saved successfully.');
    }

    public function movements(Request $request)
    {
        $query = StockMovement::with(['product', 'variation', 'user']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $movements = $query->latest('id')->paginate(20)->withQueryString();
        $products = Product::orderBy('name')->get();

        return view('inventory.movements', compact('movements', 'products'));
    }

    public function exportCsv(): StreamedResponse
    {
        $products = Product::with(['category', 'variations'])->orderBy('name')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="furniture_stock_report_' . date('Y_m_d') . '.csv"',
        ];

        return response()->stream(function () use ($products) {
            $handle = fopen('php://output', 'w');
            $currencyCode = \App\Models\Setting::get('currency_code', \App\Support\CountryProfile::currencyCode());
            fputcsv($handle, ['SKU', 'Product Name', 'Category', 'Variation', 'Available Stock', 'Alert Qty', "Purchase Price ({$currencyCode})", "Selling Price ({$currencyCode})", "Total Cost Valuation ({$currencyCode})", 'Status']);

            foreach ($products as $p) {
                if ($p->has_variations && $p->variations->isNotEmpty()) {
                    foreach ($p->variations as $v) {
                        fputcsv($handle, [
                            $v->sku,
                            $p->name,
                            $p->category->name ?? 'N/A',
                            $v->name,
                            $v->stock,
                            $v->alert_quantity,
                            $v->purchase_price,
                            $v->selling_price,
                            $v->stock * $v->purchase_price,
                            $v->stock <= $v->alert_quantity ? 'LOW STOCK' : 'IN STOCK',
                        ]);
                    }
                } else {
                    fputcsv($handle, [
                        $p->sku,
                        $p->name,
                        $p->category->name ?? 'N/A',
                        'Standard',
                        $p->stock,
                        $p->alert_quantity,
                        $p->purchase_price,
                        $p->selling_price,
                        $p->stock * $p->purchase_price,
                        $p->stock <= $p->alert_quantity ? 'LOW STOCK' : 'IN STOCK',
                    ]);
                }
            }

            fclose($handle);
        }, 200, $headers);
    }
}
