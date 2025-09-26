<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Program</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
</head>

<body class="bg-primary text-[#f7931e] min-h-screen font-sans">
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
    <div class="max-w-3xl mx-auto px-6 py-8">

        <header class="mb-10">
            <h1 class="text-4xl font-bold tracking-wide text-[#f7931e]">
                Edit Program #{{ $program->id }}
            </h1>

        </header>

        <form action="{{ route('programs.update', $program->id) }}" method="POST"
            class="space-y-6 bg-zinc-950 p-8 rounded-lg border border-[#f7931e] shadow-lg">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block mb-2 font-semibold">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $program->title) }}"
                    class="w-full rounded-md bg-zinc-900 border border-[#f7931e] text-[#f7931e] px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#f7931e]"
                    required />
            </div>

            <div>
                <label for="duration_weeks" class="block mb-2 font-semibold">Duration (weeks)</label>
                <input type="number" name="duration_weeks" id="duration_weeks" min="1"
                    value="{{ old('duration_weeks', $program->duration_weeks) }}"
                    class="w-full rounded-md bg-zinc-900 border border-[#f7931e] text-[#f7931e] px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#f7931e]"
                    required />
            </div>

            <div>
                <label for="price" class="block mb-2 font-semibold">Price (USD)</label>
                <input type="number" name="price" id="price" step="0.01" min="0"
                    value="{{ old('price', $program->price) }}"
                    class="w-full rounded-md bg-zinc-900 border border-[#f7931e] text-[#f7931e] px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#f7931e]"
                    required />
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ route('programs.index') }}"
                    class="px-6 py-2 border border-[#f7931e] rounded-md font-semibold hover:bg-[#f7931e] hover:text-black transition">
                    Cancel
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-[#f7931e] text-black font-semibold rounded-md hover:bg-[#ffa94d] transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</body>

</html>
