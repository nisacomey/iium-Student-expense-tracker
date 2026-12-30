<x-layouts.app>
    <div class="min-h-screen bg-[#FAF7F2] p-6"
         style="background-image: radial-gradient(#D9A5A5 1px, transparent 1px), radial-gradient(#647C70 1px, transparent 1px); background-size: 28px 28px, 28px 28px; background-position: 0 0, 14px 14px;">

        <div class="mx-auto max-w-6xl">

            <!-- Page Heading -->
            <div class="mb-8 rounded-2xl border border-white/70 bg-white/80 p-6 shadow-sm backdrop-blur-sm">
                <h1 class="text-3xl font-bold text-[#594B50]">
                    Welcome to Student Expense Tracker!
                </h1>

                <p class="mt-2 text-[#594B50]">
                    Manage your personal expenses and track your spending.
                </p>
            </div>

            <!-- Summary Cards -->
            <div class="grid gap-6 md:grid-cols-2">

                <div class="rounded-xl border border-white bg-white/95 p-6 shadow">
                    <p class="text-sm font-medium text-gray-500">
                        Total Expenses
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-[#647C70]">
                        RM {{ number_format($totalExpenses, 2) }}
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        All recorded expenses
                    </p>
                </div>

                <div class="rounded-xl border border-white bg-white/95 p-6 shadow">
                    <p class="text-sm font-medium text-gray-500">
                        Monthly Expenses
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-[#D9A5A5]">
                        RM {{ number_format($monthlyExpenses, 2) }}
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Expenses for this month
                    </p>
                </div>

            </div>

            <!-- Monthly Budget Summary -->
            <div class="mt-8 rounded-xl border border-white bg-white/95 p-6 shadow">

                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-[#594B50]">
                            Monthly Budget Summary
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Track your budget and remaining balance.
                        </p>
                    </div>

                    <a href="{{ route('budget.index') }}"
                       class="rounded-lg bg-[#647C70] px-4 py-2 text-sm font-semibold text-white hover:bg-[#52695D]">
                        Manage Budget
                    </a>
                </div>

                <!-- Budget Cards -->
                <div class="grid gap-4 md:grid-cols-3">

                    <div class="rounded-xl bg-[#E8EEE9] p-5">
                        <p class="text-sm font-medium text-gray-600">
                            Monthly Budget
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-[#647C70]">
                            RM {{ number_format($budgetAmount, 2) }}
                        </h3>
                    </div>

                    <div class="rounded-xl bg-[#FAF0F0] p-5">
                        <p class="text-sm font-medium text-gray-600">
                            Monthly Expenses
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-[#D9A5A5]">
                            RM {{ number_format($monthlyExpenses, 2) }}
                        </h3>
                    </div>

                    <div class="rounded-xl bg-[#F5F1E9] p-5">
                        <p class="text-sm font-medium text-gray-600">
                            Remaining Balance
                        </p>

                        <h3 class="mt-2 text-2xl font-bold {{ $remainingBalance < 0 ? 'text-red-600' : 'text-[#647C70]' }}">
                            RM {{ number_format($remainingBalance, 2) }}
                        </h3>
                    </div>

                </div>

                <!-- Budget Usage Progress -->
                <div class="mt-6">

                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="font-semibold text-[#594B50]">
                            Budget Usage
                        </h3>

                        <span class="font-bold text-[#647C70]">
                            {{ number_format($budgetPercentage, 1) }}%
                        </span>
                    </div>

                    <div class="h-4 w-full overflow-hidden rounded-full bg-gray-200">

                        <div
                            class="h-4 rounded-full transition-all duration-500"
                            style="width: {{ $budgetPercentage }}%; background-color: {{ $budgetPercentage >= 100 ? '#DC2626' : '#647C70' }};">
                        </div>

                    </div>

                    @if ($budgetAmount <= 0)

                        <p class="mt-3 text-sm text-gray-500">
                            Set your monthly budget to start tracking your spending.
                        </p>

                    @elseif ($remainingBalance < 0)

                        <p class="mt-3 text-sm font-medium text-red-600">
                            Warning! You have exceeded your monthly budget.
                        </p>

                    @elseif ($budgetPercentage >= 80)

                        <p class="mt-3 text-sm font-medium text-orange-600">
                            You have used most of your monthly budget. Spend carefully!
                        </p>

                    @else

                        <p class="mt-3 text-sm text-[#647C70]">
                            You are within your monthly budget. Keep it up!
                        </p>

                    @endif

                </div>

            </div>

            <!-- Monthly Spending Chart -->
            <div class="mt-8 rounded-xl border border-white bg-white/95 p-6 shadow">

                <h2 class="mb-2 text-xl font-bold text-[#594B50]">
                    Monthly Spending Overview
                </h2>

                <p class="mb-8 text-sm text-gray-500">
                    Your spending activity over the last 6 months.
                </p>

                <div class="flex h-64 items-end justify-around gap-4 border-b border-gray-200 px-2">

                    @foreach($monthlySpending as $month)

                        @php
                            $barHeight = $highestMonthlySpending > 0
                                ? max(($month['total'] / $highestMonthlySpending) * 100, $month['total'] > 0 ? 5 : 0)
                                : 0;
                        @endphp

                        <div class="flex h-full flex-1 flex-col items-center justify-end">

                            <span class="mb-2 text-xs font-semibold text-[#647C70]">
                                {{ $month['total'] > 0 ? number_format($month['total'], 2) : '' }}
                            </span>

                            <div
                                class="w-full max-w-16 rounded-t-lg bg-[#647C70] transition-all duration-300 hover:bg-[#D9A5A5]"
                                style="height: {{ $barHeight }}%">
                            </div>

                            <span class="mt-3 text-sm font-medium text-[#594B50]">
                                {{ $month['month'] }}
                            </span>

                        </div>

                    @endforeach

                </div>

                <p class="mt-4 text-center text-xs text-gray-400">
                    Monthly expenses (RM)
                </p>

            </div>

            <!-- Expense Summary by Category -->
            <div class="mt-8 rounded-xl border border-white bg-white/95 p-6 shadow">

                <h2 class="mb-6 text-xl font-bold text-[#594B50]">
                    Expense Summary by Category
                </h2>

                @forelse($categoryExpenses as $category)

                    <div class="mb-5">

                        <div class="mb-2 flex items-center justify-between">

                            <span class="font-medium text-[#594B50]">
                                {{ $category->category }}
                            </span>

                            <span class="font-semibold text-[#647C70]">
                                RM {{ number_format($category->total, 2) }}
                            </span>

                        </div>

                        <div class="h-3 w-full rounded-full bg-gray-100">
                            <div
                                class="h-3 rounded-full bg-[#647C70]"
                                style="width: {{ $totalExpenses > 0 ? ($category->total / $totalExpenses) * 100 : 0 }}%">
                            </div>
                        </div>

                    </div>

                @empty

                    <p class="text-gray-500">
                        No expense categories available yet.
                    </p>

                @endforelse

            </div>

            <!-- Recent Expenses -->
            <div class="mt-8 overflow-hidden rounded-xl border border-white bg-white/95 shadow">

                <div class="flex items-center justify-between border-b p-6">
                    <h2 class="text-xl font-bold text-[#594B50]">
                        Recent Expenses
                    </h2>

                    <a href="{{ route('expenses.index') }}"
                        class="font-medium text-[#647C70] hover:underline">
                        View All
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead class="bg-[#E8EEE9] text-[#594B50]">
                            <tr>
                                <th class="p-4">Expense Name</th>
                                <th class="p-4">Category</th>
                                <th class="p-4">Date</th>
                                <th class="p-4">Amount</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($recentExpenses as $expense)

                                <tr class="border-b border-gray-100">
                                    <td class="p-4 font-medium">
                                        {{ $expense->expense_name }}
                                    </td>

                                    <td class="p-4">
                                        {{ $expense->category?->name ?? 'No category' }}
                                    </td>

                                    <td class="p-4">
                                        {{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}
                                    </td>

                                    <td class="p-4 font-semibold text-[#647C70]">
                                        RM {{ number_format($expense->amount, 2) }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="p-8 text-center text-gray-500">
                                        No expenses recorded yet.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>
            </div>

            <!-- Add Expense Button -->
            <div class="mt-8">
                <a href="{{ route('expenses.create') }}"
                    class="inline-block rounded-lg bg-[#647C70] px-6 py-3 font-semibold text-white shadow hover:bg-[#52695D]">
                    + Add New Expense
                </a>
            </div>

        </div>
    </div>
</x-layouts.app>
