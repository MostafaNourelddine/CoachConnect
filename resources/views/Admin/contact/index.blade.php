<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Messages</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary text-white min-h-screen px-4 py-10">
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

    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-customOrange">All Messages</h1>

        <!-- Filter -->
        <div class="mb-6">
            <form method="GET" class="flex flex-col sm:flex-row gap-4">
                <select name="filter" onchange="this.form.submit()"
                    class="bg-primary border border-customOrange text-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-customOrange">
                    <option value="">All</option>
                    <option value="registered" {{ $filter === 'registered' ? 'selected' : '' }}>Registered</option>
                    <option value="unregistered" {{ $filter === 'unregistered' ? 'selected' : '' }}>Unregistered
                    </option>
                </select>
            </form>
        </div>

        <!-- Message List -->
        @forelse($contacts as $contact)
        <a href="{{ route('admin.contacts.show', $contact) }}">
            <div
                class="p-5 mb-4 bg-primary border border-customOrange rounded-xl hover:bg-customOrange/10 transition duration-200 shadow-md">
                <h2 class="text-xl font-semibold text-customOrange break-words">{{ $contact->message_title }}</h2>
                <p class="text-sm text-gray-300 mt-1">From: {{ $contact->user->name ?? 'Guest' }}</p>
            </div>
        </a>
        @empty
        <div class="text-gray-400 text-center mt-10">No messages found.</div>
        @endforelse

        <!-- Pagination -->

    </div>

</body>

</html>
