<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $month = now()->month;
        $year = now()->year;

        // Get current user's monthly budget
        $budget = Budget::where('user_id', Auth::id())
            ->where('month', $month)
            ->where('year', $year)
            ->first();

        // Get current user's expenses for this month
        $expenses = Expense::where('user_id', Auth::id())
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->latest('expense_date')
            ->get();

        // Calculate total expenses
        $totalExpenses = $expenses->sum('amount');

        // Calculate remaining balance
        $remainingBalance = ($budget?->amount ?? 0) - $totalExpenses;

        // Calculate budget usage percentage
        $budgetAmount = $budget?->amount ?? 0;

        $budgetPercentage = $budgetAmount > 0
            ? min(($totalExpenses / $budgetAmount) * 100, 100)
            : 0;

        return view('budget.index', compact(
            'budget',
            'expenses',
            'totalExpenses',
            'remainingBalance',
            'budgetPercentage',
            'month',
            'year'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        Budget::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'month' => now()->month,
                'year' => now()->year,
            ],
            [
                'amount' => $validated['amount'],
            ]
        );

        return redirect()->route('budget.index')
            ->with('success', 'Monthly budget saved successfully!');
    }
}
