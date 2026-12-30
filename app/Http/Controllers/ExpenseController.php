<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    // Display expenses with search and filters
    public function index(Request $request)
    {
        // with('category') loads each expense's category name in one query
        $query = Expense::with('category')->where('user_id', Auth::id());

        // Search by expense name
        if ($request->filled('search')) {
            $query->where('expense_name', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('expense_date', $request->date);
        }

        $expenses = $query->latest('expense_date')->get();
        $categories = Category::all();

        return view('expenses.index', compact('expenses', 'categories'));
    }

    // Show add expense form
    public function create()
    {
        $categories = Category::all();

        return view('expenses.create', compact('categories'));
    }

    // Save new expense
    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:categories,id',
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

        $categories = Category::all();

        return view('expenses.edit', compact('expense', 'categories'));
    }

    // Update expense
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'expense_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:categories,id',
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