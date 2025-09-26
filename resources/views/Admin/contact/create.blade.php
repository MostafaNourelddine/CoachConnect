<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>
    <div class="max-w-2xl mx-auto mt-10 bg-white p-6 shadow rounded text-primary">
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
        <h1 class="text-2xl font-bold mb-4 text-customOrange">Contact Us</h1>

        @if(session('success'))
        <div class="text-green-600 mb-4">{{ session('success') }}</div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-medium">Title</label>
                <input type="text" name="message_title" class="w-full border p-2 rounded text-black" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Message</label>
                <textarea name="message" rows="5" class="w-full border p-2 rounded text-black" required></textarea>
            </div>

            <button class="bg-customOrange text-white px-4 py-2 rounded hover:bg-orange-700">
                Send Message
            </button>
        </form>
    </div>

</body>

</html>
