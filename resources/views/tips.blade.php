<x-layouts.app>
    <div class="min-h-screen bg-[#FAF7F2] p-6">
        <div class="mx-auto max-w-5xl space-y-6">

            <!-- Header Card -->
            <div class="rounded-xl border border-white bg-white/95 p-6 shadow">
                <h1 class="text-2xl font-bold text-[#594B50]">
                    Student Saving Tips & Media
                </h1>
                <p class="mt-2 text-sm text-gray-600">
                    Simple budgeting habits for IIUM students so your monthly allowance lasts longer.
                </p>
            </div>

            <!-- Banner Image Card -->
            <div class="rounded-xl border border-white bg-white/95 p-6 shadow">
                <h2 class="text-lg font-semibold text-[#594B50]">50/30/20 Budget Guide</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Put your banner image inside <code class="rounded bg-gray-100 px-1 py-0.5">public/images/tips-banner.jpeg</code>.
                </p>
                <img src="{{ asset('images/tips-banner.jpeg') }}"
                     alt="50/30/20 Student Budget Guide"
                     class="mt-4 max-h-80 w-full rounded-lg object-cover">
            </div>

            <!-- Tips List -->
            <div class="rounded-xl border border-white bg-white/95 p-6 shadow">
                <h2 class="text-lg font-semibold text-[#594B50]">Daily Habits</h2>
                <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-[#594B50]">
                    <li>Record mahallah meals, drinks, and printing right after you pay.</li>
                    <li>Check your remaining balance before ordering food delivery.</li>
                    <li>Set a realistic monthly budget on the Budget page at the start of each month.</li>
                </ul>
            </div>

            <!-- Video Embed -->
            <div class="rounded-xl border border-white bg-white/95 p-6 shadow">
                <h2 class="text-lg font-semibold text-[#594B50]">Budgeting Video</h2>
                <div class="mt-4 aspect-video overflow-hidden rounded-lg">
                    <iframe
                        src="https://www.youtube.com/embed/HQzoZfc3GwQ"
                        title="Student Budgeting Video"
                        class="h-full w-full"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>