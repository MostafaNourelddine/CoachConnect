<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Messages</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary min-h-screen text-white px-4 py-10">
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
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl md:text-4xl font-bold mb-8 text-customOrange">Your Messages</h1>

        @forelse($contacts as $contact)
        <div class="bg-primary border border-customOrange p-5 rounded-xl shadow-lg mb-6">
            <h2 class="text-xl font-semibold text-customOrange break-words">{{ $contact->message_title }}</h2>
            <p class="mt-2 text-gray-200 break-words">{{ $contact->message }}</p>

            @if($contact->response)
            <div class="mt-4 bg-green-900/30 border-l-4 border-green-500 p-4 rounded-lg text-green-300">
                <p class="font-semibold">Admin Response:</p>
                <p class="mt-1 break-words">{{ $contact->response }}</p>
            </div>
            @endif
        </div>
        @empty
        <div class="text-center text-gray-400">
            No messages found.
        </div>
        @endforelse

        <div class="mt-6">
            {{ $contacts->links('vendor.pagination.tailwind') }}
        </div>
    </div>

</body>

</html>
