<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Create Program</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
</head>

<body class="bg-primary text-[#f7931e] min-h-screen font-sans">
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
    <div class="max-w-3xl mx-auto px-6 py-8">
        <x-side-menu />

        <header class="mb-10">
            <h1 class="text-4xl font-bold tracking-wide text-[#f7931e]">Add New Program</h1>
        </header>

        <form action="{{ route('programs.store') }}" method="POST"
            class="space-y-6 bg-zinc-900 p-8 rounded-lg border border-[#f7931e] shadow-md">
            @csrf

            <div>
                <label for="title" class="block text-[#f7931e] font-semibold mb-2">Title</label>
                <input type="text" id="title" name="title" required
                    class="w-full rounded-md border border-[#f7931e] bg-zinc-950 text-[#f7931e] placeholder-[#f7931e] px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#f7931e]"
                    placeholder="Program Title" value="{{ old('title') }}" />
                @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-[#f7931e] font-semibold mb-2">Description</label>
                <textarea id="description" name="description" rows="4" required
                    class="w-full rounded-md border border-[#f7931e] bg-zinc-950 text-[#f7931e] placeholder-[#f7931e] px-4 py-2 resize-none focus:outline-none focus:ring-2 focus:ring-[#f7931e]"
                    placeholder="Program Description">{{ old('description') }}</textarea>
                @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="duration_weeks" class="block text-[#f7931e] font-semibold mb-2">Duration (weeks)</label>
                <input type="number" id="duration_weeks" name="duration_weeks" min="1" required
                    class="w-full rounded-md border border-[#f7931e] bg-zinc-950 text-[#f7931e] placeholder-[#f7931e] px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#f7931e]"
                    placeholder="Number of weeks" value="{{ old('duration_weeks') }}" />
                @error('duration_weeks')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price" class="block text-[#f7931e] font-semibold mb-2">Price (USD)</label>
                <input type="number" id="price" name="price" min="0" step="0.01" required
                    class="w-full rounded-md border border-[#f7931e] bg-zinc-950 text-[#f7931e] placeholder-[#f7931e] px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#f7931e]"
                    placeholder="Price in USD" value="{{ old('price') }}" />
                @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ route('programs.index') }}"
                    class="bg-zinc-700 text-[#f7931e] font-semibold px-5 py-2 rounded-md hover:bg-zinc-600 transition">
                    Cancel
                </a>
                <button type="submit"
                    class="bg-[#f7931e] text-black font-semibold px-5 py-2 rounded-md hover:bg-[#ffa94d] transition">
                    <i class="fa-solid fa-plus mr-2"></i> Create Program
                </button>
            </div>
        </form>
    </div>
</body>

</html>
