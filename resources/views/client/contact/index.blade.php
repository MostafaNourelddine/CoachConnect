<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Messages</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-primary text-white p-8 max-w-4xl mx-auto">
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

    <h1 class="text-3xl font-bold mb-6 text-customOrange">My Contact Messages</h1>
    <div class="mb-6">
        <a href="/contactus"
            class="inline-block bg-customOrange text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition duration-200 shadow-md">
            + Send New Message
        </a>
    </div>

    @if($messages->isEmpty())
    <p>You have no messages yet.</p>
    @else
    @foreach($messages as $contact)
    <div class="mb-6 p-4 bg-zinc-900 rounded-lg border border-customOrange">
        <p><strong>Message:</strong> {{ $contact->message }}</p>

        @if($contact->response)
        <div class="mt-3 p-3 bg-green-700 bg-opacity-30 rounded">
            <strong>Response from Admin:</strong>
            <p>{{ $contact->response }}</p>
        </div>
        @else
        <p class="mt-3 italic text-gray-400">No response yet.</p>
        @endif

        <p class="mt-2 text-sm text-gray-500">Sent on: {{ $contact->created_at->format('M d, Y H:i') }}</p>
    </div>
    @endforeach
    @endif
    <x-footer />

</body>

</html>
