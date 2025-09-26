<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Option</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary text-white min-h-screen py-10 px-4 sm:px-6 md:px-8">
    <x-side-menu />
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
        class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-[#101010] border-l-4 border-[#FFA500] text-[#FFA500] px-6 py-4 rounded-xl shadow-lg w-[90%] max-w-md transition duration-300 ease-in-out">
        <div class="flex items-start justify-between">
            <div class="flex items-center space-x-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2l4 -4m6 2a9 9 0 1 1 -18 0a9 9 0 0 1 18 0z" />
                </svg>
                <p class="text-sm sm:text-md font-semibold">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-white text-lg ml-3 hover:text-gray-300">&times;</button>
        </div>
    </div>
    @endif
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold text-customOrange mb-8 leading-tight text-center sm:text-left">
            Add Option to Meal "{{ $meal->meal_order }}" for Customer "{{ $userName }}"
        </h1>
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-[#101010] border-l-4 border-[#FFA500] text-[#FFA500] px-6 py-4 rounded-xl shadow-lg w-[90%] max-w-md transition duration-300 ease-in-out">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2l4 -4m6 2a9 9 0 1 1 -18 0a9 9 0 0 1 18 0z" />
                    </svg>
                    <p class="text-sm sm:text-md font-semibold">{{ session('success') }}</p>
                </div>
                <button @click="show = false" class="text-white text-lg ml-3 hover:text-gray-300">&times;</button>
            </div>
        </div>
        @endif
        <form method="POST" action="{{ route('admin.meals.options.store', $meal) }}"
            class="space-y-6 bg-zinc-900 p-6 sm:p-8 rounded-2xl border border-zinc-700 shadow-xl">
            @csrf

            <!-- Option Number -->
            <div>
                <label class="block mb-1 text-sm font-semibold text-gray-300">Option Number</label>
                <input type="number" name="option_number"
                    class="w-full px-4 py-2 rounded-lg bg-zinc-800 text-white border border-zinc-600 focus:ring-2 focus:ring-customOrange focus:outline-none"
                    required>
            </div>

            <!-- Description -->
            <div>
                <label class="block mb-1 text-sm font-semibold text-gray-300">Description</label>
                <input type="text" name="description"
                    class="w-full px-4 py-2 rounded-lg bg-zinc-800 text-white border border-zinc-600 focus:ring-2 focus:ring-customOrange focus:outline-none"
                    required>
            </div>

            <!-- Proteins, Calories, Grams -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-300">Proteins</label>
                    <input type="text" name="proteins"
                        class="w-full px-4 py-2 rounded-lg bg-zinc-800 text-white border border-zinc-600 focus:outline-none">
                </div>

                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-300">Calories</label>
                    <input type="text" name="calories"
                        class="w-full px-4 py-2 rounded-lg bg-zinc-800 text-white border border-zinc-600 focus:outline-none">
                </div>

                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-300">Grams</label>
                    <input type="text" name="gram"
                        class="w-full px-4 py-2 rounded-lg bg-zinc-800 text-white border border-zinc-600 focus:outline-none">
                </div>
            </div>

            <!-- Buttons -->
            <div class="mt-8 flex flex-col sm:flex-row justify-end gap-4">
                <a href="{{ route('admin.meals.index') }}"
                    class="px-4 py-2 border border-zinc-600 hover:border-customOrange text-white rounded-lg hover:text-customOrange transition text-center">
                    Cancel
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-customOrange hover:bg-orange-600 rounded-lg font-semibold text-white transition">
                    Add Option
                </button>
            </div>
        </form>
    </div>
    @if ($errors->any())
    <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
        <ul class="list-disc ml-5">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</body>

</html>
