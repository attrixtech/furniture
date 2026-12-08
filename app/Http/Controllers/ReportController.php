<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\DamagedItem;
use App\Models\Delivery;
use App\Models\Expense;
use App\Models\Installation;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reportType = $request->get('type', 'daily_sales');
        $dateFrom = $request->get('date_from', Carbon::today()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', Carbon::today()->toDateString());

        $data = [];

        switch ($reportType) {
            case 'daily_sales':
                $data['sales'] = Sale::whereBetween('sale_date', [$dateFrom, $dateTo])
                    ->with('customer')
                    ->latest('sale_date')
                    ->get();
                $data['totalAmount'] = $data['sales']->sum('grand_total');
                $data['totalCollected'] = $data['sales']->sum('paid_amount');
                $data['totalDue'] = $data['sales']->sum('due_amount');
                break;

            case 'monthly_sales':
                $data['monthly'] = Sale::selectRaw("DATE_FORMAT(sale_date, '%Y-%m') as month, COUNT(*) as total_bills, SUM(subtotal) as subtotal, SUM(tax_amount) as tax, SUM(grand_total) as grand_total, SUM(paid_amount) as paid, SUM(due_amount) as due")
                    ->groupBy('month')
                    ->orderBy('month', 'desc')
                    ->get();
                break;

            case 'product_sales':
                $data['productSales'] = SaleItem::select('product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(total) as total_revenue'))
                    ->whereHas('sale', function ($q) use ($dateFrom, $dateTo) {
                        $q->whereBetween('sale_date', [$dateFrom, $dateTo]);
                    })
                    ->groupBy('product_name')
                    ->orderBy('total_qty', 'desc')
                    ->get();
                break;

            case 'category_sales':
                $data['categorySales'] = DB::table('sale_items')
                    ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
                    ->join('products', 'sale_items.product_id', '=', 'products.id')
                    ->join('categories', 'products.category_id', '=', 'categories.id')
                    ->whereBetween('sales.sale_date', [$dateFrom, $dateTo])
                    ->select('categories.name as category_name', DB::raw('SUM(sale_items.quantity) as qty'), DB::raw('SUM(sale_items.total) as revenue'))
                    ->groupBy('categories.id', 'categories.name')
                    ->orderBy('revenue', 'desc')
                    ->get();
                break;

            case 'profit_estimates':
                // Revenue minus cost for products sold
                $salesItems = SaleItem::with('product')
                    ->whereHas('sale', function ($q) use ($dateFrom, $dateTo) {
                        $q->whereBetween('sale_date', [$dateFrom, $dateTo]);
                    })
                    ->get();

                $totalRevenue = 0;
                $totalCost = 0;
                foreach ($salesItems as $si) {
                    $totalRevenue += (float) $si->total;
                    $cost = $si->product ? ($si->product->purchase_price * $si->quantity) : 0;
                    $totalCost += (float) $cost;
                }
                $data['profit'] = [
                    'revenue' => $totalRevenue,
                    'cost' => $totalCost,
                    'gross_profit' => $totalRevenue - $totalCost,
                    'margin_percent' => ($totalRevenue > 0) ? round((($totalRevenue - $totalCost) / $totalRevenue) * 100, 1) : 0,
                ];
                break;

            case 'purchases':
                $data['purchases'] = Purchase::whereBetween('purchase_date', [$dateFrom, $dateTo])
                    ->with('supplier')
                    ->latest('purchase_date')
                    ->get();
                $data['totalPurchases'] = $data['purchases']->sum('grand_total');
                break;

            case 'inventory_valuation':
                $data['products'] = Product::with('category')->where('status', 'active')->orderBy('stock', 'asc')->get();
                $data['totalQty'] = $data['products']->sum('stock');
                $data['costValuation'] = $data['products']->sum(fn($p) => $p->stock * $p->purchase_price);
                $data['retailValuation'] = $data['products']->sum(fn($p) => $p->stock * $p->selling_price);
                break;

            case 'damaged_stock':
                $data['damaged'] = DamagedItem::with(['product', 'user'])
                    ->whereBetween('reported_date', [$dateFrom, $dateTo])
                    ->latest('reported_date')
                    ->get();
                $data['totalDamageLoss'] = $data['damaged']->sum('loss_amount');
                break;

            case 'customer_outstanding':
                $data['customers'] = Customer::where('current_balance', '>', 0)
                    ->orderBy('current_balance', 'desc')
                    ->get();
                $data['totalOutstanding'] = $data['customers']->sum('current_balance');
                break;

            case 'supplier_outstanding':
                $data['suppliers'] = Supplier::where('current_balance', '>', 0)
                    ->orderBy('current_balance', 'desc')
                    ->get();
                $data['totalPayable'] = $data['suppliers']->sum('current_balance');
                break;

            case 'payments':
                $data['payments'] = Payment::whereBetween('payment_date', [$dateFrom, $dateTo])
                    ->with(['customer', 'supplier'])
                    ->latest('payment_date')
                    ->get();
                $data['totalCustomerCollection'] = $data['payments']->where('type', 'customer_payment')->sum('amount');
                $data['totalSupplierPaid'] = $data['payments']->where('type', 'supplier_payment')->sum('amount');
                break;

            case 'expenses':
                $data['expenses'] = Expense::whereBetween('expense_date', [$dateFrom, $dateTo])
                    ->with('category')
                    ->latest('expense_date')
                    ->get();
                $data['totalExpenses'] = $data['expenses']->sum('amount');
                break;

            case 'deliveries':
                $data['deliveries'] = Delivery::with(['customer', 'sale'])
                    ->whereBetween('created_at', [Carbon::parse($dateFrom)->startOfDay(), Carbon::parse($dateTo)->endOfDay()])
                    ->latest('id')
                    ->get();
                break;
        }

        return view('reports.index', compact('reportType', 'dateFrom', 'dateTo', 'data'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $reportType = $request->get('type', 'daily_sales');
        $dateFrom = $request->get('date_from', Carbon::today()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', Carbon::today()->toDateString());

        $fileName = "report_{$reportType}_{$dateFrom}_to_{$dateTo}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        return response()->stream(function () use ($reportType, $dateFrom, $dateTo) {
            $handle = fopen('php://output', 'w');

            if ($reportType === 'daily_sales') {
                fputcsv($handle, ['Invoice No', 'Date', 'Customer', 'Subtotal', 'Tax', 'Discount', 'Delivery', 'Grand Total', 'Paid', 'Due', 'Payment Mode']);
                $sales = Sale::whereBetween('sale_date', [$dateFrom, $dateTo])->with('customer')->get();
                foreach ($sales as $s) {
                    fputcsv($handle, [
                        $s->invoice_number,
                        $s->sale_date->format('Y-m-d'),
                        $s->customer->name ?? 'Walk-in',
                        $s->subtotal,
                        $s->tax_amount,
                        $s->discount_amount,
                        $s->delivery_charges,
                        $s->grand_total,
                        $s->paid_amount,
                        $s->due_amount,
                        strtoupper($s->payment_method),
                    ]);
                }
            } elseif ($reportType === 'customer_outstanding') {
                $currencyCode = \App\Models\Setting::get('currency_code', \App\Support\CountryProfile::currencyCode());
                fputcsv($handle, ['Customer Name', 'Mobile', 'Email', 'City', "Current Outstanding Balance ({$currencyCode})"]);
                $customers = Customer::where('current_balance', '>', 0)->get();
                foreach ($customers as $c) {
                    fputcsv($handle, [$c->name, $c->mobile, $c->email, $c->city, $c->current_balance]);
                }
            } elseif ($reportType === 'expenses') {
                $currencyCode = \App\Models\Setting::get('currency_code', \App\Support\CountryProfile::currencyCode());
                fputcsv($handle, ['Date', 'Category', 'Expense Title', "Amount ({$currencyCode})", 'Payment Mode', 'Reference']);
                $expenses = Expense::whereBetween('expense_date', [$dateFrom, $dateTo])->with('category')->get();
                foreach ($expenses as $e) {
                    fputcsv($handle, [$e->expense_date->format('Y-m-d'), $e->category->name ?? 'Other', $e->title, $e->amount, strtoupper($e->payment_method), $e->reference_number]);
                }
            }

            fclose($handle);
        }, 200, $headers);
    }
}
