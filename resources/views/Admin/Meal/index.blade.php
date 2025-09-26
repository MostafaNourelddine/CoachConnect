<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin - Meals</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
</head>

<body class="bg-primary text-white min-h-screen font-sans">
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
    <div class="max-w-7xl mx-auto px-6 py-10">
        <header class="mb-10 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-4xl font-extrabold text-customOrange tracking-tight">Meals Dashboard</h1>
            <a href="{{ route('admin.meals.create') }}"
                class="mt-4 sm:mt-0 inline-block bg-customOrange hover:bg-orange-600 transition px-6 py-3 rounded-lg shadow-lg font-semibold text-white text-lg">
                + Add Meal
            </a>

        </header>

        <!-- Search and Filter Form -->
        <form method="GET" action="{{ route('admin.meals.index') }}" class="mb-10 flex flex-wrap gap-4 items-center">
            <!-- Search by customer name (text) -->
            <input type="text" name="search" placeholder="Search by user name..." value="{{ request('search') }}"
                class="flex-grow max-w-xs px-4 py-2 rounded-md bg-white text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-customOrange focus:outline-none" />

            <!-- Filter by customer (select) -->
            <select name="user_id"
                class="max-w-xs px-4 py-2 rounded-md bg-white text-gray-900 focus:ring-2 focus:ring-customOrange focus:outline-none">
                <option value="">Filter by customer (all)</option>
                @foreach ($users as $user)
                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
                @endforeach
            </select>

            <button type="submit"
                class="bg-customOrange hover:bg-orange-600 transition px-6 py-2 rounded-md font-semibold shadow text-white">
                Search
            </button>
        </form>

        @if(session('success'))
        <div class="mb-6 p-4 rounded-md bg-green-800 bg-opacity-20 border border-green-500 text-green-300">
            {{ session('success') }}
        </div>
        @endif

        @if($meals->isEmpty())
        <div class="text-center text-gray-400 mt-20">
            <p class="text-xl">No meals found. Try a different search or add a new meal.</p>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($meals as $meal)
            <div
                class="bg-zinc-900 border border-zinc-700 rounded-2xl shadow-xl p-6 flex flex-col justify-between relative group transition transform hover:scale-[1.01]">
                <div>
                    <h2 class="text-2xl font-bold text-customOrange mb-1">{{ $meal->meal_order }}. {{ $meal->title }}
                    </h2>
                    <p class="text-sm text-gray-400 mb-2 italic">Assigned to: <span
                            class="text-white font-medium">{{ $meal->user->name ?? 'No user assigned' }}</span></p>
                    <p class="text-gray-300 mb-4">{{ $meal->description }}</p>

                    <div>
                        <h3 class="font-semibold text-lg text-white mb-2">Options</h3>
                        @if($meal->options->isEmpty())
                        <p class="text-gray-500 italic">No options added.</p>
                        @else
                        <ul class="space-y-2">
                            @foreach($meal->options as $option)
                            <li
                                class="bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-3 text-sm flex justify-between items-center hover:border-customOrange">
                                <div>
                                    <p class="text-white font-semibold">{{ $option->option_number }}.
                                        {{ $option->description }}</p>
                                    <p class="text-gray-400">Protein: <span
                                            class="text-white">{{ $option->proteins }}</span>, Calories: <span
                                            class="text-white">{{ $option->calories }}</span>, Grams: <span
                                            class="text-white">{{ $option->gram }}</span></p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.meals.edit', $meal) }}#option-{{ $option->id }}"
                                        class="text-yellow-400 hover:text-yellow-300 text-lg"> <i
                                            class="fa-solid fa-pen-to-square mr-1"></i></a>
                                    <form method="POST" action="{{ route('admin.meals.options.destroy', $option) }}"
                                        onsubmit="return confirm('Delete this option?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-400 text-lg"><i
                                                class="fa-solid fa-trash mr-1"></i></button>
                                    </form>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-4">
                    <a href="{{ route('admin.meals.options.create', $meal) }}"
                        class="px-4 py-2 bg-zinc-800 border border-zinc-700 text-white hover:border-customOrange hover:text-customOrange rounded-lg transition">
                        <i class="fa-solid fa-plus mr-1"></i> Add Option
                    </a>

                    <a href="{{ route('admin.meals.edit', $meal) }}"
                        class="px-4 py-2 bg-customOrange rounded-lg hover:bg-orange-600 transition font-semibold text-white">
                        <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                    </a>

                    <form method="POST" action="{{ route('admin.meals.destroy', $meal) }}"
                        onsubmit="return confirm('Are you sure you want to delete this meal?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 bg-red-700 hover:bg-red-600 rounded-lg font-semibold text-white">
                            <i class="fa-solid fa-trash mr-1"></i> Delete
                        </button>
                    </form>
                </div>

                <div class="absolute top-3 right-3">
                    <span
                        class="text-xs bg-orange-900 text-orange-300 px-2 py-1 rounded shadow-sm">#{{ $meal->id }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</body>

</html>
