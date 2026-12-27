<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    // Display expenses with search and filters
    public function index(Request $request)
    {
        $query = Expense::where('user_id', Auth::id());

        // Search by expense name
        if ($request->filled('search')) {
            $query->where('expense_name', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('expense_date', $request->date);
        }

        $expenses = $query->latest('expense_date')->get();

        return view('expenses.index', compact('expenses'));
    }

    // Show add expense form
    public function create()
    {
        return view('expenses.create');
    }

    // Save new expense
    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'required|string',
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        Expense::create($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense added successfully!');
    }

    // Show edit form
    public function edit(string $id)
    {
        $expense = Expense::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('expenses.edit', compact('expense'));
    }

    // Update expense
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'expense_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'required|string',
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $expense = Expense::where('user_id', Auth::id())
            ->findOrFail($id);

        $expense->update($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense updated successfully!');
    }

    // Delete expense
    public function destroy(string $id)
    {
        $expense = Expense::where('user_id', Auth::id())
            ->findOrFail($id);

        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Expense deleted successfully!');
    }
}
