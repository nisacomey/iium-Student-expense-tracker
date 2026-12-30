<x-layouts.app :title="__('Monthly Budget')">
    <div class="min-h-screen space-y-6 p-6"
         style="background-color: #FAF7F2;">

        {{-- Page Heading --}}
        <div>
            <h1 class="text-3xl font-bold" style="color: #594B50;">
                Monthly Budget
            </h1>
            <p class="mt-1 text-sm" style="color: #647C70;">
                Manage your monthly spending and track your expenses.
            </p>
        </div>

        {{-- Current Month --}}
        <div class="rounded-xl p-5 shadow-sm"
             style="background-color: #647C70;">
            <p class="text-sm text-white/80">Current Budget Period</p>
            <h2 class="mt-1 text-2xl font-bold text-white">
                {{ \Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y') }}
            </h2>
        </div>

        {{-- Set Monthly Budget --}}
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-xl font-bold" style="color: #594B50;">
                Set Your Monthly Budget
            </h2>

            <form action="{{ route('budget.store') }}" method="POST">
                @csrf

                <label for="amount" class="mb-2 block text-sm font-medium"
                       style="color: #594B50;">
                    Budget Amount (RM)
                </label>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <input
                        type="number"
                        name="amount"
                        id="amount"
                        step="0.01"
                        min="0.01"
                        value="{{ old('amount', $budget?->amount) }}"
                        placeholder="Enter your monthly budget"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600"
                    >

                    <button
                        type="submit"
                        class="rounded-lg px-6 py-3 font-semibold text-white"
                        style="background-color: #647C70;">
                        Save Budget
                    </button>
                </div>

                @error('amount')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </form>

            @if (session('success'))
                <div class="mt-4 rounded-lg bg-green-100 p-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        {{-- Budget Summary Cards --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            {{-- Monthly Budget --}}
            <div class="rounded-xl bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Monthly Budget</p>
                <h3 class="mt-2 text-2xl font-bold" style="color: #647C70;">
                    RM {{ number_format($budget?->amount ?? 0, 2) }}
                </h3>
            </div>

            {{-- Total Expenses --}}
            <div class="rounded-xl bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Expenses</p>
                <h3 class="mt-2 text-2xl font-bold" style="color: #D9A5A5;">
                    RM {{ number_format($totalExpenses, 2) }}
                </h3>
            </div>

            {{-- Remaining Balance --}}
            <div class="rounded-xl bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Remaining Balance</p>
                <h3 class="mt-2 text-2xl font-bold"
                    style="color: {{ $remainingBalance < 0 ? '#DC2626' : '#647C70' }};">
                    RM {{ number_format($remainingBalance, 2) }}
                </h3>
            </div>

        </div>

        {{-- Budget Progress --}}
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-xl font-bold" style="color: #594B50;">
                    Budget Usage
                </h2>
                <span class="font-semibold" style="color: #647C70;">
                    {{ number_format($budgetPercentage, 1) }}%
                </span>
            </div>

            <div class="h-4 w-full overflow-hidden rounded-full bg-gray-200">
                <div
                    class="h-4 rounded-full transition-all duration-500"
                    style="width: {{ $budgetPercentage }}%;
                           background-color: {{ $budgetPercentage >= 100 ? '#DC2626' : '#647C70' }};">
                </div>
            </div>

            @if (($budget?->amount ?? 0) <= 0)
                <p class="mt-3 text-sm text-gray-500">
                    Set your monthly budget to start tracking your spending.
                </p>
            @elseif ($remainingBalance < 0)
                <p class="mt-3 text-sm font-medium text-red-600">
                    You have exceeded your monthly budget!
                </p>
            @elseif ($budgetPercentage >= 80)
                <p class="mt-3 text-sm font-medium text-orange-600">
                    Warning! You have used most of your monthly budget.
                </p>
            @else
                <p class="mt-3 text-sm text-gray-500">
                    You are within your monthly budget. Keep it up!
                </p>
            @endif
        </div>

        {{-- Monthly Expenses List --}}
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-xl font-bold" style="color: #594B50;">
                This Month's Expenses
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b" style="color: #647C70;">
                            <th class="px-4 py-3">Expense Name</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3 text-right">Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr class="border-b border-gray-100">
                                <td class="px-4 py-3 font-medium text-gray-700">
                                    {{ $expense->expense_name }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $expense->category?->name ?? 'No category' }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3 text-right font-semibold"
                                    style="color: #594B50;">
                                    RM {{ number_format($expense->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    class="px-4 py-8 text-center text-gray-500">
                                    No expenses recorded for this month yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-layouts.app>
