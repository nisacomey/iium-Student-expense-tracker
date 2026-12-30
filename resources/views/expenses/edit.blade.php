
<x-layouts.app>
    <div class="min-h-screen bg-[#FAF7F2] p-6">
        <div class="mx-auto max-w-3xl">

            <h1 class="mb-2 text-3xl font-bold text-[#594B50]">
                Edit Expense
            </h1>

            <p class="mb-8 text-[#8B7C80]">
                Update your expense details.
            </p>

            <div class="rounded-2xl border border-[#E9E2DC] bg-white p-8 shadow-sm">

                <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="mb-2 block font-medium">Expense Name</label>
                        <input type="text" name="expense_name"
                            value="{{ old('expense_name', $expense->expense_name) }}"
                            class="w-full rounded-xl border border-gray-300 p-3"
                            required>
                        @error('expense_name')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="mb-2 block font-medium">Amount (RM)</label>
                        <input type="number" name="amount" step="0.01" min="0.01"
                            value="{{ old('amount', $expense->amount) }}"
                            class="w-full rounded-xl border border-gray-300 p-3"
                            required>
                        @error('amount')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="mb-2 block font-medium">Category</label>
                                                <select name="category_id"
                            class="w-full rounded-xl border border-gray-300 p-3"
                            required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $expense->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="mb-2 block font-medium">Date</label>
                        <input type="date" name="expense_date"
                            value="{{ old('expense_date', $expense->expense_date) }}"
                            class="w-full rounded-xl border border-gray-300 p-3"
                            required>
                        @error('expense_date')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="mb-2 block font-medium">Description (Optional)</label>
                        <textarea name="description" rows="3"
                            class="w-full rounded-xl border border-gray-300 p-3">{{ old('description', $expense->description) }}</textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="rounded-xl bg-[#647C70] px-6 py-3 font-semibold text-white">
                            Update Expense
                        </button>

                        <a href="{{ route('expenses.index') }}"
                            class="rounded-xl bg-[#F3E5E5] px-6 py-3 font-semibold text-[#594B50]">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
