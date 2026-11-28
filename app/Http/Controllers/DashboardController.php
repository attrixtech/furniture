<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\CustomOrder;
use App\Models\Delivery;
use App\Models\Installation;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Quotation;
use App\Models\Sale;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // 1. Sales metrics
        $todaySales = Sale::whereDate('sale_date', $today)->sum('grand_total');
        $thisMonthSales = Sale::whereBetween('sale_date', [$startOfMonth, Carbon::now()])->sum('grand_total');

        // 2. Outstanding payments
        $customerOutstanding = Customer::sum('current_balance');
        $supplierOutstanding = Supplier::sum('current_balance');

        // 3. Counts
        $totalCustomers = Customer::count();
        $totalProducts = Product::where('status', 'active')->count();

        // 4. Low stock products
        $lowStockProducts = Product::where('status', 'active')
            ->whereColumn('stock', '<=', 'alert_quantity')
            ->with('category')
            ->take(8)
            ->get();
        $lowStockCount = Product::where('status', 'active')
            ->whereColumn('stock', '<=', 'alert_quantity')
            ->count();

        // 5. Pending orders & deliveries
        $pendingOrdersCount = Quotation::whereIn('status', ['confirmed', 'processing', 'ready'])->count();
        $pendingCustomOrdersCount = CustomOrder::whereNotIn('status', ['delivered', 'cancelled'])->count();
        $pendingDeliveriesCount = Delivery::whereIn('status', ['pending', 'scheduled', 'out_for_delivery'])->count();
        $pendingInstallationsCount = Installation::whereIn('status', ['pending', 'scheduled', 'in_progress'])->count();

        // 6. Recent sales (latest 6)
        $recentSales = Sale::with('customer', 'user')
            ->latest('sale_date')
            ->latest('id')
            ->take(6)
            ->get();

        // 7. Recent customer quotations/orders
        $recentOrders = Quotation::with('customer')
            ->latest('quotation_date')
            ->latest('id')
            ->take(6)
            ->get();

        // 8. Custom orders in progress
        $activeCustomOrders = CustomOrder::with('customer')
            ->whereNotIn('status', ['delivered', 'cancelled'])
            ->latest('id')
            ->take(5)
            ->get();

        // 9. Monthly sales breakdown for chart (last 6 months)
        $monthlyChartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();
            $salesTotal = Sale::whereBetween('sale_date', [$monthStart, $monthEnd])->sum('grand_total');
            $purchasesTotal = Purchase::whereBetween('purchase_date', [$monthStart, $monthEnd])->sum('grand_total');

            $monthlyChartData[] = [
                'month' => $month->format('M Y'),
                'sales' => (float) $salesTotal,
                'purchases' => (float) $purchasesTotal,
            ];
        }

        // Today collection total
        $todayCollection = Payment::whereDate('payment_date', $today)
            ->where('type', 'customer_payment')
            ->sum('amount');

        return view('dashboard', compact(
            'todaySales',
            'thisMonthSales',
            'customerOutstanding',
            'supplierOutstanding',
            'totalCustomers',
            'totalProducts',
            'lowStockProducts',
            'lowStockCount',
            'pendingOrdersCount',
            'pendingCustomOrdersCount',
            'pendingDeliveriesCount',
            'pendingInstallationsCount',
            'recentSales',
            'recentOrders',
            'activeCustomOrders',
            'monthlyChartData',
            'todayCollection'
        ));
    }
}
