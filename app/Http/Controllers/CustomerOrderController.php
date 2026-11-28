<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Quotation;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    public function index(Request $request)
    {
        // Customer orders are quotations that have been confirmed or are in fulfillment
        $query = Quotation::with(['customer', 'user', 'items', 'convertedSale'])
            ->whereIn('status', ['confirmed', 'processing', 'ready', 'dispatched', 'delivered', 'completed']);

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

        $orders = $query->latest('quotation_date')->paginate(15)->withQueryString();
        
        $pendingCount = Quotation::whereIn('status', ['confirmed', 'processing', 'ready'])->count();
        $dispatchedCount = Quotation::where('status', 'dispatched')->count();
        $completedCount = Quotation::whereIn('status', ['delivered', 'completed'])->count();

        return view('orders.index', compact('orders', 'pendingCount', 'dispatchedCount', 'completedCount'));
    }

    public function show(Quotation $order)
    {
        $order->load(['customer', 'user', 'items.product', 'items.variation', 'payments', 'convertedSale']);
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Quotation $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,processing,ready,dispatched,delivered,completed,cancelled',
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Order status updated to ' . ucfirst($validated['status']));
    }
}
