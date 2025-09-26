<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-primary px-8">
    <x-side-menu />

    @if(session('success'))
    <div x-data="{ show: true }" x-show="show"
        class="fixed top-6 left-1/2 transform -translate-x-1/2 z-50 bg-[#101010] border-l-4 border-[#FFA500] text-[#FFA500] p-6 rounded-lg shadow-2xl max-w-xl w-full animate-fade-in-up transition duration-500">
        <div class="flex items-start justify-between">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-[#FFA500] mr-3" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2l4 -4m6 2a9 9 0 1 1 -18 0a9 9 0 0 1 18 0z" />
                </svg>
                <p class="text-md font-semibold">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-white text-lg ml-4 hover:text-gray-300">
                &times;
            </button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div x-data="{ show: true }" x-show="show"
        class="fixed top-10 left-1/2 transform -translate-x-1/2 z-50 bg-[#1a1a1a] border-l-4 border-red-500 text-red-500 p-6 rounded-xl shadow-2xl max-w-2xl w-full animate-fade-in-up transition duration-500">
        <div class="flex items-start justify-between">
            <div class="flex items-center">
                <!-- Red X Icon -->
                <svg class="w-7 h-7 text-red-500 mr-4" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <p class="text-lg font-semibold">{{ session('error') }}</p>
            </div>
            <button @click="show = false" class="text-white text-2xl ml-6 hover:text-gray-300 leading-none">
                &times;
            </button>
        </div>
    </div>
    @endif
    <section id="Block1" class="flex items-center justify-center mt-16 min-h-[500px]">
        <div
            class="bg-zinc-900 bg-opacity-80 border border-customOrange rounded-2xl shadow-xl px-8 py-12 sm:px-16 text-center w-full max-w-3xl animate-fade-in-up transition duration-1000 ease-out">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 drop-shadow-xl tracking-wider">
                CoachConnect
            </h1>
            <p class="text-lg text-gray-300">Home > <span class="text-[#FFA500] font-semibold animate-pulse">Contact
                    Us</span></p>
        </div>

    </section>
    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto"></div>
    <!-- Add this inside your <body> after Block1 -->
    <section class="py-16 px-4 sm:px-8 max-w-4xl mx-auto animate-fade-in-up">
        <h2 class="text-3xl sm:text-4xl font-bold mb-6 tracking-tight text-white text-center">Feel free to contact us
        </h2>

        <div class="bg-zinc-800 bg-opacity-80 rounded-2xl shadow-xl p-8 space-y-8 border border-customOrange">

            <form action="/contactus/store" method="POST">
                @csrf
                <!-- Contact Message Field -->
                <div>
                    <label for="contactMessage" class="block mb-2 text-lg font-semibold text-customOrange">Your
                        Message</label>
                    <textarea id="contactMessage" rows="5" placeholder="Type your message here..." name="message"
                        class="w-full px-4 py-3 rounded-lg bg-[#101010] text-white border border-gray-600 placeholder-gray-400 focus:border-customOrange focus:ring-0 transition duration-200 resize-none"></textarea>
                </div>

                <!-- Review Field -->
                <div>
                    <label for="review" class="block mb-2 text-lg font-semibold text-customOrange">Your Review</label>
                    <input type="text" id="review" placeholder="Share your feedback..." name="review"
                        class="w-full px-4 py-3 rounded-lg bg-[#101010] text-white border border-gray-600 placeholder-gray-400 focus:border-customOrange focus:ring-0 transition duration-200" />
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-10">
                    <button type="submit"
                        class="relative inline-block px-6 py-3 font-semibold text-white rounded-lg bg-customOrange shadow-lg transition-all duration-300 hover:shadow-orange-400/50 hover:-translate-y-1 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-customOrange focus:ring-offset-2">
                        <span
                            class="absolute inset-0 bg-customOrange opacity-30 blur-md rounded-lg animate-pulse z-0 mt-20"></span>
                        <span class="relative z-10 text-xl">Send Message</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Divider -->
    <div class="my-16 border-t border-gray-600 w-full max-w-6xl mx-auto"></div>
    <div class="mt-16 max-w-3xl mx-auto">
        <h2 class="text-3xl font-bold text-white mb-6 text-center">Frequently Asked Questions</h2>
        <div class="space-y-4">
            <details class="bg-zinc-800 rounded-lg p-4 border border-gray-700">
                <summary class="cursor-pointer text-customOrange font-semibold">How soon do you respond to messages?
                </summary>
                <p class="mt-2 text-gray-300">We usually reply within 24 hours on business days.</p>
            </details>
            <details class="bg-zinc-800 rounded-lg p-4 border border-gray-700">
                <summary class="cursor-pointer text-customOrange font-semibold">Can I change my fitness plan later?
                </summary>
                <p class="mt-2 text-gray-300">NO, Once you are registered for a plan you cannot change it .</p>
            </details>
        </div>
    </div>
    <x-footer />

</body>

</html>
