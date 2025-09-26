<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Experts Admin Panel</title>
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
                Experts Admin Panel
            </h1>

            <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                <a href="{{ route('experts.create') }}"
                    class="bg-[#f7931e] text-black font-medium rounded-md px-5 py-2 hover:bg-[#ffa94d] transition-all duration-200 shadow-sm">
                    <i class="fa-solid fa-user-plus mr-2"></i> Add New Expert
                </a>

                <input type="search" id="search" name="search" placeholder="Search by name, phone, or sex..."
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
                        <th class="px-4 py-3 text-left font-semibold">Name</th>
                        <th class="px-4 py-3 text-center font-semibold">Sex</th>
                        <th class="px-4 py-3 text-center font-semibold">Age</th>
                        <th class="px-4 py-3 text-center font-semibold">Image</th>
                        <th class="px-4 py-3 text-center font-semibold">Phone</th>
                        <th class="px-4 py-3 text-center font-semibold">Facebook</th>
                        <th class="px-4 py-3 text-center font-semibold">Instagram</th>
                        <th class="px-4 py-3 text-center font-semibold">WhatsApp</th>
                        <th class="px-4 py-3 text-center font-semibold">TikTok</th>
                        <th class="px-4 py-3 text-center font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="expertsTableBody" class="divide-y divide-zinc-800">
                    @forelse ($experts as $expert)
                    <tr class="odd:bg-zinc-900 even:bg-zinc-950 hover:bg-zinc-800 transition">
                        <td class="px-4 py-3 font-mono">{{ $expert->id }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $expert->name }}</td>
                        <td class="px-4 py-3 text-center capitalize">{{ $expert->sex }}</td>
                        <td class="px-4 py-3 text-center">{{ $expert->age }}</td>
                        <td class="px-4 py-3 text-center">
                            @if ($expert->expert_image_url)
                            <img src="{{ $expert->expert_image_url }}" alt="{{ $expert->name }}"
                                class="w-14 h-14 rounded-full object-cover mx-auto border border-[#f7931e]" />
                            @else
                            <span class="text-gray-500 italic text-xs">No Image</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center font-mono">{{ $expert->phone_number }}</td>
                        <td class="px-4 py-3 text-center">
                            @if ($expert->facebook_link)
                            <a href="{{ $expert->facebook_link }}" target="_blank" class="hover:text-[#ffa94d]"><i
                                    class="fa-brands fa-facebook-f"></i></a>
                            @else
                            <span class="text-gray-600">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if ($expert->instagram_link)
                            <a href="{{ $expert->instagram_link }}" target="_blank" class="hover:text-[#ffa94d]"><i
                                    class="fa-brands fa-instagram"></i></a>
                            @else
                            <span class="text-gray-600">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if ($expert->whatsapp_link)
                            <a href="{{ $expert->whatsapp_link }}" target="_blank" class="hover:text-[#ffa94d]"><i
                                    class="fa-brands fa-whatsapp"></i></a>
                            @else
                            <span class="text-gray-600">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if ($expert->tiktok_link)
                            <a href="{{ $expert->tiktok_link }}" target="_blank" class="hover:text-[#ffa94d]"><i
                                    class="fa-brands fa-tiktok"></i></a>
                            @else
                            <span class="text-gray-600">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center flex justify-center gap-2">
                            <a href="{{ route('experts.edit', $expert->id) }}"
                                class="bg-[#f7931e] text-black font-semibold text-sm px-3 py-1 rounded-md hover:bg-[#ffa94d] transition">
                                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                            </a>

                            <form action="{{ route('experts.destroy', $expert->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this expert?');">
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
                        <td colspan="11" class="text-center py-6 text-gray-500 italic">
                            No experts found. Add one now!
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
        const tbody = document.getElementById('expertsTableBody');
        const rows = tbody.getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            let textContent = rows[i].textContent.toLowerCase();
            rows[i].style.display = textContent.includes(filter) ? '' : 'none';
        }
    }
    </script>

</body>
