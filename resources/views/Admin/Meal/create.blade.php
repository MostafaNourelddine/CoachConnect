<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Create Meal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary min-h-screen p-6 text-white">
    <x-side-menu /> @if(session('success'))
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
        <h1 class="text-4xl font-extrabold mb-8 text-customOrange">Create New Meal</h1>

        @if ($errors->any())
        <div class="mb-6 bg-red-800 border border-red-700 rounded p-4">
            <ul class="list-disc list-inside text-red-400">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif


        <form action="{{ route('admin.meals.store') }}" method="POST"
            class="space-y-6 bg-zinc-900 bg-opacity-80 rounded-lg p-8 shadow-lg">
            @csrf

            <label class="block">
                <span class="text-customOrange font-semibold mb-1 block">Assign to User</span>
                <select name="user_id" required
                    class="w-full rounded border border-gray-700 bg-primary text-white px-3 py-2 focus:outline-none focus:border-customOrange">
                    <option value="" disabled selected>Select user</option>
                    @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                    @endforeach
                </select>
            </label>

            <label class="block">
                <span class="text-customOrange font-semibold mb-1 block">Meal Order</span>
                <input type="number" name="meal_order" value="{{ old('meal_order') }}" required
                    class="w-full rounded border border-gray-700 bg-primary text-white px-3 py-2 focus:outline-none focus:border-customOrange" />
            </label>

            <!-- Hidden registration_id -->
            <input type="hidden" name="registration_id" value="{{ $registration_id }}" />

            <button type="submit"
                class="w-full bg-customOrange hover:bg-orange-600 transition py-3 rounded font-semibold text-lg">
                Create Meal
            </button>
        </form>

        <a href="{{ route('admin.meals.index') }}"
            class="mt-6 inline-block text-customOrange hover:text-orange-600 underline font-semibold">
            &larr; Back to Meals
        </a>
    </div>

</body>

</html>
