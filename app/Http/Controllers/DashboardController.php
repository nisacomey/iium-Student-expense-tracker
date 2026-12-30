<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Budget;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Total expenses
        $totalExpenses = Expense::where('user_id', $userId)
            ->sum('amount');

        // Monthly expenses
        $monthlyExpenses = Expense::where('user_id', $userId)
            ->whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        // Monthly budget
        $budget = Budget::where('user_id', $userId)
            ->where('month', now()->month)
            ->where('year', now()->year)
            ->first();

        $budgetAmount = $budget?->amount ?? 0;

        // Remaining balance
        $remainingBalance = $budgetAmount - $monthlyExpenses;

        // Budget usage percentage
        $budgetPercentage = $budgetAmount > 0
            ? min(($monthlyExpenses / $budgetAmount) * 100, 100)
            : 0;

        // Recent expenses
        $recentExpenses = Expense::where('user_id', $userId)
            ->latest('expense_date')
            ->take(5)
            ->get();

               // Expense summary by category (join with the categories table)
        $categoryExpenses = Expense::where('expenses.user_id', $userId)
            ->join('categories', 'expenses.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category, SUM(expenses.amount) as total')
            ->groupBy('categories.name')
            ->get();

        // Monthly spending for the last 6 months
        $monthlySpending = collect();

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);

            $total = Expense::where('user_id', $userId)
                ->whereMonth('expense_date', $date->month)
                ->whereYear('expense_date', $date->year)
                ->sum('amount');

            $monthlySpending->push([
                'month' => $date->format('M'),
                'total' => $total,
            ]);
        }

        $highestMonthlySpending = $monthlySpending->max('total');

        return view('dashboard', compact(
            'totalExpenses',
            'monthlyExpenses',
            'recentExpenses',
            'categoryExpenses',
            'monthlySpending',
            'highestMonthlySpending',
            'budget',
            'budgetAmount',
            'remainingBalance',
            'budgetPercentage'
        ));
    }
}
