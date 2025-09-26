<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Message</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary min-h-screen text-white p-4 flex items-center justify-center">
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
    <div class="w-full max-w-3xl">
        <x-side-menu />

        <!-- Back Button -->


        <!-- Message Card -->
        <div class="bg-primary p-6 md:p-10 rounded-2xl shadow-2xl border border-customOrange">
            <h1 class="text-3xl md:text-4xl font-extrabold text-customOrange mb-4 break-words">
                {{ $contact->message_title }}
            </h1>

            <p class="text-sm text-gray-300 mb-6">
                <span class="font-medium text-white">User:</span> {{ $contact->user->name ?? 'Guest' }}
            </p>

            <div class="bg-primary border border-customOrange p-5 rounded-xl">
                <p class="text-base leading-relaxed text-gray-200 break-words">
                    {{ $contact->message }}
                </p>

                @if($contact->response)
                <div class="mt-6 bg-green-900/40 border-l-4 border-green-500 p-4 rounded-lg text-green-300">
                    <p class="font-semibold">Admin Response:</p>
                    <p class="mt-1 break-words">{{ $contact->response }}</p>
                </div>
                @else
                <form action="{{ route('admin.contacts.respond', $contact) }}" method="POST" class="mt-6">
                    @csrf
                    <label for="response" class="block mb-2 text-sm font-medium text-white">Write a response:</label>
                    <textarea name="response" id="response" rows="4"
                        class="w-full border border-customOrange focus:ring-customOrange focus:border-customOrange rounded-lg p-3 text-sm text-white bg-primary"
                        placeholder="Type your response here..." required></textarea>

                    <button
                        class="mt-4 bg-customOrange hover:bg-orange-700 text-white font-semibold px-6 py-2 rounded-lg transition duration-300">
                        Submit Response
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

</body>

</html>
