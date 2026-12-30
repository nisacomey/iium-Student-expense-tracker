
<x-layouts.app>
    <div class="min-h-screen bg-[#FAF7F2] p-6">
        <div class="mx-auto max-w-6xl">

            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-[#594B50]">
                        My Expenses
                    </h1>
                    <p class="mt-2 text-[#594B50]">
                        Manage all your daily expenses here.
                    </p>
                </div>

                <a href="{{ route('expenses.create') }}"
                    class="rounded-lg bg-[#647C70] px-5 py-3 font-semibold text-white hover:bg-[#52695D]">
                    + Add Expense
                </a>
            </div>

            @if(session('success'))
                <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif
            
            <!-- Search and Filter -->
            <form method="GET" action="{{ route('expenses.index') }}"
                class="mb-6 rounded-xl bg-white p-5 shadow">
                <div class="grid gap-4 md:grid-cols-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#594B50]">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Expense name..."
                            class="w-full rounded-lg border border-gray-300 p-2">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#594B50]">Category</label>
                        <select name="category_id" class="w-full rounded-lg border border-gray-300 p-2">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#594B50]">Date</label>
                        <input type="date" name="date" value="{{ request('date') }}"
                            class="w-full rounded-lg border border-gray-300 p-2">
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit"
                            class="rounded-lg bg-[#647C70] px-4 py-2 font-semibold text-white hover:bg-[#52695D]">
                            Search
                        </button>
                        <a href="{{ route('expenses.index') }}"
                            class="rounded-lg bg-[#F3E5E5] px-4 py-2 text-[#594B50]">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <div class="overflow-hidden rounded-xl bg-white shadow">
                <div class="border-b border-gray-100 p-5">
                    <h2 class="text-xl font-semibold text-[#594B50]">
                        Expense Records
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-[#E8EEE9] text-[#594B50]">
                            <tr>
                                <th class="p-4">Expense Name</th>
                                <th class="p-4">Category</th>
                                <th class="p-4">Date</th>
                                <th class="p-4">Amount</th>
                                <th class="p-4">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($expenses as $expense)
                                <tr class="border-b border-gray-100">
                                    <td class="p-4 font-medium text-[#594B50]">
                                        {{ $expense->expense_name }}
                                    </td>

                                    <td class="p-4">
                                       {{ $expense->category?->name ?? 'No category' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $expense->expense_date }}
                                    </td>

                                    <td class="p-4">
                                        RM {{ number_format($expense->amount, 2) }}
                                    </td>

                                    <td class="p-4">
                                        <div class="flex gap-2">
                                            <a href="{{ route('expenses.edit', $expense->id) }}"
                                                class="rounded-lg bg-[#F3E5E5] px-3 py-2 text-sm text-[#594B50]">
                                                Edit
                                            </a>

                                            <form action="{{ route('expenses.destroy', $expense->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this expense?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="rounded-lg bg-red-100 px-3 py-2 text-sm text-red-600">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"
                                        class="p-8 text-center text-gray-500">
                                        No expenses recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>
