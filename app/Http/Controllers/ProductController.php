<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'variations']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest('id')->paginate(15)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'barcode' => 'nullable|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'mrp' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'alert_quantity' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'material' => 'nullable|string|max:100',
            'colour' => 'nullable|string|max:100',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'finish' => 'nullable|string|max:100',
            'upholstery_type' => 'nullable|string|max:100',
            'warranty_period' => 'nullable|string|max:100',
            'has_variations' => 'nullable|boolean',
            'variations' => 'nullable|array',
            'variations.*.name' => 'required_with:variations|string',
            'variations.*.sku' => 'required_with:variations|string|distinct',
            'variations.*.purchase_price' => 'required_with:variations|numeric|min:0',
            'variations.*.selling_price' => 'required_with:variations|numeric|min:0',
            'variations.*.mrp' => 'nullable|numeric|min:0',
            'variations.*.stock' => 'required_with:variations|integer|min:0',
        ]);

        $hasVariations = $request->has('has_variations') && !empty($request->variations);
        $validated['has_variations'] = $hasVariations;
        $validated['mrp'] = $validated['mrp'] ?? $validated['selling_price'];

        DB::transaction(function () use ($validated, $request, &$product, $hasVariations) {
            $product = Product::create($validated);

            if ($hasVariations && is_array($request->variations)) {
                $totalVarStock = 0;
                foreach ($request->variations as $varData) {
                    if (!empty($varData['name']) && !empty($varData['sku'])) {
                        $variation = $product->variations()->create([
                            'name' => $varData['name'],
                            'sku' => $varData['sku'],
                            'purchase_price' => $varData['purchase_price'] ?? $product->purchase_price,
                            'selling_price' => $varData['selling_price'] ?? $product->selling_price,
                            'mrp' => $varData['mrp'] ?? $product->mrp,
                            'stock' => $varData['stock'] ?? 0,
                            'alert_quantity' => 2,
                        ]);
                        $totalVarStock += (int) ($varData['stock'] ?? 0);

                        if (($varData['stock'] ?? 0) > 0) {
                            StockMovement::create([
                                'product_id' => $product->id,
                                'variation_id' => $variation->id,
                                'type' => 'manual_adjustment',
                                'quantity' => $varData['stock'],
                                'stock_before' => 0,
                                'stock_after' => $varData['stock'],
                                'unit_cost' => $variation->purchase_price,
                                'reference_type' => 'InitialStock',
                                'notes' => 'Opening stock variation ' . $variation->name,
                                'user_id' => auth()->id(),
                            ]);
                        }
                    }
                }
                $product->update(['stock' => $totalVarStock]);
            } else {
                if ($product->stock > 0) {
                    StockMovement::create([
                        'product_id' => $product->id,
                        'type' => 'manual_adjustment',
                        'quantity' => $product->stock,
                        'stock_before' => 0,
                        'stock_after' => $product->stock,
                        'unit_cost' => $product->purchase_price,
                        'reference_type' => 'InitialStock',
                        'notes' => 'Opening stock entry',
                        'user_id' => auth()->id(),
                    ]);
                }
            }

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'created',
                'model_type' => 'Product',
                'model_id' => $product->id,
                'details' => ['sku' => $product->sku, 'name' => $product->name],
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('products.index')->with('success', 'Product "' . $product->name . '" created successfully.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'variations', 'stockMovements' => function ($q) {
            $q->latest()->take(20);
        }]);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $product->load('variations');
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
            'barcode' => 'nullable|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'mrp' => 'nullable|numeric|min:0',
            'alert_quantity' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'material' => 'nullable|string|max:100',
            'colour' => 'nullable|string|max:100',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'finish' => 'nullable|string|max:100',
            'upholstery_type' => 'nullable|string|max:100',
            'warranty_period' => 'nullable|string|max:100',
        ]);

        $validated['mrp'] = $validated['mrp'] ?? $validated['selling_price'];

        $product->update($validated);

        // Update variations if provided
        if ($request->has('variations') && is_array($request->variations)) {
            foreach ($request->variations as $varId => $vData) {
                if (is_numeric($varId)) {
                    $variation = ProductVariation::find($varId);
                    if ($variation && $variation->product_id === $product->id) {
                        $variation->update([
                            'name' => $vData['name'] ?? $variation->name,
                            'purchase_price' => $vData['purchase_price'] ?? $variation->purchase_price,
                            'selling_price' => $vData['selling_price'] ?? $variation->selling_price,
                            'mrp' => $vData['mrp'] ?? $variation->mrp,
                            'stock' => $vData['stock'] ?? $variation->stock,
                        ]);
                    }
                }
            }
            $product->update(['stock' => $product->variations()->sum('stock')]);
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'model_type' => 'Product',
            'model_id' => $product->id,
            'details' => ['sku' => $product->sku, 'name' => $product->name],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('products.show', $product)->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $hasSales = DB::table('sale_items')->where('product_id', $product->id)->exists();
        if ($hasSales) {
            return back()->with('error', 'Cannot delete this product because it has recorded sales transactions. Set status to inactive instead.');
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product "' . $name . '" deleted successfully.');
    }

    public function barcode(Product $product)
    {
        return view('products.barcode', compact('product'));
    }
}

