<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Meal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

</head>

<body class="bg-primary text-[#f7931e] min-h-screen font-sans p-6">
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
    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <header class="flex flex-col sm:flex-row justify-between items-center gap-6 mb-10">
            <h1 class="text-4xl font-bold tracking-wide text-[#f7931e]">Edit Meal</h1>

        </header>

        <form method="POST" action="{{ route('admin.meals.update', $meal) }}" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="bg-zinc-900 border border-[#f7931e] p-6 rounded-xl shadow-xl space-y-6">

                <div>
                    <label for="meal_order" class="block text-sm font-semibold mb-2">Meal Order</label>
                    <input type="number" name="meal_order" id="meal_order" required
                        value="{{ old('meal_order', $meal->meal_order) }}"
                        class="w-full px-4 py-2 rounded bg-gray-100 text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#f7931e]" />
                </div>

                <div>
                    <label for="registration_id" class="block text-sm font-semibold mb-2">Assigned User
                        (Registration)</label>
                    <select name="registration_id" id="registration_id"
                        class="w-full px-4 py-2 rounded bg-gray-100 text-gray-900">
                        @foreach ($registrations as $registration)
                        <option value="{{ $registration->id }}"
                            {{ $registration->id == $meal->registration_id ? 'selected' : '' }}>
                            {{ $registration->user->name ?? 'No User' }} (Reg #{{ $registration->id }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <hr class="border-[#f7931e]" />

                <h2 class="text-2xl font-semibold mb-4">Meal Options</h2>

                @forelse ($meal->options as $option)
                <div class="bg-zinc-800 p-4 rounded-xl mb-4 border border-[#f7931e]">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-semibold mb-1">Recipe</label>
                            <input type="text" name="options[{{ $loop->index }}][description]"
                                value="{{ old('options.'.$loop->index.'.description', $option->description) }}"
                                class="w-full px-3 py-2 rounded bg-gray-100 text-gray-800" />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Protein (g)</label>
                            <input type="text" name="options[{{ $loop->index }}][proteins]"
                                value="{{ old('options.'.$loop->index.'.proteins', $option->proteins) }}"
                                class="w-full px-3 py-2 rounded bg-gray-100 text-gray-800" />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Calories</label>
                            <input type="text" name="options[{{ $loop->index }}][calories]"
                                value="{{ old('options.'.$loop->index.'.calories', $option->calories) }}"
                                class="w-full px-3 py-2 rounded bg-gray-100 text-gray-800" />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Grams</label>
                            <input type="text" name="options[{{ $loop->index }}][gram]"
                                value="{{ old('options.'.$loop->index.'.gram', $option->gram) }}"
                                class="w-full px-3 py-2 rounded bg-gray-100 text-gray-800" />
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-gray-400 italic">No options available.</p>
                @endforelse

                <div class="flex justify-center space-x-4 mt-6">
                    <a href="{{ route('admin.meals.index') }}"
                        class="px-6 py-2 border border-[#f7931e] rounded-md font-semibold hover:bg-[#f7931e] hover:text-black transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-[#f7931e] text-black font-semibold rounded-md hover:bg-[#ffa94d] transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</body>

</html>
