<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['category', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        $expenses = $query->latest('expense_date')->latest('id')->paginate(15)->withQueryString();
        $categories = ExpenseCategory::withCount('expenses')->orderBy('name')->get();

        $totalExpenses = Expense::sum('amount');
        $thisMonthExpenses = Expense::where('expense_date', '>=', Carbon::now()->startOfMonth())->sum('amount');

        return view('expenses.index', compact('expenses', 'categories', 'totalExpenses', 'thisMonthExpenses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'expense_date' => 'required|date',
            'payment_method' => 'required|in:cash,upi,bank_transfer,card',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $expense = Expense::create(array_merge($validated, ['user_id' => auth()->id()]));

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'expense_recorded',
            'model_type' => 'Expense',
            'model_id' => $expense->id,
            'details' => ['title' => $expense->title, 'amount' => $expense->amount],
            'ip_address' => $request->ip(),
        ]);

        $currency = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
        return redirect()->route('expenses.index')->with('success', 'Expense of ' . $currency . number_format($expense->amount, 2) . ' logged successfully.');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name',
            'description' => 'nullable|string',
        ]);

        ExpenseCategory::create($validated);

        return back()->with('success', 'Expense category created successfully.');
    }

    public function destroy(Expense $expense)
    {
        $title = $expense->title;
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense "' . $title . '" deleted.');
    }
}
