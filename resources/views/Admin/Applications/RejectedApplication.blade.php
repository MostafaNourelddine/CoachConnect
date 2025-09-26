<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Rejected Applications</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary text-white">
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

    <div class="container mx-auto p-8 mt-16">
        <h1 class="text-4xl font-bold text-customOrange mb-8 text-center">Rejected Applications</h1>

        <!-- Filters -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <form method="GET" class="flex items-center gap-3 w-full sm:w-auto">
                <input type="text" name="search" placeholder="Search by name or ID" value="{{ request('search') }}"
                    class="px-4 py-2 rounded bg-zinc-800 border border-gray-600 text-white focus:border-customOrange focus:ring-0 w-full sm:w-64" />

                <select name="filter_updated"
                    class="px-4 py-2 rounded bg-zinc-800 border border-gray-600 text-white focus:border-customOrange focus:ring-0">
                    <option value="">All</option>
                    <option value="1" {{ request('filter_updated') == '1' ? 'selected' : '' }}>Updated</option>
                    <option value="0" {{ request('filter_updated') == '0' ? 'selected' : '' }}>Not Updated</option>
                </select>

                <button type="submit"
                    class="bg-customOrange text-black px-4 py-2 rounded shadow hover:scale-105 transition-all">
                    Filter
                </button>
            </form>
        </div>

        <!-- Rejected Applications Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border border-zinc-700">
                <thead class="bg-zinc-800 text-customOrange">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Name</th>
                        <th class="p-4">Rejection Reason</th>
                        <th class="p-4">Updated?</th>
                        <th class="p-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rejectedRegistrations as $registration)
                    <tr class="border-b border-zinc-700 hover:bg-zinc-800 transition-all">
                        <td class="p-4">{{ $registration->id }}</td>
                        <td class="p-4">{{ $registration->user->name ?? 'N/A' }}</td>
                        <td class="p-4 text-red-400 max-w-sm">{{ $registration->rejection_reason }}</td>
                        <td class="p-4">
                            @if($registration->is_updated)
                            <span class="text-green-400 font-semibold">Yes</span>
                            @else
                            <span class="text-gray-400">No</span>
                            @endif
                        </td>
                        <td class="p-4 flex flex-wrap justify-center gap-2">
                            <!-- Verify -->
                            <a href="{{ route('admin.applications.verify', $registration->id) }}"
                                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                                Verify
                            </a>
                            <!-- Unreject -->
                            <form action="{{ route('admin.applications.unreject', $registration->id) }}" method="POST"
                                onsubmit="return confirm('Unreject this application?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="bg-yellow-400 text-black px-3 py-1 rounded hover:bg-yellow-500">
                                    Unreject
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-400">No rejected applications found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if (session('success'))
    <div class="mb-4 p-4 bg-green-700 text-white rounded shadow">
        {{ session('success') }}
    </div>
    @endif

</body>

</html>
