<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Programs Admin Panel</title>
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
    <div class="max-w-7xl mx-auto px-6 py-8">

        <!-- Header -->
        <header class="flex flex-col sm:flex-row justify-between items-center gap-6 mb-10">
            <h1 class="text-4xl font-bold tracking-wide text-[#f7931e]">
                Programs Admin Panel
            </h1>

            <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                <a href="{{ route('programs.create') }}"
                    class="bg-[#f7931e] text-black font-medium rounded-md px-5 py-2 hover:bg-[#ffa94d] transition-all duration-200 shadow-sm">
                    <i class="fa-solid fa-plus mr-2"></i> Add New Program
                </a>

                <input type="search" id="search" name="search" placeholder="Search by title or price..."
                    class="bg-zinc-900 border border-[#f7931e] text-[#f7931e] placeholder-[#f7931e] rounded-md px-4 py-2 w-full sm:w-72 focus:outline-none focus:ring-2 focus:ring-[#f7931e]"
                    onkeyup="filterTable()" />
            </div>
        </header>

        <!-- Table -->
        <div class="overflow-x-auto border border-[#f7931e] rounded-lg">
            <table class="min-w-full text-sm text-[#f7931e] bg-zinc-950">
                <thead class="bg-zinc-900 sticky top-0 z-10">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">ID</th>
                        <th class="px-4 py-3 text-left font-semibold">Title</th>
                        <th class="px-4 py-3 text-center font-semibold">Duration (weeks)</th>
                        <th class="px-4 py-3 text-center font-semibold">Price</th>
                        <th class="px-4 py-3 text-center font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="programsTableBody" class="divide-y divide-zinc-800">
                    @forelse ($programs as $program)
                    <tr class="odd:bg-zinc-900 even:bg-zinc-950 hover:bg-zinc-800 transition">
                        <td class="px-4 py-3 font-mono">{{ $program->id }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $program->title }}</td>
                        <td class="px-4 py-3 text-center">{{ $program->duration_weeks }}</td>
                        <td class="px-4 py-3 text-center">${{ $program->price }}</td>
                        <td class="px-4 py-3 text-center flex justify-center gap-2">
                            <a href="{{ route('programs.edit', $program->id) }}"
                                class="bg-[#f7931e] text-black font-semibold text-sm px-3 py-1 rounded-md hover:bg-[#ffa94d] transition">
                                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                            </a>

                            <form action="{{ route('programs.destroy', $program->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this program?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-600 text-white font-semibold text-sm px-3 py-1 rounded-md hover:bg-red-700 transition">
                                    <i class="fa-solid fa-trash mr-1"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500 italic">
                            No programs found. Add one now!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function filterTable() {
        const input = document.getElementById('search');
        const filter = input.value.toLowerCase();
        const tbody = document.getElementById('programsTableBody');
        const rows = tbody.getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            let textContent = rows[i].textContent.toLowerCase();
            rows[i].style.display = textContent.includes(filter) ? '' : 'none';
        }
    }
    </script>
</body>

</html>
